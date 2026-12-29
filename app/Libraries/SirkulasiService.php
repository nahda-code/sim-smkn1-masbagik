<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class SirkulasiService
{
    private BaseConnection $db;
    private AuthContext $auth;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db   = $db ?? Database::connect();
        $this->auth = new AuthContext($this->db);
    }

    public function lookupCitizen(string $code): ?array
    {
        $code = trim($code);
        if ($code === '') {
            return null;
        }
        $siswa = $this->db->table('siswa s')
            ->select('s.id, s.nis AS kode, s.nama, r.nama_rombel AS unit')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->groupStart()->where('s.nis', $code)->orWhere('s.nisn', $code)->groupEnd()
            ->get()->getRowArray();

        if ($siswa) {
            return ['tipe' => 'siswa', 'id' => (int) $siswa['id'], 'kode' => $siswa['kode'], 'nama' => $siswa['nama'], 'unit' => $siswa['unit'] ?? '-'];
        }

        $guru = $this->db->table('guru')
            ->where('is_active', 1)
            ->where('nip', $code)
            ->get()->getRowArray();

        if ($guru) {
            return ['tipe' => 'guru', 'id' => (int) $guru['id'], 'kode' => $guru['nip'], 'nama' => $guru['nama'], 'unit' => $guru['jabatan'] ?? 'Guru/Staf'];
        }

        return null;
    }

    /**
     * Sirkulasi Double-Scan: Kartu Warga + daftar kode barcode barang/buku secara atomik.
     *
     * @param list<string>      $itemCodes
     * @param list<string>|null $allowedUnitTypes
     */
    public function borrow(string $citizenCode, array $itemCodes, string $dueAt, int $officerUserId, ?array $allowedUnitTypes = null): array
    {
        $citizen = $this->lookupCitizen($citizenCode);
        if (! $citizen) {
            return ['ok' => false, 'message' => "Kartu Warga {$citizenCode} tidak ditemukan."];
        }

        $cleanCodes = array_values(array_unique(array_filter(array_map('trim', $itemCodes))));
        if ($cleanCodes === []) {
            return ['ok' => false, 'message' => 'Scan minimal 1 kode barcode barang atau buku.'];
        }

        $items = [];
        foreach ($cleanCodes as $bc) {
            $row = $this->db->table('aset_barang b')
                ->select('b.*, u.jenis AS jenis_unit')
                ->join('aset_unit u', 'u.id = b.id_unit', 'left')
                ->where('b.kode_barcode', $bc)
                ->get()->getRowArray();
            if (! $row) {
                return ['ok' => false, 'message' => "Barcode aset/buku {$bc} tidak ditemukan."];
            }
            if ($allowedUnitTypes !== null && ! in_array((string) ($row['jenis_unit'] ?? ''), $allowedUnitTypes, true)) {
                return ['ok' => false, 'code' => 403, 'message' => "Anda tidak berwenang meminjamkan item {$bc} di luar unit Anda."];
            }
            if ((int) $row['stok_tersedia'] < 1) {
                return ['ok' => false, 'message' => "Stok tersedia untuk {$row['nama_barang']} ({$bc}) sedang kosong."];
            }
            $items[] = $row;
        }

        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $now  = date('Y-m-d H:i:s');
        $kode = 'CIR-' . date('YmdHis') . '-' . random_int(10, 99);

        $this->db->transBegin();
        $this->db->table('sirkulasi_peminjaman')->insert([
            'id_tahun_ajaran' => $taId,
            'kode_transaksi'  => $kode,
            'peminjam_tipe'   => $citizen['tipe'],
            'peminjam_id'     => $citizen['id'],
            'peminjam_kode'   => $citizen['kode'],
            'peminjam_nama'   => $citizen['nama'],
            'peminjam_unit'   => $citizen['unit'],
            'id_unit'         => (int) $items[0]['id_unit'],
            'tanggal_pinjam'  => $now,
            'batas_kembali'   => $dueAt,
            'status'          => 'dipinjam',
            'officer_user_id' => $officerUserId,
        ]);
        $pid = (int) $this->db->insertID();

        foreach ($items as $it) {
            // Decrement atomik dengan penjaga stok_tersedia >= 1 (anti oversell paralel)
            $this->db->table('aset_barang')
                ->set('stok_tersedia', 'stok_tersedia - 1', false)
                ->where('id', (int) $it['id'])
                ->where('stok_tersedia >=', 1)
                ->update();
            if ($this->db->affectedRows() === 0) {
                $this->db->transRollback();
                return ['ok' => false, 'message' => "Stok tersedia untuk {$it['nama_barang']} ({$it['kode_barcode']}) baru saja habis."];
            }
            $this->db->table('sirkulasi_detail')->insert([
                'id_peminjaman'  => $pid,
                'id_barang'      => (int) $it['id'],
                'kode_barcode'   => $it['kode_barcode'],
                'nama_barang'    => $it['nama_barang'],
                'qty'            => 1,
                'status_kembali' => 'dipinjam',
            ]);
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return ['ok' => false, 'message' => 'Gagal menyimpan transaksi sirkulasi secara atomik.'];
        }
        $this->db->transCommit();

        return ['ok' => true, 'id' => $pid, 'kode_transaksi' => $kode, 'citizen' => $citizen, 'count' => count($items)];
    }

    /**
     * @param array<int, array{kondisi:string, catatan?:string}> $conditionsByDetailId
     */
    public function returnItems(int $peminjamanId, array $conditionsByDetailId, int $officerUserId): array
    {
        $pinjam = $this->db->table('sirkulasi_peminjaman')->where('id', $peminjamanId)->get()->getRowArray();
        if (! $pinjam) {
            return ['ok' => false, 'message' => 'Transaksi peminjaman tidak ditemukan.'];
        }

        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $maintenanceCreated = 0;

        $this->db->transStart();
        foreach ($conditionsByDetailId as $detailId => $info) {
            $det = $this->db->table('sirkulasi_detail')
                ->where('id', (int) $detailId)
                ->where('id_peminjaman', $peminjamanId)
                ->get()->getRowArray();
            if (! $det || $det['status_kembali'] === 'kembali') {
                continue;
            }
            $kondisi = (string) ($info['kondisi'] ?? 'Baik');
            $catatan = trim((string) ($info['catatan'] ?? ''));

            $this->db->table('sirkulasi_detail')->where('id', (int) $detailId)->update([
                'status_kembali'  => 'kembali',
                'kondisi_kembali' => $kondisi,
                'catatan_kembali' => $catatan,
                'returned_at'     => $now,
            ]);

            $barang = $this->db->table('aset_barang')->where('id', (int) $det['id_barang'])->get()->getRowArray();
            if ($barang) {
                if ($kondisi === 'Baik') {
                    $this->db->table('aset_barang')->where('id', (int) $barang['id'])->update([
                        'stok_tersedia' => min((int) $barang['stok_total'], (int) $barang['stok_tersedia'] + (int) $det['qty']),
                    ]);
                } else {
                    $this->db->table('aset_barang')->where('id', (int) $barang['id'])->update([
                        'kondisi_baik' => max(0, (int) $barang['kondisi_baik'] - (int) $det['qty']),
                    ]);
                    $this->db->table('aset_maintenance')->insert([
                        'id_barang'           => (int) $barang['id'],
                        'id_sirkulasi_detail' => (int) $detailId,
                        'tanggal_lapor'       => $today,
                        'jenis_kerusakan'     => $kondisi,
                        'deskripsi'           => $catatan !== '' ? $catatan : "Dikembalikan dengan kondisi {$kondisi} dari transaksi {$pinjam['kode_transaksi']}",
                        'status'              => 'terbuka',
                        'reported_by'         => $officerUserId,
                    ]);
                    $maintenanceCreated++;
                }
            }
        }

        $remaining = (int) $this->db->table('sirkulasi_detail')
            ->where('id_peminjaman', $peminjamanId)
            ->where('status_kembali', 'dipinjam')
            ->countAllResults();

        $this->db->table('sirkulasi_peminjaman')->where('id', $peminjamanId)->update([
            'status'          => $remaining === 0 ? 'selesai' : 'sebagian',
            'tanggal_kembali' => $remaining === 0 ? $now : null,
        ]);
        $this->db->transComplete();

        return ['ok' => true, 'remaining' => $remaining, 'maintenance_created' => $maintenanceCreated];
    }
}
