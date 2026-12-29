<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Libraries\SirkulasiService;
use Tests\Support\SimTestCase;

class SarprasPerpusTest extends SimTestCase
{
    public function testDoubleScanBorrowDeductsStockAndRejectsOutOfStock(): void
    {
        $svc = new SirkulasiService($this->db);

        // Borrow INV-TKJ-014 (stok_tersedia=9) & INV-TKJ-022 (stok_tersedia=14) using citizen NIS 2026002
        $res = $svc->borrow('2026002', ['INV-TKJ-014', 'INV-TKJ-022'], '2026-12-30 15:00:00', 8);
        $this->assertTrue($res['ok'], 'Double-scan borrow succeeds');

        $item1 = $this->db->table('aset_barang')->where('kode_barcode', 'INV-TKJ-014')->get()->getRowArray();
        $this->assertEquals(8, (int) $item1['stok_tersedia'], 'Available stock decremented from 9 to 8');

        // Set stock to 0 and verify borrow rejected
        $this->db->table('aset_barang')->where('kode_barcode', 'INV-TKR-008')->update(['stok_tersedia' => 0]);
        $bad = $svc->borrow('2026002', ['INV-TKR-008'], '2026-12-30 15:00:00', 8);
        $this->assertFalse($bad['ok'], 'Out-of-stock item rejected');
    }

    public function testReturnGoodRestoresStockAndDamagedCreatesMaintenanceTicket(): void
    {
        $svc = new SirkulasiService($this->db);
        $res = $svc->borrow('2026003', ['INV-TKJ-014', 'INV-TKJ-022'], '2026-12-30 15:00:00', 8);
        $pid = (int) $res['id'];

        $details = $this->db->table('sirkulasi_detail')->where('id_peminjaman', $pid)->get()->getResultArray();
        $dGood   = (int) $details[0]['id'];
        $dDamaged = (int) $details[1]['id'];

        $ret = $svc->returnItems($pid, [
            $dGood    => ['kondisi' => 'Baik', 'catatan' => 'Lengkap'],
            $dDamaged => ['kondisi' => 'Rusak Ringan', 'catatan' => 'Pegangan kendor'],
        ], 8);
        $this->assertTrue($ret['ok'], 'Return processed');

        $item1 = $this->db->table('aset_barang')->where('kode_barcode', 'INV-TKJ-014')->get()->getRowArray();
        $item2 = $this->db->table('aset_barang')->where('kode_barcode', 'INV-TKJ-022')->get()->getRowArray();
        $this->assertEquals(9, (int) $item1['stok_tersedia'], 'Good item restored to 9');
        $this->assertEquals(13, (int) $item2['stok_tersedia'], 'Damaged item held out of available stock (13)');

        $ticket = $this->db->table('aset_maintenance')->where('id_sirkulasi_detail', $dDamaged)->get()->getRowArray();
        $this->assertTrue($ticket !== null, 'Maintenance ticket automatically created for damaged return');
        $this->assertSame('Rusak Ringan', $ticket['jenis_kerusakan']);
    }
}
