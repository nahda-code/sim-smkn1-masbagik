<?php

declare(strict_types=1);

namespace App\Controllers;

class PortalController extends BaseSimController
{
    public function index()
    {
        $ta    = $this->auth->activeTahunAjaran();
        $taId  = (int) $ta['id'];
        $today = date('Y-m-d');
        $dow   = (int) date('N');
        if ($dow > 6) {
            $dow = 1;
        }
        $user   = $this->auth->currentUser();
        $guruId = (int) ($user['guru_id'] ?? 0);

        $totalSiswa   = (int) $this->db->table('siswa')->where('status_aktif', 1)->countAllResults();
        $hadirHariIni = (int) $this->db->table('presensi_harian')
            ->where('id_tahun_ajaran', $taId)
            ->where('tanggal', $today)
            ->whereIn('status', ['Hadir', 'Terlambat'])
            ->countAllResults();
        $pendingLapor = (int) $this->db->table('bk_pelanggaran')
            ->where('id_tahun_ajaran', $taId)
            ->where('status_validasi', 'pending')
            ->countAllResults();
        $pendingIzin = (int) $this->db->table('presensi_izin')
            ->where('id_tahun_ajaran', $taId)
            ->where('status', 'pending')
            ->countAllResults();
        $waPending = (int) $this->db->table('wa_outbox')->where('status', 'pending')->countAllResults();
        $waSent    = (int) $this->db->table('wa_outbox')->where('status', 'sent')->countAllResults();

        $jadwalToday = (int) $this->db->table('siakad_jadwal')
            ->where('id_tahun_ajaran', $taId)
            ->where('hari', $dow)
            ->countAllResults();
        $myJadwalToday = $guruId > 0
            ? (int) $this->db->table('siakad_jadwal')->where('id_tahun_ajaran', $taId)->where('hari', $dow)->where('id_guru', $guruId)->countAllResults()
            : $jadwalToday;
        $jurnalToday = (int) $this->db->table('siakad_jurnal')
            ->where('id_tahun_ajaran', $taId)
            ->where('tanggal', $today)
            ->countAllResults();
        $pendPerangkat = (int) $this->db->table('siakad_perangkat_ajar')
            ->where('id_tahun_ajaran', $taId)
            ->where('status_validasi', 'pending')
            ->countAllResults();
        $pinjamAktif = (int) $this->db->table('sirkulasi_peminjaman')
            ->where('id_tahun_ajaran', $taId)
            ->where('status !=', 'selesai')
            ->countAllResults();
        $rtlPending = (int) $this->db->table('spmi_audit_tindak_lanjut')
            ->where('id_tahun_ajaran', $taId)
            ->where('disahkan_kepsek', 0)
            ->countAllResults();

        $recentScan = $this->db->table('presensi_harian ph')
            ->select('ph.*, s.nama AS nama_siswa, s.nis, r.nama_rombel')
            ->join('siswa s', 's.id = ph.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('ph.id_tahun_ajaran', $taId)
            ->orderBy('ph.id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        return view('portal/index', $this->viewData('Portal Aplikasi Sekolah', 'portal', [
            'stats' => [
                'total_siswa'    => $totalSiswa,
                'hadir_hari_ini' => $hadirHariIni,
                'pending_lapor'  => $pendingLapor,
                'pending_izin'   => $pendingIzin,
                'wa_pending'     => $waPending,
                'wa_sent'        => $waSent,
                'jadwal_today'   => $jadwalToday,
                'my_jadwal'      => $myJadwalToday,
                'jurnal_today'   => $jurnalToday,
                'pend_perangkat' => $pendPerangkat,
                'pinjam_aktif'   => $pinjamAktif,
                'rtl_pending'    => $rtlPending,
            ],
            'recentScan' => $recentScan,
        ]));
    }
}
