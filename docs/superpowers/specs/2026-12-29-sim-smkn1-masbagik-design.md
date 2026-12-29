# Desain Sistem: Sistem Informasi Sekolah Terpadu & Muara SPMI — SMKN 1 Masbagik

**Tanggal:** 29 Desember 2026  
**Status:** Siap Disetujui (Telah melalui *Builder Check*)  
**Basis Acuan:** `PRD_Sistem_Informasi_Terpadu_SMKN_1_Masbagik.pdf` (Edisi Lengkap — Revisi Final)

---

## 1. Tujuan & Mengapa Sistem Ini Dibangun

SMKN 1 Masbagik membutuhkan satu ekosistem digital terpadu untuk menyatukan operasional harian sekolah—presensi gerbang, perizinan orang tua, pelaporan pelanggaran & E-BK, sirkulasi peminjaman alat bengkel & perpustakaan, serta jurnal mengajar dan perangkat ajar guru—di atas **satu basis data induk (`db_sim_smkn1masbagik`)**, **satu akun Single Sign-On (SSO)**, dan **satu Kartu Warga CR80 (Barcode Code-128 & QR Code)**.

Setiap transaksi harian otomatis menghasilkan jejak audit (*audit trail*) dan grafik capaian organik yang bermuara ke **Portal SPMI (siklus PPEPP)** untuk mendukung 4 komponen akreditasi BAN-PDM secara berkelanjutan.

Kebutuhan khusus yang ditegaskan pengguna:
1. Mencakup **seluruh Fase 1–4** secara utuh dan terintegrasi.
2. Menggunakan **CodeIgniter 4** dengan prinsip **zero-install** (`vendor/` dan aset lokal dibundel, tanpa Composer/Node).
3. Dapat **langsung dites di GitHub** secara instan sekaligus **100% siap di-hosting mandiri di cPanel** (maupun XAMPP/Laragon).
4. Tampilan **rapi, terstruktur, sangat clean, manis, dengan kombinasi tombol yang harmonis** dan responsif penuh di desktop, tablet, dan ponsel.

---

## 2. Goals, Non-Goals & Anti-Goals

### Goals
- **Cakupan Penuh Fase 1–4 (9 Modul + 3 Gerbang Antarmuka):**
  1. Dashboard Utama bersidebar kiri (`/portal`, `/master`, `/kartu`, `/presensi`, `/bk`, `/sarpras`, `/perpus`, `/siakad`, `/spmi`).
  2. Portal Pelaporan Guru *mobile-first* (`/lapor`).
  3. Portal Izin Publik Orang Tua tanpa login (`/presensi/izin-ortu`).
- **Turnkey CodeIgniter 4.7 + MySQL/MariaDB InnoDB:** `vendor/` dan seluruh aset frontend dibundel lokal di dalam repository agar siap diunggah langsung ke `public_html` cPanel (atau `htdocs` XAMPP), impor 1 file `.sql`, atur `.env`, dan langsung berjalan.
- **Akses Tes Instan di GitHub (Dual-Access):**
  - **GitHub Pages (`/docs`)** pada `https://nahda-code.github.io/sim-smkn1-masbagik/` menyajikan versi demo interaktif 100% client-side (HTML/CSS/JS + `localStorage` dengan data demo SMKN 1 Masbagik) mencakup seluruh 9 modul, 3 gerbang, dan *Role Switcher* 1-klik tanpa tombol mati (*zero stub*).
  - **GitHub Codespaces (`.devcontainer/`)** 1-klik menyalakan aplikasi CodeIgniter 4.7 + Apache + PHP 8.3 + MariaDB asli lengkap dengan data demo.
- **Alur Data Terpadu (Live Auto-Linking):** Transaksi Presensi, Izin, Lapor Guru/E-BK, Sarpras/Perpus, dan SIAKAD teragregasi langsung secara *live query* pada Portal SPMI dan Mode Asesor (*Read-Only*).
- **Keamanan & Performa PRD:** Prepared Statements (CI4 Query Builder), proteksi CSRF global, output escaping anti-XSS, hashing `password_hash()` (bcrypt), berkas bukti sensitif disimpan di luar `public/` (`writable/uploads/`), dan antrean WA asinkron (`wa_outbox` + `cron_wa.php` / `php spark wa:process`) agar respons scan gerbang < 100 ms.

### Non-Goals
- Tidak memodifikasi repository lama `nahda-code/spmi-smkn1-masbagik` atau `nahda-code/kasir-lokal-ci4`.
- Tidak mensyaratkan kredensial aktif WA Gateway berbayar (Fonnte/Wablas/WAHA) saat pengujian: disediakan form konfigurasi REST API gateway + mode simulasi/outbox lokal agar antrean pengiriman WA dapat dites penuh tanpa biaya.
- Tidak membangun aplikasi mobile native Android/iOS; akses HP menggunakan antarmuka web responsif *mobile-first*.

### Anti-Goals
- Tampilan terasa kaku/berantakan, tombol bertabrakan atau terlalu berat/norak, atau terjadi *horizontal overflow* di layar HP/tablet.
- Pengguna perlu menjalankan `composer install` atau `npm run build` saat pemasangan di cPanel.
- Modul berdiri sendiri tanpa keterhubungan data nyata ke `wa_outbox`, SIAKAD, E-BK, atau Portal SPMI.
- Versi demo GitHub Pages terlihat berbeda estetika atau memiliki menu/tombol mati dibandingkan aplikasi CI4 aslinya.

---

## 3. Pendekatan yang Dipertimbangkan & Dipilih

1. **Opsi 1 — CodeIgniter 4.7 Turnkey + GitHub Codespaces 1-Klik:** Aplikasi PHP/MySQL penuh siap cPanel & Codespaces, namun belum menyediakan link statis `github.io` yang terbuka dalam 1 detik.
2. **Opsi 2 — CodeIgniter 4.7 Turnkey + GitHub Codespaces PLUS Demo Interaktif di GitHub Pages (`/docs`):** *(Dipilih pengguna)* Memberikan link `github.io` instan untuk mencoba seluruh tampilan & alur di browser sekaligus mempertahankan aplikasi produksi CI4 + MySQL 100% utuh dan siap upload ke cPanel (root `.htaccess` otomatis memblokir akses web ke `/docs`, `/app`, `/writable`, `/vendor`, `.env` di cPanel).
3. **Opsi 3 — Build & Publish Live di Google Cloud:** Memerlukan koneksi akun Google Cloud dan perubahan arsitektur dari stack MySQL/cPanel.

---

## 4. Batasan Teknis & Lingkungan (Constraints)

- **Server Produksi / cPanel / XAMPP:** PHP `>= 8.2` (diuji di PHP 8.3), MySQL `8.0+` / MariaDB `10.4+` (engine InnoDB), Apache `mod_rewrite`, ekstensi PHP standar (`intl`, `mysqli`, `mbstring`, `json`, `gd`, `zip`, `fileinfo`, `openssl`).
- **Struktur cPanel-Ready:** Root `.htaccess` meneruskan request ke `public/` dan memblokir akses langsung ke `.env`, `.git`, `.devcontainer`, `app/`, `system/`, `writable/`, `vendor/`, `database/`, `tests/`, `docs/`. Mendukung root domain maupun subfolder XAMPP. Disertakan `database/db_sim_smkn1masbagik.sql` dan `PANDUAN_CPANEL.md`.
- **Zero-External-Install PDF & Cetak Kartu:**
  - Dokumen PDF formal (Surat Panggilan BK, Berita Acara Supervisi Akademik, Rekap SPMI) memakai Pure-PHP PDF Builder (`SimplePdfBuilder`, tanpa dependensi eksternal) + pratinjau cetak A4 bersih.
  - Cetak Kartu Warga CR80 (`85.6mm x 53.98mm`, Depan / Bolak-Balik, `JsBarcode` Code-128 + `QRCode.js`) dan Stiker Barcode Sarpras/Perpus menggunakan tata letak cetak CSS `@page` presisi milimeter.
- **Aset Frontend Lokal:** Bootstrap 5.3, Bootstrap Icons, Chart.js, SweetAlert2, Simple-DataTables/DataTables, JsBarcode, QRCode.js, dan html5-qrcode dibundel lokal di `public/assets/vendor/` dan `docs/assets/vendor/`.

---

## 5. Arsitektur Aplikasi, Aturan Bisnis & Skema Data

### 5.1 Struktur Repository
```text
sim-smkn1-masbagik/
├── .devcontainer/              # GitHub Codespaces 1-Klik (PHP 8.3 + Apache + MariaDB)
├── .htaccess                   # Proteksi & rewrite cPanel + XAMPP subfolder
├── app/
│   ├── Config/                 # Routes, Filters (Auth, Role, ReadOnlyAsesor), Database
│   ├── Controllers/            # Auth, Portal, Master/*, Kartu/*, Presensi/*, Lapor/*, Bk/*, Sarpras/*, Perpus/*, Siakad/*, Spmi/*, Wa/*
│   ├── Libraries/              # SimplePdfBuilder, WaQueueService, SpmiMetricsService, CsvImporter
│   ├── Models/                 # Model per kelompok modul
│   └── Views/                  # Layout clean SaaS (main, mobile_lapor, public_izin, print_cr80, print_a4)
├── cron_wa.php                 # Worker antrean WA (CLI cron cPanel / token HTTP)
├── database/
│   └── db_sim_smkn1masbagik.sql
├── docs/                       # GitHub Pages Demo Interaktif (HTML/CSS/JS + localStorage)
│   ├── index.html
│   └── assets/
├── public/                     # Document root CI4 + aset lokal
├── vendor/                     # CodeIgniter 4.7 turnkey
├── writable/                   # cache, logs, session, uploads (terproteksi di luar public/)
├── README.md
└── PANDUAN_CPANEL.md
```

### 5.2 Matriks Hak Akses (RBAC) & Multi-Peran *(Keputusan Desain)*
- **Satu Akun SSO + Pewarisan Peran Guru:** Tabel `users` memiliki `role` utama (`admin`, `piket`, `guru`, `kesiswaan`, `bk`, `waka_kurikulum`, `sarpras`, `perpus`, `kepsek`, `tpmps`, `asesor`), kolom opsional `extra_roles` (JSON array untuk guru yang merangkap peran struktural, mis. `waka_kurikulum` + `tpmps`), dan `guru_id`.
- **Pewarisan Otomatis:** Setiap akun yang terhubung ke `guru_id` otomatis memperoleh akses fungsi guru (`/lapor`, jadwal mengajar, jurnal mengajar, perangkat ajar, usulan prestasi), serta otomatis terdeteksi sebagai:
  - **Wali Kelas** jika tercatat pada `rombel.id_wali_kelas` (terkunci otomatis hanya pada siswa rombel tersebut untuk validasi izin & validasi pelanggaran).
  - **Guru Wali** jika tercatat pada `siswa.id_guru_wali` (terkunci otomatis pada daftar siswa dampingan lintas kelas/jurusan).
- **Privasi Konseling Psikologis BK:** Catatan rinci sesi `bk_konseling` hanya dapat dibaca/ditulis oleh peran `bk`. Peran `admin`, `kesiswaan`, `wali_kelas`, dan `guru_wali` secara tegas diblokir membuka isi catatan konseling privat dan hanya melihat status tindak lanjut non-privat.
- **Mode Asesor (`/spmi/asesor`):** Filter *Read-Only* ketat memblokir seluruh metode tulis (`POST`/`PUT`/`PATCH`/`DELETE`) dan menyembunyikan seluruh tombol tambah/ubah/hapus.

### 5.3 Cakupan Tahun Ajaran (`tahun_ajaran`) *(Keputusan Desain)*
- Seluruh data operasional utama (`rombel`, `presensi_harian`, `presensi_izin`, `bk_pelanggaran`, `bk_konseling`, `bk_prestasi`, `siakad_jadwal`, `siakad_jurnal`, `siakad_perangkat_ajar`, `siakad_supervisi`, `siakad_kalender_pkl`, `spmi_standar`, `spmi_audit_tindak_lanjut`) membawa kunci `id_tahun_ajaran`.
- Pemilih **Tahun Ajaran** pada Topbar memfilter seluruh dashboard, rekap, dan Portal SPMI sesuai periode terpilih; apabila pengguna memilih tahun ajaran non-aktif (historis), antarmuka menampilkan banner *Mode Arsip (Read-Only)* agar data tahun lalu tidak terubah secara tidak sengaja.
- Akumulasi poin pelanggaran (`bk_pelanggaran`) dan evaluasi ambang (`bk_aturan_ambang`: 25 / 50 / 75+) dihitung per `id_tahun_ajaran` terpilih, sementara riwayat lintas tahun tetap tersimpan utuh.

### 5.4 Skema Basis Data Terpadu (`db_sim_smkn1masbagik`, InnoDB)
Seluruh nama tabel dan kunci relasi Bab 7 PRD dipertahankan 100% konsisten, dilengkapi tabel/kolom pendukung operasional:
1. **Master, Auth & Kartu:** `tahun_ajaran`, `jurusan`, `guru`, `rombel` (`id_tahun_ajaran`, `id_wali_kelas`), `siswa` (`nis`, `nisn`, `tgl_lahir`, `no_wa_ortu`, `id_rombel`, `id_guru_wali`, `status_pkl`, `foto`), `users` (`role`, `extra_roles`, `guru_id`), `kartu_pengaturan`.
2. **E-Presensi & Izin:** `presensi_pengaturan` (jam masuk, batas telat, jam pulang, konfigurasi WA gateway), `hari_libur` (`tanggal_mulai`, `tanggal_selesai`, `tipe` [`libur_nasional`/`libur_sekolah`/`pkl`], `id_rombel` opsional, `tingkat` opsional), `presensi_harian`, `presensi_izin`, `presensi_audit_log`.
3. **Lapor Guru & E-BK:** `bk_master_pelanggaran` (kategori `Ringan`/`Sedang`/`Berat`, poin, flag `is_system` untuk `BOLOS_JAM`), `bk_pelanggaran` (snapshot pelapor, foto, status `pending`/`valid`/`ditolak`, `status_penanganan`), `bk_log_validasi` (catatan wajib audit SPMI), `bk_aturan_ambang` (25 / 50 / 75+), `bk_log_eskalasi`, `bk_konseling` (privat BK), `bk_template_surat`, `bk_surat_panggilan` (arsip PDF), `bk_prestasi` (poin apresiasi & berkas piagam).
4. **Sarpras & Perpustakaan:** `aset_unit`, `aset_barang` (`kode_barcode` unik `INV-TKJ-001`/`BUKU-0421`, stok total & tersedia), `sirkulasi_peminjaman`, `sirkulasi_detail` (kondisi kembali `Baik`/`Rusak Ringan`/`Rusak Berat`/`Hilang`), `aset_maintenance`.
5. **SIAKAD & Kurikulum:** `siakad_slot_jam`, `siakad_mapel` (`Umum`/`Kejuruan`/`PKL`), `siakad_jadwal` (validasi anti-bentrok guru & ruang/bengkel), `siakad_inval` (penugasan guru pengganti per `tanggal` + `id_jadwal` + antrean WA), `siakad_jurnal` (`is_locked`, `unlocked_by`, `unlocked_until`), `siakad_presensi_mapel`, `siakad_perangkat_ajar` (`CP`/`ATP`/`Modul Ajar`/`Prota`/`Promes`, status validasi & WA revisi), `siakad_supervisi`, `siakad_kalender_pkl`.
6. **Antrean WA & Portal SPMI:** `wa_outbox`, `spmi_standar`, `spmi_indikator` (`metric_key` terdefinisi), `spmi_dokumen_bukti`, `spmi_audit_tindak_lanjut`.

### 5.5 Aturan Operasional Kunci per Modul *(Keputusan Desain)*
- **Import CSV Dapodik (`/master`):** Menyediakan tombol `Unduh Template CSV` sekaligus **auto-deteksi header fleksibel** (mengenali variasi header umum Dapodik seperti `Nama`/`Nama Lengkap`, `NIPD`/`NIS`, `NISN`, `Rombel Saat Ini`/`Kelas`, `Tanggal Lahir`, `HP`/`No WA Ortu`) dengan pratinjau validasi sebelum impor.
- **E-Presensi State Machine (`/presensi`):**
  - *Scan Masuk vs Pulang:* Scan pertama sebelum `jam_pulang` tercatat sebagai `MASUK` (`Hadir` jika `<= batas_telat`, `Terlambat` jika melewati); scan pada/setelah `jam_pulang` (atau scan kedua setelah jeda minimal 30 menit) tercatat sebagai `PULANG`. Scan ganda < 5 menit ditolak halus tanpa duplikasi. Seluruh proses dijaga < 100 ms karena WA masuk `wa_outbox`.
  - *Materialisasi `Alfa`:* Tersedia tombol 1-klik **"Tutup Presensi Hari Ini (Tandai Alfa & Antre WA)"** pada layar Piket/Rekap untuk menandai siswa aktif non-PKL tanpa catatan hadir/izin disetujui sebagai `Alfa` di `presensi_harian` dan mengantrekan WA orang tua.
  - *Persetujuan Izin Multi-Hari:* Saat Wali Kelas menyetujui `presensi_izin`, sistem otomatis melakukan upsert `presensi_harian` (`Sakit`/`Izin`) untuk setiap hari efektif pada rentang tanggal tersebut (melewati hari libur/Minggu dan tidak menimpa hari yang sudah memiliki jam scan gerbang), mencatat `presensi_audit_log`, dan mengantrekan WA ke orang tua.
- **Validasi Berjenjang E-BK, Prestasi & `Bolos Jam` (`/lapor`, `/bk`):**
  - Laporan di `/lapor` berstatus awal `pending`. Khusus kategori **BERAT**, sistem **langsung** mengantrekan WA konfirmasi ke Wali Kelas, Guru Wali, dan Guru BK (mencantumkan nama guru pelapor), sementara poin baru masuk ke perhitungan **Poin Valid** & ambang eskalasi (25 / 50 / 75+) setelah divalidasi (`valid`) pada `/bk/validasi` dengan catatan audit wajib ke `bk_log_validasi`.
  - Validasi bersifat satu tahap sesuai otoritas: Wali Kelas dapat memvalidasi siswa rombelnya, sedangkan Kesiswaan & Guru BK dapat memvalidasi lintas kelas (termasuk pelanggaran berat).
  - **Poin Prestasi (`bk_prestasi`)** dicatat **terpisah** dari Poin Pelanggaran (tidak mengurangi poin pelanggaran, tampil berdampingan seperti wireframe PRD) dan menyuplai bukti Komponen 4 BAN-PDM.
  - Siswa berstatus `Bolos Jam` pada Jurnal Mengajar SIAKAD yang dicentang `[x] Kirim ke E-BK` otomatis membuat laporan `bk_pelanggaran` berkode sistem `BOLOS_JAM` berstatus `pending` lengkap dengan kronologi mapel, jam ke-, dan jam scan gerbang.
- **SIAKAD Kalender PKL, Tugas Inval & Admin Unlock (`/siakad`):**
  - `siakad_kalender_pkl` tersinkron ke `hari_libur` dengan cakupan `id_rombel`/`tingkat` (sehingga tidak meliburkan kelas non-PKL) sekaligus memperbarui penanda `siswa.status_pkl` untuk periode aktif, sementara kueri historis mengevaluasi rentang tanggal PKL.
  - Tombol `[Tugaskan Inval]` pada alert Jam Kosong membuat record `siakad_inval` untuk tanggal & slot jadwal tersebut agar guru pengganti dapat mengisi jurnal sekaligus mengantrekan WA pemberitahuan.
  - Jurnal tanggal lampau terkunci otomatis; Admin memiliki kontrol **Slot Jam Bel** serta **Unlock Jurnal** dengan catatan audit.
- **Rumus Live Query Portal SPMI & Mode Asesor (`SpmiMetricsService`):**
  - `spmi_indikator` memilih dari katalog kunci metrik aman (`metric_key`) yang dapat difilter bebas berdasarkan rentang tanggal pada Mode Asesor (`/spmi/asesor`), sehingga angka KPI selalu cocok 100% dengan halaman `[Lihat Bukti Live ->]`:
    - **K1.01 Perangkat & Jurnal Guru:** `(Perangkat Disetujui / Total Perangkat + Jurnal Terisi / Total Sesi Jadwal Efektif) / 2` (sub-persentase keduanya ditampilkan rinci).
    - **K2.01 Utilisasi Bengkel & Perpus:** `Jumlah Jenis Aset/Buku yang Pernah Dipinjam pada Periode / Total Jenis Aset Aktif × 100%` (dilengkapi total transaksi sirkulasi & rasio kondisi baik).
    - **K3.01 Disiplin, WA Ortu & Penanganan BK:** Disiplin = `(Hadir + Terlambat) / Total Catatan Efektif Non-PKL × 100%` (menampilkan rincian Tepat Waktu vs Terlambat & rasio WA terkirim); Penanganan BK = `Kasus Valid yang Sudah Ditindaklanjuti (Validasi + Konseling/Eskalasi/Surat bila ≥ ambang) / Total Kasus Valid × 100%`.
    - **K4.01 Prestasi Terverifikasi:** Jumlah `bk_prestasi` terverifikasi pada periode dibanding target.
    - **K2.02 Dokumen KSP, SK & SOP:** Jumlah dokumen statis terunggah/disahkan pada `spmi_dokumen_bukti` dibanding target.

---

## 6. Sistem Desain UI & Kombinasi Tombol (Clean SaaS ala CodexRUI)

- **Palet & Tipografi:** Kanvas `#F8FAFC`, kartu `#FFFFFF` (`border-radius: 16px`, `border: 1px solid #E2E8F0`, bayangan lembut), font `Plus Jakarta Sans` + `JetBrains Mono` (NIS/NIP/Jam/Barcode). Aksen semantik: **Indigo** (`#4F46E5`), **Emerald** (`#10B981`), **Amber** (`#F59E0B`), **Rose** (`#F43F5E`), **Slate** (`#475569`).
- **Navigasi & Responsivitas:** Sidebar kiri tetap `268px` (collapsible ke `76px` di desktop, *slide-in drawer* dengan backdrop blur di `< 992px`), aksen Indigo kiri pada menu aktif + geser halus `4px` saat hover.
- **Hierarki Kombinasi Tombol Terstandar (Sweet Button System):**
  1. **Primary CTA (`.btn-sim-primary`):** Indigo solid halus dengan elevasi lembut (`radius 10px`), maksimal 1 per header/modal.
  2. **Soft Tinted Buttons (`.btn-soft-indigo`, `.btn-soft-emerald`, `.btn-soft-amber`, `.btn-soft-rose`, `.btn-soft-slate`):** Latar pastel lembut (8–12%) + teks kontras tegas + border halus saat hover untuk aksi sekunder & tabel (`[Setujui]`, `[Revisi + WA]`, `[Cetak Kartu]`, `[Surat PDF]`, `[Import CSV]`).
  3. **Outline Utility (`.btn-sim-outline`):** Putih berbingkai `#CBD5E1` untuk aksi netral (`Reset`, `Batal`, `Unduh Template`).
  4. **Compact Icon Action Group (`.btn-icon-group`):** Tombol aksi baris tabel seragam `32x32px` (`radius 8px`) dengan warna semantik lembut + tooltip.
  5. **Segmented Pill Switcher (`.sim-segmented`):** Kapsul pemilih mode/tab pada latar `#F1F5F9` dengan indikator aktif putih berbayang.
- **Mikro-Interaksi & Tabel:** Hover lift-up halus pada kartu KPI & Akses Cepat Modul, pencarian & paginasi DataTables berbahasa Indonesia, serta notifikasi SweetAlert2 (toast kanan atas untuk sukses, modal terpusat untuk konfirmasi hapus/tolak/bentrok).

---

## 7. Cakupan Demo Interaktif GitHub Pages (`/docs`) *(Keputusan Desain)*

Versi `/docs` menggunakan **`sim-theme.css` yang sama persis** dengan aplikasi CI4 dan mesin state modular berbasis `localStorage` (+ tombol **Reset Data Demo**) dengan **cakupan penuh seluruh 9 modul & 3 gerbang antarmuka tanpa tombol mati**:
- Switcher 1-klik untuk seluruh peran (Admin, Piket, Guru `/lapor`, Wali Kelas, Guru Wali, Kesiswaan, Guru BK, Waka Kurikulum, Sarpras/Perpus, TPMPS/Kepsek, Asesor Read-Only, dan Portal Izin Ortu Publik).
- Interaksi nyata di browser: Master Data + Import CSV + Cetak Kartu CR80 (JsBarcode + QRCode.js asli), Kios Scan + Kamera/Simulasi + Tutup Alfa + WA Outbox, Portal Izin Ortu -> Validasi Wali Kelas, Portal Lapor Guru -> Validasi Berjenjang -> Ambang Poin + Konseling Privat + Cetak Surat Panggilan PDF + Galeri Prestasi, Sirkulasi Double-Scan Sarpras/Perpus + Pengembalian Kondisi + Maintenance + Cetak Stiker Barcode, SIAKAD Jadwal Anti-Bentrok + Tugas Inval + Perangkat Ajar + Jurnal Bolos Jam -> E-BK + Supervisi + Kalender PKL, hingga Portal SPMI (PPEPP + Chart.js + Live Drill-Down) & Mode Asesor Read-Only.

---

## 8. Hal yang Diserahkan kepada Builder

- Penamaan kelas internal Controller, Model, Service, dan struktur partial view di dalam `app/`.
- Isi data demo spesifik SMKN 1 Masbagik (jurusan SMK, nama guru/siswa/rombel, jadwal, aset bengkel/perpus, dokumen contoh SPMI) yang selaras dengan contoh pada PRD (`Baiq Aulia Rahma`, `XI TKJ 1`, `INV-TKJ-014`, dll.).
- Optimasi indeks InnoDB dan detail implementasi teknis `SimplePdfBuilder` / CSS print CR80.
- Verifikasi otomatis (tes fitur PHP/CLI, pemeriksaan endpoint HTTP, dan verifikasi tampilan desktop & mobile di browser).
