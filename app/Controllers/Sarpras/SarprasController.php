<?php

declare(strict_types=1);

namespace App\Controllers\Sarpras;

use App\Controllers\BaseSimController;
use App\Libraries\SirkulasiService;

class SarprasController extends BaseSimController
{
    public function index()
    {
        return $this->renderWorkspace('sarpras', 'Sarpras Bengkel & Kantor Sarana (Double-Scan)');
    }

    public function perpus()
    {
        return $this->renderWorkspace('perpus', 'Perpustakaan Sekolah (Sirkulasi Double-Scan)');
    }

    private function renderWorkspace(string $mode, string $title)
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $unitFilter = (int) $this->request->getGet('unit');

        $unitsBuilder = $this->db->table('aset_unit');
        if ($mode === 'perpus') {
            $unitsBuilder->where('jenis', 'perpustakaan');
        } else {
            $unitsBuilder->whereIn('jenis', ['bengkel', 'sarpras']);
        }
        $units   = $unitsBuilder->orderBy('nama_unit', 'ASC')->get()->getResultArray();
        $unitIds = array_map(static fn (array $u): int => (int) $u['id'], $units);

        $barangBuilder = $this->db->table('aset_barang b')
            ->select('b.*, u.nama_unit, u.jenis AS jenis_unit')
            ->join('aset_unit u', 'u.id = b.id_unit')
            ->orderBy('b.kode_barcode', 'ASC');
        if ($unitFilter > 0) {
            $barangBuilder->where('b.id_unit', $unitFilter);
        } elseif ($unitIds !== []) {
            $barangBuilder->whereIn('b.id_unit', $unitIds);
        }

        $peminjamanBuilder = $this->db->table('sirkulasi_peminjaman p')
            ->select('p.*, u.nama_unit')
            ->join('aset_unit u', 'u.id = p.id_unit', 'left')
            ->where('p.id_tahun_ajaran', $taId)
            ->orderBy('p.id', 'DESC')
            ->limit(30);
        if ($unitIds !== []) {
            $peminjamanBuilder->whereIn('p.id_unit', $unitIds);
        }
        $peminjamans = $peminjamanBuilder->get()->getResultArray();

        $detailsByPinjam = [];
        foreach ($peminjamans as $p) {
            $detailsByPinjam[(int) $p['id']] = $this->db->table('sirkulasi_detail')
                ->where('id_peminjaman', (int) $p['id'])
                ->get()->getResultArray();
        }

        return view('sarpras/index', $this->viewData($title, $mode, [
            'mode'            => $mode,
            'units'           => $units,
            'unitFilter'      => $unitFilter,
            'barangs'         => $barangBuilder->get()->getResultArray(),
            'peminjamans'     => $peminjamans,
            'detailsByPinjam' => $detailsByPinjam,
        ]));
    }

    /**
     * @return list<string>|null null = admin (semua unit)
     */
    private function allowedUnitTypesForCurrentUser(): ?array
    {
        $roles = $this->auth->effectiveRoles($this->auth->currentUser());
        if (in_array('admin', $roles, true)) {
            return null;
        }
        $allowed = [];
        if (in_array('sarpras', $roles, true)) {
            $allowed[] = 'bengkel';
            $allowed[] = 'sarpras';
        }
        if (in_array('perpus', $roles, true)) {
            $allowed[] = 'perpustakaan';
        }
        return $allowed;
    }

    public function storeBarang()
    {
        $id     = (int) $this->request->getPost('id');
        $mode   = (string) ($this->request->getPost('mode') ?: 'sarpras');
        $unitId = (int) $this->request->getPost('id_unit');
        $kode   = strtoupper(trim((string) $this->request->getPost('kode_barcode')));
        $nama   = trim((string) $this->request->getPost('nama_barang'));
        $stok   = max(1, (int) $this->request->getPost('stok_total'));
        if ($kode === '' || $nama === '') {
            return redirect()->back()->with('error', 'Kode barcode dan nama barang/buku wajib diisi.');
        }

        $allowed = $this->allowedUnitTypesForCurrentUser();
        if ($allowed !== null) {
            $unit = $this->db->table('aset_unit')->where('id', $unitId)->get()->getRowArray();
            if (! $unit || ! in_array((string) $unit['jenis'], $allowed, true)) {
                return redirect()->back()->with('error', 'Anda tidak berwenang mengelola aset pada unit tersebut.');
            }
        }

        if ($id > 0) {
            $existing = $this->db->table('aset_barang b')
                ->select('b.*, u.jenis AS jenis_unit')
                ->join('aset_unit u', 'u.id = b.id_unit', 'left')
                ->where('b.id', $id)
                ->get()->getRowArray();
            if (! $existing) {
                return redirect()->back()->with('error', 'Data aset/buku tidak ditemukan.');
            }
            if ($allowed !== null && ! in_array((string) ($existing['jenis_unit'] ?? ''), $allowed, true)) {
                return redirect()->back()->with('error', 'Anda tidak berwenang mengubah aset lintas unit.');
            }
            $delta = $stok - (int) $existing['stok_total'];
            $newTersedia = max(0, min($stok, (int) $existing['stok_tersedia'] + $delta));
            $newBaik     = max(0, min($stok, (int) $existing['kondisi_baik'] + $delta));
            $this->db->table('aset_barang')->where('id', $id)->update([
                'id_unit'       => $unitId,
                'kode_barcode'  => $kode,
                'nama_barang'   => $nama,
                'kategori'      => trim((string) $this->request->getPost('kategori')),
                'stok_total'    => $stok,
                'stok_tersedia' => $newTersedia,
                'kondisi_baik'  => $newBaik,
                'lokasi_rak'    => trim((string) $this->request->getPost('lokasi_rak')),
            ]);
            return redirect()->to(site_url($mode === 'perpus' ? 'perpus' : 'sarpras'))->with('success', "Aset/Buku {$kode} berhasil diperbarui.");
        }

        $this->db->table('aset_barang')->insert([
            'id_unit'       => $unitId,
            'kode_barcode'  => $kode,
            'nama_barang'   => $nama,
            'kategori'      => trim((string) $this->request->getPost('kategori')),
            'stok_total'    => $stok,
            'stok_tersedia' => $stok,
            'kondisi_baik'  => $stok,
            'lokasi_rak'    => trim((string) $this->request->getPost('lokasi_rak')),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url($mode === 'perpus' ? 'perpus' : 'sarpras'))->with('success', "Aset/Buku {$kode} berhasil ditambahkan.");
    }

    public function borrow()
    {
        $mode        = (string) ($this->request->getPost('mode') ?: 'sarpras');
        $citizenCode = trim((string) $this->request->getPost('citizen_code'));
        $rawItems    = (string) $this->request->getPost('item_codes');
        $itemCodes   = preg_split('/[\s,;]+/', $rawItems) ?: [];
        $dueAt       = str_replace('T', ' ', (string) ($this->request->getPost('batas_kembali') ?: date('Y-m-d 15:00:00')));

        $svc = new SirkulasiService($this->db);
        $res = $svc->borrow($citizenCode, $itemCodes, $dueAt, (int) ($this->auth->currentUser()['id'] ?? 0), $this->allowedUnitTypesForCurrentUser());

        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }
        return redirect()->to(site_url($mode === 'perpus' ? 'perpus' : 'sarpras'))
            ->with('success', "Peminjaman {$res['kode_transaksi']} a.n {$res['citizen']['nama']} ({$res['count']} item) tersimpan.");
    }

    public function returnItems(int $peminjamanId)
    {
        $mode    = (string) ($this->request->getPost('mode') ?: 'sarpras');
        $allowed = $this->allowedUnitTypesForCurrentUser();
        if ($allowed !== null) {
            $pinjam = $this->db->table('sirkulasi_peminjaman p')
                ->select('u.jenis AS jenis_unit')
                ->join('aset_unit u', 'u.id = p.id_unit', 'left')
                ->where('p.id', $peminjamanId)
                ->get()->getRowArray();
            if (! $pinjam || ! in_array((string) ($pinjam['jenis_unit'] ?? ''), $allowed, true)) {
                return redirect()->back()->with('error', 'Anda tidak berwenang memproses pengembalian lintas unit.');
            }
        }

        $kondisi  = (array) $this->request->getPost('kondisi');
        $catatan  = (array) $this->request->getPost('catatan');
        $payload  = [];
        foreach ($kondisi as $detId => $k) {
            $payload[(int) $detId] = ['kondisi' => (string) $k, 'catatan' => (string) ($catatan[$detId] ?? '')];
        }

        $svc = new SirkulasiService($this->db);
        $res = $svc->returnItems($peminjamanId, $payload, (int) ($this->auth->currentUser()['id'] ?? 0));
        if (! $res['ok']) {
            return redirect()->back()->with('error', $res['message']);
        }
        $msg = 'Pengembalian berhasil dicatat.';
        if (($res['maintenance_created'] ?? 0) > 0) {
            $msg .= " {$res['maintenance_created']} tiket masuk Log Pemeliharaan.";
        }
        return redirect()->to(site_url($mode === 'perpus' ? 'perpus' : 'sarpras'))->with('success', $msg);
    }

    public function maintenance()
    {
        $allowed = $this->allowedUnitTypesForCurrentUser();
        $builder = $this->db->table('aset_maintenance m')
            ->select('m.*, b.kode_barcode, b.nama_barang, u.nama_unit')
            ->join('aset_barang b', 'b.id = m.id_barang')
            ->join('aset_unit u', 'u.id = b.id_unit', 'left')
            ->orderBy('m.id', 'DESC');
        if ($allowed !== null && $allowed !== []) {
            $builder->whereIn('u.jenis', $allowed);
        }

        return view('sarpras/maintenance', $this->viewData('Log Pemeliharaan & Kondisi Aset', 'sarpras_maint', [
            'rows' => $builder->get()->getResultArray(),
        ]));
    }

    public function resolveMaintenance(int $id)
    {
        $ticket = $this->db->table('aset_maintenance m')
            ->select('m.*, u.jenis AS jenis_unit')
            ->join('aset_barang b', 'b.id = m.id_barang')
            ->join('aset_unit u', 'u.id = b.id_unit', 'left')
            ->where('m.id', $id)
            ->where('m.status !=', 'selesai')
            ->get()->getRowArray();

        $allowed = $this->allowedUnitTypesForCurrentUser();
        if ($ticket && $allowed !== null && ! in_array((string) ($ticket['jenis_unit'] ?? ''), $allowed, true)) {
            return redirect()->back()->with('error', 'Anda tidak berwenang menyelesaikan tiket pemeliharaan unit lain.');
        }

        if ($ticket) {
            $this->db->transStart();
            $this->db->table('aset_maintenance')->where('id', $id)->where('status !=', 'selesai')->update([
                'status'      => 'selesai',
                'resolved_at' => date('Y-m-d H:i:s'),
            ]);
            if ($this->db->affectedRows() > 0 && ($ticket['jenis_kerusakan'] ?? '') !== 'Hilang') {
                $barang = $this->db->table('aset_barang')->where('id', (int) $ticket['id_barang'])->get()->getRowArray();
                if ($barang) {
                    $this->db->table('aset_barang')->where('id', (int) $barang['id'])->update([
                        'stok_tersedia' => min((int) $barang['stok_total'], (int) $barang['stok_tersedia'] + 1),
                        'kondisi_baik'  => min((int) $barang['stok_total'], (int) $barang['kondisi_baik'] + 1),
                    ]);
                }
            }
            $this->db->transComplete();
        }
        return redirect()->to(site_url('sarpras/maintenance'))->with('success', 'Status tiket pemeliharaan diperbarui.');
    }

    public function printStickers()
    {
        $rawIds = (string) $this->request->getGet('ids');
        $ids    = array_values(array_filter(array_map('intval', explode(',', $rawIds))));
        $b      = $this->db->table('aset_barang b')
            ->select('b.*, u.nama_unit')
            ->join('aset_unit u', 'u.id = b.id_unit', 'left')
            ->orderBy('b.kode_barcode', 'ASC');
        if ($ids !== []) {
            $b->whereIn('b.id', $ids);
        }
        return view('sarpras/stiker_print', ['items' => $b->get()->getResultArray()]);
    }
}
