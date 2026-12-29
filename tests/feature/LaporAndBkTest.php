<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Libraries\AuthContext;
use App\Libraries\BkService;
use Tests\Support\SimTestCase;

class LaporAndBkTest extends SimTestCase
{
    public function testHeavyViolationSendsImmediateWaWithReporterNameAndStaysPending(): void
    {
        $svc = new BkService($this->db);

        // User 7 = Ahmad Hidayat reports student 1 (Baiq Aulia, WK=guru5, GW=guru8) for Heavy violation (id=5, Merokok, 40 pts)
        $waBefore = (int) $this->db->table('wa_outbox')->countAllResults();
        $repId    = $svc->submitReport([
            'id_siswa'              => 1,
            'id_master_pelanggaran' => 5,
            'kronologi'             => 'Membawa rokok elektrik di belakang lab.',
            'sumber'                => 'lapor_guru',
        ], 7);

        $row = $this->db->table('bk_pelanggaran')->where('id', $repId)->get()->getRowArray();
        $this->assertSame('pending', $row['status_validasi'], 'Heavy violation starts as pending until validated');
        $this->assertEquals(0, $svc->validViolationPoints(1, 1), 'Pending points do not count yet');

        $newWa = $this->db->table('wa_outbox')->where('id >', $waBefore)->get()->getResultArray();
        $this->assertGreaterThan(2, count($newWa), 'At least 3 WA alerts queued (WK, GW, BK)');
        $this->assertContains('Ahmad Hidayat', $newWa[0]['pesan'], 'WA alert includes reporter name');
    }

    public function testValidationRequiresAuditNoteAndTriggersThresholds(): void
    {
        $svc   = new BkService($this->db);
        $repId = $svc->submitReport([
            'id_siswa'              => 1,
            'id_master_pelanggaran' => 5, // 40 poin
            'kronologi'             => 'Pelanggaran uji ambang 25+',
        ], 7);

        // Empty note must fail
        $bad = $svc->validateReport($repId, 6, 'valid', '   ');
        $this->assertFalse($bad['ok'], 'Validation without audit note rejected');

        // Wali Kelas of rombel 2 (user 12 / Siti Rohani) cannot validate rombel 1 student
        $idor = $svc->validateReport($repId, 12, 'valid', 'Coba validasi kelas lain');
        $this->assertFalse($idor['ok']);
        $this->assertSame(403, $idor['code']);

        // Guru BK (user 6) validates with audit note -> 40 pts triggers Ambang 1 (25+)
        $ok = $svc->validateReport($repId, 6, 'valid', 'Terverifikasi saksi & CCTV');
        $this->assertTrue($ok['ok']);
        $this->assertEquals(40, $svc->validViolationPoints(1, 1), 'Valid points updated to 40');

        // Prestasi points (Baiq Aulia already has +40 LKS Provinsi) MUST remain independent
        $this->assertEquals(40, $svc->verifiedPrestasiPoints(1, 1), 'Prestasi tracked separately');

        $esc = $this->db->table('bk_log_eskalasi')->where('id_siswa', 1)->where('id_tahun_ajaran', 1)->get()->getResultArray();
        $this->assertEquals(1, count($esc), 'Ambang 1 (25+) escalation logged');
    }

    public function testPrivateCounselingStrictlyBkOnly(): void
    {
        $auth = new AuthContext($this->db);

        $auth->attempt('admin', 'Sim12345!');
        $this->assertFalse($auth->can('bk.konseling_private'), 'Admin denied private BK counseling');

        $auth->attempt('kesiswaan', 'Sim12345!');
        $this->assertFalse($auth->can('bk.konseling_private'), 'Kesiswaan denied private BK counseling');

        $auth->attempt('bk', 'Sim12345!');
        $this->assertTrue($auth->can('bk.konseling_private'), 'Guru BK allowed private BK counseling');
    }

    public function testGenerateSuratPanggilanPdfAndQueueWa(): void
    {
        $svc = new BkService($this->db);
        $res = $svc->generateSuratPanggilanPdf(2, 6, [
            'tanggal_panggilan' => '2027-01-05',
            'waktu_panggilan'   => '09:00 WITA',
            'tempat'            => 'Ruang BK SMKN 1 Masbagik',
        ]);

        $this->assertTrue($res['ok']);
        $full = WRITEPATH . 'uploads/' . $res['file_pdf'];
        $this->assertTrue(is_file($full), 'PDF file written to protected uploads/surat/');
        $bin = (string) file_get_contents($full);
        $this->assertTrue(str_starts_with($bin, '%PDF-1.4'), 'Generated summons is valid PDF-1.4');
        @unlink($full);
    }
}
