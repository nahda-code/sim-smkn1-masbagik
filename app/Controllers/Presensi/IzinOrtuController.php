<?php

declare(strict_types=1);

namespace App\Controllers\Presensi;

use App\Controllers\BaseSimController;
use App\Libraries\PresensiService;
use App\Libraries\ProtectedUploadService;

class IzinOrtuController extends BaseSimController
{
    public function index()
    {
        return view('presensi/izin_ortu', [
            'verified' => session()->get('sim_ortu_verified'),
        ]);
    }

    public function verify()
    {
        $nisn = trim((string) $this->request->getPost('nisn'));
        $dob  = trim((string) $this->request->getPost('tgl_lahir'));
        $svc  = new PresensiService($this->db);
        $s    = $svc->verifyParentStudent($nisn, $dob);

        if (! $s) {
            session()->remove('sim_ortu_verified');
            return redirect()->to(site_url('presensi/izin-ortu'))
                ->withInput()
                ->with('error', 'Data NISN dan Tanggal Lahir tidak cocok. Pastikan sesuai kartu pelajar anak Anda.');
        }

        session()->set('sim_ortu_verified', $s);
        return redirect()->to(site_url('presensi/izin-ortu'))->with('success', 'Identitas anak terverifikasi.');
    }

    public function submit()
    {
        $verified = session()->get('sim_ortu_verified');
        if (! is_array($verified) || empty($verified['id'])) {
            return redirect()->to(site_url('presensi/izin-ortu'))->with('error', 'Silakan verifikasi NISN & Tanggal Lahir terlebih dahulu.');
        }

        $jenis   = (string) ($this->request->getPost('jenis') ?: 'Sakit');
        $mulai   = (string) ($this->request->getPost('tanggal_mulai') ?: date('Y-m-d'));
        $selesai = (string) ($this->request->getPost('tanggal_selesai') ?: $mulai);
        $alasan  = trim((string) $this->request->getPost('alasan'));
        $namaOrtu = trim((string) $this->request->getPost('nama_pengaju')) ?: ($verified['nama_ortu'] ?? 'Orang Tua');
        $waOrtu   = trim((string) $this->request->getPost('no_wa_pengaju')) ?: ($verified['no_wa_ortu'] ?? '');

        if ($alasan === '') {
            return redirect()->back()->with('error', 'Keterangan / alasan sakit atau izin wajib diisi.');
        }

        $filePath = null;
        $file     = $this->request->getFile('file_surat');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $filePath = (new ProtectedUploadService())->store($file, 'izin', ['jpg', 'jpeg', 'png', 'webp', 'pdf'], 4096);
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }
        }

        $svc = new PresensiService($this->db);
        $svc->submitParentIzin((int) $verified['id'], $jenis, $mulai, $selesai, $alasan, $filePath, $namaOrtu, $waOrtu);
        session()->remove('sim_ortu_verified');

        return redirect()->to(site_url('presensi/izin-ortu'))
            ->with('success', 'Pengajuan izin berhasil dikirim ke Wali Kelas! Notifikasi status akan dikirim via WhatsApp.');
    }
}
