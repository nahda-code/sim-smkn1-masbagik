<?php

declare(strict_types=1);

namespace App\Controllers\Master;

use App\Controllers\BaseSimController;
use App\Libraries\CsvImporter;
use App\Libraries\ProtectedUploadService;

class MasterController extends BaseSimController
{
    public function taJurusan()
    {
        return view('master/ta_jurusan', $this->viewData('Tahun Ajaran & Jurusan', 'master_ta', [
            'taList'      => $this->db->table('tahun_ajaran')->orderBy('id', 'DESC')->get()->getResultArray(),
            'jurusanList' => $this->db->table('jurusan')->orderBy('kode', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function storeTa()
    {
        $id       = (int) $this->request->getPost('id');
        $nama     = trim((string) $this->request->getPost('nama'));
        $semester = trim((string) $this->request->getPost('semester')) ?: 'Ganjil';
        $isActive = (int) ($this->request->getPost('is_active') ? 1 : 0);
        if ($nama === '') {
            return redirect()->back()->with('error', 'Nama Tahun Ajaran wajib diisi.');
        }
        if ($isActive === 1) {
            $this->db->table('tahun_ajaran')->update(['is_active' => 0]);
        }
        if ($id > 0) {
            $payload = ['nama' => $nama, 'semester' => $semester];
            if ($isActive === 1) {
                $payload['is_active'] = 1;
            }
            $this->db->table('tahun_ajaran')->where('id', $id)->update($payload);
            return redirect()->to(site_url('master/ta-jurusan'))->with('success', 'Tahun Ajaran diperbarui.');
        }
        $this->db->table('tahun_ajaran')->insert([
            'nama' => $nama, 'semester' => $semester, 'is_active' => $isActive, 'created_at' => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(site_url('master/ta-jurusan'))->with('success', 'Tahun Ajaran ditambahkan.');
    }

    public function activateTa(int $id)
    {
        $this->db->table('tahun_ajaran')->update(['is_active' => 0]);
        $this->db->table('tahun_ajaran')->where('id', $id)->update(['is_active' => 1]);
        $this->auth->setViewingTahunAjaran($id);
        return redirect()->to(site_url('master/ta-jurusan'))->with('success', 'Tahun Ajaran aktif berhasil diperbarui.');
    }

    public function storeJurusan()
    {
        $id   = (int) $this->request->getPost('id');
        $kode = strtoupper(trim((string) $this->request->getPost('kode')));
        $nama = trim((string) $this->request->getPost('nama_jurusan'));
        if ($kode === '' || $nama === '') {
            return redirect()->back()->with('error', 'Kode dan nama jurusan wajib diisi.');
        }
        if ($id > 0) {
            $this->db->table('jurusan')->where('id', $id)->update(['kode' => $kode, 'nama_jurusan' => $nama]);
            return redirect()->to(site_url('master/ta-jurusan'))->with('success', 'Jurusan diperbarui.');
        }
        $this->db->table('jurusan')->insert(['kode' => $kode, 'nama_jurusan' => $nama, 'created_at' => date('Y-m-d H:i:s')]);
        return redirect()->to(site_url('master/ta-jurusan'))->with('success', 'Jurusan baru disimpan.');
    }

    public function guru()
    {
        return view('master/guru', $this->viewData('Data Guru & Staf', 'master_guru', [
            'rows' => $this->db->table('guru')->orderBy('nama', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function storeGuru()
    {
        $nip  = trim((string) $this->request->getPost('nip'));
        $nama = trim((string) $this->request->getPost('nama'));
        if ($nip === '' || $nama === '') {
            return redirect()->back()->with('error', 'NIP dan nama guru wajib diisi.');
        }
        $id = (int) $this->request->getPost('id');
        $payload = [
            'nip'       => $nip,
            'nama'      => $nama,
            'jenis'     => (string) ($this->request->getPost('jenis') ?: 'Guru'),
            'jabatan'   => trim((string) $this->request->getPost('jabatan')),
            'no_wa'     => trim((string) $this->request->getPost('no_wa')),
            'is_active' => 1,
        ];
        if ($id > 0) {
            $this->db->table('guru')->where('id', $id)->update($payload);
            return redirect()->to(site_url('master/guru'))->with('success', 'Data guru diperbarui.');
        }
        $payload['created_at'] = date('Y-m-d H:i:s');
        $this->db->table('guru')->insert($payload);
        return redirect()->to(site_url('master/guru'))->with('success', 'Data guru ditambahkan.');
    }

    public function deleteGuru(int $id)
    {
        $this->db->table('guru')->where('id', $id)->update(['is_active' => 0]);
        return redirect()->to(site_url('master/guru'))->with('success', 'Guru dinonaktifkan.');
    }

    public function rombel()
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $rows = $this->db->table('rombel r')
            ->select('r.*, j.kode AS kode_jurusan, j.nama_jurusan, g.nama AS nama_wali')
            ->join('jurusan j', 'j.id = r.id_jurusan', 'left')
            ->join('guru g', 'g.id = r.id_wali_kelas', 'left')
            ->where('r.id_tahun_ajaran', $taId)
            ->orderBy('r.nama_rombel', 'ASC')
            ->get()->getResultArray();

        return view('master/rombel', $this->viewData('Master Rombel & Wali Kelas', 'master_rombel', [
            'rows'     => $rows,
            'jurusans' => $this->db->table('jurusan')->orderBy('kode', 'ASC')->get()->getResultArray(),
            'gurus'    => $this->db->table('guru')->where('is_active', 1)->where('jenis', 'Guru')->orderBy('nama', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function storeRombel()
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $id   = (int) $this->request->getPost('id');
        $payload = [
            'id_tahun_ajaran' => $taId,
            'id_jurusan'      => (int) $this->request->getPost('id_jurusan'),
            'id_wali_kelas'   => ((int) $this->request->getPost('id_wali_kelas')) ?: null,
            'nama_rombel'     => trim((string) $this->request->getPost('nama_rombel')),
            'tingkat'         => (string) ($this->request->getPost('tingkat') ?: 'XI'),
        ];
        if ($payload['nama_rombel'] === '') {
            return redirect()->back()->with('error', 'Nama rombel wajib diisi.');
        }
        if ($id > 0) {
            $this->db->table('rombel')->where('id', $id)->update($payload);
            return redirect()->to(site_url('master/rombel'))->with('success', 'Rombel & Wali Kelas diperbarui.');
        }
        $payload['created_at'] = date('Y-m-d H:i:s');
        $this->db->table('rombel')->insert($payload);
        return redirect()->to(site_url('master/rombel'))->with('success', 'Rombel baru ditambahkan.');
    }

    public function siswa()
    {
        $taId     = (int) $this->auth->activeTahunAjaran()['id'];
        $rombelId = (int) $this->request->getGet('rombel');
        $builder  = $this->db->table('siswa s')
            ->select('s.*, r.nama_rombel, g.nama AS nama_guru_wali')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->join('guru g', 'g.id = s.id_guru_wali', 'left')
            ->where('s.status_aktif', 1)
            ->orderBy('r.nama_rombel', 'ASC')
            ->orderBy('s.nama', 'ASC');
        if ($rombelId > 0) {
            $builder->where('s.id_rombel', $rombelId);
        }

        return view('master/siswa', $this->viewData('Data Siswa & Cetak Kartu Inline', 'master_siswa', [
            'rows'           => $builder->get()->getResultArray(),
            'rombels'        => $this->db->table('rombel')->where('id_tahun_ajaran', $taId)->orderBy('nama_rombel', 'ASC')->get()->getResultArray(),
            'gurus'          => $this->db->table('guru')->where('is_active', 1)->where('jenis', 'Guru')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'selectedRombel' => $rombelId,
        ]));
    }

    public function storeSiswa()
    {
        $id      = (int) $this->request->getPost('id');
        $payload = [
            'nis'          => trim((string) $this->request->getPost('nis')),
            'nisn'         => trim((string) $this->request->getPost('nisn')),
            'nama'         => trim((string) $this->request->getPost('nama')),
            'jk'           => (string) ($this->request->getPost('jk') ?: 'L'),
            'tgl_lahir'    => (string) ($this->request->getPost('tgl_lahir') ?: '2009-01-01'),
            'nama_ortu'    => trim((string) $this->request->getPost('nama_ortu')),
            'no_wa_ortu'   => trim((string) $this->request->getPost('no_wa_ortu')),
            'id_rombel'    => (int) $this->request->getPost('id_rombel'),
            'id_guru_wali' => ((int) $this->request->getPost('id_guru_wali')) ?: null,
            'status_aktif' => 1,
        ];
        if ($payload['nis'] === '' || $payload['nama'] === '') {
            return redirect()->back()->with('error', 'NIS dan nama siswa wajib diisi.');
        }

        $fotoFile = $this->request->getFile('foto');
        if ($fotoFile && $fotoFile->isValid() && ! $fotoFile->hasMoved()) {
            try {
                $payload['foto'] = (new ProtectedUploadService())->store($fotoFile, 'foto', ['jpg', 'jpeg', 'png', 'webp'], 2048);
            } catch (\RuntimeException $e) {
                return redirect()->back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($id > 0) {
            $this->db->table('siswa')->where('id', $id)->update($payload);
            return redirect()->to(site_url('master/siswa'))->with('success', 'Data siswa diperbarui.');
        }
        $payload['created_at'] = date('Y-m-d H:i:s');
        $this->db->table('siswa')->insert($payload);
        return redirect()->to(site_url('master/siswa'))->with('success', 'Siswa baru berhasil ditambahkan.');
    }

    public function deleteSiswa(int $id)
    {
        $this->db->table('siswa')->where('id', $id)->update(['status_aktif' => 0]);
        return redirect()->to(site_url('master/siswa'))->with('success', 'Siswa dinonaktifkan.');
    }

    public function importCsvForm()
    {
        return view('master/import_csv', $this->viewData('Import CSV Dapodik (Auto-Deteksi)', 'master_siswa', [
            'preview' => session()->get('sim_csv_preview'),
        ]));
    }

    public function importCsvPreview()
    {
        $file = $this->request->getFile('csv_file');
        $type = (string) ($this->request->getPost('type') ?: 'siswa');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'Pilih berkas CSV terlebih dahulu.');
        }
        $ext = strtolower((string) $file->getClientExtension());
        if (! in_array($ext, ['csv', 'txt'], true)) {
            return redirect()->back()->with('error', 'Format berkas harus CSV (.csv).');
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Ukuran berkas CSV maksimal 5 MB.');
        }
        $tmp = WRITEPATH . 'cache/import_' . uniqid('', true) . '.csv';
        $file->move(WRITEPATH . 'cache', basename($tmp));

        $importer = new CsvImporter($this->db);
        $preview  = $importer->preview($tmp, $type);
        @unlink($tmp);

        session()->set('sim_csv_preview', ['type' => $type, 'data' => $preview]);
        return redirect()->to(site_url('master/import-csv'))->with('success', 'Pratinjau CSV siap: ' . count($preview['valid_rows']) . ' baris valid.');
    }

    public function importCsvCommit()
    {
        $cached = session()->get('sim_csv_preview');
        if (! is_array($cached) || empty($cached['data']['valid_rows'])) {
            return redirect()->to(site_url('master/import-csv'))->with('error', 'Tidak ada data pratinjau valid untuk disimpan.');
        }
        $importer = new CsvImporter($this->db);
        $res      = $importer->commit($cached['data']['valid_rows'], (string) $cached['type'], (int) $this->auth->activeTahunAjaran()['id']);
        session()->remove('sim_csv_preview');

        return redirect()->to(site_url($cached['type'] === 'guru' ? 'master/guru' : 'master/siswa'))
            ->with('success', "Impor selesai: {$res['inserted']} data masuk, {$res['skipped']} dilewati.");
    }

    public function downloadCsvTemplate(string $type = 'siswa')
    {
        $content = $type === 'guru'
            ? "Nama Lengkap,NIP,Jenis,Jabatan,No WA\nLalu Budi Santoso,199401012022031011,Guru,Guru Produktif TKJ,081907100099\n"
            : "Nama Lengkap,NIPD,NISN,JK,Tanggal Lahir,Rombel Saat Ini,No WA Ortu\nLalu Hendra Saputra,2026091,0091000091,L,2009-05-11,XI TKJ 1,081907200091\n";

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template_dapodik_' . $type . '.csv"')
            ->setBody($content);
    }

    public function users()
    {
        $rows = $this->db->table('users u')
            ->select('u.*, g.nama AS nama_guru')
            ->join('guru g', 'g.id = u.guru_id', 'left')
            ->orderBy('u.id', 'ASC')
            ->get()->getResultArray();

        return view('master/users', $this->viewData('Manajemen Akun SSO', 'master_users', [
            'rows'  => $rows,
            'gurus' => $this->db->table('guru')->where('is_active', 1)->orderBy('nama', 'ASC')->get()->getResultArray(),
        ]));
    }

    public function storeUser()
    {
        $id       = (int) $this->request->getPost('id');
        $username = trim((string) $this->request->getPost('username'));
        $nama     = trim((string) $this->request->getPost('nama_lengkap'));
        $password = (string) $this->request->getPost('password');
        $role     = (string) ($this->request->getPost('role') ?: 'guru');
        $extra    = $this->request->getPost('extra_roles');
        $guruId   = ((int) $this->request->getPost('guru_id')) ?: null;

        if ($id > 0) {
            if ($username === '' || $nama === '') {
                return redirect()->back()->with('error', 'Username dan nama lengkap wajib diisi.');
            }
            if ($password !== '' && strlen($password) < 6) {
                return redirect()->back()->with('error', 'Kata sandi baru minimal 6 karakter.');
            }
            $upd = [
                'username'     => $username,
                'nama_lengkap' => $nama,
                'role'         => $role,
                'extra_roles'  => is_array($extra) && $extra !== [] ? json_encode(array_values($extra)) : null,
                'guru_id'      => $guruId,
            ];
            if ($password !== '') {
                $upd['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
            }
            $this->db->table('users')->where('id', $id)->update($upd);
            return redirect()->to(site_url('master/users'))->with('success', "Akun SSO {$username} berhasil diperbarui.");
        }

        if ($username === '' || $nama === '' || strlen($password) < 6) {
            return redirect()->back()->with('error', 'Username, nama lengkap, dan sandi minimal 6 karakter wajib diisi.');
        }

        $this->db->table('users')->insert([
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'nama_lengkap'  => $nama,
            'role'          => $role,
            'extra_roles'   => is_array($extra) && $extra !== [] ? json_encode(array_values($extra)) : null,
            'guru_id'       => $guruId,
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(site_url('master/users'))->with('success', "Akun SSO {$username} berhasil dibuat.");
    }
}
