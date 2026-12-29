# Panduan Pemasangan Mandiri di Shared Hosting cPanel (5 Menit Siap Jalan)

Aplikasi **SIM Terpadu & Muara SPMI SMKN 1 Masbagik** ini sudah bersifat **turnkey** (`vendor/` CodeIgniter 4.7 dan seluruh aset UI sudah dibundel). Anda **tidak perlu** SSH, Composer, maupun Node.js di cPanel.

## Persyaratan cPanel
- **PHP 8.2 atau 8.3** (atur lewat menu **Select PHP Version** / **MultiPHP Manager**).
- Ekstensi PHP aktif: `intl`, `mysqli`, `mbstring`, `gd`, `zip`, `fileinfo`, `openssl`.
- Database **MySQL / MariaDB** (engine InnoDB).

---

## Langkah 1 — Buat Database & Impor SQL
1. Buka **cPanel → MySQL® Databases** (atau **Manage My Databases**).
2. Buat database baru (misal `u12345_sim_masbagik`), buat user database + password kuat, lalu klik **Add User to Database** dengan **ALL PRIVILEGES**.
3. Buka **cPanel → phpMyAdmin**, pilih database tersebut, klik tab **Import**, lalu pilih file:
   ```
   database/db_sim_smkn1masbagik.sql
   ```
   Klik **Go / Import** hingga seluruh 40 tabel dan data awal SMKN 1 Masbagik terimpor.

## Langkah 2 — Unggah Berkas Aplikasi ke `public_html`
1. Unduh repository ini sebagai ZIP (`Code → Download ZIP`) dari GitHub.
2. Buka **cPanel → File Manager**, masuk ke folder domain/subdomain tujuan (misal `public_html/` atau `public_html/sim/`).
3. Klik **Upload**, unggah file ZIP, lalu klik kanan → **Extract**. Pindahkan isi folder hasil ekstrak sehingga `.htaccess`, `app/`, `public/`, `vendor/`, dan `writable/` berada langsung di folder tujuan.
   > **Catatan Keamanan:** File `.htaccess` di root otomatis meneruskan seluruh pengunjung ke folder `public/` serta **memblokir akses langsung ke `.env`, `app/`, `writable/`, `vendor/`, `database/`, dan `docs/`**.

## Langkah 3 — Atur File `.env`
1. Salin file `.env.example` menjadi `.env`.
2. Klik kanan `.env` → **Edit**, lalu sesuaikan konfigurasi database cPanel Anda:
   ```ini
   CI_ENVIRONMENT = production
   app.baseURL = 'https://sim.smkn1masbagik.sch.id/'
   app.indexPage = ''
   app.appTimezone = 'Asia/Makassar'

   database.default.hostname = 'localhost'
   database.default.database = 'u12345_sim_masbagik'
   database.default.username = 'u12345_sim_user'
   database.default.password = 'PASSWORD_DB_ANDA'
   database.default.DBDriver = 'MySQLi'
   database.default.port = 3306
   ```
3. Pastikan folder `writable/` beserta subfoldernya (`cache`, `logs`, `session`, `uploads`) memiliki izin tulis (`755` atau `775`).

## Langkah 4 — Aktifkan Cron Job Antrean WhatsApp (Opsional)
Agar pesan WA dari Kios Scan, Portal Izin Ortu, Pelanggaran Berat, dan SIAKAD terkirim otomatis secara asinkron:
1. Buka **cPanel → Cron Jobs**.
2. Pilih interval **Once Per Minute (`* * * * *`)** dan masukkan perintah:
   ```bash
   /usr/local/bin/php /home/USERNAME_CPANEL/public_html/cron_wa.php >/dev/null 2>&1
   ```
3. Masuk sebagai `admin` → menu **Jam & WA Gateway**, masukkan URL API & Token Fonnte/Wablas/WAHA Anda, lalu nonaktifkan centang **Mode Simulasi Lokal**.

## Langkah 5 — Ubah Kata Sandi Default
Buka alamat domain Anda di browser, masuk dengan `admin` / `Sim12345!`, dan segera perbarui kata sandi produksi di menu **Master Data → Akun SSO**.
