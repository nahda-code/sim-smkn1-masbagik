# Sistem Informasi Sekolah Terpadu & Muara SPMI — SMKN 1 Masbagik

Ekosistem digital terpadu **SMK Negeri 1 Masbagik** lengkap **Fase 1–4 (9 Modul + 3 Gerbang Antarmuka)** berbasis **CodeIgniter 4.7 Turnkey + MySQL/MariaDB InnoDB (`db_sim_smkn1masbagik`)** yang dirancang **zero-install** (`vendor/` dan seluruh aset frontend dibundel lokal — siap langsung unggah ke **cPanel** maupun **XAMPP** tanpa Composer/Node).

---

## 1. Tes Langsung Instan di GitHub Pages (1 Detik — Tanpa Install)

Buka demo interaktif lengkap seluruh 9 modul, 3 gerbang, studio Kartu Warga CR80, Kios Scan, Portal Izin Ortu, E-BK, Sarpras/Perpus Double-Scan, SIAKAD, hingga Portal SPMI & Mode Asesor langsung di browser Anda:

👉 **[Buka Demo Interaktif GitHub Pages](https://nahda-code.github.io/sim-smkn1-masbagik/)**

---

## 2. Jalankan Aplikasi Asli PHP + MySQL di GitHub (1 Klik via Codespaces)

[![Open in GitHub Codespaces](https://github.com/codespaces/badge.svg)](https://codespaces.new/nahda-code/sim-smkn1-masbagik?quickstart=1)

1. Klik tombol **Open in GitHub Codespaces** di atas (atau **`<> Code` → `Codespaces` → `Create codespace on main`**).
2. Tunggu ~1–2 menit hingga container menyalakan **PHP 8.3 + Apache + MariaDB** dan mengimpor `database/db_sim_smkn1masbagik.sql` secara otomatis.
3. Tab browser otomatis membuka aplikasi CodeIgniter 4.7 asli pada port **`8080`**.

---

## 3. Siap Hosting Mandiri di cPanel (Tanpa Composer / Node)

Folder aplikasi CodeIgniter 4.7 utuh dan mandiri — file `.htaccess` di root otomatis meneruskan request ke `public/` dan **memblokir akses publik ke `/docs`, `/app`, `/writable`, `/vendor`, `/database`, dan `.env`**.  
Lihat panduan lengkap 5 menit di **[PANDUAN_CPANEL.md](PANDUAN_CPANEL.md)**.

---

## Daftar Akun Demo SSO (Password Semua Akun: `Sim12345!`)

| Username | Peran & Hak Akses |
|----------|-------------------|
| `admin` | Admin / Operator (Master Data, CSV Dapodik, Kartu CR80, Akun SSO, WA Outbox, Pengaturan Jam) |
| `piket` | Petugas Piket (Kios Scan <100ms, Input Manual Lupa Kartu, Tutup Alfa, Cetak Kartu CR80) |
| `walikelas` | Wali Kelas XI TKJ 1 (Validasi Izin & Pelanggaran terkunci otomatis ke kelasnya + SIAKAD Guru) |
| `guruwali` | Guru Wali Lintas Kelas (Pemantauan siswa dampingan lintas rombel + Portal Lapor Guru) |
| `kesiswaan` | Waka Kesiswaan (Validasi pelanggaran lintas kelas, Surat Panggilan PDF, Prestasi — tanpa catatan privat BK) |
| `bk` | Koordinator Guru BK (Ambang poin 25/50/75+, Surat Panggilan PDF, **Konseling Psikologis Privat**) |
| `kurikulum` | Waka Kurikulum + TPMPS (Jadwal Anti-Bentrok, Kalender PKL, Inval, Validasi Perangkat, Supervisi, Portal SPMI) |
| `sarpras` | Petugas Sarpras Bengkel (Sirkulasi Double-Scan alat praktik, Pengembalian Kondisi, Maintenance, Stiker Barcode) |
| `perpus` | Pustakawan (Katalog Buku, Sirkulasi Double-Scan, Stiker Barcode) |
| `kepsek` | Kepala Sekolah + TPMPS (Pengesahan RTL & Peningkatan Mutu Portal SPMI, Supervisi) |
| `asesor` | Akun Guest Asesor BAN-PDM (**100% Read-Only** — Uji petik rentang tanggal bebas di `/spmi/asesor`) |
| *(Tanpa Login)* | **Portal Izin Publik Orang Tua** di `/presensi/izin-ortu` (Contoh uji: NISN `0091000001`, Tgl Lahir `2009-04-12`) |

---

## Cakupan Modul (Fase 1–4)

- **Fase 1 (Pondasi):** Login SSO bcrypt + Multi-Peran + Mode Arsip Tahun Ajaran, Master Data + Import CSV Dapodik (auto-deteksi header), Cetak Kartu Warga CR80 (`85.6 × 53.98 mm` Code-128 & QR), E-Presensi Dual-Device (<100ms + `html5-qrcode`), Portal Izin Ortu Publik, Validasi Izin Multi-Hari, dan Antrean WA Asinkron (`wa_outbox` + `cron_wa.php`).
- **Fase 2 (Kesiswaan):** Portal Lapor Guru *mobile-first* (`/lapor`, WA otomatis kategori BERAT mencantumkan nama pelapor), Validasi Berjenjang dengan catatan audit wajib SPMI, E-BK Ambang Poin Dinamis (25/50/75+), Konseling Privat khusus BK (HTTP 403 bagi non-BK), Surat Panggilan PDF Pure-PHP, dan Galeri Prestasi terpisah.
- **Fase 3 (Aset & Akademik):** Sirkulasi Double-Scan Sarpras Bengkel & Perpustakaan, pengembalian kondisi fisik otomatis membuat tiket `aset_maintenance`, generator stiker barcode; SIAKAD adaptif dengan Jadwal Anti-Bentrok guru/ruang, Kalender PKL scoped per rombel, Penugasan Inval + WA, Validasi Perangkat Ajar + WA revisi, Jurnal Mengajar menarik absen gerbang + deteksi `Bolos Jam` ke E-BK, dan Supervisi Akademik + Berita Acara PDF.
- **Fase 4 (Muara Mutu):** Portal SPMI siklus PPEPP (P1 Penetapan, P2 Pelaksanaan Auto-Link Live Query + dokumen statis KSP/SK/SOP, E AMI, P3/P4 Pengendalian & Pengesahan Kepala Sekolah) serta Mode Visitasi Asesor 100% Read-Only.

---

## Menjalankan Tes Otomatis (TDD Suite)

```bash
php tests/run_tests.php
```
