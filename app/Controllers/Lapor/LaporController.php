<?php

declare(strict_types=1);

namespace App\Controllers\Lapor;

use App\Controllers\BaseSimController;
use App\Libraries\BkService;
use App\Libraries\ProtectedUploadService;

class LaporController extends BaseSimController
{
    public function index()
    {
        $user   = $this->auth->currentUser();
        $userId = (int) ($user['id'] ?? 0);
        $taId   = (int) $this->auth->activeTahunAjaran()['id'];

        $siswas = $this->db->table('siswa s')
            ->select('s.id, s.nis, s.nama, r.nama_rombel')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->orderBy('r.nama_rombel', 'ASC')
            ->orderBy('s.nama', 'ASC')
            ->get()->getResultArray();

        $masters = $this->db->table('bk_master_pelanggaran')
            ->where('is_active', 1)
            ->orderBy('poin', 'ASC')
            ->get()->getResultArray();

        // Guru hanya melihat riwayat laporannya sendiri (sesuai PRD Bab 7)
        $myReports = $this->db->table('bk_pelanggaran p')
            ->select('p.*, s.nama AS nama_siswa, r.nama_rombel, m.nama_pelanggaran')
            ->join('siswa s', 's.id = p.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->join('bk_master_pelanggaran m', 'm.id = p.id_master_pelanggaran')
            ->where('p.id_tahun_ajaran', $taId)
            ->where('p.pelapor_user_id', $userId)
            ->orderBy('p.id', 'DESC')
            ->limit(25)
            ->get()->getResultArray();

        return view('lapor/index', $this->viewData('Portal Lapor Guru (Mobile-First)', 'lapor', [
            'siswas'    => $siswas,
            'masters'   => $masters,
            'myReports' => $myReports,
        ]));
    }

    public function store()
    {
        $siswaId  = (int) $this->request->getPost('id_siswa');
        $masterId = (int) $this->request->getPost('id_master_pelanggaran');
        $krono    = trim((string) $this->request->getPost('kronologi'));

        if ($siswaId <= 0 || $masterId <= 0 || $krono === '') {
            return redirect()->back()->with('error', 'Siswa, jenis pelanggaran, dan kronologi wajib diisi.');
        }

        $fotoPath = null;
        $file     = $this->request->getFile('foto_bukti');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $fotoPath = (new ProtectedUploadService())->store($file, 'lapor', ['jpg', 'jpeg', 'png', 'webp'], 4096);
            } catch (\RuntimeException $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        $svc = new BkService($this->db);
        $svc->submitReport([
            'id_siswa'              => $siswaId,
            'id_master_pelanggaran' => $masterId,
            'kronologi'             => $krono,
            'foto_bukti'            => $fotoPath,
            'sumber'                => 'lapor_guru',
        ], (int) ($this->auth->currentUser()['id'] ?? 0));

        return redirect()->to(site_url('lapor'))->with('success', 'Laporan pelanggaran terkirim ke antrean validasi (WA otomatis aktif untuk kategori Berat).');
    }
}
