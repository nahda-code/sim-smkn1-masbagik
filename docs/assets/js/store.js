/* ==========================================================================
   SIM SMKN 1 Masbagik — Interactive Client-Side Store (GitHub Pages Demo)
   ========================================================================== */
(function (global) {
  'use strict';

  const STORAGE_KEY = 'sim_smkn1_masbagik_demo_v1';
  const today = new Date().toISOString().slice(0, 10);

  function createSeed() {
    return {
      taActive: '2026/2027 (Ganjil)',
      role: 'admin',
      rolesMeta: {
        admin:          { label: 'Admin / Operator',        name: 'Satriawan (Admin)',       badge: 'sim-badge-indigo',  initials: 'SA', username: 'admin' },
        waka_kurikulum: { label: 'Waka Kurikulum & TPMPS',  name: 'Ahmad Hidayat, S.Kom.',   badge: 'sim-badge-indigo',  initials: 'AH', guruId: 2, username: 'kurikulum' },
        guru:           { label: 'Guru Mapel RPL',          name: 'Siti Rohani, S.Kom.',     badge: 'sim-badge-emerald', initials: 'SR', guruId: 6, guruName: 'Siti Rohani, S.Kom.', username: 'guru_rpl' },
        wali_kelas:     { label: 'Wali Kelas XI TKJ 1',     name: 'Satriawan, S.Kom.',       badge: 'sim-badge-indigo',  initials: 'SS', rombelId: 1, guruId: 5, guruName: 'Satriawan, S.Kom.', username: 'wk_tkj1' },
        guru_wali:      { label: 'Guru Wali Lintas Kelas',  name: 'Rina Kartika, S.Pd.',     badge: 'sim-badge-slate',   initials: 'RK', guruId: 8, guruName: 'Rina Kartika, S.Pd.', username: 'guru_wali1' },
        piket:          { label: 'Petugas Piket',           name: 'Hendra Wijaya, A.Md.',    badge: 'sim-badge-emerald', initials: 'HW', username: 'piket' },
        kesiswaan:      { label: 'Waka Kesiswaan',          name: 'Lalu Herman, S.Pd.',      badge: 'sim-badge-amber',   initials: 'LH', guruId: 3, username: 'kesiswaan' },
        bk:             { label: 'Guru BK (Privat)',        name: 'Baiq Nurul Aini, S.Pd.',  badge: 'sim-badge-rose',    initials: 'BN', guruId: 4, username: 'bk' },
        sarpras:        { label: 'Sarpras Bengkel',         name: 'Muhammad Iqbal, S.T.',    badge: 'sim-badge-amber',   initials: 'MI', guruId: 7, username: 'sarpras' },
        perpus:         { label: 'Perpustakaan',            name: 'Laila Fitriani, S.IP.',   badge: 'sim-badge-emerald', initials: 'LF', guruId: 10, username: 'perpus' },
        kepsek:         { label: 'Kepala Sekolah',          name: 'Makbuludin, S.Pd., M.Pd.',badge: 'sim-badge-indigo',  initials: 'MK', guruId: 1, username: 'kepsek' },
        asesor:         { label: 'Asesor BAN-PDM (Guest)',  name: 'Asesor Visitasi',         badge: 'sim-badge-slate',   initials: 'AS', username: 'asesor' },
      },
      rombels: [
        { id: 1, nama: 'XI TKJ 1', tingkat: 'XI', jurusan: 'Teknik Komputer & Jaringan', wali: 'Satriawan, S.Kom.' },
        { id: 2, nama: 'XI RPL 1', tingkat: 'XI', jurusan: 'Rekayasa Perangkat Lunak',   wali: 'Siti Rohani, S.Kom.' },
        { id: 3, nama: 'XI TKR 1', tingkat: 'XI', jurusan: 'Teknik Kendaraan Ringan',    wali: 'Muhammad Iqbal, S.T.' },
        { id: 4, nama: 'X KLN 1',  tingkat: 'X',  jurusan: 'Kuliner',                    wali: 'Rina Kartika, S.Pd.' },
      ],
      gurus: [
        { id: 1, nip: '197005121998021001', nama: 'Makbuludin, S.Pd., M.Pd.', jenis: 'Guru', jabatan: 'Kepala Sekolah',        no_wa: '081907100001' },
        { id: 2, nip: '198504102010011002', nama: 'Ahmad Hidayat, S.Kom.',    jenis: 'Guru', jabatan: 'Waka Kurikulum',        no_wa: '081907100002' },
        { id: 3, nip: '198709142011011003', nama: 'Lalu Herman, S.Pd.',       jenis: 'Guru', jabatan: 'Waka Kesiswaan',        no_wa: '081907100003' },
        { id: 4, nip: '199003212015032004', nama: 'Baiq Nurul Aini, S.Pd.',   jenis: 'Guru', jabatan: 'Koordinator Guru BK',   no_wa: '081907100004' },
        { id: 5, nip: '199312312019031005', nama: 'Satriawan, S.Kom.',        jenis: 'Guru', jabatan: 'Guru TKJ / Wali Kelas', no_wa: '081907100005' },
        { id: 6, nip: '199207182019032006', nama: 'Siti Rohani, S.Kom.',      jenis: 'Guru', jabatan: 'Guru RPL / Wali Kelas', no_wa: '081907100006' },
        { id: 7, nip: '198811052014021007', nama: 'Muhammad Iqbal, S.T.',     jenis: 'Guru', jabatan: 'Kepala Bengkel TKR',    no_wa: '081907100007' },
        { id: 8, nip: '199106222018012008', nama: 'Rina Kartika, S.Pd.',      jenis: 'Guru', jabatan: 'Guru Mapel / Guru Wali',no_wa: '081907100008' },
        { id: 9, nip: '199408112020121009', nama: 'Hendra Wijaya, A.Md.',     jenis: 'Staf', jabatan: 'Petugas Piket & TU',    no_wa: '081907100009' },
        { id: 10,nip: '199501192022032010', nama: 'Laila Fitriani, S.IP.',    jenis: 'Staf', jabatan: 'Pustakawan',            no_wa: '081907100010' },
      ],
      siswas: [
        { id: 1,  nis: '2026001', nisn: '0091000001', nama: 'Baiq Aulia Rahma',    jk: 'P', tgl_lahir: '2009-04-12', id_rombel: 1, rombel: 'XI TKJ 1', jurusan: 'Teknik Komputer & Jaringan', guru_wali: 'Rina Kartika, S.Pd.', id_guru_wali: 8, ortu: 'H. Lalu Rahmat', no_wa: '081907200001', pkl: false },
        { id: 2,  nis: '2026002', nisn: '0091000002', nama: 'Lalu Rizky Pratama',  jk: 'L', tgl_lahir: '2009-06-20', id_rombel: 1, rombel: 'XI TKJ 1', jurusan: 'Teknik Komputer & Jaringan', guru_wali: 'Rina Kartika, S.Pd.', id_guru_wali: 8, ortu: 'Lalu Darmawan',  no_wa: '081907200002', pkl: false },
        { id: 3,  nis: '2026003', nisn: '0091000003', nama: 'M. Fajar Ramadhan',   jk: 'L', tgl_lahir: '2009-08-15', id_rombel: 1, rombel: 'XI TKJ 1', jurusan: 'Teknik Komputer & Jaringan', guru_wali: 'Satriawan, S.Kom.',   id_guru_wali: 5, ortu: 'Samsul Hadi',    no_wa: '081907200003', pkl: false },
        { id: 4,  nis: '2026004', nisn: '0091000004', nama: 'Nadia Putri Lestari', jk: 'P', tgl_lahir: '2009-02-10', id_rombel: 1, rombel: 'XI TKJ 1', jurusan: 'Teknik Komputer & Jaringan', guru_wali: 'Satriawan, S.Kom.',   id_guru_wali: 5, ortu: 'Zainal Abidin',  no_wa: '081907200004', pkl: false },
        { id: 5,  nis: '2026005', nisn: '0091000005', nama: 'Ahmad Dani Saputra',  jk: 'L', tgl_lahir: '2009-11-03', id_rombel: 2, rombel: 'XI RPL 1', jurusan: 'Rekayasa Perangkat Lunak',   guru_wali: 'Rina Kartika, S.Pd.', id_guru_wali: 8, ortu: 'H. Munir',       no_wa: '081907200005', pkl: false },
        { id: 6,  nis: '2026006', nisn: '0091000006', nama: 'Siti Aminah Zahra',   jk: 'P', tgl_lahir: '2009-05-18', id_rombel: 2, rombel: 'XI RPL 1', jurusan: 'Rekayasa Perangkat Lunak',   guru_wali: 'Siti Rohani, S.Kom.', id_guru_wali: 6, ortu: 'Abdul Majid',    no_wa: '081907200006', pkl: false },
        { id: 7,  nis: '2026007', nisn: '0091000007', nama: 'Yoga Pratama Putra',  jk: 'L', tgl_lahir: '2009-03-14', id_rombel: 3, rombel: 'XI TKR 1', jurusan: 'Teknik Kendaraan Ringan',    guru_wali: 'Muhammad Iqbal, S.T.',id_guru_wali: 7, ortu: 'Suhardi',        no_wa: '081907200009', pkl: false },
        { id: 8,  nis: '2026008', nisn: '0091000008', nama: 'Fitria Handayani',    jk: 'P', tgl_lahir: '2010-01-22', id_rombel: 4, rombel: 'X KLN 1',  jurusan: 'Kuliner',                    guru_wali: 'Rina Kartika, S.Pd.', id_guru_wali: 8, ortu: 'Hasan Basri',    no_wa: '081907200011', pkl: false },
      ],
      presensi: [
        { id: 1, id_siswa: 1, tanggal: today, jam_masuk: '07:04', jam_pulang: '', status: 'Hadir',     metode: 'usb_scanner' },
        { id: 2, id_siswa: 2, tanggal: today, jam_masuk: '07:19', jam_pulang: '', status: 'Terlambat', metode: 'usb_scanner' },
        { id: 3, id_siswa: 3, tanggal: today, jam_masuk: '06:58', jam_pulang: '', status: 'Hadir',     metode: 'usb_scanner' },
        { id: 4, id_siswa: 5, tanggal: today, jam_masuk: '07:02', jam_pulang: '', status: 'Hadir',     metode: 'kamera_hp' },
        { id: 5, id_siswa: 6, tanggal: today, jam_masuk: '07:05', jam_pulang: '', status: 'Hadir',     metode: 'usb_scanner' },
      ],
      izins: [
        { id: 1, id_siswa: 4, jenis: 'Sakit', mulai: today, selesai: today, alasan: 'Demam tinggi, istirahat atas saran bidan desa.', pengaju: 'Zainal Abidin', wa: '081907200004', status: 'pending', catatan: '' },
      ],
      masterPelanggaran: [
        { id: 1, kode: 'PLG-R01',  nama: 'Atribut seragam tidak lengkap',        kategori: 'Ringan', poin: 5 },
        { id: 2, kode: 'BOLOS_JAM',nama: 'Bolos jam pelajaran (tercatat gerbang)',kategori: 'Sedang', poin: 15 },
        { id: 3, kode: 'PLG-S02',  nama: 'Bermain HP saat praktikum bengkel',    kategori: 'Sedang', poin: 15 },
        { id: 4, kode: 'PLG-B01',  nama: 'Merokok di lingkungan sekolah',        kategori: 'Berat',  poin: 40 },
        { id: 5, kode: 'PLG-B02',  nama: 'Perkelahian / perundungan',            kategori: 'Berat',  poin: 50 },
      ],
      pelanggarans: [
        { id: 1, id_siswa: 2, id_master: 4, tanggal: today, kategori: 'Berat',  poin: 40, nama_plg: 'Merokok di lingkungan sekolah', kronologi: 'Kedapatan merokok di belakang bengkel TKR.', pelapor: 'Ahmad Hidayat, S.Kom.', status: 'valid',   catatan_audit: 'Terverifikasi saksi & Wali Kelas.' },
        { id: 2, id_siswa: 2, id_master: 4, tanggal: today, kategori: 'Berat',  poin: 40, nama_plg: 'Merokok di lingkungan sekolah', kronologi: 'Mengulangi pelanggaran di area parkir belakang.', pelapor: 'Lalu Herman, S.Pd.',   status: 'valid',   catatan_audit: 'Naik ke Ambang 3 (75+ Poin).' },
        { id: 3, id_siswa: 3, id_master: 3, tanggal: today, kategori: 'Sedang', poin: 15, nama_plg: 'Bermain HP saat praktikum bengkel', kronologi: 'Bermain gim saat praktikum instalasi jaringan.', pelapor: 'Satriawan, S.Kom.', status: 'pending', catatan_audit: '' },
      ],
      konselings: [
        { id: 1, id_siswa: 2, tanggal: today, topik: 'Pembinaan Kebiasaan & Lingkungan Pertemanan', catatan_privat: 'RAHASIA BK: Siswa menyampaikan tekanan pergaulan luar sekolah dan bersedia mengikuti kontrak perilaku positif.', tindak_lanjut: 'Koordinasi orang tua & pemantauan mingguan.' },
      ],
      surats: [],
      prestasis: [
        { id: 1, id_siswa: 1, nama: 'Juara 1 LKS IT Network Systems Administration Provinsi NTB', tingkat: 'Provinsi',  peringkat: 'Juara 1', poin: 40, tanggal: today },
        { id: 2, id_siswa: 5, nama: 'Juara 2 Web Technologies LKS Kabupaten Lombok Timur',        tingkat: 'Kabupaten', peringkat: 'Juara 2', poin: 25, tanggal: today },
        { id: 3, id_siswa: 2, nama: 'Finalis Tim Futsal Pelajar SMKN 1 Masbagik',                 tingkat: 'Sekolah',   peringkat: 'Finalis', poin: 10, tanggal: today },
      ],
      asets: [
        { id: 1, unit: 'Bengkel TKJ',   jenis: 'sarpras', kode: 'INV-TKJ-014', nama: 'MikroTik RB750Gr3 Hex',          stok_total: 10, stok_tersedia: 9,  rak: 'Rak Lab TKJ A1' },
        { id: 2, unit: 'Bengkel TKJ',   jenis: 'sarpras', kode: 'INV-TKJ-022', nama: 'Tang Crimping RJ45 Pro',         stok_total: 15, stok_tersedia: 14, rak: 'Rak Lab TKJ A2' },
        { id: 3, unit: 'Bengkel TKR',   jenis: 'sarpras', kode: 'INV-TKR-008', nama: 'OBD2 Diagnostic Scanner',        stok_total: 4,  stok_tersedia: 4,  rak: 'Lemari TKR B1' },
        { id: 4, unit: 'Kantor Sarana', jenis: 'sarpras', kode: 'INV-SRP-003', nama: 'Proyektor Epson EB-X500',        stok_total: 6,  stok_tersedia: 6,  rak: 'Kantor Sarana' },
        { id: 5, unit: 'Perpustakaan',  jenis: 'perpus',  kode: 'BUKU-0421',   nama: 'Administrasi Infrastruktur Jaringan XI', stok_total: 25, stok_tersedia: 24, rak: 'Rak 004 TI' },
        { id: 6, unit: 'Perpustakaan',  jenis: 'perpus',  kode: 'BUKU-0488',   nama: 'Pemrograman Web & Perangkat Bergerak',   stok_total: 20, stok_tersedia: 20, rak: 'Rak 005 RPL' },
      ],
      sirkulasis: [
        { id: 1, kode_trx: 'PINJAM-20261229-001', jenis: 'sarpras', peminjam: 'Baiq Aulia Rahma (XI TKJ 1)', nis: '2026001', items: [{ kode: 'INV-TKJ-014', nama: 'MikroTik RB750Gr3 Hex', status: 'dipinjam', kondisi: '' }, { kode: 'INV-TKJ-022', nama: 'Tang Crimping RJ45 Pro', status: 'dipinjam', kondisi: '' }], batas: today + ' 15:00', status: 'dipinjam' },
        { id: 2, kode_trx: 'PERPUS-20261229-002', jenis: 'perpus',  peminjam: 'Baiq Aulia Rahma (XI TKJ 1)', nis: '2026001', items: [{ kode: 'BUKU-0421', nama: 'Administrasi Infrastruktur Jaringan XI', status: 'dipinjam', kondisi: '' }], batas: '2027-01-05 15:00', status: 'dipinjam' },
      ],
      maintenances: [],
      jadwals: [
        { id: 1, hari: 'Senin', jam_mulai: 1, jam_selesai: 4, id_rombel: 1, rombel: 'XI TKJ 1', mapel: 'Administrasi Infrastruktur Jaringan', guru: 'Satriawan, S.Kom.', ruang: 'Lab TKJ 1', inval: '' },
        { id: 2, hari: 'Senin', jam_mulai: 5, jam_selesai: 6, id_rombel: 2, rombel: 'XI RPL 1', mapel: 'Pemrograman Web & Basis Data',        guru: 'Siti Rohani, S.Kom.', ruang: 'Lab RPL 1', inval: '' },
        { id: 3, hari: 'Senin', jam_mulai: 1, jam_selesai: 3, id_rombel: 3, rombel: 'XI TKR 1', mapel: 'Pemeliharaan Mesin Kendaraan Ringan', guru: 'Muhammad Iqbal, S.T.', ruang: 'Bengkel TKR', inval: '' },
        { id: 4, hari: 'Senin', jam_mulai: 4, jam_selesai: 5, id_rombel: 4, rombel: 'X KLN 1',  mapel: 'Matematika Terapan SMK',              guru: 'Rina Kartika, S.Pd.', ruang: 'Ruang Teori 04', inval: '' },
      ],
      jurnals: [
        { id: 1, id_jadwal: 1, tanggal: today, rombel: 'XI TKJ 1', mapel: 'Administrasi Infrastruktur Jaringan', guru: 'Satriawan, S.Kom.', materi: 'Konfigurasi DHCP Server, DNS & NAT Masquerade MikroTik' },
      ],
      perangkats: [
        { id: 1, guru: 'Satriawan, S.Kom.',    jenis: 'Modul Ajar', mapel: 'TKJ-AIJ', judul: 'Modul Ajar Routing & NAT MikroTik XI', status: 'disetujui', catatan: 'Sesuai KSP' },
        { id: 2, guru: 'Siti Rohani, S.Kom.',  jenis: 'ATP',        mapel: 'RPL-PWB', judul: 'ATP Pemrograman Web CodeIgniter 4',    status: 'disetujui', catatan: 'Lengkap' },
        { id: 3, guru: 'Muhammad Iqbal, S.T.', jenis: 'CP',         mapel: 'TKR-PMS', judul: 'Capaian Pembelajaran Sistem EFI OBD2', status: 'pending',   catatan: '' },
      ],
      supervisis: [
        { id: 1, tanggal: today, guru: 'Satriawan, S.Kom.', mapel: 'Administrasi Infrastruktur Jaringan', rombel: 'XI TKJ 1', skor: 90.0, predikat: 'Amat Baik', rekomendasi: 'Pertahankan metode praktikum berbasis studi kasus industri.' },
      ],
      pkls: [],
      waOutbox: [
        { id: 1, tujuan: '081907200001', penerima: 'H. Lalu Rahmat',    kategori: 'presensi_masuk',      pesan: '[SMKN 1 Masbagik] Baiq Aulia Rahma (XI TKJ 1) tercatat MASUK pukul 07:04 WITA (Tepat Waktu).', status: 'sent',    waktu: today + ' 07:04' },
        { id: 2, tujuan: '081907200002', penerima: 'Lalu Darmawan',     kategori: 'presensi_masuk',      pesan: '[SMKN 1 Masbagik] Lalu Rizky Pratama (XI TKJ 1) tercatat MASUK pukul 07:19 WITA (Terlambat).', status: 'sent',    waktu: today + ' 07:19' },
        { id: 3, tujuan: '081907100004', penerima: 'Baiq Nurul Aini',   kategori: 'bk_pelanggaran_berat',pesan: '[ALERT BERAT] Lalu Rizky Pratama dilaporkan merokok oleh Ahmad Hidayat, S.Kom.', status: 'sent',    waktu: today + ' 09:15' },
        { id: 4, tujuan: '081907100005', penerima: 'Satriawan, S.Kom.', kategori: 'izin_ortu',           pesan: '[Portal Izin] Pengajuan Sakit a.n Nadia Putri Lestari (XI TKJ 1) menunggu validasi Wali Kelas.', status: 'pending', waktu: today + ' 08:05' },
      ],
      spmiDokumens: [
        { id: 1, kategori: 'KSP', nomor: '421.5/012/SMKN1-MBG/2026', judul: 'Kurikulum Satuan Pendidikan (KSP) SMKN 1 Masbagik 2026/2027', status: 'disahkan' },
        { id: 2, kategori: 'SK',  nomor: '421.5/019/SMKN1-MBG/2026', judul: 'SK Tim Penjaminan Mutu Pendidikan Sekolah (TPMPS)', status: 'disahkan' },
        { id: 3, kategori: 'SOP', nomor: 'SOP-MUTU-01/2026',         judul: 'SOP E-Presensi Gerbang, Izin Orang Tua & E-BK Humanis', status: 'disahkan' },
        { id: 4, kategori: 'SOP', nomor: 'SOP-MUTU-02/2026',         judul: 'SOP Sirkulasi Double-Scan Bengkel Praktik & Perpustakaan', status: 'disahkan' },
      ],
      spmiRtls: [
        { id: 1, kode: 'K1.01', indikator: 'Perangkat & Jurnal Guru', temuan: '1 perangkat ajar CP menunggu validasi & jadwal jam kosong perlu dipantau.', rtl: 'Aktifkan WA pengingat revisi & penugasan guru inval.', pic: 'Ahmad Hidayat, S.Kom.', tenggat: '2027-01-12', disahkan: true },
        { id: 2, kode: 'K3.02', indikator: 'Penanganan Kasus BK',     temuan: '1 siswa melewati Ambang 3 (80 poin valid).', rtl: 'Terbitkan Surat Panggilan Orang Tua PDF & konferensi kasus.', pic: 'Baiq Nurul Aini, S.Pd.', tenggat: '2027-01-05', disahkan: false },
      ],
    };
  }

  const APP_META = {
    master:   { key: 'master',   name: 'Master Data & Kartu',      short: 'Master Data',  sub: 'Siswa, Guru & CR80',    cat: 'pondasi',   icon: 'bi-database-fill',      sq: 'sq-master',   load: 'Membuka Master Data & Kartu...' },
    presensi: { key: 'presensi', name: 'E-Presensi & WA',          short: 'E-Presensi',   sub: 'Scan Gerbang & WA',     cat: 'kesiswaan', icon: 'bi-qr-code-scan',       sq: 'sq-presensi', load: 'Membuka E-Presensi & WA...' },
    lapor:    { key: 'lapor',    name: 'Portal Lapor Guru',        short: 'Portal Lapor', sub: 'Lapor Cepat Mobile',    cat: 'kesiswaan', icon: 'bi-flag-fill',          sq: 'sq-lapor',    load: 'Membuka Portal Lapor Guru...' },
    bk:       { key: 'bk',       name: 'E-BK & Prestasi',          short: 'E-BK & Poin',  sub: 'Ambang, PDF & Privat',  cat: 'kesiswaan', icon: 'bi-shield-exclamation', sq: 'sq-bk',       load: 'Membuka Bimbingan Konseling...' },
    sarpras:  { key: 'sarpras',  name: 'Sarpras Bengkel',          short: 'Sarpras',      sub: 'Double-Scan Bengkel',   cat: 'sarpras',   icon: 'bi-wrench-adjustable',  sq: 'sq-sarpras',  load: 'Membuka Sarpras Bengkel...' },
    perpus:   { key: 'perpus',   name: 'Perpustakaan Digital',     short: 'Perpustakaan', sub: 'Katalog & Sirkulasi',   cat: 'sarpras',   icon: 'bi-book-half',          sq: 'sq-perpus',   load: 'Membuka Perpustakaan Digital...' },
    siakad:   { key: 'siakad',   name: 'SIAKAD & Kurikulum',       short: 'SIAKAD',       sub: 'Waka & Jurnal Guru',    cat: 'akademik',  icon: 'bi-mortarboard-fill',   sq: 'sq-siakad',   load: 'Membuka SIAKAD & Kurikulum...' },
    spmi:     { key: 'spmi',     name: 'Portal SPMI (PPEPP)',      short: 'Portal SPMI',  sub: 'Muara BAN-PDM PPEPP',   cat: 'mutu',      icon: 'bi-award-fill',         sq: 'sq-spmi',     load: 'Membuka Portal SPMI...' },
  };

  const ROLE_APPS = {
    admin:          ['siakad', 'presensi', 'bk', 'lapor', 'perpus', 'sarpras', 'master', 'spmi'],
    waka_kurikulum: ['siakad', 'spmi', 'presensi', 'lapor'],
    guru:           ['siakad', 'lapor'],
    wali_kelas:     ['siakad', 'presensi', 'bk', 'lapor'],
    guru_wali:      ['siakad', 'presensi', 'bk', 'lapor'],
    piket:          ['presensi', 'lapor', 'master'],
    kesiswaan:      ['bk', 'presensi', 'lapor'],
    bk:             ['bk', 'presensi', 'lapor'],
    sarpras:        ['sarpras', 'lapor'],
    perpus:         ['perpus', 'lapor'],
    kepsek:         ['spmi', 'siakad', 'presensi', 'bk'],
    asesor:         ['spmi'],
  };

  function getAuthorizedApps(role) {
    const keys = ROLE_APPS[role] || ROLE_APPS.guru;
    return keys.map((k) => APP_META[k]).filter(Boolean);
  }

  let state = null;
  function load() {
    const freshSeed = createSeed();
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      state = raw ? JSON.parse(raw) : freshSeed;
      state.rolesMeta = freshSeed.rolesMeta;
      if (!state.rolesMeta[state.role]) state.role = 'admin';
    } catch {
      state = freshSeed;
    }
    return state;
  }
  function save() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  }
  function reset() {
    state = createSeed();
    save();
    return state;
  }
  function get() {
    return state || load();
  }
  function enqueueWa(tujuan, penerima, kategori, pesan) {
    const db = get();
    db.waOutbox.unshift({
      id: Date.now(),
      tujuan,
      penerima,
      kategori,
      pesan,
      status: 'pending',
      waktu: new Date().toTimeString().slice(0, 5) + ' WITA',
    });
    save();
  }
  function computeSpmi() {
    const db = get();
    const pTot = db.presensi.length;
    const pOk = db.presensi.filter((p) => p.status === 'Hadir' || p.status === 'Terlambat').length;
    const disiplin = pTot ? Math.round((pOk / pTot) * 1000) / 10 : 100;

    const bkValid = db.pelanggarans.filter((p) => p.status === 'valid');
    const bkPending = db.pelanggarans.filter((p) => p.status === 'pending');
    const bkActive = bkValid.length + bkPending.length;
    const bkHandled = bkValid.filter((p) => {
      const pts = bkValid.filter((x) => x.id_siswa === p.id_siswa).reduce((a, b) => a + b.poin, 0);
      if (pts < 50) return true;
      return db.konselings.some((k) => k.id_siswa === p.id_siswa) || db.surats.some((sr) => sr.id_siswa === p.id_siswa);
    }).length;
    const bkPct = bkActive ? Math.round((bkHandled / bkActive) * 1000) / 10 : 100;

    const prgOk = db.perangkats.filter((p) => p.status === 'disetujui').length;
    const prgPct = db.perangkats.length ? (prgOk / db.perangkats.length) * 100 : 0;
    const jrPct = Math.min(100, (db.jurnals.length / Math.max(1, db.jadwals.length)) * 100);
    const k1 = Math.round(((prgPct + jrPct) / 2) * 10) / 10;

    const usedCodes = new Set();
    db.sirkulasis.forEach((s) => s.items.forEach((i) => usedCodes.add(i.kode)));
    const util = Math.round((usedCodes.size / Math.max(1, db.asets.length)) * 1000) / 10;

    return {
      disiplin,
      bkPct,
      k1,
      util,
      prestasiCount: db.prestasis.length,
      dokCount: db.spmiDokumens.length,
      indikators: [
        { kode: 'K1.01', nama: 'Perangkat Ajar & Jurnal Guru', target: '85%', live: k1 + '% (DB)', ok: k1 >= 85, key: 'siakad', sub: `Perangkat ${prgOk}/${db.perangkats.length}, Jurnal ${db.jurnals.length}/${db.jadwals.length}` },
        { kode: 'K2.01', nama: 'Utilisasi Bengkel & Perpustakaan', target: '50%', live: util + '% (DB)', ok: util >= 50, key: 'sarpras', sub: `${usedCodes.size} dari ${db.asets.length} jenis aset aktif dipinjam` },
        { kode: 'K2.02', nama: 'Dokumen Kebijakan KSP, SK & SOP', target: '4 File', live: db.spmiDokumens.length + '/4 PDF', ok: db.spmiDokumens.length >= 4, key: 'dokumen', sub: 'Dokumen kebijakan mutu disahkan' },
        { kode: 'K3.01', nama: 'Disiplin Gerbang & WA Orang Tua', target: '90%', live: disiplin + '% (DB)', ok: disiplin >= 90, key: 'presensi', sub: `${pOk}/${pTot} catatan hadir/terlambat` },
        { kode: 'K3.02', nama: 'Penanganan Kasus E-BK Teraudit', target: '95%', live: bkPct + '% (DB)', ok: bkPct >= 95, key: 'bk', sub: `${bkValid.length} kasus valid telah ditindaklanjuti` },
        { kode: 'K4.01', nama: 'Prestasi & Piagam Terverifikasi', target: '3 Lmb', live: db.prestasis.length + ' Piagam', ok: db.prestasis.length >= 3, key: 'prestasi', sub: 'Bukti kompetensi & apresiasi siswa' },
      ],
    };
  }

  global.SimStore = { get, save, reset, enqueueWa, computeSpmi, today, APP_META, ROLE_APPS, getAuthorizedApps };
})(window);
