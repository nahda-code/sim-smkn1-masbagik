<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class SpmiMetricsService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    public function computeAll(int $taId, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        // 1. Presensi Disiplin
        $pB = $this->db->table('presensi_harian')->where('id_tahun_ajaran', $taId);
        if ($dateFrom) {
            $pB->where('tanggal >=', $dateFrom);
        }
        if ($dateTo) {
            $pB->where('tanggal <=', $dateTo);
        }
        $pRows  = $pB->get()->getResultArray();
        $pTotal = count($pRows);
        $pHadir = 0;
        foreach ($pRows as $r) {
            if (in_array($r['status'], ['Hadir', 'Terlambat'], true)) {
                $pHadir++;
            }
        }
        $disiplinPct = $pTotal > 0 ? round(($pHadir / $pTotal) * 100, 1) : 100.0;

        // 2. Penanganan Kasus BK
        $bkB = $this->db->table('bk_pelanggaran')->where('id_tahun_ajaran', $taId)->where('status_validasi', 'valid');
        if ($dateFrom) {
            $bkB->where('tanggal >=', $dateFrom);
        }
        if ($dateTo) {
            $bkB->where('tanggal <=', $dateTo);
        }
        $bkRows    = $bkB->get()->getResultArray();
        $bkTotal   = count($bkRows);
        $bkHandled = 0;
        foreach ($bkRows as $r) {
            if (in_array($r['status_penanganan'], ['dalam_pembinaan', 'selesai'], true)) {
                $bkHandled++;
            }
        }
        $bkPct = $bkTotal > 0 ? round(($bkHandled / $bkTotal) * 100, 1) : 100.0;

        // 3. Perangkat Ajar & Jurnal Mengajar
        $prgTotal = (int) $this->db->table('siakad_perangkat_ajar')->where('id_tahun_ajaran', $taId)->countAllResults();
        $prgOk    = (int) $this->db->table('siakad_perangkat_ajar')->where('id_tahun_ajaran', $taId)->where('status_validasi', 'disetujui')->countAllResults();
        $prgPct   = $prgTotal > 0 ? round(($prgOk / $prgTotal) * 100, 1) : 0.0;

        $jrB = $this->db->table('siakad_jurnal')->where('id_tahun_ajaran', $taId);
        if ($dateFrom) {
            $jrB->where('tanggal >=', $dateFrom);
        }
        if ($dateTo) {
            $jrB->where('tanggal <=', $dateTo);
        }
        $jrCount   = (int) $jrB->countAllResults();
        $jdwCount  = max(1, (int) $this->db->table('siakad_jadwal')->where('id_tahun_ajaran', $taId)->countAllResults());
        $jrPct     = min(100.0, round(($jrCount / $jdwCount) * 100, 1));
        $k1Combined = round(($prgPct + $jrPct) / 2, 1);

        // 4. Utilisasi Sarpras Bengkel & Perpustakaan
        $totalAset = max(1, (int) $this->db->table('aset_barang')->countAllResults());
        $usedB = $this->db->table('sirkulasi_detail d')
            ->select('d.id_barang')
            ->distinct()
            ->join('sirkulasi_peminjaman p', 'p.id = d.id_peminjaman')
            ->where('p.id_tahun_ajaran', $taId);
        if ($dateFrom) {
            $usedB->where('p.tanggal_pinjam >=', $dateFrom . ' 00:00:00');
        }
        if ($dateTo) {
            $usedB->where('p.tanggal_pinjam <=', $dateTo . ' 23:59:59');
        }
        $usedAset   = count($usedB->get()->getResultArray());
        $utilPct    = round(($usedAset / $totalAset) * 100, 1);

        // 5. Prestasi Terverifikasi
        $prB = $this->db->table('bk_prestasi')->where('id_tahun_ajaran', $taId)->where('status_verifikasi', 'terverifikasi');
        if ($dateFrom) {
            $prB->where('tanggal >=', $dateFrom);
        }
        if ($dateTo) {
            $prB->where('tanggal <=', $dateTo);
        }
        $prestasiCount = (int) $prB->countAllResults();

        // 6. Dokumen Kebijakan Statis (KSP/SK/SOP)
        $dokCount = (int) $this->db->table('spmi_dokumen_bukti')
            ->where('id_tahun_ajaran', $taId)
            ->where('status', 'disahkan')
            ->countAllResults();

        $metrics = [
            'siakad_jurnal_perangkat_rate' => ['value' => $k1Combined, 'label' => $k1Combined . '% (DB)', 'sub' => "Perangkat {$prgOk}/{$prgTotal} ({$prgPct}%), Jurnal {$jrCount}/{$jdwCount} ({$jrPct}%)", 'total' => $prgTotal + $jrCount],
            'sarpras_utilisasi_rate'       => ['value' => $utilPct, 'label' => $utilPct . '% (DB)', 'sub' => "{$usedAset} dari {$totalAset} jenis aset/buku aktif digunakan", 'total' => $usedAset],
            'presensi_disiplin_rate'       => ['value' => $disiplinPct, 'label' => $disiplinPct . '% (DB)', 'sub' => "{$pHadir} hadir/terlambat dari {$pTotal} catatan efektif", 'total' => $pTotal],
            'bk_penanganan_rate'           => ['value' => $bkPct, 'label' => $bkPct . '% (DB)', 'sub' => "{$bkHandled} dari {$bkTotal} kasus valid ditindaklanjuti", 'total' => $bkTotal],
            'bk_prestasi_count'            => ['value' => $prestasiCount, 'label' => $prestasiCount . ' Piagam', 'sub' => 'Prestasi terverifikasi', 'total' => $prestasiCount],
            'spmi_dokumen_count'           => ['value' => $dokCount, 'label' => $dokCount . ' PDF', 'sub' => 'Dokumen KSP, SK & SOP disahkan', 'total' => $dokCount],
        ];

        $indikators = $this->db->table('spmi_indikator i')
            ->select('i.*, s.komponen, s.nama_standar')
            ->join('spmi_standar s', 's.id = i.id_standar')
            ->where('s.id_tahun_ajaran', $taId)
            ->orderBy('i.kode_indikator', 'ASC')
            ->get()->getResultArray();

        foreach ($indikators as &$ind) {
            $m = $metrics[$ind['metric_key']] ?? ['value' => 0, 'label' => '-', 'sub' => ''];
            $ind['live_value'] = $m['value'];
            $ind['live_label'] = $m['label'];
            $ind['live_sub']   = $m['sub'];
            $ind['tercapai']   = ((float) $m['value']) >= ((float) $ind['target_nilai']);
        }
        unset($ind);

        return [
            'kpis' => [
                'disiplin'  => $disiplinPct,
                'kasus_bk'  => $bkPct,
                'jurnal'    => $k1Combined,
                'utilisasi' => $utilPct,
            ],
            'metrics'    => $metrics,
            'indikators' => $indikators,
        ];
    }

    public function drilldown(string $metricKey, int $taId, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        return match ($metricKey) {
            'presensi_disiplin_rate' => $this->drillPresensi($taId, $dateFrom, $dateTo),
            'bk_penanganan_rate'     => $this->drillBk($taId, $dateFrom, $dateTo),
            'siakad_jurnal_perangkat_rate' => $this->drillSiakad($taId, $dateFrom, $dateTo),
            'sarpras_utilisasi_rate' => $this->drillSarpras($taId, $dateFrom, $dateTo),
            'bk_prestasi_count'      => $this->drillPrestasi($taId, $dateFrom, $dateTo),
            'spmi_dokumen_count'     => $this->drillDokumen($taId),
            default                  => ['title' => 'Bukti Transaksi', 'columns' => [], 'rows' => []],
        };
    }

    private function drillPresensi(int $taId, ?string $from, ?string $to): array
    {
        $b = $this->db->table('presensi_harian ph')
            ->select('ph.tanggal, s.nis, s.nama, r.nama_rombel, ph.jam_masuk, ph.jam_pulang, ph.status, ph.metode_scan')
            ->join('siswa s', 's.id = ph.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('ph.id_tahun_ajaran', $taId)
            ->orderBy('ph.tanggal', 'DESC');
        if ($from) {
            $b->where('ph.tanggal >=', $from);
        }
        if ($to) {
            $b->where('ph.tanggal <=', $to);
        }
        return [
            'title'   => 'Uji Petik Bukti Live — E-Presensi & Budaya Disiplin',
            'columns' => ['Tanggal', 'NIS', 'Siswa', 'Kelas', 'Masuk', 'Pulang', 'Status', 'Metode'],
            'rows'    => $b->get()->getResultArray(),
        ];
    }

    private function drillBk(int $taId, ?string $from, ?string $to): array
    {
        $b = $this->db->table('bk_pelanggaran p')
            ->select('p.tanggal, s.nama, r.nama_rombel, m.nama_pelanggaran, p.kategori_snapshot, p.poin_snapshot, p.pelapor_nama_snapshot, p.status_penanganan')
            ->join('siswa s', 's.id = p.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->join('bk_master_pelanggaran m', 'm.id = p.id_master_pelanggaran')
            ->where('p.id_tahun_ajaran', $taId)
            ->where('p.status_validasi', 'valid')
            ->orderBy('p.tanggal', 'DESC');
        if ($from) {
            $b->where('p.tanggal >=', $from);
        }
        if ($to) {
            $b->where('p.tanggal <=', $to);
        }
        return [
            'title'   => 'Uji Petik Bukti Live — Penanganan Kasus E-BK Teraudit (Non-Privat)',
            'columns' => ['Tanggal', 'Siswa', 'Kelas', 'Pelanggaran', 'Kategori', 'Poin', 'Pelapor', 'Penanganan'],
            'rows'    => $b->get()->getResultArray(),
        ];
    }

    private function drillSiakad(int $taId, ?string $from, ?string $to): array
    {
        $b = $this->db->table('siakad_jurnal jr')
            ->select('jr.tanggal, g.nama AS guru, r.nama_rombel, m.nama_mapel, jr.materi_atp')
            ->join('siakad_jadwal j', 'j.id = jr.id_jadwal', 'left')
            ->join('guru g', 'g.id = jr.id_guru_pengisi', 'left')
            ->join('rombel r', 'r.id = j.id_rombel', 'left')
            ->join('siakad_mapel m', 'm.id = j.id_mapel', 'left')
            ->where('jr.id_tahun_ajaran', $taId)
            ->orderBy('jr.tanggal', 'DESC');
        if ($from) {
            $b->where('jr.tanggal >=', $from);
        }
        if ($to) {
            $b->where('jr.tanggal <=', $to);
        }
        return [
            'title'   => 'Uji Petik Bukti Live — Jurnal Mengajar & Kinerja Pendidik',
            'columns' => ['Tanggal', 'Guru Pengisi', 'Kelas', 'Mapel', 'Materi ATP'],
            'rows'    => $b->get()->getResultArray(),
        ];
    }

    private function drillSarpras(int $taId, ?string $from, ?string $to): array
    {
        $b = $this->db->table('sirkulasi_detail d')
            ->select('p.tanggal_pinjam, p.kode_transaksi, p.peminjam_nama, u.nama_unit, d.kode_barcode, d.nama_barang, d.status_kembali, d.kondisi_kembali')
            ->join('sirkulasi_peminjaman p', 'p.id = d.id_peminjaman')
            ->join('aset_unit u', 'u.id = p.id_unit', 'left')
            ->where('p.id_tahun_ajaran', $taId)
            ->orderBy('p.tanggal_pinjam', 'DESC');
        if ($from) {
            $b->where('p.tanggal_pinjam >=', $from . ' 00:00:00');
        }
        if ($to) {
            $b->where('p.tanggal_pinjam <=', $to . ' 23:59:59');
        }
        return [
            'title'   => 'Uji Petik Bukti Live — Utilisasi Bengkel Praktik & Perpustakaan',
            'columns' => ['Waktu Pinjam', 'Kode Transaksi', 'Peminjam', 'Unit', 'Barcode', 'Item', 'Status', 'Kondisi'],
            'rows'    => $b->get()->getResultArray(),
        ];
    }

    private function drillPrestasi(int $taId, ?string $from, ?string $to): array
    {
        $b = $this->db->table('bk_prestasi pr')
            ->select('pr.tanggal, s.nama, r.nama_rombel, pr.nama_prestasi, pr.tingkat, pr.peringkat, pr.poin_apresiasi')
            ->join('siswa s', 's.id = pr.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('pr.id_tahun_ajaran', $taId)
            ->where('pr.status_verifikasi', 'terverifikasi')
            ->orderBy('pr.tanggal', 'DESC');
        if ($from) {
            $b->where('pr.tanggal >=', $from);
        }
        if ($to) {
            $b->where('pr.tanggal <=', $to);
        }
        return [
            'title'   => 'Uji Petik Galeri Prestasi & Piagam Terverifikasi',
            'columns' => ['Tanggal', 'Siswa', 'Kelas', 'Prestasi', 'Tingkat', 'Peringkat', 'Poin'],
            'rows'    => $b->get()->getResultArray(),
        ];
    }

    private function drillDokumen(int $taId): array
    {
        $rows = $this->db->table('spmi_dokumen_bukti')
            ->select('kategori, nomor_dokumen, judul_dokumen, status, created_at')
            ->where('id_tahun_ajaran', $taId)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();
        return [
            'title'   => 'Arsip Dokumen Kebijakan Mutu (KSP, SK & SOP)',
            'columns' => ['Kategori', 'Nomor Dokumen', 'Judul Dokumen', 'Status', 'Diunggah'],
            'rows'    => $rows,
        ];
    }
}
