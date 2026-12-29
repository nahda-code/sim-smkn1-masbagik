<?php

declare(strict_types=1);

namespace App\Controllers\Siakad;

use App\Controllers\BaseSimController;
use App\Libraries\ProtectedUploadService;
use App\Libraries\SiakadService;

class SiakadController extends BaseSimController
{
    public function dashboard()
    {
        $taId  = (int) $this->auth->activeTahunAjaran()['id'];
        $today = date('Y-m-d');
        $dow   = (int) date('N');
        if ($dow > 6) {
            $dow = 1;
        }

        $user    = $this->auth->currentUser();
        $isWaka  = $this->auth->can('siakad.manage', $user);
        $isAdmin = $this->auth->can('siakad.admin', $user);
        $guruId  = (int) ($user['guru_id'] ?? 0);

        $jadwalToday = $this->db->table('siakad_jadwal j')
            ->select('j.*, r.nama_rombel, m.nama_mapel, g.nama AS nama_guru')
            ->join('rombel r', 'r.id = j.id_rombel', 'left')
            ->join('siakad_mapel m', 'm.id = j.id_mapel', 'left')
            ->join('guru g', 'g.id = j.id_guru', 'left')
            ->where('j.id_tahun_ajaran', $taId)
            ->where('j.hari', $dow)
            ->orderBy('j.id_slot_mulai', 'ASC')
            ->get()->getResultArray();

        $jurnalTodayMap = [];
        foreach ($this->db->table('siakad_jurnal')->where('tanggal', $today)->get()->getResultArray() as $jr) {
            $jurnalTodayMap[(int) $jr['id_jadwal']] = $jr;
        }
        $invalTodayMap = [];
        foreach ($this->db->table('siakad_inval i')->select('i.*, g.nama AS nama_pengganti')->join('guru g', 'g.id = i.id_guru_pengganti', 'left')->where('i.tanggal', $today)->get()->getResultArray() as $iv) {
            $invalTodayMap[(int) $iv['id_jadwal']] = $iv;
        }

        $totalPrgkt = (int) $this->db->table('siakad_perangkat_ajar')->where('id_tahun_ajaran', $taId)->countAllResults();
        $okPrgkt    = (int) $this->db->table('siakad_perangkat_ajar')->where('id_tahun_ajaran', $taId)->where('status_validasi', 'disetujui')->countAllResults();
        $pendPrgkt  = (int) $this->db->table('siakad_perangkat_ajar')->where('id_tahun_ajaran', $taId)->where('status_validasi', 'pending')->countAllResults();

        $myJadwal = array_values(array_filter($jadwalToday, static function (array $j) use ($guruId, $invalTodayMap): bool {
            if ($guruId <= 0) {
                return true;
            }
            $inv = $invalTodayMap[(int) $j['id']] ?? null;
            return (int) $j['id_guru'] === $guruId || ($inv && (int) $inv['id_guru_pengganti'] === $guruId);
        }));

        return view('siakad/dashboard', $this->viewData('SIAKAD & Kurikulum (Adaptif Peran)', 'siakad_dash', [
            'isWaka'         => $isWaka,
            'isAdmin'        => $isAdmin,
            'jadwalToday'    => $jadwalToday,
            'myJadwal'       => $myJadwal,
            'jurnalTodayMap' => $jurnalTodayMap,
            'invalTodayMap'  => $invalTodayMap,
            'prgktPct'       => $totalPrgkt > 0 ? round(($okPrgkt / $totalPrgkt) * 100) : 0,
            'pendPrgkt'      => $pendPrgkt,
            'gurus'          => $this->db->table('guru')->where('is_active', 1)->where('jenis', 'Guru')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'today'          => $today,
        ]));
    }

    public function assignInval()
    {
        $svc = new SiakadService($this->db);
        $svc->assignInval(
            (int) $this->request->getPost('id_jadwal'),
            (string) ($this->request->getPost('tanggal') ?: date('Y-m-d')),
            (int) $this->request->getPost('id_guru_pengganti'),
            trim((string) $this->request->getPost('alasan')),
            (int) ($this->auth->currentUser()['id'] ?? 0)
        );
        return redirect()->to(site_url('siakad'))->with('success', 'Guru inval berhasil ditugaskan & notifikasi WA masuk antrean.');
    }

    public function jadwal()
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $rows = $this->db->table('siakad_jadwal j')
            ->select('j.*, r.nama_rombel, m.nama_mapel, g.nama AS nama_guru')
            ->join('rombel r', 'r.id = j.id_rombel', 'left')
            ->join('siakad_mapel m', 'm.id = j.id_mapel', 'left')
            ->join('guru g', 'g.id = j.id_guru', 'left')
            ->where('j.id_tahun_ajaran', $taId)
            ->orderBy('j.hari', 'ASC')
            ->orderBy('j.id_slot_mulai', 'ASC')
            ->get()->getResultArray();

        $pklList = $this->db->table('siakad_kalender_pkl p')
            ->select('p.*, r.nama_rombel')
            ->join('rombel r', 'r.id = p.id_rombel', 'left')
            ->where('p.id_tahun_ajaran', $taId)
            ->orderBy('p.tanggal_mulai', 'DESC')
            ->get()->getResultArray();

        return view('siakad/jadwal', $this->viewData('Jadwal Anti-Bentrok & Kalender PKL', 'siakad_jadwal', [
            'rows'    => $rows,
            'pklList' => $pklList,
            'slots'   => $this->db->table('siakad_slot_jam')->orderBy('jam_ke', 'ASC')->get()->getResultArray(),
            'rombels' => $this->db->table('rombel')->where('id_tahun_ajaran', $taId)->orderBy('nama_rombel', 'ASC')->get()->getResultArray(),
            'mapels'  => $this->db->table('siakad_mapel')->orderBy('nama_mapel', 'ASC')->get()->getResultArray(),
            'gurus'   => $this->db->table('guru')->where('is_active', 1)->where('jenis', 'Guru')->orderBy('nama', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function storeJadwal()
    {
        $id  = (int) $this->request->getPost('id');
        $svc = new SiakadService($this->db);
        $res = $svc->createSchedule([
            'id'              => $id,
            'hari'            => (int) $this->request->getPost('hari'),
            'id_slot_mulai'   => (int) $this->request->getPost('id_slot_mulai'),
            'id_slot_selesai' => (int) $this->request->getPost('id_slot_selesai'),
            'id_rombel'       => (int) $this->request->getPost('id_rombel'),
            'id_mapel'        => (int) $this->request->getPost('id_mapel'),
            'id_guru'         => (int) $this->request->getPost('id_guru'),
            'ruang_bengkel'   => (string) $this->request->getPost('ruang_bengkel'),
        ]);
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }
        $msg = ! empty($res['updated']) ? 'Jadwal pelajaran diperbarui (lolos validasi anti-bentrok).' : 'Jadwal pelajaran ditambahkan (lolos validasi anti-bentrok).';
        return redirect()->to(site_url('siakad/jadwal'))->with('success', $msg);
    }

    public function storePkl()
    {
        $id  = (int) $this->request->getPost('id');
        $svc = new SiakadService($this->db);
        $svc->syncPklPeriod([
            'id'              => $id,
            'nama_kegiatan'   => (string) $this->request->getPost('nama_kegiatan'),
            'id_rombel'       => ((int) $this->request->getPost('id_rombel')) ?: null,
            'tanggal_mulai'   => (string) $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => (string) $this->request->getPost('tanggal_selesai'),
            'lokasi_dudi'     => (string) $this->request->getPost('lokasi_dudi'),
        ], (int) ($this->auth->currentUser()['id'] ?? 0));

        return redirect()->to(site_url('siakad/jadwal'))->with('success', $id > 0 ? 'Periode PKL & sinkronisasi E-Presensi diperbarui.' : 'Periode PKL tersimpan & tersinkron otomatis ke E-Presensi tanpa mengganggu kelas lain.');
    }

    public function perangkat()
    {
        $taId   = (int) $this->auth->activeTahunAjaran()['id'];
        $user   = $this->auth->currentUser();
        $isWaka = $this->auth->can('siakad.manage', $user);
        $guruId = (int) ($user['guru_id'] ?? 0);

        $b = $this->db->table('siakad_perangkat_ajar p')
            ->select('p.*, g.nama AS nama_guru, m.nama_mapel')
            ->join('guru g', 'g.id = p.id_guru', 'left')
            ->join('siakad_mapel m', 'm.id = p.id_mapel', 'left')
            ->where('p.id_tahun_ajaran', $taId)
            ->orderBy('p.id', 'DESC');
        if (! $isWaka && $guruId > 0) {
            $b->where('p.id_guru', $guruId);
        }

        return view('siakad/perangkat', $this->viewData('Perangkat Ajar Guru & Validasi Waka', 'siakad_perangkat', [
            'rows'   => $b->get()->getResultArray(),
            'isWaka' => $isWaka,
            'mapels' => $this->db->table('siakad_mapel')->orderBy('nama_mapel', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function storePerangkat()
    {
        $taId   = (int) $this->auth->activeTahunAjaran()['id'];
        $id     = (int) $this->request->getPost('id');
        $user   = $this->auth->currentUser();
        $isWaka = $this->auth->can('siakad.manage', $user);
        $guruId = (int) ($user['guru_id'] ?: 5);

        $filePath = null;
        $file     = $this->request->getFile('file_perangkat');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $filePath = (new ProtectedUploadService())->store($file, 'perangkat', ['pdf', 'doc', 'docx'], 8192);
            } catch (\RuntimeException $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($id > 0) {
            $existing = $this->db->table('siakad_perangkat_ajar')->where('id', $id)->get()->getRowArray();
            if (! $existing) {
                return redirect()->back()->with('error', 'Perangkat ajar tidak ditemukan.');
            }
            if (! $isWaka && (int) $existing['id_guru'] !== $guruId) {
                return $this->denyForbidden('Anda hanya dapat mengubah perangkat ajar milik Anda sendiri.');
            }
            $upd = [
                'id_mapel' => (int) $this->request->getPost('id_mapel'),
                'tingkat'  => (string) ($this->request->getPost('tingkat') ?: $existing['tingkat']),
                'jenis'    => (string) ($this->request->getPost('jenis') ?: $existing['jenis']),
                'judul'    => trim((string) $this->request->getPost('judul')),
            ];
            if ($filePath !== null) {
                $upd['file_path'] = $filePath;
            }
            if (($existing['status_validasi'] ?? '') === 'revisi') {
                $upd['status_validasi'] = 'pending';
            }
            $this->db->table('siakad_perangkat_ajar')->where('id', $id)->update($upd);
            return redirect()->to(site_url('siakad/perangkat'))->with('success', 'Perangkat ajar berhasil diperbarui.');
        }

        $this->db->table('siakad_perangkat_ajar')->insert([
            'id_tahun_ajaran' => $taId,
            'id_guru'         => $guruId,
            'id_mapel'        => (int) $this->request->getPost('id_mapel'),
            'tingkat'         => (string) ($this->request->getPost('tingkat') ?: 'XI'),
            'jenis'           => (string) ($this->request->getPost('jenis') ?: 'Modul Ajar'),
            'judul'           => trim((string) $this->request->getPost('judul')),
            'file_path'       => $filePath,
            'status_validasi' => 'pending',
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('siakad/perangkat'))->with('success', 'Perangkat ajar diunggah dan menunggu validasi Waka Kurikulum.');
    }

    public function storeSlot()
    {
        $jamKe      = (int) $this->request->getPost('jam_ke');
        $jamMulai   = trim((string) $this->request->getPost('jam_mulai'));
        $jamSelesai = trim((string) $this->request->getPost('jam_selesai'));
        $label      = trim((string) $this->request->getPost('label'));
        if ($jamKe <= 0 || $jamMulai === '' || $jamSelesai === '') {
            return redirect()->back()->with('error', 'Nomor jam, jam mulai, dan jam selesai wajib diisi.');
        }

        $exists = $this->db->table('siakad_slot_jam')->where('jam_ke', $jamKe)->get()->getRowArray();
        $data   = [
            'jam_ke'      => $jamKe,
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'label'       => $label !== '' ? $label : "Jam ke-{$jamKe}",
        ];
        if ($exists) {
            $this->db->table('siakad_slot_jam')->where('id', (int) $exists['id'])->update($data);
        } else {
            $this->db->table('siakad_slot_jam')->insert($data);
        }
        return redirect()->to(site_url('siakad/jadwal'))->with('success', "Slot Jam ke-{$jamKe} ({$jamMulai}–{$jamSelesai}) tersimpan.");
    }

    public function unlockJurnal()
    {
        $jadwalId = (int) $this->request->getPost('id_jadwal');
        $tanggal  = trim((string) $this->request->getPost('tanggal'));
        $alasan   = trim((string) $this->request->getPost('alasan'));
        if ($jadwalId <= 0 || $tanggal === '') {
            return redirect()->back()->with('error', 'Jadwal dan tanggal wajib dipilih untuk membuka kunci jurnal.');
        }
        (new SiakadService($this->db))->unlockJournal(
            $jadwalId,
            $tanggal,
            (int) ($this->auth->currentUser()['id'] ?? 0),
            $alasan
        );
        return redirect()->to(site_url('siakad/jadwal'))->with('success', "Kunci jurnal tanggal {$tanggal} dibuka oleh Admin.");
    }

    public function validatePerangkat(int $id)
    {
        $svc = new SiakadService($this->db);
        $res = $svc->validatePerangkat(
            $id,
            (string) $this->request->getPost('status'),
            trim((string) $this->request->getPost('catatan_waka')),
            (int) ($this->auth->currentUser()['id'] ?? 0)
        );
        return redirect()->to(site_url('siakad/perangkat'))->with('success', 'Status perangkat ajar diperbarui menjadi ' . ($res['status'] ?? '-') . '.');
    }

    public function jurnal()
    {
        $taId     = (int) $this->auth->activeTahunAjaran()['id'];
        $jadwalId = (int) $this->request->getGet('jadwal');
        $tanggal  = (string) ($this->request->getGet('tanggal') ?: date('Y-m-d'));

        $jadwals = $this->db->table('siakad_jadwal j')
            ->select('j.*, r.nama_rombel, m.nama_mapel, g.nama AS nama_guru')
            ->join('rombel r', 'r.id = j.id_rombel', 'left')
            ->join('siakad_mapel m', 'm.id = j.id_mapel', 'left')
            ->join('guru g', 'g.id = j.id_guru', 'left')
            ->where('j.id_tahun_ajaran', $taId)
            ->orderBy('j.hari', 'ASC')
            ->orderBy('j.id_slot_mulai', 'ASC')
            ->get()->getResultArray();

        if ($jadwalId <= 0 && $jadwals !== []) {
            $jadwalId = (int) $jadwals[0]['id'];
        }

        $selectedJadwal = null;
        foreach ($jadwals as $j) {
            if ((int) $j['id'] === $jadwalId) {
                $selectedJadwal = $j;
                break;
            }
        }

        $existingJurnal  = null;
        $existingPresMap = [];
        if ($selectedJadwal) {
            $existingJurnal = $this->db->table('siakad_jurnal')
                ->where('id_jadwal', (int) $selectedJadwal['id'])
                ->where('tanggal', $tanggal)
                ->get()->getRowArray();
            if ($existingJurnal) {
                foreach ($this->db->table('siakad_presensi_mapel')->where('id_jurnal', (int) $existingJurnal['id'])->get()->getResultArray() as $pm) {
                    $existingPresMap[(int) $pm['id_siswa']] = $pm;
                }
            }
        }

        $studentsWithGate = [];
        if ($selectedJadwal) {
            $siswas = $this->db->table('siswa')
                ->where('id_rombel', (int) $selectedJadwal['id_rombel'])
                ->where('status_aktif', 1)
                ->orderBy('nama', 'ASC')
                ->get()->getResultArray();

            foreach ($siswas as $s) {
                $gate = $this->db->table('presensi_harian')
                    ->where('id_siswa', (int) $s['id'])
                    ->where('tanggal', $tanggal)
                    ->get()->getRowArray();
                $studentsWithGate[] = [
                    'siswa' => $s,
                    'gate'  => $gate,
                    'saved' => $existingPresMap[(int) $s['id']] ?? null,
                ];
            }
        }

        $recentJurnals = $this->db->table('siakad_jurnal jr')
            ->select('jr.*, r.nama_rombel, m.nama_mapel, g.nama AS nama_guru')
            ->join('siakad_jadwal j', 'j.id = jr.id_jadwal', 'left')
            ->join('rombel r', 'r.id = j.id_rombel', 'left')
            ->join('siakad_mapel m', 'm.id = j.id_mapel', 'left')
            ->join('guru g', 'g.id = jr.id_guru_pengisi', 'left')
            ->where('jr.id_tahun_ajaran', $taId)
            ->orderBy('jr.tanggal', 'DESC')
            ->orderBy('jr.id', 'DESC')
            ->limit(20)
            ->get()->getResultArray();

        return view('siakad/jurnal', $this->viewData('Jurnal Mengajar & Deteksi Bolos Jam', 'siakad_jurnal', [
            'jadwals'          => $jadwals,
            'selectedJadwal'   => $selectedJadwal,
            'existingJurnal'   => $existingJurnal,
            'tanggal'          => $tanggal,
            'studentsWithGate' => $studentsWithGate,
            'recentJurnals'    => $recentJurnals,
        ]));
    }

    public function storeJurnal()
    {
        $presensiInput = [];
        $statuses      = (array) $this->request->getPost('status_mapel');
        $sendBk        = (array) $this->request->getPost('send_to_bk');
        foreach ($statuses as $sid => $st) {
            $presensiInput[(int) $sid] = [
                'status_mapel' => (string) $st,
                'send_to_bk'   => ! empty($sendBk[$sid]) ? 1 : 0,
            ];
        }

        $fotoPath = null;
        $file     = $this->request->getFile('foto_kbm');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            try {
                $fotoPath = (new ProtectedUploadService())->store($file, 'jurnal', ['jpg', 'jpeg', 'png', 'webp'], 4096);
            } catch (\RuntimeException $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        $svc = new SiakadService($this->db);
        $res = $svc->submitJournal([
            'id_jadwal'   => (int) $this->request->getPost('id_jadwal'),
            'tanggal'     => (string) $this->request->getPost('tanggal'),
            'materi_atp'  => (string) $this->request->getPost('materi_atp'),
            'catatan_kbm' => (string) $this->request->getPost('catatan_kbm'),
            'foto_kbm'    => $fotoPath,
            'presensi'    => $presensiInput,
        ], (int) ($this->auth->currentUser()['id'] ?? 0));

        if (! $res['ok']) {
            return redirect()->back()->with('error', $res['message']);
        }
        $extra = ($res['forwarded_bk'] ?? 0) > 0 ? " ({$res['forwarded_bk']} siswa Bolos Jam diteruskan ke antrean E-BK)" : '';
        return redirect()->to(site_url('siakad/jurnal'))->with('success', 'Jurnal mengajar berhasil disimpan' . $extra . '.');
    }

    public function supervisi()
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $rows = $this->db->table('siakad_supervisi sp')
            ->select('sp.*, g.nama AS nama_guru, m.nama_mapel, r.nama_rombel')
            ->join('guru g', 'g.id = sp.id_guru', 'left')
            ->join('siakad_mapel m', 'm.id = sp.id_mapel', 'left')
            ->join('rombel r', 'r.id = sp.id_rombel', 'left')
            ->where('sp.id_tahun_ajaran', $taId)
            ->orderBy('sp.tanggal', 'DESC')
            ->get()->getResultArray();

        return view('siakad/supervisi', $this->viewData('Supervisi Akademik & Rubrik Digital', 'siakad_supervisi', [
            'rows'    => $rows,
            'gurus'   => $this->db->table('guru')->where('is_active', 1)->where('jenis', 'Guru')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'mapels'  => $this->db->table('siakad_mapel')->orderBy('nama_mapel', 'ASC')->get()->getResultArray(),
            'rombels' => $this->db->table('rombel')->where('id_tahun_ajaran', $taId)->orderBy('nama_rombel', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function storeSupervisi()
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $id   = (int) $this->request->getPost('id');
        $s1   = (int) $this->request->getPost('skor_perencanaan');
        $s2   = (int) $this->request->getPost('skor_pelaksanaan');
        $s3   = (int) $this->request->getPost('skor_asesmen');
        $avg  = round(($s1 + $s2 + $s3) / 3, 2);
        $pred = $avg >= 90 ? 'Amat Baik' : ($avg >= 78 ? 'Baik' : 'Cukup');

        $payload = [
            'id_guru'          => (int) $this->request->getPost('id_guru'),
            'id_mapel'         => (int) $this->request->getPost('id_mapel'),
            'id_rombel'        => (int) $this->request->getPost('id_rombel'),
            'tanggal'          => (string) ($this->request->getPost('tanggal') ?: date('Y-m-d')),
            'skor_perencanaan' => $s1,
            'skor_pelaksanaan' => $s2,
            'skor_asesmen'     => $s3,
            'skor_akhir'       => $avg,
            'predikat'         => $pred,
            'rekomendasi'      => trim((string) $this->request->getPost('rekomendasi')),
        ];

        if ($id > 0) {
            $this->db->table('siakad_supervisi')->where('id', $id)->update($payload);
            return redirect()->to(site_url('siakad/supervisi'))->with('success', "Supervisi akademik diperbarui (Skor {$avg} — {$pred}).");
        }

        $this->db->table('siakad_supervisi')->insert($payload + [
            'id_tahun_ajaran'    => $taId,
            'supervisor_user_id' => (int) ($this->auth->currentUser()['id'] ?? 0),
            'created_at'         => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('siakad/supervisi'))->with('success', "Supervisi akademik tersimpan (Skor {$avg} — {$pred}).");
    }

    public function supervisiPdf(int $id)
    {
        $pdf = (new SiakadService($this->db))->renderSupervisiPdf($id);
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="berita_acara_supervisi_' . $id . '.pdf"')
            ->setBody($pdf);
    }
}
