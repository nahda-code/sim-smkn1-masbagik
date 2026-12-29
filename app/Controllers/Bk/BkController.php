<?php

declare(strict_types=1);

namespace App\Controllers\Bk;

use App\Controllers\BaseSimController;
use App\Libraries\BkService;
use App\Libraries\ProtectedUploadService;

class BkController extends BaseSimController
{
    public function validasi()
    {
        $taId   = (int) $this->auth->activeTahunAjaran()['id'];
        $status = (string) ($this->request->getGet('status') ?: 'pending');
        $user   = $this->auth->currentUser();
        $roles  = $this->auth->effectiveRoles($user);
        $isGlobal = $this->auth->hasAnyRole(['admin', 'kesiswaan', 'bk'], $user);
        $managedRombels = ! $isGlobal ? $this->auth->managedRombelIds((int) ($user['guru_id'] ?? 0), $taId) : [];

        $baseCount = function (string $st) use ($taId, $isGlobal, $managedRombels): int {
            $b = $this->db->table('bk_pelanggaran p')
                ->join('siswa s', 's.id = p.id_siswa')
                ->where('p.id_tahun_ajaran', $taId)
                ->where('p.status_validasi', $st);
            if (! $isGlobal) {
                if ($managedRombels === []) {
                    return 0;
                }
                $b->whereIn('s.id_rombel', $managedRombels);
            }
            return (int) $b->countAllResults();
        };

        $builder = $this->db->table('bk_pelanggaran p')
            ->select('p.*, s.nama AS nama_siswa, s.nis, r.nama_rombel, m.nama_pelanggaran, g.no_wa AS wa_pelapor')
            ->join('siswa s', 's.id = p.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->join('bk_master_pelanggaran m', 'm.id = p.id_master_pelanggaran')
            ->join('users u', 'u.id = p.pelapor_user_id', 'left')
            ->join('guru g', 'g.id = u.guru_id', 'left')
            ->where('p.id_tahun_ajaran', $taId)
            ->where('p.status_validasi', $status)
            ->orderBy('p.id', 'DESC');

        if (! $isGlobal) {
            if ($managedRombels === []) {
                $rows = [];
            } else {
                $rows = $builder->whereIn('s.id_rombel', $managedRombels)->get()->getResultArray();
            }
        } else {
            $rows = $builder->get()->getResultArray();
        }

        return view('bk/validasi', $this->viewData('Validasi Berjenjang Laporan Pelanggaran', 'bk_validasi', [
            'status' => $status,
            'rows'   => $rows,
            'counts' => [
                'pending' => $baseCount('pending'),
                'valid'   => $baseCount('valid'),
                'ditolak' => $baseCount('ditolak'),
            ],
        ]));
    }

    public function decideValidasi(int $id)
    {
        $decision = (string) ($this->request->getPost('decision') ?: 'valid');
        $note     = trim((string) $this->request->getPost('catatan_audit'));
        $svc      = new BkService($this->db);
        $res      = $svc->validateReport($id, (int) ($this->auth->currentUser()['id'] ?? 0), $decision, $note);

        if (! $res['ok']) {
            if (($res['code'] ?? 400) === 403) {
                return $this->denyForbidden($res['message']);
            }
            return redirect()->back()->with('error', $res['message']);
        }

        $extra = ! empty($res['escalated']) ? ' — Memicu eskalasi: ' . implode(', ', $res['escalated']) : '';
        return redirect()->to(site_url('bk/validasi'))->with('success', "Laporan ditandai {$res['status']} dengan catatan audit SPMI{$extra}.");
    }

    public function index()
    {
        $taId   = (int) $this->auth->activeTahunAjaran()['id'];
        $svc    = new BkService($this->db);
        $user   = $this->auth->currentUser();
        $roles  = $this->auth->effectiveRoles($user);
        $guruId = (int) ($user['guru_id'] ?? 0);
        $isGlobal = $this->auth->hasAnyRole(['admin', 'kesiswaan', 'bk'], $user);
        $lockedRombels = ! $isGlobal && in_array('wali_kelas', $roles, true) ? $this->auth->managedRombelIds($guruId, $taId) : [];
        $lockedSiswas  = ! $isGlobal && $lockedRombels === [] && in_array('guru_wali', $roles, true) ? $this->auth->mentoredSiswaIds($guruId) : [];

        $sb = $this->db->table('siswa s')
            ->select('s.*, r.nama_rombel')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->orderBy('r.nama_rombel', 'ASC')
            ->orderBy('s.nama', 'ASC');
        if ($lockedRombels !== []) {
            $sb->whereIn('s.id_rombel', $lockedRombels);
        } elseif ($lockedSiswas !== []) {
            $sb->whereIn('s.id', $lockedSiswas);
        }
        $siswas   = $sb->get()->getResultArray();
        $siswaIds = array_map(static fn (array $r): int => (int) $r['id'], $siswas);

        $summary = [];
        foreach ($siswas as $s) {
            $sid = (int) $s['id'];
            $summary[] = [
                'siswa'    => $s,
                'poin'     => $svc->validViolationPoints($sid, $taId),
                'prestasi' => $svc->verifiedPrestasiPoints($sid, $taId),
            ];
        }
        usort($summary, static fn ($a, $b): int => $b['poin'] <=> $a['poin']);

        $surats = [];
        $prestasis = [];
        if ($siswaIds !== []) {
            $surats = $this->db->table('bk_surat_panggilan sp')
                ->select('sp.*, s.nama AS nama_siswa, r.nama_rombel')
                ->join('siswa s', 's.id = sp.id_siswa')
                ->join('rombel r', 'r.id = s.id_rombel', 'left')
                ->where('sp.id_tahun_ajaran', $taId)
                ->whereIn('sp.id_siswa', $siswaIds)
                ->orderBy('sp.id', 'DESC')
                ->get()->getResultArray();

            $prestasis = $this->db->table('bk_prestasi pr')
                ->select('pr.*, s.nama AS nama_siswa, r.nama_rombel')
                ->join('siswa s', 's.id = pr.id_siswa')
                ->join('rombel r', 'r.id = s.id_rombel', 'left')
                ->where('pr.id_tahun_ajaran', $taId)
                ->whereIn('pr.id_siswa', $siswaIds)
                ->orderBy('pr.id', 'DESC')
                ->get()->getResultArray();
        }

        return view('bk/index', $this->viewData('E-BK: Ambang Poin, Surat Panggilan PDF & Prestasi', 'bk_index', [
            'ambangs'   => $this->db->table('bk_aturan_ambang')->orderBy('min_poin', 'ASC')->get()->getResultArray(),
            'summary'   => $summary,
            'surats'    => $surats,
            'prestasis' => $prestasis,
            'siswas'    => $siswas,
        ]));
    }

    public function generateSurat()
    {
        $siswaId = (int) $this->request->getPost('id_siswa');
        $svc     = new BkService($this->db);
        $res     = $svc->generateSuratPanggilanPdf($siswaId, (int) ($this->auth->currentUser()['id'] ?? 0), [
            'tanggal_panggilan' => (string) $this->request->getPost('tanggal_panggilan'),
            'waktu_panggilan'   => (string) $this->request->getPost('waktu_panggilan'),
            'tempat'            => (string) $this->request->getPost('tempat'),
        ]);

        if (! $res['ok']) {
            return redirect()->back()->with('error', $res['message']);
        }
        return redirect()->to(site_url('bk'))->with('success', "Surat Panggilan {$res['nomor_surat']} PDF diterbitkan & diantrekan ke WA Orang Tua.");
    }

    public function storeAmbang()
    {
        $id      = (int) $this->request->getPost('id');
        $nama    = trim((string) $this->request->getPost('nama_ambang'));
        $minPoin = max(1, (int) $this->request->getPost('min_poin'));
        $tindak  = trim((string) $this->request->getPost('tindakan'));
        if ($id <= 0 || $nama === '' || $tindak === '') {
            return redirect()->back()->with('error', 'Nama ambang, minimal poin, dan tindakan wajib diisi.');
        }
        $this->db->table('bk_aturan_ambang')->where('id', $id)->update([
            'nama_ambang' => $nama,
            'min_poin'    => $minPoin,
            'tindakan'    => $tindak,
        ]);
        return redirect()->to(site_url('bk'))->with('success', "Aturan {$nama} ({$minPoin}+ poin) diperbarui.");
    }

    public function storePrestasi()
    {
        $taId    = (int) $this->auth->activeTahunAjaran()['id'];
        $id      = (int) $this->request->getPost('id');
        $siswaId = (int) $this->request->getPost('id_siswa');
        $nama    = trim((string) $this->request->getPost('nama_prestasi'));
        if ($siswaId <= 0 || $nama === '') {
            return redirect()->back()->with('error', 'Siswa dan nama prestasi wajib diisi.');
        }

        $filePath = null;
        $file     = $this->request->getFile('file_piagam');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $filePath = (new ProtectedUploadService())->store($file, 'piagam', ['pdf', 'jpg', 'jpeg', 'png'], 4096);
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }
        }

        $canAutoVerify = $this->auth->hasAnyRole(['admin', 'kesiswaan', 'bk']);
        $userId        = (int) ($this->auth->currentUser()['id'] ?? 0);

        if ($id > 0) {
            $existing = $this->db->table('bk_prestasi')->where('id', $id)->get()->getRowArray();
            if (! $existing) {
                return redirect()->back()->with('error', 'Data prestasi tidak ditemukan.');
            }
            if (! $canAutoVerify && (int) ($existing['input_by'] ?? 0) !== $userId) {
                return $this->denyForbidden('Anda hanya dapat mengubah usulan prestasi milik Anda.');
            }
            $upd = [
                'id_siswa'       => $siswaId,
                'nama_prestasi'  => $nama,
                'tingkat'        => (string) ($this->request->getPost('tingkat') ?: $existing['tingkat']),
                'peringkat'      => (string) ($this->request->getPost('peringkat') ?: $existing['peringkat']),
                'tanggal'        => (string) ($this->request->getPost('tanggal') ?: $existing['tanggal']),
                'poin_apresiasi' => max(0, min(100, (int) ($this->request->getPost('poin_apresiasi') ?: 20))),
            ];
            if ($filePath !== null) {
                $upd['file_piagam'] = $filePath;
            }
            $this->db->table('bk_prestasi')->where('id', $id)->update($upd);
            return redirect()->to(site_url('bk'))->with('success', 'Data prestasi siswa berhasil diperbarui.');
        }

        $this->db->table('bk_prestasi')->insert([
            'id_tahun_ajaran'   => $taId,
            'id_siswa'          => $siswaId,
            'nama_prestasi'     => $nama,
            'tingkat'           => (string) ($this->request->getPost('tingkat') ?: 'Kabupaten'),
            'peringkat'         => (string) ($this->request->getPost('peringkat') ?: 'Juara 1'),
            'tanggal'           => (string) ($this->request->getPost('tanggal') ?: date('Y-m-d')),
            'poin_apresiasi'    => max(0, min(100, (int) ($this->request->getPost('poin_apresiasi') ?: 20))),
            'file_piagam'       => $filePath,
            'status_verifikasi' => $canAutoVerify ? 'terverifikasi' : 'pending',
            'input_by'          => $userId,
            'verified_by'       => $canAutoVerify ? $userId : null,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('bk'))->with('success', $canAutoVerify ? 'Prestasi siswa terverifikasi & menyuplai Komponen 4 Portal SPMI.' : 'Usulan prestasi terkirim untuk verifikasi Kesiswaan/BK.');
    }

    public function konseling()
    {
        if (! $this->auth->can('bk.konseling_private')) {
            return $this->denyForbidden('Catatan konseling psikologis bersifat rahasia dan hanya dapat dibuka oleh Guru BK.');
        }

        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $rows = $this->db->table('bk_konseling k')
            ->select('k.*, s.nama AS nama_siswa, r.nama_rombel')
            ->join('siswa s', 's.id = k.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('k.id_tahun_ajaran', $taId)
            ->orderBy('k.id', 'DESC')
            ->get()->getResultArray();

        $siswas = $this->db->table('siswa s')
            ->select('s.id, s.nama, r.nama_rombel')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->orderBy('s.nama', 'ASC')
            ->get()->getResultArray();

        return view('bk/konseling', $this->viewData('Catatan Konseling Psikologis Privat (Khusus BK)', 'bk_konseling', [
            'rows'   => $rows,
            'siswas' => $siswas,
        ]));
    }

    public function storeKonseling()
    {
        if (! $this->auth->can('bk.konseling_private')) {
            return $this->denyForbidden('Hanya Guru BK yang berhak mencatat konseling psikologis.');
        }
        $taId    = (int) $this->auth->activeTahunAjaran()['id'];
        $id      = (int) $this->request->getPost('id');
        $siswaId = (int) $this->request->getPost('id_siswa');
        $payload = [
            'id_siswa'                  => $siswaId,
            'tanggal'                   => (string) ($this->request->getPost('tanggal') ?: date('Y-m-d')),
            'topik'                     => trim((string) $this->request->getPost('topik')),
            'catatan_privat_psikologis' => trim((string) $this->request->getPost('catatan_privat_psikologis')),
            'tindak_lanjut'             => trim((string) $this->request->getPost('tindak_lanjut')),
        ];
        if ($id > 0) {
            $this->db->table('bk_konseling')->where('id', $id)->update($payload);
            return redirect()->to(site_url('bk/konseling'))->with('success', 'Catatan sesi konseling privat berhasil diperbarui.');
        }

        $this->db->table('bk_konseling')->insert($payload + [
            'id_tahun_ajaran' => $taId,
            'status'          => 'selesai',
            'bk_user_id'      => (int) ($this->auth->currentUser()['id'] ?? 0),
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
        $this->db->table('bk_pelanggaran')
            ->where('id_siswa', $siswaId)
            ->where('id_tahun_ajaran', $taId)
            ->where('status_validasi', 'valid')
            ->update(['status_penanganan' => 'selesai']);

        return redirect()->to(site_url('bk/konseling'))->with('success', 'Sesi konseling privat tersimpan aman.');
    }
}
