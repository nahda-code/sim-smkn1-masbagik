<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Libraries\PresensiService;
use Tests\Support\SimTestCase;

class PresensiFlowTest extends SimTestCase
{
    public function testScanInLateDebounceAndOut(): void
    {
        $svc  = new PresensiService($this->db);
        $date = date('Y-m-d', strtotime('+1 day'));

        // 1. First scan before jam_masuk_batas (07:15) => Hadir + WA enqueued
        $r1 = $svc->recordScan('2026001', 'usb_scanner', 2, $date . ' 07:05:00');
        $this->assertTrue($r1['ok'], 'Valid on-time scan succeeds');
        $this->assertSame('MASUK', $r1['event']);
        $this->assertSame('Hadir', $r1['status']);

        $waCountAfter1 = (int) $this->db->table('wa_outbox')->countAllResults();

        // 2. Rapid duplicate scan (< 5 min) => rejected gracefully without duplicating WA
        $rDup = $svc->recordScan('2026001', 'usb_scanner', 2, $date . ' 07:07:00');
        $this->assertFalse($rDup['ok'], 'Rapid double scan rejected gracefully');
        $this->assertEquals($waCountAfter1, (int) $this->db->table('wa_outbox')->countAllResults(), 'No duplicate WA queued');

        // 3. Late student scan (> 07:15) => Terlambat
        $rLate = $svc->recordScan('2026002', 'kamera_hp', 2, $date . ' 07:24:00');
        $this->assertTrue($rLate['ok']);
        $this->assertSame('Terlambat', $rLate['status']);

        // 4. Checkout scan after jam_pulang_mulai (14:00) => PULANG
        $rOut = $svc->recordScan('2026001', 'usb_scanner', 2, $date . ' 15:02:00');
        $this->assertTrue($rOut['ok']);
        $this->assertSame('PULANG', $rOut['event']);
        $row = $this->db->table('presensi_harian')->where('id_siswa', 1)->where('tanggal', $date)->get()->getRowArray();
        $this->assertSame('15:02', $row['jam_pulang']);
    }

    public function testPublicParentVerifyNisnAndDob(): void
    {
        $svc = new PresensiService($this->db);

        $bad = $svc->verifyParentStudent('0091000001', '2000-01-01');
        $this->assertTrue($bad === null, 'Wrong DOB returns null without leaking student info');

        $ok = $svc->verifyParentStudent('0091000001', '2009-04-12');
        $this->assertTrue($ok !== null, 'Valid NISN + DOB matches student');
        $this->assertSame('Baiq Aulia Rahma', $ok['nama']);
    }

    public function testWaliKelasIdorBlockedOnOtherRombelIzin(): void
    {
        $svc  = new PresensiService($this->db);
        $date = date('Y-m-d', strtotime('+1 day'));

        // Create pending izin for student 5 (XI RPL 1, rombel 2)
        $izinId = $svc->submitParentIzin(5, 'Izin', $date, $date, 'Acara keluarga', null, 'H. Munir', '081907200005');

        // User 3 = Satriawan (Wali Kelas XI TKJ 1 / rombel 1 ONLY)
        $res = $svc->approveIzin($izinId, 3, 'disetujui', 'Coba setujui kelas lain');
        $this->assertFalse($res['ok'], 'Wali Kelas from rombel 1 must be denied on rombel 2 student');
        $this->assertSame(403, $res['code']);
    }

    public function testMultiDayIzinSkipsHolidayAndPreservesExistingGateScan(): void
    {
        $svc = new PresensiService($this->db);
        $d1  = date('Y-m-d', strtotime('+1 day'));
        $d2  = date('Y-m-d', strtotime('+2 days'));
        $d3  = date('Y-m-d', strtotime('+3 days'));
        // Ensure d3 is not Sunday (day 7)
        if ((int) date('N', strtotime($d3)) === 7) {
            $d3 = date('Y-m-d', strtotime('+4 days'));
        }

        // Holiday on $d2
        $this->db->table('hari_libur')->insert([
            'id_tahun_ajaran' => 1, 'tanggal_mulai' => $d2, 'tanggal_selesai' => $d2,
            'keterangan' => 'Libur Akhir Tahun', 'tipe' => 'libur_nasional',
        ]);
        // Existing gate scan on $d1 for student 1
        $svc->recordScan('2026001', 'usb_scanner', 2, $d1 . ' 07:03:00');

        $izinId = $svc->submitParentIzin(1, 'Sakit', $d1, $d3, 'Sakit demam', null, 'H. Lalu Rahmat', '081907200001');

        // Approve by user 3 (Wali Kelas XI TKJ 1)
        $res = $svc->approveIzin($izinId, 3, 'disetujui', 'Surat dokter valid');
        $this->assertTrue($res['ok'], 'Wali Kelas approves own student izin');

        $row1 = $this->db->table('presensi_harian')->where('id_siswa', 1)->where('tanggal', $d1)->get()->getRowArray();
        $row2 = $this->db->table('presensi_harian')->where('id_siswa', 1)->where('tanggal', $d2)->get()->getRowArray();
        $row3 = $this->db->table('presensi_harian')->where('id_siswa', 1)->where('tanggal', $d3)->get()->getRowArray();

        $this->assertSame('Hadir', $row1['status'], 'Existing gate scan on Day 1 NOT overwritten');
        $this->assertTrue($row2 === null, 'Holiday Day 2 skipped');
        $this->assertTrue($row3 !== null && $row3['status'] === 'Sakit', 'Effective empty day filled as Sakit');
    }

    public function testCloseDailyAlfaMarksUnscannedNonPklStudentsAndQueuesWa(): void
    {
        $svc  = new PresensiService($this->db);
        $date = date('Y-m-d', strtotime('+1 day'));

        // Mark student 1 present & rombel 3 (students 9 & 10, XI TKR 1) on date-bounded PKL
        $svc->recordScan('2026001', 'usb_scanner', 2, $date . ' 07:00:00');
        $this->db->table('hari_libur')->insert([
            'id_tahun_ajaran' => 1,
            'tanggal_mulai'   => $date,
            'tanggal_selesai' => $date,
            'keterangan'      => 'PKL XI TKR 1',
            'tipe'            => 'pkl',
            'id_rombel'       => 3,
        ]);

        $waBefore = (int) $this->db->table('wa_outbox')->countAllResults();
        $res      = $svc->closeDailyAlfa($date, 2);

        $this->assertEquals(9, $res['marked_alfa'], '12 active - 1 hadir - 2 PKL (XI TKR 1) = 9 marked Alfa');
        $this->assertGreaterThan($waBefore, (int) $this->db->table('wa_outbox')->countAllResults(), 'WA notices queued for Alfa students');

        $s9 = $this->db->table('presensi_harian')->where('id_siswa', 9)->where('tanggal', $date)->get()->getRowArray();
        $this->assertTrue($s9 === null, 'PKL student NOT marked Alfa');
    }
}
