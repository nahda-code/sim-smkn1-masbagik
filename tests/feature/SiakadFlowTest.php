<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Libraries\PresensiService;
use App\Libraries\SiakadService;
use Tests\Support\SimTestCase;

class SiakadFlowTest extends SimTestCase
{
    public function testScheduleAntiConflictRejectsTeacherAndRoomOverlap(): void
    {
        $svc = new SiakadService($this->db);
        $dow = (int) date('N');
        if ($dow > 6) {
            $dow = 1;
        }

        // Seed already has guru=5, ruang='Lab TKJ 1', slots 1..4 on $dow
        $badGuru = $svc->createSchedule([
            'hari' => $dow, 'id_slot_mulai' => 2, 'id_slot_selesai' => 3,
            'id_rombel' => 2, 'id_mapel' => 1, 'id_guru' => 5, 'ruang_bengkel' => 'Lab RPL 2',
        ]);
        $this->assertFalse($badGuru['ok'], 'Overlapping teacher schedule rejected');

        $badRoom = $svc->createSchedule([
            'hari' => $dow, 'id_slot_mulai' => 3, 'id_slot_selesai' => 5,
            'id_rombel' => 2, 'id_mapel' => 2, 'id_guru' => 6, 'ruang_bengkel' => 'Lab TKJ 1',
        ]);
        $this->assertFalse($badRoom['ok'], 'Overlapping room/workshop schedule rejected');

        $ok = $svc->createSchedule([
            'hari' => $dow, 'id_slot_mulai' => 5, 'id_slot_selesai' => 6,
            'id_rombel' => 3, 'id_mapel' => 3, 'id_guru' => 7, 'ruang_bengkel' => 'Bengkel TKR',
        ]);
        $this->assertTrue($ok['ok'], 'Non-overlapping schedule accepted');
    }

    public function testPklSyncScopesOnlySelectedRombelWithoutAffectingNonPklClasses(): void
    {
        $siakad   = new SiakadService($this->db);
        $presensi = new PresensiService($this->db);
        $start    = date('Y-m-d', strtotime('+1 day'));
        $end      = date('Y-m-d', strtotime('+7 days'));

        // Mark XI TKJ 1 (rombel 1) on PKL for $start..$end
        $siakad->syncPklPeriod([
            'nama_kegiatan'   => 'PKL Gelombang 1 TKJ',
            'id_rombel'       => 1,
            'tanggal_mulai'   => $start,
            'tanggal_selesai' => $end,
            'lokasi_dudi'     => 'PT Telkom & ISP Lombok',
        ], 7);

        $presensi->closeDailyAlfa($start, 2);

        // XI TKJ 1 (student 1) must NOT be marked Alfa
        $sTkj = $this->db->table('presensi_harian')->where('id_siswa', 1)->where('tanggal', $start)->get()->getRowArray();
        $this->assertTrue($sTkj === null, 'PKL rombel XI TKJ 1 excluded from Alfa');

        // XI RPL 1 (student 5) MUST still be marked Alfa because it is NOT on PKL
        $sRpl = $this->db->table('presensi_harian')->where('id_siswa', 5)->where('tanggal', $start)->get()->getRowArray();
        $this->assertTrue($sRpl !== null && $sRpl['status'] === 'Alfa', 'Non-PKL rombel XI RPL 1 remains effective school day');
    }

    public function testJournalPullsGateAttendanceForwardsBolosJamAndEnforcesPastLock(): void
    {
        $siakad = new SiakadService($this->db);
        $today  = date('Y-m-d');

        // Assign inval teacher (guru 8) for jadwal 2 (XI RPL 1) today -> queues WA
        $waBefore = (int) $this->db->table('wa_outbox')->countAllResults();
        $siakad->assignInval(2, $today, 8, 'Guru mapel dinas luar', 7);
        $this->assertGreaterThan($waBefore, (int) $this->db->table('wa_outbox')->countAllResults(), 'Inval assignment queues WA');

        // Submit journal for jadwal 2 with student 5 (scanned at gate 07:02) marked Bolos Jam & send_to_bk=1
        $res = $siakad->submitJournal([
            'id_jadwal'  => 2,
            'tanggal'    => $today,
            'materi_atp' => 'Implementasi CRUD CI4',
            'presensi'   => [
                5 => ['status_mapel' => 'Bolos Jam', 'send_to_bk' => 1],
                6 => ['status_mapel' => 'Hadir', 'send_to_bk' => 0],
            ],
        ], 4); // user 4 = Rina Kartika (guru 8 = assigned inval)

        $this->assertTrue($res['ok'], 'Assigned inval teacher can submit journal');

        $bkRep = $this->db->table('bk_pelanggaran')->where('id_siswa', 5)->where('sumber', 'siakad_bolos')->get()->getRowArray();
        $this->assertTrue($bkRep !== null, 'Bolos Jam forwarded to bk_pelanggaran');
        $this->assertSame('pending', $bkRep['status_validasi'], 'Forwarded Bolos Jam enters pending validation');

        // Past date journal without admin unlock must be rejected
        $past = $siakad->submitJournal([
            'id_jadwal'  => 2,
            'tanggal'    => date('Y-m-d', strtotime('-3 days')),
            'materi_atp' => 'Coba isi tanggal lampau',
            'presensi'   => [],
        ], 12);
        $this->assertFalse($past['ok'], 'Past-date journal locked by default');
    }

    public function testPerangkatRevisionQueuesWaAndSupervisiProducesPdf(): void
    {
        $siakad = new SiakadService($this->db);

        $waBefore = (int) $this->db->table('wa_outbox')->countAllResults();
        $siakad->validatePerangkat(3, 'revisi', 'Lengkapi rubrik asesmen praktik OBD2', 7);
        $this->assertGreaterThan($waBefore, (int) $this->db->table('wa_outbox')->countAllResults(), 'Revision request queues WA reminder to teacher');

        $pdf = $siakad->renderSupervisiPdf(1);
        $this->assertTrue(str_starts_with($pdf, '%PDF-1.4'), 'Supervision Berita Acara is valid PDF-1.4');
    }
}
