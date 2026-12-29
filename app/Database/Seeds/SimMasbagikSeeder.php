<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SimMasbagikSeeder extends Seeder
{
    public function run(): void
    {
        $now   = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $yest  = date('Y-m-d', strtotime('-1 day'));
        $twoD  = date('Y-m-d', strtotime('-2 days'));

        // 1. Tahun Ajaran (1 aktif + 1 arsip historis)
        $this->db->table('tahun_ajaran')->insertBatch([
            ['id' => 1, 'nama' => '2026/2027', 'semester' => 'Ganjil', 'is_active' => 1, 'created_at' => $now],
            ['id' => 2, 'nama' => '2025/2026', 'semester' => 'Genap',  'is_active' => 0, 'created_at' => $now],
        ]);

        // 2. Jurusan SMK Negeri 1 Masbagik
        $this->db->table('jurusan')->insertBatch([
            ['id' => 1, 'kode' => 'TKJ', 'nama_jurusan' => 'Teknik Komputer dan Jaringan', 'created_at' => $now],
            ['id' => 2, 'kode' => 'RPL', 'nama_jurusan' => 'Rekayasa Perangkat Lunak',     'created_at' => $now],
            ['id' => 3, 'kode' => 'TKR', 'nama_jurusan' => 'Teknik Kendaraan Ringan',      'created_at' => $now],
            ['id' => 4, 'kode' => 'KLN', 'nama_jurusan' => 'Kuliner',                      'created_at' => $now],
        ]);

        // 3. Guru & Staf
        $this->db->table('guru')->insertBatch([
            ['id' => 1,  'nip' => '197005121998021001', 'nama' => 'Makbuludin, S.Pd., M.Pd.', 'jenis' => 'Guru', 'jabatan' => 'Kepala Sekolah',       'no_wa' => '081907100001', 'is_active' => 1, 'created_at' => $now],
            ['id' => 2,  'nip' => '198504102010011002', 'nama' => 'Ahmad Hidayat, S.Kom.',    'jenis' => 'Guru', 'jabatan' => 'Waka Kurikulum',       'no_wa' => '081907100002', 'is_active' => 1, 'created_at' => $now],
            ['id' => 3,  'nip' => '198709142011011003', 'nama' => 'Lalu Herman, S.Pd.',       'jenis' => 'Guru', 'jabatan' => 'Waka Kesiswaan',       'no_wa' => '081907100003', 'is_active' => 1, 'created_at' => $now],
            ['id' => 4,  'nip' => '199003212015032004', 'nama' => 'Baiq Nurul Aini, S.Pd.',   'jenis' => 'Guru', 'jabatan' => 'Koordinator Guru BK',  'no_wa' => '081907100004', 'is_active' => 1, 'created_at' => $now],
            ['id' => 5,  'nip' => '199312312019031005', 'nama' => 'Satriawan, S.Kom.',        'jenis' => 'Guru', 'jabatan' => 'Guru TKJ / Wali Kelas','no_wa' => '081907100005', 'is_active' => 1, 'created_at' => $now],
            ['id' => 6,  'nip' => '199207182019032006', 'nama' => 'Siti Rohani, S.Kom.',      'jenis' => 'Guru', 'jabatan' => 'Guru RPL / Wali Kelas','no_wa' => '081907100006', 'is_active' => 1, 'created_at' => $now],
            ['id' => 7,  'nip' => '198811052014021007', 'nama' => 'Muhammad Iqbal, S.T.',     'jenis' => 'Guru', 'jabatan' => 'Kepala Bengkel / Guru','no_wa' => '081907100007', 'is_active' => 1, 'created_at' => $now],
            ['id' => 8,  'nip' => '199106222018012008', 'nama' => 'Rina Kartika, S.Pd.',      'jenis' => 'Guru', 'jabatan' => 'Guru Mapel / Guru Wali','no_wa' => '081907100008', 'is_active' => 1, 'created_at' => $now],
            ['id' => 9,  'nip' => '199408112020121009', 'nama' => 'Hendra Wijaya, A.Md.',     'jenis' => 'Staf', 'jabatan' => 'Petugas Piket & TU',   'no_wa' => '081907100009', 'is_active' => 1, 'created_at' => $now],
            ['id' => 10, 'nip' => '199501192022032010', 'nama' => 'Laila Fitriani, S.IP.',    'jenis' => 'Staf', 'jabatan' => 'Pustakawan',           'no_wa' => '081907100010', 'is_active' => 1, 'created_at' => $now],
        ]);

        // 4. Rombel (dengan Wali Kelas terikat)
        $this->db->table('rombel')->insertBatch([
            ['id' => 1, 'id_tahun_ajaran' => 1, 'id_jurusan' => 1, 'id_wali_kelas' => 5, 'nama_rombel' => 'XI TKJ 1', 'tingkat' => 'XI', 'created_at' => $now],
            ['id' => 2, 'id_tahun_ajaran' => 1, 'id_jurusan' => 2, 'id_wali_kelas' => 6, 'nama_rombel' => 'XI RPL 1', 'tingkat' => 'XI', 'created_at' => $now],
            ['id' => 3, 'id_tahun_ajaran' => 1, 'id_jurusan' => 3, 'id_wali_kelas' => 7, 'nama_rombel' => 'XI TKR 1', 'tingkat' => 'XI', 'created_at' => $now],
            ['id' => 4, 'id_tahun_ajaran' => 1, 'id_jurusan' => 4, 'id_wali_kelas' => 8, 'nama_rombel' => 'X KLN 1',  'tingkat' => 'X',  'created_at' => $now],
            ['id' => 5, 'id_tahun_ajaran' => 2, 'id_jurusan' => 1, 'id_wali_kelas' => 5, 'nama_rombel' => 'X TKJ 1',  'tingkat' => 'X',  'created_at' => $now],
        ]);

        // 5. Siswa (Wali Kelas di rombel, Guru Wali di siswa lintas kelas)
        $this->db->table('siswa')->insertBatch([
            ['id' => 1,  'nis' => '2026001', 'nisn' => '0091000001', 'nama' => 'Baiq Aulia Rahma',     'jk' => 'P', 'tgl_lahir' => '2009-04-12', 'nama_ortu' => 'H. Lalu Rahmat',     'no_wa_ortu' => '081907200001', 'id_rombel' => 1, 'id_guru_wali' => 8, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 2,  'nis' => '2026002', 'nisn' => '0091000002', 'nama' => 'Lalu Rizky Pratama',   'jk' => 'L', 'tgl_lahir' => '2009-06-20', 'nama_ortu' => 'Lalu Darmawan',      'no_wa_ortu' => '081907200002', 'id_rombel' => 1, 'id_guru_wali' => 8, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 3,  'nis' => '2026003', 'nisn' => '0091000003', 'nama' => 'M. Fajar Ramadhan',    'jk' => 'L', 'tgl_lahir' => '2009-08-15', 'nama_ortu' => 'Samsul Hadi',        'no_wa_ortu' => '081907200003', 'id_rombel' => 1, 'id_guru_wali' => 5, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 4,  'nis' => '2026004', 'nisn' => '0091000004', 'nama' => 'Nadia Putri Lestari',  'jk' => 'P', 'tgl_lahir' => '2009-02-10', 'nama_ortu' => 'Zainal Abidin',      'no_wa_ortu' => '081907200004', 'id_rombel' => 1, 'id_guru_wali' => 5, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 5,  'nis' => '2026005', 'nisn' => '0091000005', 'nama' => 'Ahmad Dani Saputra',   'jk' => 'L', 'tgl_lahir' => '2009-11-03', 'nama_ortu' => 'H. Munir',           'no_wa_ortu' => '081907200005', 'id_rombel' => 2, 'id_guru_wali' => 8, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 6,  'nis' => '2026006', 'nisn' => '0091000006', 'nama' => 'Siti Aminah Zahra',    'jk' => 'P', 'tgl_lahir' => '2009-05-18', 'nama_ortu' => 'Abdul Majid',        'no_wa_ortu' => '081907200006', 'id_rombel' => 2, 'id_guru_wali' => 6, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 7,  'nis' => '2026007', 'nisn' => '0091000007', 'nama' => 'Rendi Kurniawan',      'jk' => 'L', 'tgl_lahir' => '2009-09-25', 'nama_ortu' => 'Kurnia Adi',         'no_wa_ortu' => '081907200007', 'id_rombel' => 2, 'id_guru_wali' => 6, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 8,  'nis' => '2026008', 'nisn' => '0091000008', 'nama' => 'Baiq Salsa Nabila',    'jk' => 'P', 'tgl_lahir' => '2009-07-08', 'nama_ortu' => 'Lalu Suparman',      'no_wa_ortu' => '081907200008', 'id_rombel' => 2, 'id_guru_wali' => 8, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 9,  'nis' => '2026009', 'nisn' => '0091000009', 'nama' => 'Yoga Pratama Putra',   'jk' => 'L', 'tgl_lahir' => '2009-03-14', 'nama_ortu' => 'Suhardi',            'no_wa_ortu' => '081907200009', 'id_rombel' => 3, 'id_guru_wali' => 7, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 10, 'nis' => '2026010', 'nisn' => '0091000010', 'nama' => 'Dika Ramadhan',        'jk' => 'L', 'tgl_lahir' => '2009-12-01', 'nama_ortu' => 'M. Nurdin',          'no_wa_ortu' => '081907200010', 'id_rombel' => 3, 'id_guru_wali' => 7, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 11, 'nis' => '2026011', 'nisn' => '0091000011', 'nama' => 'Fitria Handayani',     'jk' => 'P', 'tgl_lahir' => '2010-01-22', 'nama_ortu' => 'Hasan Basri',        'no_wa_ortu' => '081907200011', 'id_rombel' => 4, 'id_guru_wali' => 8, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
            ['id' => 12, 'nis' => '2026012', 'nisn' => '0091000012', 'nama' => 'Rizka Amalia Putri',   'jk' => 'P', 'tgl_lahir' => '2010-03-30', 'nama_ortu' => 'H. Syamsudin',       'no_wa_ortu' => '081907200012', 'id_rombel' => 4, 'id_guru_wali' => 8, 'status_pkl' => 0, 'status_aktif' => 1, 'created_at' => $now],
        ]);

        // 6. Users SSO (password default seluruh akun demo: "Sim12345!")
        static $cachedPw = null;
        if ($cachedPw === null) {
            $cachedPw = password_hash('Sim12345!', PASSWORD_BCRYPT);
        }
        $pw = $cachedPw;
        $this->db->table('users')->insertBatch([
            ['id' => 1,  'username' => 'admin',      'password_hash' => $pw, 'nama_lengkap' => 'Satriawan (Admin Operator)', 'role' => 'admin',          'extra_roles' => null,                  'guru_id' => null, 'is_active' => 1, 'created_at' => $now],
            ['id' => 2,  'username' => 'piket',      'password_hash' => $pw, 'nama_lengkap' => 'Hendra Wijaya, A.Md.',       'role' => 'piket',          'extra_roles' => null,                  'guru_id' => 9,    'is_active' => 1, 'created_at' => $now],
            ['id' => 3,  'username' => 'walikelas',  'password_hash' => $pw, 'nama_lengkap' => 'Satriawan, S.Kom.',          'role' => 'guru',           'extra_roles' => null,                  'guru_id' => 5,    'is_active' => 1, 'created_at' => $now],
            ['id' => 4,  'username' => 'guruwali',   'password_hash' => $pw, 'nama_lengkap' => 'Rina Kartika, S.Pd.',        'role' => 'guru',           'extra_roles' => null,                  'guru_id' => 8,    'is_active' => 1, 'created_at' => $now],
            ['id' => 5,  'username' => 'kesiswaan',  'password_hash' => $pw, 'nama_lengkap' => 'Lalu Herman, S.Pd.',         'role' => 'kesiswaan',      'extra_roles' => null,                  'guru_id' => 3,    'is_active' => 1, 'created_at' => $now],
            ['id' => 6,  'username' => 'bk',         'password_hash' => $pw, 'nama_lengkap' => 'Baiq Nurul Aini, S.Pd.',     'role' => 'bk',             'extra_roles' => null,                  'guru_id' => 4,    'is_active' => 1, 'created_at' => $now],
            ['id' => 7,  'username' => 'kurikulum',  'password_hash' => $pw, 'nama_lengkap' => 'Ahmad Hidayat, S.Kom.',      'role' => 'waka_kurikulum', 'extra_roles' => json_encode(['tpmps']),'guru_id' => 2,    'is_active' => 1, 'created_at' => $now],
            ['id' => 8,  'username' => 'sarpras',    'password_hash' => $pw, 'nama_lengkap' => 'Muhammad Iqbal, S.T.',       'role' => 'sarpras',        'extra_roles' => null,                  'guru_id' => 7,    'is_active' => 1, 'created_at' => $now],
            ['id' => 9,  'username' => 'perpus',     'password_hash' => $pw, 'nama_lengkap' => 'Laila Fitriani, S.IP.',      'role' => 'perpus',         'extra_roles' => null,                  'guru_id' => 10,   'is_active' => 1, 'created_at' => $now],
            ['id' => 10, 'username' => 'kepsek',     'password_hash' => $pw, 'nama_lengkap' => 'Makbuludin, S.Pd., M.Pd.',   'role' => 'kepsek',         'extra_roles' => json_encode(['tpmps']),'guru_id' => 1,    'is_active' => 1, 'created_at' => $now],
            ['id' => 11, 'username' => 'asesor',     'password_hash' => $pw, 'nama_lengkap' => 'Asesor BAN-PDM (Guest)',     'role' => 'asesor',         'extra_roles' => null,                  'guru_id' => null, 'is_active' => 1, 'created_at' => $now],
            ['id' => 12, 'username' => 'guru_rpl',   'password_hash' => $pw, 'nama_lengkap' => 'Siti Rohani, S.Kom.',        'role' => 'guru',           'extra_roles' => null,                  'guru_id' => 6,    'is_active' => 1, 'created_at' => $now],
        ]);

        // 7. Pengaturan Kartu & Presensi
        $this->db->table('kartu_pengaturan')->insert([
            'id'                => 1,
            'nama_sekolah'      => 'SMK NEGERI 1 MASBAGIK',
            'alamat_sekolah'    => 'Jl. Raya Masbagik - Selong, Masbagik Selatan, Lombok Timur, NTB',
            'kepala_sekolah'    => 'Makbuludin, S.Pd., M.Pd.',
            'nip_kepsek'        => '197005121998021001',
            'ketua_tpmps'       => 'Ahmad Hidayat, S.Kom.',
            'nip_tpmps'         => '198504102010011002',
            'masa_berlaku'      => 'Berlaku Selama Aktif',
            'catatan_belakang'  => 'Kartu ini merupakan identitas resmi warga SMKN 1 Masbagik untuk E-Presensi, Bengkel, dan Perpustakaan.',
            'default_code_mode' => 'both',
            'default_side_mode' => 'duplex',
        ]);

        $this->db->table('presensi_pengaturan')->insert([
            'id'                 => 1,
            'jam_masuk_mulai'    => '06:00',
            'jam_masuk_batas'    => '07:15',
            'jam_pulang_mulai'   => '14:00',
            'wa_provider'        => 'fonnte',
            'wa_api_url'         => 'https://api.fonnte.com/send',
            'wa_api_token'       => '',
            'wa_simulation_mode' => 1,
            'wa_sender_name'     => 'SIM SMKN 1 Masbagik',
        ]);

        // 8. Data Presensi Harian & Izin Contoh
        $this->db->table('presensi_harian')->insertBatch([
            ['id_tahun_ajaran' => 1, 'id_siswa' => 1, 'tanggal' => $today, 'jam_masuk' => '07:04', 'jam_pulang' => null,    'status' => 'Hadir',     'metode_scan' => 'usb_scanner', 'catatan' => 'Tepat waktu', 'created_at' => $now, 'updated_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 2, 'tanggal' => $today, 'jam_masuk' => '07:19', 'jam_pulang' => null,    'status' => 'Terlambat', 'metode_scan' => 'usb_scanner', 'catatan' => 'Telat 4 menit', 'created_at' => $now, 'updated_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 3, 'tanggal' => $today, 'jam_masuk' => '06:58', 'jam_pulang' => null,    'status' => 'Hadir',     'metode_scan' => 'usb_scanner', 'catatan' => 'Tepat waktu', 'created_at' => $now, 'updated_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 5, 'tanggal' => $today, 'jam_masuk' => '07:02', 'jam_pulang' => null,    'status' => 'Hadir',     'metode_scan' => 'kamera_hp',   'catatan' => 'Tepat waktu', 'created_at' => $now, 'updated_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 6, 'tanggal' => $today, 'jam_masuk' => '07:05', 'jam_pulang' => null,    'status' => 'Hadir',     'metode_scan' => 'usb_scanner', 'catatan' => 'Tepat waktu', 'created_at' => $now, 'updated_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 1, 'tanggal' => $yest,  'jam_masuk' => '07:01', 'jam_pulang' => '15:02', 'status' => 'Hadir',     'metode_scan' => 'usb_scanner', 'catatan' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 2, 'tanggal' => $yest,  'jam_masuk' => '07:10', 'jam_pulang' => '15:05', 'status' => 'Hadir',     'metode_scan' => 'usb_scanner', 'catatan' => null, 'created_at' => $now, 'updated_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 4, 'tanggal' => $yest,  'jam_masuk' => null,    'jam_pulang' => null,    'status' => 'Sakit',     'metode_scan' => 'izin_ortu',   'catatan' => 'Demam (surat disetujui)', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('presensi_izin')->insert([
            'id_tahun_ajaran' => 1,
            'id_siswa'        => 4,
            'jenis'           => 'Sakit',
            'tanggal_mulai'   => $today,
            'tanggal_selesai' => $today,
            'alasan'          => 'Demam tinggi, istirahat atas saran bidan desa.',
            'nama_pengaju'    => 'Zainal Abidin',
            'no_wa_pengaju'   => '081907200004',
            'status'          => 'pending',
            'created_at'      => $now,
        ]);

        // 9. Master Pelanggaran & Ambang E-BK
        $this->db->table('bk_master_pelanggaran')->insertBatch([
            ['id' => 1, 'kode' => 'PLG-R01',  'nama_pelanggaran' => 'Atribut seragam tidak lengkap',        'kategori' => 'Ringan', 'poin' => 5,  'is_system' => 0, 'is_active' => 1],
            ['id' => 2, 'kode' => 'PLG-R02',  'nama_pelanggaran' => 'Terlambat masuk gerbang > 15 menit',   'kategori' => 'Ringan', 'poin' => 5,  'is_system' => 0, 'is_active' => 1],
            ['id' => 3, 'kode' => 'BOLOS_JAM','nama_pelanggaran' => 'Bolos jam pelajaran (tercatat di gerbang)', 'kategori' => 'Sedang', 'poin' => 15, 'is_system' => 1, 'is_active' => 1],
            ['id' => 4, 'kode' => 'PLG-S02',  'nama_pelanggaran' => 'Menggunakan HP saat praktik bengkel',  'kategori' => 'Sedang', 'poin' => 15, 'is_system' => 0, 'is_active' => 1],
            ['id' => 5, 'kode' => 'PLG-B01',  'nama_pelanggaran' => 'Merokok di lingkungan sekolah',        'kategori' => 'Berat',  'poin' => 40, 'is_system' => 0, 'is_active' => 1],
            ['id' => 6, 'kode' => 'PLG-B02',  'nama_pelanggaran' => 'Perkelahian / perundungan',            'kategori' => 'Berat',  'poin' => 50, 'is_system' => 0, 'is_active' => 1],
        ]);

        $this->db->table('bk_aturan_ambang')->insertBatch([
            ['id' => 1, 'nama_ambang' => 'Ambang 1 (Peringatan & Koordinasi)', 'min_poin' => 25, 'tindakan' => 'WA otomatis Wali Kelas & Guru Wali', 'kirim_wa_wk_gw' => 1, 'wajib_konseling' => 0, 'wajib_surat_panggilan' => 0],
            ['id' => 2, 'nama_ambang' => 'Ambang 2 (Pembinaan Konseling BK)',  'min_poin' => 50, 'tindakan' => 'Wajib sesi konseling psikologis BK',  'kirim_wa_wk_gw' => 1, 'wajib_konseling' => 1, 'wajib_surat_panggilan' => 0],
            ['id' => 3, 'nama_ambang' => 'Ambang 3 (Panggilan Orang Tua)',     'min_poin' => 75, 'tindakan' => 'Terbitkan Surat Panggilan PDF + WA',  'kirim_wa_wk_gw' => 1, 'wajib_konseling' => 1, 'wajib_surat_panggilan' => 1],
        ]);

        $this->db->table('bk_template_surat')->insert([
            'id'           => 1,
            'kode'         => 'SP-ORTU',
            'judul'        => 'Surat Panggilan Orang Tua / Wali Siswa',
            'perihal'      => 'Undangan Koordinasi Pembinaan Kedisiplinan Peserta Didik',
            'isi_template' => 'Sehubungan dengan hasil pemantauan kedisiplinan dan akumulasi poin pelanggaran putra/putri Bapak/Ibu di SMKN 1 Masbagik, kami mengundang kehadiran Bapak/Ibu untuk berdiskusi dan mencari solusi pembinaan terbaik bersama Tim BK dan Wali Kelas.',
        ]);

        // Contoh pelanggaran (Lalu Rizky 80 poin valid -> siap surat panggilan; 1 pending validasi)
        $this->db->table('bk_pelanggaran')->insertBatch([
            [
                'id' => 1, 'id_tahun_ajaran' => 1, 'id_siswa' => 2, 'id_master_pelanggaran' => 5, 'tanggal' => $twoD,
                'kategori_snapshot' => 'Berat', 'poin_snapshot' => 40, 'kronologi' => 'Kedapatan merokok di belakang bengkel TKR saat jam istirahat.',
                'pelapor_user_id' => 7, 'pelapor_nama_snapshot' => 'Ahmad Hidayat, S.Kom.', 'sumber' => 'lapor_guru',
                'status_validasi' => 'valid', 'status_penanganan' => 'dalam_pembinaan', 'created_at' => $now,
            ],
            [
                'id' => 2, 'id_tahun_ajaran' => 1, 'id_siswa' => 2, 'id_master_pelanggaran' => 5, 'tanggal' => $yest,
                'kategori_snapshot' => 'Berat', 'poin_snapshot' => 40, 'kronologi' => 'Mengulangi pelanggaran merokok di area parkir belakang.',
                'pelapor_user_id' => 5, 'pelapor_nama_snapshot' => 'Lalu Herman, S.Pd.', 'sumber' => 'lapor_guru',
                'status_validasi' => 'valid', 'status_penanganan' => 'dalam_pembinaan', 'created_at' => $now,
            ],
            [
                'id' => 3, 'id_tahun_ajaran' => 1, 'id_siswa' => 3, 'id_master_pelanggaran' => 4, 'tanggal' => $today,
                'kategori_snapshot' => 'Sedang', 'poin_snapshot' => 15, 'kronologi' => 'Bermain gim di HP saat praktikum instalasi jaringan.',
                'pelapor_user_id' => 3, 'pelapor_nama_snapshot' => 'Satriawan, S.Kom.', 'sumber' => 'lapor_guru',
                'status_validasi' => 'pending', 'status_penanganan' => 'belum', 'created_at' => $now,
            ],
        ]);

        $this->db->table('bk_log_validasi')->insertBatch([
            ['id_pelanggaran' => 1, 'validator_user_id' => 6, 'validator_role' => 'bk', 'keputusan' => 'valid', 'catatan_audit' => 'Terverifikasi bersama Wali Kelas XI TKJ 1 dan siswa mengakui.', 'created_at' => $now],
            ['id_pelanggaran' => 2, 'validator_user_id' => 5, 'validator_role' => 'kesiswaan', 'keputusan' => 'valid', 'catatan_audit' => 'Terverifikasi saksi petugas piket; naik ke Ambang 3.', 'created_at' => $now],
        ]);

        $this->db->table('bk_log_eskalasi')->insertBatch([
            ['id_tahun_ajaran' => 1, 'id_siswa' => 2, 'id_aturan_ambang' => 1, 'total_poin_saat_eskalasi' => 40, 'status' => 'ditindaklanjuti', 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 2, 'id_aturan_ambang' => 2, 'total_poin_saat_eskalasi' => 80, 'status' => 'ditindaklanjuti', 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 2, 'id_aturan_ambang' => 3, 'total_poin_saat_eskalasi' => 80, 'status' => 'terbuka', 'created_at' => $now],
        ]);

        $this->db->table('bk_konseling')->insert([
            'id_tahun_ajaran'           => 1,
            'id_siswa'                  => 2,
            'id_pelanggaran'            => 1,
            'tanggal'                   => $yest,
            'topik'                     => 'Pembinaan Kebiasaan & Lingkungan Pertemanan',
            'catatan_privat_psikologis' => 'RAHASIA BK: Siswa menyampaikan tekanan pergaulan luar sekolah dan kurang pengawasan sore hari. Bersedia ikut kontrak perilaku positif.',
            'tindak_lanjut'             => 'Koordinasi orang tua untuk pendampingan rumah dan jadwal kontrol mingguan.',
            'status'                    => 'selesai',
            'bk_user_id'                => 6,
            'created_at'                => $now,
        ]);

        $this->db->table('bk_prestasi')->insertBatch([
            ['id_tahun_ajaran' => 1, 'id_siswa' => 1, 'nama_prestasi' => 'Juara 1 LKS IT Network Systems Administration Provinsi NTB', 'tingkat' => 'Provinsi', 'peringkat' => 'Juara 1', 'tanggal' => $twoD, 'poin_apresiasi' => 40, 'status_verifikasi' => 'terverifikasi', 'input_by' => 3, 'verified_by' => 5, 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 5, 'nama_prestasi' => 'Juara 2 Web Technologies LKS Kabupaten Lombok Timur',        'tingkat' => 'Kabupaten','peringkat' => 'Juara 2', 'tanggal' => $yest, 'poin_apresiasi' => 25, 'status_verifikasi' => 'terverifikasi', 'input_by' => 12,'verified_by' => 5, 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_siswa' => 2, 'nama_prestasi' => 'Partisipasi Tim Futsal Pelajar SMKN 1 Masbagik',               'tingkat' => 'Sekolah',  'peringkat' => 'Finalis', 'tanggal' => $twoD, 'poin_apresiasi' => 10, 'status_verifikasi' => 'terverifikasi', 'input_by' => 5, 'verified_by' => 5, 'created_at' => $now],
        ]);

        // 10. Sarpras Bengkel & Perpustakaan
        $this->db->table('aset_unit')->insertBatch([
            ['id' => 1, 'kode_unit' => 'BKL-TKJ', 'nama_unit' => 'Bengkel TKJ',     'jenis' => 'bengkel',      'penanggung_jawab' => 'Satriawan, S.Kom.'],
            ['id' => 2, 'kode_unit' => 'BKL-TKR', 'nama_unit' => 'Bengkel TKR',     'jenis' => 'bengkel',      'penanggung_jawab' => 'Muhammad Iqbal, S.T.'],
            ['id' => 3, 'kode_unit' => 'SRP-UMM', 'nama_unit' => 'Kantor Sarana',   'jenis' => 'sarpras',      'penanggung_jawab' => 'Muhammad Iqbal, S.T.'],
            ['id' => 4, 'kode_unit' => 'PERPUS',  'nama_unit' => 'Perpustakaan',    'jenis' => 'perpustakaan', 'penanggung_jawab' => 'Laila Fitriani, S.IP.'],
        ]);

        $this->db->table('aset_barang')->insertBatch([
            ['id' => 1, 'id_unit' => 1, 'kode_barcode' => 'INV-TKJ-014', 'nama_barang' => 'MikroTik RB750Gr3 Hex',          'kategori' => 'Router',       'stok_total' => 10, 'stok_tersedia' => 9,  'kondisi_baik' => 10, 'lokasi_rak' => 'Rak Lab TKJ A1', 'created_at' => $now],
            ['id' => 2, 'id_unit' => 1, 'kode_barcode' => 'INV-TKJ-022', 'nama_barang' => 'Tang Crimping RJ45 Pro',         'kategori' => 'Hand Tools',   'stok_total' => 15, 'stok_tersedia' => 14, 'kondisi_baik' => 15, 'lokasi_rak' => 'Rak Lab TKJ A2', 'created_at' => $now],
            ['id' => 3, 'id_unit' => 2, 'kode_barcode' => 'INV-TKR-008', 'nama_barang' => 'OBD2 Diagnostic Scanner',        'kategori' => 'Diagnostik',   'stok_total' => 4,  'stok_tersedia' => 4,  'kondisi_baik' => 4,  'lokasi_rak' => 'Lemari TKR B1',  'created_at' => $now],
            ['id' => 4, 'id_unit' => 3, 'kode_barcode' => 'INV-SRP-003', 'nama_barang' => 'Proyektor Epson EB-X500',        'kategori' => 'Multimedia',   'stok_total' => 6,  'stok_tersedia' => 6,  'kondisi_baik' => 6,  'lokasi_rak' => 'Kantor Sarana',  'created_at' => $now],
            ['id' => 5, 'id_unit' => 4, 'kode_barcode' => 'BUKU-0421',   'nama_barang' => 'Administrasi Infrastruktur Jaringan SMK XI', 'kategori' => 'Buku Teks', 'stok_total' => 25, 'stok_tersedia' => 24, 'kondisi_baik' => 25, 'lokasi_rak' => 'Rak 004 TI', 'created_at' => $now],
            ['id' => 6, 'id_unit' => 4, 'kode_barcode' => 'BUKU-0488',   'nama_barang' => 'Pemrograman Web & Perangkat Bergerak',     'kategori' => 'Buku Teks', 'stok_total' => 20, 'stok_tersedia' => 20, 'kondisi_baik' => 20, 'lokasi_rak' => 'Rak 005 RPL', 'created_at' => $now],
        ]);

        $this->db->table('sirkulasi_peminjaman')->insertBatch([
            ['id' => 1, 'id_tahun_ajaran' => 1, 'kode_transaksi' => 'PINJAM-20261229-001', 'peminjam_tipe' => 'siswa', 'peminjam_id' => 1, 'peminjam_kode' => '2026001', 'peminjam_nama' => 'Baiq Aulia Rahma', 'peminjam_unit' => 'XI TKJ 1', 'id_unit' => 1, 'tanggal_pinjam' => $now, 'batas_kembali' => date('Y-m-d 15:00:00'), 'status' => 'dipinjam', 'officer_user_id' => 8],
            ['id' => 2, 'id_tahun_ajaran' => 1, 'kode_transaksi' => 'PERPUS-20261229-002', 'peminjam_tipe' => 'siswa', 'peminjam_id' => 1, 'peminjam_kode' => '2026001', 'peminjam_nama' => 'Baiq Aulia Rahma', 'peminjam_unit' => 'XI TKJ 1', 'id_unit' => 4, 'tanggal_pinjam' => $now, 'batas_kembali' => date('Y-m-d 15:00:00', strtotime('+7 days')), 'status' => 'dipinjam', 'officer_user_id' => 9],
        ]);

        $this->db->table('sirkulasi_detail')->insertBatch([
            ['id_peminjaman' => 1, 'id_barang' => 1, 'kode_barcode' => 'INV-TKJ-014', 'nama_barang' => 'MikroTik RB750Gr3 Hex', 'qty' => 1, 'status_kembali' => 'dipinjam'],
            ['id_peminjaman' => 1, 'id_barang' => 2, 'kode_barcode' => 'INV-TKJ-022', 'nama_barang' => 'Tang Crimping RJ45 Pro', 'qty' => 1, 'status_kembali' => 'dipinjam'],
            ['id_peminjaman' => 2, 'id_barang' => 5, 'kode_barcode' => 'BUKU-0421',   'nama_barang' => 'Administrasi Infrastruktur Jaringan SMK XI', 'qty' => 1, 'status_kembali' => 'dipinjam'],
        ]);

        // 11. SIAKAD Slot Jam, Mapel, Jadwal, Perangkat Ajar, Jurnal, Supervisi
        $this->db->table('siakad_slot_jam')->insertBatch([
            ['id' => 1, 'jam_ke' => 1, 'jam_mulai' => '07:15', 'jam_selesai' => '08:00', 'keterangan' => 'Jam ke-1', 'is_istirahat' => 0],
            ['id' => 2, 'jam_ke' => 2, 'jam_mulai' => '08:00', 'jam_selesai' => '08:45', 'keterangan' => 'Jam ke-2', 'is_istirahat' => 0],
            ['id' => 3, 'jam_ke' => 3, 'jam_mulai' => '08:45', 'jam_selesai' => '09:30', 'keterangan' => 'Jam ke-3', 'is_istirahat' => 0],
            ['id' => 4, 'jam_ke' => 4, 'jam_mulai' => '09:45', 'jam_selesai' => '10:30', 'keterangan' => 'Jam ke-4', 'is_istirahat' => 0],
            ['id' => 5, 'jam_ke' => 5, 'jam_mulai' => '10:30', 'jam_selesai' => '11:15', 'keterangan' => 'Jam ke-5', 'is_istirahat' => 0],
            ['id' => 6, 'jam_ke' => 6, 'jam_mulai' => '11:15', 'jam_selesai' => '12:00', 'keterangan' => 'Jam ke-6', 'is_istirahat' => 0],
        ]);

        $this->db->table('siakad_mapel')->insertBatch([
            ['id' => 1, 'kode_mapel' => 'TKJ-AIJ', 'nama_mapel' => 'Administrasi Infrastruktur Jaringan', 'kelompok' => 'Kejuruan', 'id_jurusan' => 1],
            ['id' => 2, 'kode_mapel' => 'RPL-PWB', 'nama_mapel' => 'Pemrograman Web & Basis Data',        'kelompok' => 'Kejuruan', 'id_jurusan' => 2],
            ['id' => 3, 'kode_mapel' => 'TKR-PMS', 'nama_mapel' => 'Pemeliharaan Mesin Kendaraan Ringan', 'kelompok' => 'Kejuruan', 'id_jurusan' => 3],
            ['id' => 4, 'kode_mapel' => 'UMM-MTK', 'nama_mapel' => 'Matematika Terapan SMK',              'kelompok' => 'Umum',     'id_jurusan' => null],
        ]);

        $dow = (int) date('N');
        if ($dow > 6) {
            $dow = 1;
        }
        $this->db->table('siakad_jadwal')->insertBatch([
            ['id' => 1, 'id_tahun_ajaran' => 1, 'hari' => $dow, 'id_slot_mulai' => 1, 'id_slot_selesai' => 4, 'id_rombel' => 1, 'id_mapel' => 1, 'id_guru' => 5, 'ruang_bengkel' => 'Lab TKJ 1'],
            ['id' => 2, 'id_tahun_ajaran' => 1, 'hari' => $dow, 'id_slot_mulai' => 5, 'id_slot_selesai' => 6, 'id_rombel' => 2, 'id_mapel' => 2, 'id_guru' => 6, 'ruang_bengkel' => 'Lab RPL 1'],
            ['id' => 3, 'id_tahun_ajaran' => 1, 'hari' => $dow, 'id_slot_mulai' => 1, 'id_slot_selesai' => 3, 'id_rombel' => 3, 'id_mapel' => 3, 'id_guru' => 7, 'ruang_bengkel' => 'Bengkel TKR'],
            ['id' => 4, 'id_tahun_ajaran' => 1, 'hari' => $dow, 'id_slot_mulai' => 4, 'id_slot_selesai' => 5, 'id_rombel' => 4, 'id_mapel' => 4, 'id_guru' => 8, 'ruang_bengkel' => 'Ruang Teori 04'],
        ]);

        $this->db->table('siakad_perangkat_ajar')->insertBatch([
            ['id_tahun_ajaran' => 1, 'id_guru' => 5, 'id_mapel' => 1, 'tingkat' => 'XI', 'jenis' => 'Modul Ajar', 'judul' => 'Modul Ajar Routing & NAT MikroTik Kelas XI', 'status_validasi' => 'disetujui', 'validated_by' => 7, 'validated_at' => $now, 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_guru' => 6, 'id_mapel' => 2, 'tingkat' => 'XI', 'jenis' => 'ATP',        'judul' => 'Alur Tujuan Pembelajaran Pemrograman Web CI4', 'status_validasi' => 'disetujui', 'validated_by' => 7, 'validated_at' => $now, 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_guru' => 7, 'id_mapel' => 3, 'tingkat' => 'XI', 'jenis' => 'CP',         'judul' => 'Capaian Pembelajaran Sistem EFI & OBD2', 'status_validasi' => 'pending',   'validated_by' => null, 'validated_at' => null, 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_guru' => 8, 'id_mapel' => 4, 'tingkat' => 'X',  'jenis' => 'Prota',      'judul' => 'Program Tahunan Matematika Terapan X', 'status_validasi' => 'disetujui', 'validated_by' => 7, 'validated_at' => $now, 'created_at' => $now],
        ]);

        $this->db->table('siakad_jurnal')->insert([
            'id' => 1, 'id_tahun_ajaran' => 1, 'id_jadwal' => 1, 'tanggal' => $today, 'id_guru_pengisi' => 5,
            'materi_atp' => 'Konfigurasi DHCP Server, DNS & NAT Masquerade MikroTik RB750Gr3',
            'catatan_kbm' => 'Praktikum berjalan lancar, 1 siswa perlu pendampingan konfigurasi gateway.',
            'is_inval' => 0, 'is_locked' => 0, 'created_at' => $now,
        ]);

        $this->db->table('siakad_presensi_mapel')->insertBatch([
            ['id_jurnal' => 1, 'id_siswa' => 1, 'status_gerbang' => 'Hadir',     'jam_gerbang' => '07:04', 'status_mapel' => 'Hadir', 'sent_to_bk' => 0],
            ['id_jurnal' => 1, 'id_siswa' => 2, 'status_gerbang' => 'Terlambat', 'jam_gerbang' => '07:19', 'status_mapel' => 'Hadir', 'sent_to_bk' => 0],
            ['id_jurnal' => 1, 'id_siswa' => 3, 'status_gerbang' => 'Hadir',     'jam_gerbang' => '06:58', 'status_mapel' => 'Hadir', 'sent_to_bk' => 0],
        ]);

        $this->db->table('siakad_supervisi')->insert([
            'id_tahun_ajaran' => 1, 'id_guru' => 5, 'id_mapel' => 1, 'id_rombel' => 1, 'tanggal' => $yest,
            'skor_perencanaan' => 92, 'skor_pelaksanaan' => 90, 'skor_asesmen' => 88, 'skor_akhir' => 90.00,
            'predikat' => 'Amat Baik', 'rekomendasi' => 'Pertahankan metode praktikum berbasis studi kasus industri jaringan.',
            'supervisor_user_id' => 7, 'created_at' => $now,
        ]);

        // 12. Antrean WA Outbox
        $this->db->table('wa_outbox')->insertBatch([
            ['tujuan' => '081907200001', 'nama_penerima' => 'H. Lalu Rahmat',     'kategori' => 'presensi_masuk',    'pesan' => '[SMKN 1 Masbagik] Baiq Aulia Rahma (XI TKJ 1) tercatat MASUK pukul 07:04 WITA (Tepat Waktu).', 'status' => 'sent', 'attempts' => 1, 'sent_at' => $now, 'created_at' => $now],
            ['tujuan' => '081907200002', 'nama_penerima' => 'Lalu Darmawan',      'kategori' => 'presensi_masuk',    'pesan' => '[SMKN 1 Masbagik] Lalu Rizky Pratama (XI TKJ 1) tercatat MASUK pukul 07:19 WITA (Terlambat).', 'status' => 'sent', 'attempts' => 1, 'sent_at' => $now, 'created_at' => $now],
            ['tujuan' => '081907100004', 'nama_penerima' => 'Baiq Nurul Aini',    'kategori' => 'bk_pelanggaran_berat', 'pesan' => '[ALERT BERAT] Lalu Rizky Pratama (XI TKJ 1) dilaporkan merokok oleh Ahmad Hidayat, S.Kom. Mohon segera validasi di /bk/validasi.', 'status' => 'sent', 'attempts' => 1, 'sent_at' => $now, 'created_at' => $now],
            ['tujuan' => '081907100005', 'nama_penerima' => 'Satriawan, S.Kom.',  'kategori' => 'izin_ortu',         'pesan' => '[Portal Izin] Pengajuan Sakit a.n Nadia Putri Lestari (XI TKJ 1) menunggu validasi Wali Kelas.', 'status' => 'pending', 'attempts' => 0, 'sent_at' => null, 'created_at' => $now],
        ]);

        // 13. Portal SPMI — 4 Komponen BAN-PDM & Siklus PPEPP
        $this->db->table('spmi_standar')->insertBatch([
            ['id' => 1, 'id_tahun_ajaran' => 1, 'komponen' => 'K1', 'kode_standar' => 'STD-K1', 'nama_standar' => 'Kinerja Pendidik dalam Pengelolaan Pembelajaran', 'target_mutu' => '≥ 85% perangkat ajar & jurnal harian terverifikasi', 'deskripsi' => 'Mengukur konsistensi perencanaan, pelaksanaan KBM, dan supervisi akademik.'],
            ['id' => 2, 'id_tahun_ajaran' => 1, 'komponen' => 'K2', 'kode_standar' => 'STD-K2', 'nama_standar' => 'Kepemimpinan Kepala Sekolah & Pengelolaan Sarpras SMK', 'target_mutu' => '≥ 75% utilisasi bengkel/perpustakaan & 100% dokumen kebijakan KSP/SK/SOP', 'deskripsi' => 'Membuktikan utilisasi nyata alat praktik dan tata kelola kebijakan sekolah.'],
            ['id' => 3, 'id_tahun_ajaran' => 1, 'komponen' => 'K3', 'kode_standar' => 'STD-K3', 'nama_standar' => 'Iklim Lingkungan Belajar Aman, Disiplin & Humanis', 'target_mutu' => '≥ 90% disiplin kehadiran & 100% kasus BK tertangani teraudit', 'deskripsi' => 'Mengukur budaya disiplin gerbang, kemitraan WA orang tua, dan pembinaan BK.'],
            ['id' => 4, 'id_tahun_ajaran' => 1, 'komponen' => 'K4', 'kode_standar' => 'STD-K4', 'nama_standar' => 'Kompetensi & Hasil Belajar / Prestasi Peserta Didik', 'target_mutu' => 'Minimal 3 prestasi terverifikasi per semester', 'deskripsi' => 'Mengukur capaian lomba LKS, kompetensi keahlian, dan apresiasi bakat siswa.'],
        ]);

        $this->db->table('spmi_indikator')->insertBatch([
            ['id' => 1, 'id_standar' => 1, 'kode_indikator' => 'K1.01', 'nama_indikator' => 'Perangkat Ajar & Jurnal Mengajar Guru', 'target_nilai' => 85.00, 'satuan' => '%',    'metric_key' => 'siakad_jurnal_perangkat_rate', 'tipe_bukti' => 'live_query'],
            ['id' => 2, 'id_standar' => 2, 'kode_indikator' => 'K2.01', 'nama_indikator' => 'Utilisasi Bengkel Jurusan & Perpustakaan', 'target_nilai' => 50.00, 'satuan' => '%', 'metric_key' => 'sarpras_utilisasi_rate',       'tipe_bukti' => 'live_query'],
            ['id' => 3, 'id_standar' => 2, 'kode_indikator' => 'K2.02', 'nama_indikator' => 'Dokumen Kebijakan KSP, SK & SOP Mutu',   'target_nilai' => 4.00,  'satuan' => 'File', 'metric_key' => 'spmi_dokumen_count',         'tipe_bukti' => 'dokumen_statis'],
            ['id' => 4, 'id_standar' => 3, 'kode_indikator' => 'K3.01', 'nama_indikator' => 'Disiplin Kehadiran, WA Ortu & Penanganan BK', 'target_nilai' => 90.00, 'satuan' => '%', 'metric_key' => 'presensi_disiplin_rate',     'tipe_bukti' => 'live_query'],
            ['id' => 5, 'id_standar' => 3, 'kode_indikator' => 'K3.02', 'nama_indikator' => 'Penanganan Kasus Kedisiplinan & E-BK Teraudit', 'target_nilai' => 95.00, 'satuan' => '%', 'metric_key' => 'bk_penanganan_rate',     'tipe_bukti' => 'live_query'],
            ['id' => 6, 'id_standar' => 4, 'kode_indikator' => 'K4.01', 'nama_indikator' => 'Prestasi & Piagam Siswa Terverifikasi',  'target_nilai' => 3.00,  'satuan' => 'Lmb',  'metric_key' => 'bk_prestasi_count',           'tipe_bukti' => 'galeri'],
        ]);

        $this->db->table('spmi_dokumen_bukti')->insertBatch([
            ['id_tahun_ajaran' => 1, 'id_indikator' => 3, 'kategori' => 'KSP', 'judul_dokumen' => 'Kurikulum Satuan Pendidikan (KSP) SMKN 1 Masbagik 2026/2027', 'nomor_dokumen' => '421.5/012/SMKN1-MBG/2026', 'status' => 'disahkan', 'uploaded_by' => 7, 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_indikator' => 3, 'kategori' => 'SK',  'judul_dokumen' => 'SK Tim Penjaminan Mutu Pendidikan Sekolah (TPMPS)',            'nomor_dokumen' => '421.5/019/SMKN1-MBG/2026', 'status' => 'disahkan', 'uploaded_by' => 10,'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_indikator' => 3, 'kategori' => 'SOP', 'judul_dokumen' => 'SOP E-Presensi Gerbang, Izin Orang Tua & E-BK Humanis',        'nomor_dokumen' => 'SOP-MUTU-01/2026',         'status' => 'disahkan', 'uploaded_by' => 7, 'created_at' => $now],
            ['id_tahun_ajaran' => 1, 'id_indikator' => 3, 'kategori' => 'SOP', 'judul_dokumen' => 'SOP Sirkulasi Double-Scan Bengkel Praktik & Perpustakaan',     'nomor_dokumen' => 'SOP-MUTU-02/2026',         'status' => 'disahkan', 'uploaded_by' => 8, 'created_at' => $now],
        ]);

        $this->db->table('spmi_audit_tindak_lanjut')->insertBatch([
            [
                'id_tahun_ajaran' => 1, 'id_indikator' => 1, 'tahap' => 'AMI',
                'realisasi_snapshot' => 75.00, 'target_snapshot' => 85.00,
                'temuan' => 'Masih terdapat 1 perangkat ajar CP yang belum divalidasi dan 3 jadwal harian belum terisi jurnal.',
                'rencana_tindak_lanjut' => 'Waka Kurikulum mengaktifkan notifikasi WA pengingat revisi perangkat ajar dan monitoring jam kosong.',
                'pic_nama' => 'Ahmad Hidayat, S.Kom.', 'tenggat' => date('Y-m-d', strtotime('+14 days')),
                'status' => 'proses', 'disahkan_kepsek' => 1, 'disahkan_at' => $now, 'created_at' => $now,
            ],
            [
                'id_tahun_ajaran' => 1, 'id_indikator' => 5, 'tahap' => 'RTL',
                'realisasi_snapshot' => 100.00, 'target_snapshot' => 95.00,
                'temuan' => 'Seluruh pelanggaran valid telah memiliki catatan audit dan sesi pembinaan BK; 1 siswa melewati ambang 75 poin.',
                'rencana_tindak_lanjut' => 'Terbitkan Surat Panggilan Orang Tua PDF dan jadwalkan konferensi kasus bersama Wali Kelas & Guru Wali.',
                'pic_nama' => 'Baiq Nurul Aini, S.Pd.', 'tenggat' => date('Y-m-d', strtotime('+7 days')),
                'status' => 'proses', 'disahkan_kepsek' => 1, 'disahkan_at' => $now, 'created_at' => $now,
            ],
        ]);
    }
}
