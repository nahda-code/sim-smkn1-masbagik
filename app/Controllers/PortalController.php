<?php

declare(strict_types=1);

namespace App\Controllers;

class PortalController extends BaseSimController
{
    public function index()
    {
        $ta   = $this->auth->activeTahunAjaran();
        $taId = (int) $ta['id'];
        $today = date('Y-m-d');

        $totalSiswa = (int) $this->db->table('siswa')->where('status_aktif', 1)->countAllResults();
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

        $recentWa = $this->db->table('wa_outbox')->orderBy('id', 'DESC')->limit(5)->get()->getResultArray();
        $recentScan = $this->db->table('presensi_harian ph')
            ->select('ph.*, s.nama AS nama_siswa, s.nis, r.nama_rombel')
            ->join('siswa s', 's.id = ph.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('ph.id_tahun_ajaran', $taId)
            ->orderBy('ph.id', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        return view('portal/index', $this->viewData('Dashboard Portal Eksekutif', 'portal', [
            'stats' => [
                'total_siswa'    => $totalSiswa,
                'hadir_hari_ini' => $hadirHariIni,
                'pending_lapor'  => $pendingLapor,
                'pending_izin'   => $pendingIzin,
                'wa_pending'     => $waPending,
                'wa_sent'        => $waSent,
            ],
            'recentWa'   => $recentWa,
            'recentScan' => $recentScan,
        ]));
    }
}
