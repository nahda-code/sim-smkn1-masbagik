<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filters\ReadOnlyAsesorFilter;
use App\Libraries\AuthContext;
use App\Libraries\BkService;
use App\Libraries\CsvImporter;
use App\Libraries\PresensiService;
use App\Libraries\ProtectedUploadService;
use App\Libraries\SiakadService;
use App\Libraries\SpmiMetricsService;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use Config\App as AppConfig;
use Tests\Support\SimTestCase;

class ReviewFindingsRegressionTest extends SimTestCase
{
    public function testExtraRoleAsesorBlockedByReadOnlyFilter(): void
    {
        // Create a user with role=guru and extra_roles=['asesor']
        $this->db->table('users')->insert([
            'username'      => 'guru_asesor',
            'password_hash' => password_hash('Sim12345!', PASSWORD_BCRYPT),
            'nama_lengkap'  => 'Guru Merangkap Asesor',
            'role'          => 'guru',
            'extra_roles'   => json_encode(['asesor']),
            'guru_id'       => 8,
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        $auth = new AuthContext($this->db);
        $auth->attempt('guru_asesor', 'Sim12345!');

        $req = new IncomingRequest(new AppConfig(), new URI('http://localhost/spmi/standar/store'), 'php://input', new UserAgent());
        $req->setMethod('POST');

        $res = (new ReadOnlyAsesorFilter())->before($req);
        $this->assertTrue($res !== null && $res->getStatusCode() === 403, 'extra_roles asesor must be blocked on POST');
    }

    public function testProtectedUploadRejectsFakeJpgContainingHtml(): void
    {
        $tmp = WRITEPATH . 'cache/evil_' . uniqid('', true) . '.jpg';
        file_put_contents($tmp, '<html><script>alert(1)</script></html>');

        $svc = new ProtectedUploadService();
        $this->assertThrows(
            static fn () => $svc->validateContentMime($tmp, 'jpg'),
            \RuntimeException::class,
            'HTML disguised as .jpg must be rejected by MIME/magic-byte validation'
        );
        @unlink($tmp);

        // Also confirm SSRF guard blocks loopback/private WA gateway URLs
        $wa = new \App\Libraries\WaQueueService($this->db);
        $this->assertFalse($wa->isSafeGatewayUrl('http://127.0.0.1:8080/internal'), 'Loopback IP must be rejected');
        $this->assertFalse($wa->isSafeGatewayUrl('http://169.254.169.254/latest/meta-data/'), 'Cloud metadata IP must be rejected');
        $this->assertFalse($wa->isSafeGatewayUrl('file:///etc/passwd'), 'Non-http scheme must be rejected');

        // Confirm perpus unit scope rejects bengkel item
        $sirk = new \App\Libraries\SirkulasiService($this->db);
        $denied = $sirk->borrow('2026001', ['INV-TKJ-014'], '2026-12-30 15:00:00', 10, ['perpustakaan']);
        $this->assertFalse($denied['ok'], 'Perpus role cannot borrow bengkel assets');
        $this->assertSame(403, $denied['code'] ?? 0);
    }

    public function testPresensiDebounceUsesSecondsAndBlocksReApprovingIzin(): void
    {
        $svc = new PresensiService($this->db);
        // Scan at 07:05:50 then 07:10:05 (4m 15s later -> MUST be debounced!)
        $r1 = $svc->recordScan('2026001', 'usb_scanner', 2, '2026-12-30 07:05:50');
        $this->assertTrue($r1['ok']);
        $r2 = $svc->recordScan('2026001', 'usb_scanner', 2, '2026-12-30 07:10:05');
        $this->assertFalse($r2['ok'], '4m15s scan must still trigger <5min debounce');
        $this->assertSame('DUPLICATE', $r2['event']);

        // Submitting & approving leave twice must reject second decision
        $izinId = $svc->submitParentIzin(1, 'Sakit', '2026-12-31', '2026-12-31', 'Flu', null, 'Ortu', '081907200001');
        $ok     = $svc->approveIzin($izinId, 3, 'disetujui', 'OK');
        $this->assertTrue($ok['ok']);
        $reDecide = $svc->approveIzin($izinId, 3, 'ditolak', 'Flip status');
        $this->assertFalse($reDecide['ok'], 'Already-decided leave cannot be re-decided');
    }

    public function testPklFlagDoesNotBlockHistoricalDatesOutsideRange(): void
    {
        $siakad   = new SiakadService($this->db);
        $presensi = new PresensiService($this->db);
        $today    = date('Y-m-d');

        // Set PKL active ONLY for today..+5 days on XI TKJ 1
        $siakad->syncPklPeriod([
            'nama_kegiatan'   => 'PKL Gelombang Aktif',
            'id_rombel'       => 1,
            'tanggal_mulai'   => $today,
            'tanggal_selesai' => date('Y-m-d', strtotime('+5 days')),
            'lokasi_dudi'     => 'PT Telkom',
        ], 7);

        $s1 = $this->db->table('siswa')->where('id', 1)->get()->getRowArray();
        // A date 10 days ago (weekday) MUST NOT be treated as PKL!
        $pastDay = '2026-12-16'; // Wednesday
        $this->assertFalse($presensi->isHolidayOrPklForStudent($s1, $pastDay), 'Date outside PKL range must not be marked PKL');
    }

    public function testSiakadJournalEnforcesTeacherOwnershipAndAdminUnlock(): void
    {
        $siakad = new SiakadService($this->db);
        $today  = date('Y-m-d');

        // User 12 (Siti Rohani, guru_id=6) tries to overwrite jadwal 1 (owned by Satriawan, guru_id=5)
        $idor = $siakad->submitJournal([
            'id_jadwal'  => 1,
            'tanggal'    => $today,
            'materi_atp' => 'Overwrite orang lain',
            'presensi'   => [],
        ], 12);
        $this->assertFalse($idor['ok'], 'Unassigned teacher cannot overwrite another teacher journal');
        $this->assertSame(403, $idor['code'] ?? 0, 'Journal IDOR returns 403');

        // Admin unlocks a past-date journal for Satriawan (user 3, guru_id=5), then Satriawan can submit it
        $pastDate = date('Y-m-d', strtotime('-2 days'));
        $siakad->unlockJournal(1, $pastDate, 1, 'Guru izin sakit saat itu');
        $ok = $siakad->submitJournal([
            'id_jadwal'  => 1,
            'tanggal'    => $pastDate,
            'materi_atp' => 'Materi susulan setelah unlock admin',
            'presensi'   => [],
        ], 3);
        $this->assertTrue($ok['ok'], 'Unlocked past-date journal accepted for owner teacher');
    }

    public function testCsvImporterFlagsUnknownRombelInsteadOfSilentFallback(): void
    {
        $csv = "Nama Lengkap,NIPD,NISN,JK,Tanggal Lahir,Rombel Saat Ini,HP\nSiswa Kelas Salah,2026199,0091000199,L,2009-05-01,XII TIDAK ADA,081907200199\n";
        $tmp = WRITEPATH . 'cache/test_bad_rombel_' . uniqid() . '.csv';
        file_put_contents($tmp, $csv);
        try {
            $preview = (new CsvImporter($this->db))->preview($tmp, 'siswa');
            $this->assertEquals(0, count($preview['valid_rows']), 'Unknown rombel must not silently fall back to rombel #1');
            $this->assertEquals(1, count($preview['errors']), 'Unknown rombel reported in errors');
        } finally {
            @unlink($tmp);
        }
    }

    public function testBkCannotReValidateAndSpmiReflectsUnhandledHighRiskCase(): void
    {
        $bk   = new BkService($this->db);
        $spmi = new SpmiMetricsService($this->db);

        // Seed report #1 is already valid -> re-validating must be rejected
        $re = $bk->validateReport(1, 6, 'ditolak', 'Coba batalkan');
        $this->assertFalse($re['ok'], 'Cannot re-validate an already decided BK report');

        // Student 3 gets heavy violation (50 pts) validated -> needs counseling/summons, so penanganan rate < 100%
        $repId = $bk->submitReport(['id_siswa' => 3, 'id_master_pelanggaran' => 6, 'kronologi' => 'Uji ambang 50+'], 7);
        $bk->validateReport($repId, 6, 'valid', 'Terverifikasi');

        $m = $spmi->computeAll(1);
        $this->assertTrue($m['kpis']['kasus_bk'] < 100.0, 'High-risk case without counseling/summons must lower bk_penanganan_rate below 100%');
    }
}
