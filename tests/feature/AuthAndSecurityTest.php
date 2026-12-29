<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filters\ActiveAcademicYearWriteFilter;
use App\Filters\ReadOnlyAsesorFilter;
use App\Libraries\AuthContext;
use App\Libraries\SimplePdfBuilder;
use App\Libraries\WaQueueService;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use Config\App as AppConfig;
use Tests\Support\SimTestCase;

class AuthAndSecurityTest extends SimTestCase
{
    public function testLoginValidAndInvalidBcrypt(): void
    {
        $auth = new AuthContext($this->db);

        $bad = $auth->attempt('admin', 'wrong-pass');
        $this->assertFalse($bad['ok'], 'Wrong password must fail');

        $ok = $auth->attempt('admin', 'Sim12345!');
        $this->assertTrue($ok['ok'], 'Valid admin login must succeed');
        $this->assertSame('admin', $auth->currentUser()['role']);
    }

    public function testStructuralRoleInheritsGuruAndExtraRoles(): void
    {
        $auth = new AuthContext($this->db);
        $auth->attempt('kurikulum', 'Sim12345!');

        $roles = $auth->effectiveRoles($auth->currentUser());
        $this->assertContains('waka_kurikulum', $roles, 'Primary role present');
        $this->assertContains('tpmps', $roles, 'Extra role present');
        $this->assertContains('guru', $roles, 'Guru role inherited via guru_id');
    }

    public function testAutoDetectWaliKelasAndGuruWaliScopes(): void
    {
        $auth = new AuthContext($this->db);

        // Satriawan (guru_id=5) is Wali Kelas of XI TKJ 1 (rombel id=1)
        $auth->attempt('walikelas', 'Sim12345!');
        $rolesWk = $auth->effectiveRoles($auth->currentUser());
        $this->assertContains('wali_kelas', $rolesWk, 'Auto-detected as wali_kelas');
        $this->assertEquals([1], $auth->managedRombelIds(5, 1), 'Locked to XI TKJ 1 only');

        // Rina Kartika (guru_id=8) is Guru Wali for cross-class students (ids 1,2,5,8,11,12)
        $auth->attempt('guruwali', 'Sim12345!');
        $rolesGw = $auth->effectiveRoles($auth->currentUser());
        $this->assertContains('guru_wali', $rolesGw, 'Auto-detected as guru_wali');
        $mentored = $auth->mentoredSiswaIds(8);
        $this->assertContains(1, $mentored, 'Baiq Aulia (XI TKJ 1) mentored');
        $this->assertContains(5, $mentored, 'Ahmad Dani (XI RPL 1) mentored cross-class');
        $this->assertNotContains(6, $mentored, 'Siti Aminah is not mentored by guru 8');
    }

    public function testAsesorBlockedOnPostRequests(): void
    {
        $auth = new AuthContext($this->db);
        $auth->attempt('asesor', 'Sim12345!');

        $req = new IncomingRequest(new AppConfig(), new URI('http://localhost/spmi/standar'), 'php://input', new UserAgent());
        $req->setMethod('POST');

        $filter   = new ReadOnlyAsesorFilter();
        $response = $filter->before($req);
        $this->assertTrue($response !== null, 'Asesor POST must be blocked');
        $this->assertSame(403, $response->getStatusCode(), 'Asesor POST must return HTTP 403');
    }

    public function testArchivedAcademicYearBlocksWrites(): void
    {
        $auth = new AuthContext($this->db);
        $auth->attempt('admin', 'Sim12345!');
        $auth->setViewingTahunAjaran(2); // 2025/2026 Genap (is_active=0)

        $this->assertTrue($auth->isArchiveMode(), 'Switching to past TA activates archive mode');

        $req = new IncomingRequest(new AppConfig(), new URI('http://localhost/master/siswa/store'), 'php://input', new UserAgent());
        $req->setMethod('POST');

        $filter   = new ActiveAcademicYearWriteFilter();
        $response = $filter->before($req);
        $this->assertTrue($response !== null, 'Write during archive mode must be blocked');
        $this->assertSame(403, $response->getStatusCode(), 'Archive write returns HTTP 403');
    }

    public function testWaQueueEnqueueAndSimulationProcess(): void
    {
        $wa = new WaQueueService($this->db);
        $id = $wa->enqueue('081907999999', 'Tes notifikasi gerbang', 'presensi_masuk', 99, 'Wali Murid');
        $this->assertGreaterThan(0, $id, 'Enqueue returns inserted id');

        $res = $wa->processBatch(10);
        $this->assertGreaterThan(0, $res['sent'], 'Simulation batch marks queued messages sent');

        $row = $this->db->table('wa_outbox')->where('id', $id)->get()->getRowArray();
        $this->assertSame('sent', $row['status'], 'Message status updated to sent');
    }

    public function testSimplePdfBuilderProducesValidPdf(): void
    {
        $pdf = SimplePdfBuilder::renderDocument(
            ['title' => 'Surat Panggilan Resmi', 'subtitle' => 'SMK Negeri 1 Masbagik'],
            [['heading' => 'Identitas', 'lines' => ['Nama: Lalu Rizky Pratama', 'Kelas: XI TKJ 1']]]
        );
        $this->assertTrue(str_starts_with($pdf, '%PDF-1.4'), 'PDF starts with %PDF-1.4 header');
        $this->assertContains('%%EOF', $pdf, 'PDF ends with EOF marker');
    }
}
