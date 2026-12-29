<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Libraries\SpmiMetricsService;
use Tests\Support\SimTestCase;

class SpmiAndAsesorTest extends SimTestCase
{
    public function testLiveMetricsReflectOperationalChangesImmediately(): void
    {
        $svc = new SpmiMetricsService($this->db);

        $before = $svc->computeAll(1);
        $this->assertTrue(isset($before['kpis']['disiplin']), 'Disiplin KPI calculated');
        $this->assertEquals(3, (int) $before['metrics']['bk_prestasi_count']['value'], '3 seeded verified achievements');

        // Insert a 4th verified achievement and verify live metric updates immediately
        $this->db->table('bk_prestasi')->insert([
            'id_tahun_ajaran' => 1, 'id_siswa' => 3, 'nama_prestasi' => 'Juara 1 Cyber Security NTB',
            'tingkat' => 'Provinsi', 'peringkat' => 'Juara 1', 'tanggal' => date('Y-m-d'),
            'poin_apresiasi' => 40, 'status_verifikasi' => 'terverifikasi', 'input_by' => 3, 'verified_by' => 5,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $after = $svc->computeAll(1);
        $this->assertEquals(4, (int) $after['metrics']['bk_prestasi_count']['value'], 'Live Prestasi count incremented to 4');
    }

    public function testDrilldownReconcilesWithMetricKeyOnArbitraryDateRange(): void
    {
        $svc   = new SpmiMetricsService($this->db);
        $today = date('Y-m-d');

        $metrics = $svc->computeAll(1, $today, $today);
        $drill   = $svc->drilldown('presensi_disiplin_rate', 1, $today, $today);

        $this->assertTrue(count($drill['rows']) > 0, 'Drilldown returns live attendance records for today');
        $this->assertEquals((int) $metrics['metrics']['presensi_disiplin_rate']['total'], count($drill['rows']), 'Drilldown row count reconciles 100% with KPI denominator');
    }
}
