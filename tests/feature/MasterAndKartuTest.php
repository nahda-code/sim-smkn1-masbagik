<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Libraries\CsvImporter;
use App\Libraries\KartuService;
use Tests\Support\SimTestCase;

class MasterAndKartuTest extends SimTestCase
{
    public function testDapodikCsvFlexibleHeaderPreviewAndCommitSkipsBadRows(): void
    {
        $csv = implode("\n", [
            'Nama Lengkap,NIPD,NISN,JK,Tanggal Lahir,Rombel Saat Ini,HP',
            'Lalu Hendra Saputra,2026091,0091000091,L,2009-05-11,XI TKJ 1,081907200091',
            'Baris Tanpa NIS,,0091000092,P,2009-06-12,XI TKJ 1,081907200092',
            'Duplikat Baiq Aulia,2026001,0091000001,P,2009-04-12,XI TKJ 1,081907200001',
            'Baiq Zahra Nabila,2026092,0091000093,P,2009-07-15,XI RPL 1,081907200093',
        ]);
        $tmp = WRITEPATH . 'cache/test_dapodik_' . uniqid() . '.csv';
        file_put_contents($tmp, $csv);

        try {
            $importer = new CsvImporter($this->db);
            $preview  = $importer->preview($tmp, 'siswa');

            $this->assertEquals(2, count($preview['valid_rows']), '2 valid rows detected');
            $this->assertEquals(2, count($preview['errors']), '2 invalid rows (blank NIS & duplicate NIS) flagged');

            $commit = $importer->commit($preview['valid_rows'], 'siswa', 1);
            $this->assertEquals(2, $commit['inserted'], 'Both valid students inserted');

            $found = $this->db->table('siswa')->where('nis', '2026091')->get()->getRowArray();
            $this->assertTrue($found !== null, 'Imported student exists in DB');
            $this->assertEquals(1, (int) $found['id_rombel'], 'Mapped XI TKJ 1 to rombel id 1');
        } finally {
            @unlink($tmp);
        }
    }

    public function testKartuCr80PayloadDifferentiatesSiswaGuruStaf(): void
    {
        $svc = new KartuService($this->db);

        $siswaCards = $svc->buildCards('siswa', [1, 2]);
        $this->assertEquals(2, count($siswaCards), '2 student cards built');
        $this->assertSame('cr80-siswa', $siswaCards[0]['theme_class'], 'Student card uses Indigo theme');
        $this->assertSame('2026001', $siswaCards[0]['scan_code'], 'Scan code uses NIS');

        $guruCards = $svc->buildCards('guru', [5, 9]);
        $this->assertEquals(2, count($guruCards), '2 guru/staf cards built');
        $byId = [];
        foreach ($guruCards as $c) {
            $byId[$c['id']] = $c;
        }
        $this->assertSame('cr80-guru', $byId[5]['theme_class'], 'Guru uses Emerald theme');
        $this->assertSame('cr80-staf', $byId[9]['theme_class'], 'Staf uses Slate theme');
    }
}
