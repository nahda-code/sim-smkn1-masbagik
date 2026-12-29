<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Libraries\SiakadService;
use Tests\Support\SimTestCase;

class EditFlowsTest extends SimTestCase
{
    public function testEditScheduleExcludesSelfFromConflictCheckAndBlocksOtherConflicts(): void
    {
        $svc  = new SiakadService($this->db);
        $seed = $this->db->table('siakad_jadwal')->where('id', 1)->get()->getRowArray();
        $hari = (int) $seed['hari'];

        // Updating schedule #1's own room/slots must succeed (self-exclusion)
        $ok = $svc->createSchedule([
            'id'              => 1,
            'hari'            => $hari,
            'id_slot_mulai'   => 1,
            'id_slot_selesai' => 3,
            'id_rombel'       => 1,
            'id_mapel'        => 1,
            'id_guru'         => 5,
            'ruang_bengkel'   => 'Lab TKJ 1',
        ]);
        $this->assertTrue($ok['ok'], 'Editing own schedule in overlapping slot must succeed');
        $this->assertTrue(! empty($ok['updated']), 'Response marks schedule as updated');

        $row = $this->db->table('siakad_jadwal')->where('id', 1)->get()->getRowArray();
        $this->assertEquals(3, (int) $row['id_slot_selesai'], 'Schedule end slot updated in DB');

        // Editing schedule #1 into schedule #3's occupied room/time (same hari, 1-3 Bengkel TKR) must be blocked
        $conflict = $svc->createSchedule([
            'id'              => 1,
            'hari'            => $hari,
            'id_slot_mulai'   => 1,
            'id_slot_selesai' => 2,
            'id_rombel'       => 1,
            'id_mapel'        => 1,
            'id_guru'         => 5,
            'ruang_bengkel'   => 'Bengkel TKR',
        ]);
        $this->assertFalse($conflict['ok'], 'Editing schedule into another schedule room must still fail conflict check');
    }

    public function testEditPklPeriodUpdatesSyncedHariLibur(): void
    {
        $svc = new SiakadService($this->db);
        $pklId = $svc->syncPklPeriod([
            'nama_kegiatan'   => 'PKL Gelombang Awal',
            'id_rombel'       => 1,
            'tanggal_mulai'   => '2027-02-01',
            'tanggal_selesai' => '2027-02-28',
            'lokasi_dudi'     => 'PT Telkom Mataram',
        ], 1);

        $svc->syncPklPeriod([
            'id'              => $pklId,
            'nama_kegiatan'   => 'PKL Gelombang Revisi',
            'id_rombel'       => 1,
            'tanggal_mulai'   => '2027-02-05',
            'tanggal_selesai' => '2027-03-05',
            'lokasi_dudi'     => 'PT Telkom Selong',
        ], 1);

        $pkl = $this->db->table('siakad_kalender_pkl')->where('id', $pklId)->get()->getRowArray();
        $this->assertSame('PKL Gelombang Revisi', $pkl['nama_kegiatan']);
        $this->assertSame('2027-03-05', $pkl['tanggal_selesai']);

        $libur = $this->db->table('hari_libur')->where('tipe', 'pkl')->where('keterangan', 'PKL: PKL Gelombang Revisi')->get()->getRowArray();
        $this->assertTrue($libur !== null, 'Synced hari_libur entry updated on PKL edit');
        $this->assertSame('2027-03-05', $libur['tanggal_selesai']);
    }
}
