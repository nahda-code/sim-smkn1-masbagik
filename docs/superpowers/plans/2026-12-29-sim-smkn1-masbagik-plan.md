# Sistem Informasi Sekolah Terpadu & Muara SPMI SMKN 1 Masbagik — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun ekosistem digital terpadu SMKN 1 Masbagik lengkap Fase 1–4 berbasis CodeIgniter 4.7 Turnkey (siap cPanel & GitHub Codespaces tanpa install) disertai demo interaktif client-side di GitHub Pages (`/docs`) dengan tampilan clean SaaS ala CodexRUI dan sistem tombol yang rapi & manis.

**Architecture:** Aplikasi produksi berjalan di atas CodeIgniter 4.7 + MySQL/MariaDB InnoDB (`db_sim_smkn1masbagik`, 31 tabel) dengan `vendor/` dan aset frontend dibundel lokal, 3 gerbang antarmuka (Dashboard Utama, Portal Lapor Guru *mobile-first*, Portal Izin Publik Orang Tua), antrean WA asinkron (`wa_outbox`), dan live auto-linking ke Portal SPMI + Mode Asesor *read-only*. Di repository GitHub yang sama (`nahda-code/sim-smkn1-masbagik`), folder `/docs` menyajikan demo interaktif 100% client-side berbasis `localStorage` dengan `sim-theme.css` yang identik untuk GitHub Pages, sementara `.htaccess` memblokir `/docs` saat dipasang di cPanel.

**Tech Stack:** PHP 8.2/8.3, CodeIgniter 4.7, MySQL 8/MariaDB 10.4 (InnoDB) + SQLite3 (PHPUnit), Bootstrap 5.3, Bootstrap Icons, Plus Jakarta Sans & JetBrains Mono, Simple-DataTables, Chart.js, SweetAlert2, JsBarcode, QRCode.js, html5-qrcode, Pure-PHP `SimplePdfBuilder`, GitHub Codespaces (`.devcontainer/`), GitHub Pages (`/docs`).

**Spec:** `/home/antigravity/.gemini/jetski/brain/v1/default/jetski_remote_agents_3p_devbox/2e1cf6e0-b148-4bae-8d65-50de89f0cea6/design-sim-smkn1-masbagik.md` (juga disalin ke `docs/superpowers/specs/2026-12-29-sim-smkn1-masbagik-design.md` pada Task 1).

## Global Constraints

- PHP `>= 8.2` (diuji pada PHP 8.3), MySQL `8.0+` / MariaDB `10.4+` InnoDB; nol instalasi Composer/Node di sisi pengguna (`vendor/` dan aset lokal dibundel di `public/assets/vendor/` serta `docs/assets/vendor/`).
- Root `.htaccess` wajib mendukung pemasangan root domain cPanel dan subfolder XAMPP serta memblokir akses langsung ke `.env`, `.git`, `.devcontainer`, `app/`, `system/`, `writable/`, `vendor/`, `database/`, `tests/`, dan `docs/`.
- Seluruh query wajib memakai Prepared Statements / CI4 Query Builder, proteksi CSRF global aktif (kecuali endpoint scan/cron bertoken terverifikasi), output di-escape terhadap XSS (`esc()`), password menggunakan `password_hash()` (bcrypt), dan berkas bukti sensitif disimpan di `writable/uploads/` (di luar `public/`) serta dilayani lewat controller terotorisasi.
- Nama seluruh tabel & relasi utama Bab 7 PRD (`tahun_ajaran`, `jurusan`, `guru`, `rombel.id_wali_kelas`, `siswa.nis`, `siswa.id_guru_wali`, `wa_outbox`, dll.) dipertahankan persis.
- Respons scan gerbang `/presensi/scan` wajib < 100 ms dengan mengantrekan pesan WA ke `wa_outbox` secara asinkron.
- UI wajib mengikuti Clean SaaS CodexRUI (`#F8FAFC` kanvas, `#FFFFFF` kartu radius `16px` border `#E2E8F0`, aksen Indigo/Emerald/Amber/Rose/Slate, sidebar kiri `268px` collapsible / drawer `< 992px`, sistem tombol `.btn-sim-primary`, `.btn-soft-*`, `.btn-sim-outline`, `.btn-icon-group`, `.sim-segmented`), responsif penuh 0px *horizontal overflow* di desktop/tablet/HP.

## Review Focus

1. **Rapid double-scan & verifikasi publik orang tua tidak valid:** Scan ganda < 5 menit pada `/presensi/scan` harus ditolak halus tanpa duplikasi `presensi_harian`/`wa_outbox`, dan pasangan `NISN + Tanggal Lahir` yang salah di `/presensi/izin-ortu` harus ditolak generik tanpa membocorkan nama/kelas siswa (dipinning di Task 3).
2. **Isolasi otoritas lintas scope (IDOR) & privasi konseling BK:** Wali Kelas yang mencoba memvalidasi siswa rombel lain, Guru Wali mengakses siswa di luar dampingannya, Admin/Kesiswaan membuka `/bk/konseling/*`, atau Asesor mengirim request `POST` apa pun wajib mendapat HTTP `403` (dipinning di Task 1, 3, 4, 7).
3. **Persetujuan izin multi-hari vs hari libur & scan gerbang eksisting:** Menyetujui izin 3 hari yang melewati hari libur dan tanggal ketika siswa sudah sempat scan gerbang hanya boleh mengisi `presensi_harian` pada hari efektif yang belum memiliki jam scan (dipinning di Task 3).
4. **Cakupan PKL per rombel/tingkat terhadap kelas non-PKL:** Menetapkan periode PKL untuk `XI TKJ 1` tidak boleh meliburkan `XI RPL 1` saat perhitungan Alfa harian maupun rasio Disiplin SPMI (dipinning di Task 6).
5. **Proteksi mutasi Tahun Ajaran arsip & baris cacat pada Import CSV Dapodik:** Memilih `tahun_ajaran` non-aktif di Topbar wajib memblokir mutasi tulis dengan pesan jelas; unggahan CSV dengan baris NIS kosong/duplikat harus melewati baris bermasalah dan melaporkan ringkasan per baris tanpa menggagalkan baris valid (dipinning di Task 1 dan 2).

---

### Task 1: Repository Setup, Database Schema & Seed, Design System, Auth SSO & WA Queue

**Files:**
- Create: `composer.json`, `.htaccess`, `public/.htaccess`, `.env.example`, `spark`, `preload.php`, `phpunit.dist.xml`, `cron_wa.php`
- Create: `database/db_sim_smkn1masbagik.sql`, `app/Database/Migrations/2026-12-29-000001_CreateInitialSimSchema.php`, `app/Database/Seeds/SimMasbagikSeeder.php`
- Create: `public/assets/css/sim-theme.css`, `public/assets/js/sim-app.js` (+ salin `vendor/` CI4.7, `public/assets/vendor/*`, `public/assets/img/logo-smkn1-masbagik.png`)
- Create: `app/Config/Routes.php`, `app/Config/Filters.php`, `app/Config/Database.php`
- Create: `app/Libraries/AuthContext.php`, `app/Libraries/WaQueueService.php`, `app/Libraries/SimplePdfBuilder.php`, `app/Libraries/ProtectedUploadService.php`
- Create: `app/Filters/AuthFilter.php`, `app/Filters/RoleFilter.php`, `app/Filters/ReadOnlyAsesorFilter.php`, `app/Filters/ActiveAcademicYearWriteFilter.php`
- Create: `app/Controllers/BaseSimController.php`, `app/Controllers/AuthController.php`, `app/Controllers/PortalController.php`, `app/Controllers/FileController.php`, `app/Controllers/Wa/WaOutboxController.php`
- Create: `app/Views/layouts/main.php`, `app/Views/auth/login.php`, `app/Views/portal/index.php`, `app/Views/wa/index.php`
- Test: `tests/feature/AuthAndSecurityTest.php`

**Interfaces:**
- Consumes: CI4.7 framework (`vendor/codeigniter4/framework`), `logo-smkn1-masbagik.png`, local frontend vendor assets.
- Produces:
  - `AuthContext::currentUser(): ?array`, `AuthContext::effectiveRoles(array $user): array`, `AuthContext::managedRombelIds(int $guruId, int $taId): array`, `AuthContext::mentoredSiswaIds(int $guruId): array`, `AuthContext::can(string $permission): bool`, `AuthContext::activeTahunAjaran(): array`, `AuthContext::isArchiveMode(): bool`
  - `WaQueueService::enqueue(string $phone, string $message, string $category, ?int $refId = null): int`, `WaQueueService::processBatch(int $limit = 20): array`
  - `ProtectedUploadService::store(UploadedFile $file, string $bucket, array $allowedMimes, int $maxKb = 4096): string`
  - `SimplePdfBuilder::renderDocument(array $meta, array $sections): string` (mengembalikan biner `%PDF-1.4`)
  - Layout `layouts/main.php` dengan sidebar kiri collapsible `268px`, Topbar switcher `tahun_ajaran`, dan seluruh kelas CSS tombol (`btn-sim-primary`, `btn-soft-*`, `btn-sim-outline`, `btn-icon-group`, `sim-segmented`).

- [ ] **Step 1: Buat repository GitHub `nahda-code/sim-smkn1-masbagik` & bootstrap CI4.7 turnkey**
  Buat repo baru dengan `create_github_repository`, inisialisasi di `/home/antigravity/nahda-code/sim-smkn1-masbagik`, salin `vendor/` CI4.7 & aset lokal (`bootstrap`, `bootstrap-icons`, `chartjs`, `html5-qrcode`, `logo-smkn1-masbagik.png`) serta unduh/bundel `sweetalert2`, `jsbarcode`, `qrcodejs`, dan `simple-datatables` ke `public/assets/vendor/`, salin dokumen spec & plan ke `docs/superpowers/`, pasang `.htaccess` cPanel-safe.
- [ ] **Step 2: Tulis migrasi 31 tabel InnoDB (`CreateInitialSimSchema`), seeder SMKN 1 Masbagik (`SimMasbagikSeeder`), dan dump `database/db_sim_smkn1masbagik.sql`**
  Pastikan kompatibel penuh dengan MySQL/MariaDB InnoDB maupun SQLite3 untuk PHPUnit. Isi data demo realistis SMKN 1 Masbagik (TA Ganjil 2026/2027 aktif + Genap 2025/2026 arsip, 4 jurusan TKJ/RPL/TKR/Kuliner, 10+ guru, 6 rombel dengan Wali Kelas, 24+ siswa termasuk `Baiq Aulia Rahma` `XI TKJ 1` & `Lalu Rizky` dengan Guru Wali, akun SSO semua peran, master pelanggaran termasuk sistem `BOLOS_JAM`, ambang 25/50/75+, aset bengkel `INV-TKJ-014` & buku `BUKU-0421`, jadwal, jurnal, perangkat ajar, indikator SPMI 4 komponen BAN-PDM).
- [ ] **Step 3: Tulis tes gagal `tests/feature/AuthAndSecurityTest.php`**
  Uji: login valid & invalid (bcrypt), pewarisan peran guru pada `waka_kurikulum`/`bk` dengan `guru_id`, deteksi otomatis `wali_kelas` & `guru_wali`, blokir HTTP `403` saat `asesor` mengirim `POST`, blokir mutasi tulis saat Topbar beralih ke `tahun_ajaran` arsip (Review Focus #2 & #5), serta `WaQueueService::enqueue()` & `processBatch()` mode simulasi.
- [ ] **Step 4: Jalankan PHPUnit untuk memverifikasi gagal**
  Run: `vendor/bin/phpunit tests/feature/AuthAndSecurityTest.php`
  Expected: FAIL (kelas/route belum ada).
- [ ] **Step 5: Implementasikan `AuthContext`, filters, `WaQueueService`, `SimplePdfBuilder`, `ProtectedUploadService`, `AuthController`, `PortalController`, `WaOutboxController`, `cron_wa.php`, dan `sim-theme.css` + views**
  Implementasikan tampilan Login SSO clean, Dashboard Portal Eksekutif (4 KPI cards + 6 kartu Akses Cepat Modul *hover lift-up*), sidebar responsif + menu terfilter otomatis sesuai peran, serta halaman pantauan Antrean WA (`/wa`) dengan tombol "Proses Antrean Sekarang".
- [ ] **Step 6: Jalankan PHPUnit dan pastikan seluruh tes lulus**
  Run: `vendor/bin/phpunit tests/feature/AuthAndSecurityTest.php`
  Expected: PASS (0 failures).
- [ ] **Step 7: Commit Task 1**
  Commit ke branch `main` dengan pesan `feat: scaffold CI4 turnkey core, unified schema, design system, SSO RBAC, and WA queue`.

---

### Task 2: Master Data, Dapodik CSV Importer & CR80 Citizen Card Printer (`/master`, `/kartu`)

**Files:**
- Create: `app/Libraries/CsvImporter.php`
- Create: `app/Controllers/Master/MasterController.php`, `app/Controllers/Master/SiswaController.php`, `app/Controllers/Master/GuruController.php`, `app/Controllers/Master/UserSsoController.php`
- Create: `app/Controllers/Kartu/KartuController.php`
- Create: `app/Views/master/ta_jurusan.php`, `app/Views/master/guru.php`, `app/Views/master/rombel.php`, `app/Views/master/siswa.php`, `app/Views/master/users.php`, `app/Views/master/import_csv.php`
- Create: `app/Views/kartu/index.php`, `app/Views/kartu/print_cr80.php`
- Modify: `app/Config/Routes.php`
- Test: `tests/feature/MasterAndKartuTest.php`

**Interfaces:**
- Consumes: `AuthContext`, `ProtectedUploadService`, `BaseSimController`, `layouts/main.php`.
- Produces:
  - `CsvImporter::preview(string $csvPath, string $type): array` (mengembalikan `['headers', 'mapping', 'valid_rows', 'errors']`)
  - `CsvImporter::commit(array $validRows, string $type, int $taId): array` (`['inserted', 'skipped', 'errors']`)
  - Route cetak kartu `/kartu/print` menerima `ids[]`, `type` (`siswa`/`guru`/`staf`), `code_mode` (`both`/`barcode`/`qr`), `side_mode` (`front`/`duplex`).

- [ ] **Step 1: Tulis tes gagal `tests/feature/MasterAndKartuTest.php`**
  Uji: CRUD Tahun Ajaran/Jurusan/Rombel/Siswa/Guru/User SSO, auto-deteksi header CSV Dapodik (`Nama Lengkap`, `NIPD`, `NISN`, `Rombel Saat Ini`, `HP`) yang melewati baris NIS kosong/duplikat sambil tetap mengimpor baris valid (Review Focus #5), cetak Kartu CR80 tunggal & terpilih memuat NIS, warna semantik (Indigo siswa / Emerald guru / Slate staf), dan konfigurasi `code_mode`/`side_mode`.
- [ ] **Step 2: Jalankan PHPUnit untuk memverifikasi gagal**
  Run: `vendor/bin/phpunit tests/feature/MasterAndKartuTest.php`
  Expected: FAIL.
- [ ] **Step 3: Implementasikan `CsvImporter`, seluruh Controller Master & `KartuController`, beserta view DataTables + modal foto/webcam & cetak CR80**
  Pastikan tabel Siswa/Guru memiliki toolbar filter kelas, pilihan kode (`Barcode+QR`), pilihan sisi (`Depan`/`Bolak-Balik`), tombol `[Cetak Terpilih]`, `[Cetak 1 Kelas/Semua]`, `[Import CSV]`, `[+ Tambah Data]`, dan grup ikon baris `[Kartu][Kamera][Edit][Hapus]`.
- [ ] **Step 4: Jalankan PHPUnit dan pastikan lulus**
  Run: `vendor/bin/phpunit tests/feature/MasterAndKartuTest.php`
  Expected: PASS.
- [ ] **Step 5: Commit Task 2**
  Commit dengan pesan `feat: add master data CRUD, flexible Dapodik CSV importer, and CR80 barcode/QR card printer`.

---

### Task 3: E-Presensi Dual-Device Kiosk, Public Parent Leave Portal & Multi-Role Recap (`/presensi`)

**Files:**
- Create: `app/Libraries/PresensiService.php`
- Create: `app/Controllers/Presensi/ScanController.php`, `app/Controllers/Presensi/IzinOrtuController.php`, `app/Controllers/Presensi/RekapController.php`, `app/Controllers/Presensi/PengaturanController.php`
- Create: `app/Views/layouts/public_izin.php`
- Create: `app/Views/presensi/scan.php`, `app/Views/presensi/izin_ortu.php`, `app/Views/presensi/rekap.php`, `app/Views/presensi/pengaturan.php`
- Modify: `app/Config/Routes.php`
- Test: `tests/feature/PresensiFlowTest.php`

**Interfaces:**
- Consumes: `AuthContext`, `WaQueueService`, `ProtectedUploadService`, tabel `presensi_*`, `hari_libur`, `siswa`, `rombel`.
- Produces:
  - `PresensiService::recordScan(string $code, string $method, ?int $operatorId, ?string $nowOverride = null): array`
  - `PresensiService::approveIzin(int $izinId, int $validatorUserId, string $decision, string $note): array`
  - `PresensiService::closeDailyAlfa(string $tanggal, int $operatorId): array`
  - Endpoint JSON `/presensi/scan/process` (respons < 100 ms), halaman publik `/presensi/izin-ortu` (tanpa login).

- [ ] **Step 1: Tulis tes gagal `tests/feature/PresensiFlowTest.php`**
  Uji:
  1. Scan masuk tepat waktu vs terlambat, scan ganda < 5 menit ditolak halus tanpa duplikasi `wa_outbox` (Review Focus #1), scan pulang setelah jam pulang.
  2. Verifikasi publik `/presensi/izin-ortu` sukses untuk `NISN + Tanggal Lahir` valid dan menolak generik untuk pasangan salah (Review Focus #1).
  3. Wali Kelas mencoba menyetujui izin siswa rombel lain mendapat HTTP `403` (Review Focus #2).
  4. Persetujuan izin multi-hari melewati hari libur & tanggal yang sudah punya jam scan gerbang, hanya mengisi hari efektif kosong + menulis `presensi_audit_log` + antre WA (Review Focus #3).
  5. Tombol tutup harian menandai siswa non-PKL tanpa hadir/izin sebagai `Alfa` + antre WA orang tua.
- [ ] **Step 2: Jalankan PHPUnit untuk memverifikasi gagal**
  Run: `vendor/bin/phpunit tests/feature/PresensiFlowTest.php`
  Expected: FAIL.
- [ ] **Step 3: Implementasikan `PresensiService`, seluruh controller & view E-Presensi**
  Sertakan Kios Scan (autofocus USB scanner + tombol kamera `html5-qrcode` + input manual lupa kartu + kartu feedback besar), Portal Izin Ortu mobile-first bersih tanpa login, serta halaman Rekap dengan segmented tabs (`Rekap Siswa` | `Log Harian & Status WA` | `Validasi Izin`), penguncian filter otomatis untuk Wali Kelas & Guru Wali, dan modal koreksi manual beraudit.
- [ ] **Step 4: Jalankan PHPUnit dan pastikan lulus**
  Run: `vendor/bin/phpunit tests/feature/PresensiFlowTest.php`
  Expected: PASS.
- [ ] **Step 5: Commit Task 3**
  Commit dengan pesan `feat: add E-Presensi dual-device kiosk, public parent leave portal, and multi-role recap`.

---

### Task 4: Mobile-First Teacher Report Portal, Tiered Validation & E-BK Suite (`/lapor`, `/bk`)

**Files:**
- Create: `app/Libraries/BkService.php`
- Create: `app/Controllers/Lapor/LaporController.php`
- Create: `app/Controllers/Bk/ValidasiController.php`, `app/Controllers/Bk/BkController.php`, `app/Controllers/Bk/KonselingController.php`, `app/Controllers/Bk/SuratController.php`, `app/Controllers/Bk/PrestasiController.php`
- Create: `app/Views/layouts/mobile_lapor.php`
- Create: `app/Views/lapor/index.php`, `app/Views/bk/validasi.php`, `app/Views/bk/index.php`, `app/Views/bk/konseling.php`, `app/Views/bk/prestasi.php`
- Modify: `app/Config/Routes.php`
- Test: `tests/feature/LaporAndBkTest.php`

**Interfaces:**
- Consumes: `AuthContext`, `WaQueueService`, `ProtectedUploadService`, `SimplePdfBuilder`.
- Produces:
  - `BkService::submitReport(array $payload, int $reporterUserId): int` (dipakai juga oleh SIAKAD Jurnal saat meneruskan `Bolos Jam`)
  - `BkService::validateReport(int $reportId, int $validatorUserId, string $decision, string $auditNote): array`
  - `BkService::evaluateThresholds(int $siswaId, int $taId): array`
  - `BkService::generateSuratPanggilanPdf(int $siswaId, int $issuerUserId, array $details): array`

- [ ] **Step 1: Tulis tes gagal `tests/feature/LaporAndBkTest.php`**
  Uji:
  1. Pelaporan kategori `BERAT` di `/lapor` berstatus awal `pending` namun langsung membuat 3 antrean `wa_outbox` (ke Wali Kelas, Guru Wali, BK) yang mencantumkan nama guru pelapor.
  2. Validasi di `/bk/validasi` menolak jika `audit_note` kosong; saat disetujui, mencatat `bk_log_validasi`, menambah `Poin Valid`, dan memicu `bk_log_eskalasi` + `wa_outbox` saat melewati ambang 25/50/75+.
  3. Wali Kelas ditolak (`403`) memvalidasi siswa rombel lain; `admin` & `kesiswaan` ditolak (`403`) membuka `/bk/konseling/*`, sedangkan `bk` mendapat `200` (Review Focus #2).
  4. Poin `bk_prestasi` tidak mengurangi `Poin Valid` pelanggaran; generator Surat Panggilan menghasilkan PDF valid (`%PDF-1.4`) tersimpan di `writable/uploads/surat/` + antre WA.
- [ ] **Step 2: Jalankan PHPUnit untuk memverifikasi gagal**
  Run: `vendor/bin/phpunit tests/feature/LaporAndBkTest.php`
  Expected: FAIL.
- [ ] **Step 3: Implementasikan `BkService`, `LaporController`, seluruh controller & view `/bk/*`**
  Pastikan `/lapor` tampil sangat ringkas *mobile-first* dengan scan kartu/pilih siswa, alert merah manis untuk pelanggaran berat, upload foto opsional, dan riwayat laporan pribadi; `/bk/validasi` memiliki pil `[Pending][Valid][Tolak]` + tombol `[WA Pelapor]` + modal catatan wajib; `/bk` menampilkan kartu ambang poin dinamis, aksi `[Buat Surat Panggilan PDF -> WA]`, konseling privat khusus BK, dan galeri piagam prestasi.
- [ ] **Step 4: Jalankan PHPUnit dan pastikan lulus**
  Run: `vendor/bin/phpunit tests/feature/LaporAndBkTest.php`
  Expected: PASS.
- [ ] **Step 5: Commit Task 4**
  Commit dengan pesan `feat: add mobile-first Lapor Guru, audited BK validation, thresholds, private counseling, PDF summons, and achievements`.

---

### Task 5: Sarpras Workshop & Library Double-Scan Circulation + Barcode Stickers (`/sarpras`, `/perpus`)

**Files:**
- Create: `app/Libraries/SirkulasiService.php`
- Create: `app/Controllers/Sarpras/SarprasController.php`, `app/Controllers/Perpus/PerpusController.php`
- Create: `app/Views/sarpras/index.php`, `app/Views/sarpras/sirkulasi.php`, `app/Views/sarpras/maintenance.php`, `app/Views/sarpras/stiker_print.php`, `app/Views/perpus/index.php`
- Modify: `app/Config/Routes.php`
- Test: `tests/feature/SarprasPerpusTest.php`

**Interfaces:**
- Consumes: `AuthContext`, tabel `aset_unit`, `aset_barang`, `sirkulasi_peminjaman`, `sirkulasi_detail`, `aset_maintenance`, `siswa`, `guru`.
- Produces:
  - `SirkulasiService::borrow(string $citizenCode, array $itemCodes, string $dueAt, int $officerId): array`
  - `SirkulasiService::returnItems(int $peminjamanId, array $conditionsByDetailId, int $officerId): array`

- [ ] **Step 1: Tulis tes gagal `tests/feature/SarprasPerpusTest.php`**
  Uji: lookup Kartu Warga + double-scan beruntun mengurangi `stok_tersedia` secara atomik, menolak peminjaman saat stok 0, pengembalian kondisi `Baik` mengembalikan stok, sedangkan `Rusak Ringan`/`Rusak Berat`/`Hilang` menahan stok tersedia dan otomatis membuat tiket di `aset_maintenance`, serta halaman cetak stiker barcode memuat kode `INV-TKJ-014` & `BUKU-0421`.
- [ ] **Step 2: Jalankan PHPUnit untuk memverifikasi gagal**
  Run: `vendor/bin/phpunit tests/feature/SarprasPerpusTest.php`
  Expected: FAIL.
- [ ] **Step 3: Implementasikan `SirkulasiService`, `SarprasController`, `PerpusController`, dan seluruh views**
  Lengkapi panel kiri Sirkulasi Double-Scan (scan Kartu Warga -> scan beruntun barcode item + batas kembali) dan panel kanan Master Aset/Buku dengan filter unit (Bengkel TKJ/RPL/TKR, Kantor Sarana, Perpustakaan), checkbox cetak stiker barcode, modal pengembalian pilih kondisi, serta tab Pemeliharaan (`maintenance`).
- [ ] **Step 4: Jalankan PHPUnit dan pastikan lulus**
  Run: `vendor/bin/phpunit tests/feature/SarprasPerpusTest.php`
  Expected: PASS.
- [ ] **Step 5: Commit Task 5**
  Commit dengan pesan `feat: add Sarpras workshop and Perpustakaan double-scan circulation, maintenance logs, and barcode stickers`.

---

### Task 6: Adaptive SIAKAD, Anti-Conflict Schedule, Teaching Journal & Academic Supervision (`/siakad`)

**Files:**
- Create: `app/Libraries/SiakadService.php`
- Create: `app/Controllers/Siakad/SiakadController.php`, `app/Controllers/Siakad/JadwalController.php`, `app/Controllers/Siakad/PerangkatController.php`, `app/Controllers/Siakad/JurnalController.php`, `app/Controllers/Siakad/SupervisiController.php`, `app/Controllers/Siakad/KalenderPklController.php`
- Create: `app/Views/siakad/dashboard.php`, `app/Views/siakad/jadwal.php`, `app/Views/siakad/perangkat.php`, `app/Views/siakad/jurnal.php`, `app/Views/siakad/monitoring.php`, `app/Views/siakad/supervisi.php`, `app/Views/siakad/kalender_pkl.php`
- Modify: `app/Config/Routes.php`
- Test: `tests/feature/SiakadFlowTest.php`

**Interfaces:**
- Consumes: `AuthContext`, `WaQueueService`, `ProtectedUploadService`, `SimplePdfBuilder`, `BkService::submitReport()`, `PresensiService` (`hari_libur`, `presensi_harian`).
- Produces:
  - `SiakadService::createSchedule(array $data): array` (anti-bentrok guru & ruang/bengkel)
  - `SiakadService::assignInval(int $jadwalId, string $tanggal, int $penggantiGuruId, int $assignedBy): int`
  - `SiakadService::submitJournal(array $payload, int $actorUserId): int` (tarik absen gerbang + opsional forward `Bolos Jam` ke `BkService::submitReport`)
  - `SiakadService::syncPklPeriod(array $pklData, int $actorUserId): int`

- [ ] **Step 1: Tulis tes gagal `tests/feature/SiakadFlowTest.php`**
  Uji:
  1. Penjadwalan menolak bentrok guru yang sama atau ruang/bengkel yang sama pada hari & slot jam identik.
  2. `KalenderPklController` menandai `XI TKJ 1` PKL (tersinkron ke `hari_libur` ber-`id_rombel`) tanpa meliburkan `XI RPL 1` pada perhitungan `PresensiService::closeDailyAlfa` (Review Focus #4).
  3. Penugasan `[Tugaskan Inval]` mengizinkan guru pengganti mengisi jurnal slot tersebut dan mengantre WA.
  4. Jurnal mengajar menarik status scan gerbang, meneruskan siswa `Bolos Jam` ke `bk_pelanggaran` berstatus `pending` berkode `BOLOS_JAM`; jurnal tanggal lampau terkunci otomatis sampai dibuka Admin (`Unlock`).
  5. Validasi Perangkat Ajar berstatus `Revisi` mengantrekan WA pengingat ke guru; Supervisi menghasilkan skor rubrik & PDF Berita Acara valid.
- [ ] **Step 2: Jalankan PHPUnit untuk memverifikasi gagal**
  Run: `vendor/bin/phpunit tests/feature/SiakadFlowTest.php`
  Expected: FAIL.
- [ ] **Step 3: Implementasikan `SiakadService`, seluruh controller SIAKAD, dan views adaptif Waka/Admin/Guru**
  Sertakan papan Monitoring KBM real-time (badge Hijau Terisi / Kuning Berjalan / Merah Jam Kosong + tombol `[Tugaskan Inval]`), form Jadwal Anti-Bentrok dengan notifikasi SweetAlert2, panel Slot Jam Bel & Unlock Jurnal khusus Admin, Validasi Perangkat Ajar (`[Pratinjau]` / `[Setujui]` / `[Revisi + WA]`), Jurnal Mengajar dengan tarik absen gerbang otomatis & checkbox `[x] Kirim ke E-BK`, serta Supervisi Akademik + Cetak Berita Acara PDF.
- [ ] **Step 4: Jalankan PHPUnit dan pastikan lulus**
  Run: `vendor/bin/phpunit tests/feature/SiakadFlowTest.php`
  Expected: PASS.
- [ ] **Step 5: Commit Task 6**
  Commit dengan pesan `feat: add adaptive SIAKAD with anti-conflict schedule, PKL sync, inval assignment, teaching journal, and supervision`.

---

### Task 7: Portal SPMI (PPEPP Auto-Linking) & Read-Only Assessor Mode (`/spmi`, `/spmi/asesor`)

**Files:**
- Create: `app/Libraries/SpmiMetricsService.php`
- Create: `app/Controllers/Spmi/SpmiController.php`, `app/Controllers/Spmi/AsesorController.php`
- Create: `app/Views/spmi/index.php`, `app/Views/spmi/drilldown.php`, `app/Views/spmi/asesor.php`
- Modify: `app/Config/Routes.php`
- Test: `tests/feature/SpmiAndAsesorTest.php`

**Interfaces:**
- Consumes: `AuthContext`, `ProtectedUploadService`, `SimplePdfBuilder`, seluruh tabel operasional Fase 1–3 (`presensi_harian`, `wa_outbox`, `bk_pelanggaran`, `bk_prestasi`, `aset_barang`, `sirkulasi_detail`, `siakad_jurnal`, `siakad_perangkat_ajar`, `spmi_*`).
- Produces:
  - `SpmiMetricsService::computeAll(int $taId, ?string $dateFrom = null, ?string $dateTo = null): array`
  - `SpmiMetricsService::drilldown(string $metricKey, int $taId, ?string $dateFrom = null, ?string $dateTo = null): array`

- [ ] **Step 1: Tulis tes gagal `tests/feature/SpmiAndAsesorTest.php`**
  Uji:
  1. `SpmiMetricsService::computeAll()` menghitung live query nyata untuk 4 komponen BAN-PDM (`K1.01`, `K2.01`, `K3.01`, `K4.01`, `K2.02`) dan angka berubah saat transaksi baru (jurnal/presensi/peminjaman/prestasi) ditambahkan.
  2. `drilldown()` pada rentang tanggal bebas mengembalikan record yang pembilangnya cocok 100% dengan KPI.
  3. Siklus PPEPP (simpan standar P1, unggah dokumen statis P2, catat temuan AMI E, buat RTL & pengesahan Kepsek P3/P4) berjalan untuk `tpmps`/`kepsek`/`admin`.
  4. Akun `asesor` mendapat `200` pada `/spmi/asesor` & `/spmi/drilldown/*` (tanpa tombol ubah/hapus di HTML) dan mendapat `403` pada seluruh `POST /spmi/*` (Review Focus #2).
- [ ] **Step 2: Jalankan PHPUnit untuk memverifikasi gagal**
  Run: `vendor/bin/phpunit tests/feature/SpmiAndAsesorTest.php`
  Expected: FAIL.
- [ ] **Step 3: Implementasikan `SpmiMetricsService`, `SpmiController`, `AsesorController`, dan views**
  Bangun KPI cards 4 komponen, grafik Chart.js realisasi vs target, tab terstruktur Siklus PPEPP (`P1 Penetapan` → `P2 Pelaksanaan` → `E AMI` → `P3/P4 Pengendalian & Peningkatan`), tombol `[Lihat Bukti Live ->]`, `[Galeri]`, `[Unduh]`, serta halaman khusus Mode Visitasi Asesor (`/spmi/asesor`) dengan pemilih rentang tanggal uji petik bebas dan badge `READ-ONLY`.
- [ ] **Step 4: Jalankan PHPUnit dan pastikan lulus**
  Run: `vendor/bin/phpunit tests/feature/SpmiAndAsesorTest.php`
  Expected: PASS.
- [ ] **Step 5: Commit Task 7**
  Commit dengan pesan `feat: add Portal SPMI with live BAN-PDM auto-linking, PPEPP cycle, and read-only assessor mode`.

---

### Task 8: Interactive GitHub Pages Demo (`/docs`), Codespaces `.devcontainer`, cPanel Guide & End-to-End Verification

**Files:**
- Create: `docs/index.html`, `docs/assets/css/sim-theme.css` (identik dengan `public/assets/css/sim-theme.css`), `docs/assets/js/seed.js`, `docs/assets/js/store.js`, `docs/assets/js/modules-part1.js`, `docs/assets/js/modules-part2.js`, `docs/assets/js/app.js` (+ salin `docs/assets/vendor/*` dan `docs/assets/img/logo-smkn1-masbagik.png`)
- Create: `.devcontainer/devcontainer.json`, `.devcontainer/Dockerfile`, `.devcontainer/setup.sh`, `.devcontainer/start.sh`
- Create: `README.md`, `PANDUAN_CPANEL.md`

**Interfaces:**
- Consumes: `public/assets/css/sim-theme.css`, `public/assets/vendor/*`, skema & data seed `database/db_sim_smkn1masbagik.sql`.
- Produces:
  - Demo interaktif 100% client-side di `https://nahda-code.github.io/sim-smkn1-masbagik/` mencakup seluruh 9 modul, 3 gerbang antarmuka, Role Switcher 1-klik, real JsBarcode/QRCode CR80 card print, Chart.js SPMI live auto-calculation, `localStorage` persistence + Reset Data Demo, nol tombol mati.
  - Lingkungan 1-klik GitHub Codespaces (PHP 8.3 + Apache + MariaDB + auto-import SQL).
  - Panduan lengkap upload mandiri ke cPanel (`PANDUAN_CPANEL.md`).

- [ ] **Step 1: Bangun demo interaktif GitHub Pages di `/docs`**
  Salin `sim-theme.css` dan aset lokal ke `docs/assets/`, bangun store `localStorage` dengan data SMKN 1 Masbagik identik dan implementasikan seluruh 9 modul + 3 gerbang antarmuka (Dashboard, Master+CSV+Cetak CR80 Barcode/QR, E-Presensi Kios Scan+Tutup Alfa+Rekap+WA Outbox, Portal Izin Ortu Publik, Portal Lapor Guru mobile-first, Validasi+E-BK+Konseling Privat+Cetak Surat Panggilan+Prestasi, Sarpras/Perpus Double-Scan+Maintenance+Stiker Barcode, SIAKAD Adaptif Anti-Bentrok+Inval+Perangkat+Jurnal Bolos Jam->E-BK+Supervisi+PKL, Portal SPMI PPEPP+Chart.js+Drill-Down+Mode Asesor Read-Only) + Role Switcher bar yang bersih.
- [ ] **Step 2: Buat `.devcontainer/` Codespaces, `README.md`, dan `PANDUAN_CPANEL.md`**
  Pastikan `setup.sh` mengimpor `database/db_sim_smkn1masbagik.sql`, membuat `.env` otomatis untuk URL Codespaces, dan `start.sh` menyalakan Apache + MariaDB pada port `8080`. Cantumkan daftar akun demo lengkap, link GitHub Pages, dan badge `Open in GitHub Codespaces` di `README.md`.
- [ ] **Step 3: Jalankan verifikasi menyeluruh (PHPUnit + MariaDB live server + Browser visual check desktop & mobile)**
  1. Jalankan seluruh suite PHPUnit: `vendor/bin/phpunit` -> 100% PASS.
  2. Instal/nyalakan MariaDB di VM, impor `database/db_sim_smkn1masbagik.sql`, jalankan server PHP CI4 + server statis `/docs`, verifikasi seluruh endpoint utama (HTTP 200, 0 error PHP/console, respons scan < 100 ms).
  3. Verifikasi visual & responsif (desktop `1440px` & mobile `390px`, 0px *horizontal overflow*) pada aplikasi CI4 maupun demo `/docs` untuk memastikan tampilan rapi, terstruktur, sangat clean, manis, dan seluruh kombinasi tombol bekerja sempurna.
- [ ] **Step 4: Commit, push ke `nahda-code/sim-smkn1-masbagik`, dan aktifkan GitHub Pages (`/docs`)**
  Push branch `main`, aktifkan GitHub Pages pada branch `main` folder `/docs` via `gh api`, dan verifikasi halaman live `https://nahda-code.github.io/sim-smkn1-masbagik/` dapat diakses (HTTP 200).
