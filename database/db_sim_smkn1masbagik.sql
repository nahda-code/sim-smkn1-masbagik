
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `aset_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_barang` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_unit` int(10) unsigned NOT NULL,
  `kode_barcode` varchar(50) NOT NULL,
  `nama_barang` varchar(180) NOT NULL,
  `kategori` varchar(80) DEFAULT NULL,
  `stok_total` int(11) NOT NULL DEFAULT 1,
  `stok_tersedia` int(11) NOT NULL DEFAULT 1,
  `kondisi_baik` int(11) NOT NULL DEFAULT 1,
  `lokasi_rak` varchar(80) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_barcode` (`kode_barcode`),
  KEY `id_unit` (`id_unit`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `aset_barang` WRITE;
/*!40000 ALTER TABLE `aset_barang` DISABLE KEYS */;
INSERT INTO `aset_barang` VALUES
(1,1,'INV-TKJ-014','MikroTik RB750Gr3 Hex','Router',10,9,10,'Rak Lab TKJ A1','2026-12-29 18:32:47'),
(2,1,'INV-TKJ-022','Tang Crimping RJ45 Pro','Hand Tools',15,14,15,'Rak Lab TKJ A2','2026-12-29 18:32:47'),
(3,2,'INV-TKR-008','OBD2 Diagnostic Scanner','Diagnostik',4,4,4,'Lemari TKR B1','2026-12-29 18:32:47'),
(4,3,'INV-SRP-003','Proyektor Epson EB-X500','Multimedia',6,6,6,'Kantor Sarana','2026-12-29 18:32:47'),
(5,4,'BUKU-0421','Administrasi Infrastruktur Jaringan SMK XI','Buku Teks',25,24,25,'Rak 004 TI','2026-12-29 18:32:47'),
(6,4,'BUKU-0488','Pemrograman Web & Perangkat Bergerak','Buku Teks',20,20,20,'Rak 005 RPL','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `aset_barang` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `aset_maintenance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_maintenance` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_barang` int(10) unsigned NOT NULL,
  `id_sirkulasi_detail` int(10) unsigned DEFAULT NULL,
  `tanggal_lapor` date NOT NULL,
  `jenis_kerusakan` varchar(40) NOT NULL,
  `deskripsi` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'terbuka',
  `reported_by` int(10) unsigned NOT NULL,
  `resolved_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `aset_maintenance` WRITE;
/*!40000 ALTER TABLE `aset_maintenance` DISABLE KEYS */;
/*!40000 ALTER TABLE `aset_maintenance` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `aset_unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_unit` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_unit` varchar(30) NOT NULL,
  `nama_unit` varchar(120) NOT NULL,
  `jenis` varchar(30) NOT NULL DEFAULT 'bengkel',
  `penanggung_jawab` varchar(120) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_unit` (`kode_unit`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `aset_unit` WRITE;
/*!40000 ALTER TABLE `aset_unit` DISABLE KEYS */;
INSERT INTO `aset_unit` VALUES
(1,'BKL-TKJ','Bengkel TKJ','bengkel','Satriawan, S.Kom.'),
(2,'BKL-TKR','Bengkel TKR','bengkel','Muhammad Iqbal, S.T.'),
(3,'SRP-UMM','Kantor Sarana','sarpras','Muhammad Iqbal, S.T.'),
(4,'PERPUS','Perpustakaan','perpustakaan','Laila Fitriani, S.IP.');
/*!40000 ALTER TABLE `aset_unit` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_aturan_ambang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_aturan_ambang` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_ambang` varchar(100) NOT NULL,
  `min_poin` int(11) NOT NULL,
  `tindakan` varchar(180) NOT NULL,
  `kirim_wa_wk_gw` tinyint(1) NOT NULL DEFAULT 1,
  `wajib_konseling` tinyint(1) NOT NULL DEFAULT 0,
  `wajib_surat_panggilan` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_aturan_ambang` WRITE;
/*!40000 ALTER TABLE `bk_aturan_ambang` DISABLE KEYS */;
INSERT INTO `bk_aturan_ambang` VALUES
(1,'Ambang 1 (Peringatan & Koordinasi)',25,'WA otomatis Wali Kelas & Guru Wali',1,0,0),
(2,'Ambang 2 (Pembinaan Konseling BK)',50,'Wajib sesi konseling psikologis BK',1,1,0),
(3,'Ambang 3 (Panggilan Orang Tua)',75,'Terbitkan Surat Panggilan PDF + WA',1,1,1);
/*!40000 ALTER TABLE `bk_aturan_ambang` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_konseling`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_konseling` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `id_pelanggaran` int(10) unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `topik` varchar(180) NOT NULL,
  `catatan_privat_psikologis` text NOT NULL,
  `tindak_lanjut` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'selesai',
  `bk_user_id` int(10) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_konseling` WRITE;
/*!40000 ALTER TABLE `bk_konseling` DISABLE KEYS */;
INSERT INTO `bk_konseling` VALUES
(1,1,2,1,'2026-12-28','Pembinaan Kebiasaan & Lingkungan Pertemanan','RAHASIA BK: Siswa menyampaikan tekanan pergaulan luar sekolah dan kurang pengawasan sore hari. Bersedia ikut kontrak perilaku positif.','Koordinasi orang tua untuk pendampingan rumah dan jadwal kontrol mingguan.','selesai',6,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `bk_konseling` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_log_eskalasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_log_eskalasi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `id_aturan_ambang` int(10) unsigned NOT NULL,
  `total_poin_saat_eskalasi` int(11) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'terbuka',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_tahun_ajaran_id_siswa_id_aturan_ambang` (`id_tahun_ajaran`,`id_siswa`,`id_aturan_ambang`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_log_eskalasi` WRITE;
/*!40000 ALTER TABLE `bk_log_eskalasi` DISABLE KEYS */;
INSERT INTO `bk_log_eskalasi` VALUES
(1,1,2,1,40,'ditindaklanjuti','2026-12-29 18:32:47'),
(2,1,2,2,80,'ditindaklanjuti','2026-12-29 18:32:47'),
(3,1,2,3,80,'terbuka','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `bk_log_eskalasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_log_validasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_log_validasi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pelanggaran` int(10) unsigned NOT NULL,
  `validator_user_id` int(10) unsigned NOT NULL,
  `validator_role` varchar(40) NOT NULL,
  `keputusan` varchar(20) NOT NULL,
  `catatan_audit` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_pelanggaran` (`id_pelanggaran`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_log_validasi` WRITE;
/*!40000 ALTER TABLE `bk_log_validasi` DISABLE KEYS */;
INSERT INTO `bk_log_validasi` VALUES
(1,1,6,'bk','valid','Terverifikasi bersama Wali Kelas XI TKJ 1 dan siswa mengakui.','2026-12-29 18:32:47'),
(2,2,5,'kesiswaan','valid','Terverifikasi saksi petugas piket; naik ke Ambang 3.','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `bk_log_validasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_master_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_master_pelanggaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama_pelanggaran` varchar(180) NOT NULL,
  `kategori` varchar(20) NOT NULL DEFAULT 'Ringan',
  `poin` int(11) NOT NULL DEFAULT 5,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_master_pelanggaran` WRITE;
/*!40000 ALTER TABLE `bk_master_pelanggaran` DISABLE KEYS */;
INSERT INTO `bk_master_pelanggaran` VALUES
(1,'PLG-R01','Atribut seragam tidak lengkap','Ringan',5,0,1),
(2,'PLG-R02','Terlambat masuk gerbang > 15 menit','Ringan',5,0,1),
(3,'BOLOS_JAM','Bolos jam pelajaran (tercatat di gerbang)','Sedang',15,1,1),
(4,'PLG-S02','Menggunakan HP saat praktik bengkel','Sedang',15,0,1),
(5,'PLG-B01','Merokok di lingkungan sekolah','Berat',40,0,1),
(6,'PLG-B02','Perkelahian / perundungan','Berat',50,0,1);
/*!40000 ALTER TABLE `bk_master_pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_pelanggaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `id_master_pelanggaran` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `kategori_snapshot` varchar(20) NOT NULL,
  `poin_snapshot` int(11) NOT NULL DEFAULT 0,
  `kronologi` text NOT NULL,
  `foto_bukti` varchar(255) DEFAULT NULL,
  `pelapor_user_id` int(10) unsigned NOT NULL,
  `pelapor_nama_snapshot` varchar(120) NOT NULL,
  `sumber` varchar(30) NOT NULL DEFAULT 'lapor_guru',
  `status_validasi` varchar(20) NOT NULL DEFAULT 'pending',
  `status_penanganan` varchar(30) NOT NULL DEFAULT 'belum',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_tahun_ajaran_status_validasi` (`id_tahun_ajaran`,`status_validasi`),
  KEY `id_siswa` (`id_siswa`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_pelanggaran` WRITE;
/*!40000 ALTER TABLE `bk_pelanggaran` DISABLE KEYS */;
INSERT INTO `bk_pelanggaran` VALUES
(1,1,2,5,'2026-12-27','Berat',40,'Kedapatan merokok di belakang bengkel TKR saat jam istirahat.',NULL,7,'Ahmad Hidayat, S.Kom.','lapor_guru','valid','dalam_pembinaan','2026-12-29 18:32:47'),
(2,1,2,5,'2026-12-28','Berat',40,'Mengulangi pelanggaran merokok di area parkir belakang.',NULL,5,'Lalu Herman, S.Pd.','lapor_guru','valid','dalam_pembinaan','2026-12-29 18:32:47'),
(3,1,3,4,'2026-12-29','Sedang',15,'Bermain gim di HP saat praktikum instalasi jaringan.',NULL,3,'Satriawan, S.Kom.','lapor_guru','pending','belum','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `bk_pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_prestasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_prestasi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `nama_prestasi` varchar(180) NOT NULL,
  `tingkat` varchar(50) NOT NULL DEFAULT 'Kabupaten',
  `peringkat` varchar(50) NOT NULL DEFAULT 'Juara 1',
  `tanggal` date NOT NULL,
  `poin_apresiasi` int(11) NOT NULL DEFAULT 20,
  `file_piagam` varchar(255) DEFAULT NULL,
  `status_verifikasi` varchar(20) NOT NULL DEFAULT 'terverifikasi',
  `input_by` int(10) unsigned NOT NULL,
  `verified_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_prestasi` WRITE;
/*!40000 ALTER TABLE `bk_prestasi` DISABLE KEYS */;
INSERT INTO `bk_prestasi` VALUES
(1,1,1,'Juara 1 LKS IT Network Systems Administration Provinsi NTB','Provinsi','Juara 1','2026-12-27',40,NULL,'terverifikasi',3,5,'2026-12-29 18:32:47'),
(2,1,5,'Juara 2 Web Technologies LKS Kabupaten Lombok Timur','Kabupaten','Juara 2','2026-12-28',25,NULL,'terverifikasi',12,5,'2026-12-29 18:32:47'),
(3,1,2,'Partisipasi Tim Futsal Pelajar SMKN 1 Masbagik','Sekolah','Finalis','2026-12-27',10,NULL,'terverifikasi',5,5,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `bk_prestasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_surat_panggilan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_surat_panggilan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `nomor_surat` varchar(80) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `tanggal_panggilan` date NOT NULL,
  `waktu_panggilan` varchar(30) NOT NULL DEFAULT '09:00 WITA',
  `tempat` varchar(120) NOT NULL DEFAULT 'Ruang BK SMKN 1 Masbagik',
  `perihal` varchar(180) NOT NULL,
  `total_poin` int(11) NOT NULL DEFAULT 0,
  `file_pdf` varchar(255) DEFAULT NULL,
  `wa_sent` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(10) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_surat_panggilan` WRITE;
/*!40000 ALTER TABLE `bk_surat_panggilan` DISABLE KEYS */;
/*!40000 ALTER TABLE `bk_surat_panggilan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bk_template_surat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bk_template_surat` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(40) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `perihal` varchar(180) NOT NULL,
  `isi_template` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bk_template_surat` WRITE;
/*!40000 ALTER TABLE `bk_template_surat` DISABLE KEYS */;
INSERT INTO `bk_template_surat` VALUES
(1,'SP-ORTU','Surat Panggilan Orang Tua / Wali Siswa','Undangan Koordinasi Pembinaan Kedisiplinan Peserta Didik','Sehubungan dengan hasil pemantauan kedisiplinan dan akumulasi poin pelanggaran putra/putri Bapak/Ibu di SMKN 1 Masbagik, kami mengundang kehadiran Bapak/Ibu untuk berdiskusi dan mencari solusi pembinaan terbaik bersama Tim BK dan Wali Kelas.');
/*!40000 ALTER TABLE `bk_template_surat` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `guru` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nip` varchar(40) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `jenis` varchar(20) NOT NULL DEFAULT 'Guru',
  `jabatan` varchar(80) DEFAULT NULL,
  `no_wa` varchar(30) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nip` (`nip`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` VALUES
(1,'197005121998021001','Makbuludin, S.Pd., M.Pd.','Guru','Kepala Sekolah','081907100001',NULL,1,'2026-12-29 18:32:47'),
(2,'198504102010011002','Ahmad Hidayat, S.Kom.','Guru','Waka Kurikulum','081907100002',NULL,1,'2026-12-29 18:32:47'),
(3,'198709142011011003','Lalu Herman, S.Pd.','Guru','Waka Kesiswaan','081907100003',NULL,1,'2026-12-29 18:32:47'),
(4,'199003212015032004','Baiq Nurul Aini, S.Pd.','Guru','Koordinator Guru BK','081907100004',NULL,1,'2026-12-29 18:32:47'),
(5,'199312312019031005','Satriawan, S.Kom.','Guru','Guru TKJ / Wali Kelas','081907100005',NULL,1,'2026-12-29 18:32:47'),
(6,'199207182019032006','Siti Rohani, S.Kom.','Guru','Guru RPL / Wali Kelas','081907100006',NULL,1,'2026-12-29 18:32:47'),
(7,'198811052014021007','Muhammad Iqbal, S.T.','Guru','Kepala Bengkel / Guru','081907100007',NULL,1,'2026-12-29 18:32:47'),
(8,'199106222018012008','Rina Kartika, S.Pd.','Guru','Guru Mapel / Guru Wali','081907100008',NULL,1,'2026-12-29 18:32:47'),
(9,'199408112020121009','Hendra Wijaya, A.Md.','Staf','Petugas Piket & TU','081907100009',NULL,1,'2026-12-29 18:32:47'),
(10,'199501192022032010','Laila Fitriani, S.IP.','Staf','Pustakawan','081907100010',NULL,1,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `hari_libur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hari_libur` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `keterangan` varchar(180) NOT NULL,
  `tipe` varchar(30) NOT NULL DEFAULT 'libur_nasional',
  `id_rombel` int(10) unsigned DEFAULT NULL,
  `tingkat` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tanggal_mulai_tanggal_selesai` (`tanggal_mulai`,`tanggal_selesai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `hari_libur` WRITE;
/*!40000 ALTER TABLE `hari_libur` DISABLE KEYS */;
/*!40000 ALTER TABLE `hari_libur` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jurusan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jurusan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(20) NOT NULL,
  `nama_jurusan` varchar(120) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jurusan` WRITE;
/*!40000 ALTER TABLE `jurusan` DISABLE KEYS */;
INSERT INTO `jurusan` VALUES
(1,'TKJ','Teknik Komputer dan Jaringan','2026-12-29 18:32:47'),
(2,'RPL','Rekayasa Perangkat Lunak','2026-12-29 18:32:47'),
(3,'TKR','Teknik Kendaraan Ringan','2026-12-29 18:32:47'),
(4,'KLN','Kuliner','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `jurusan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kartu_pengaturan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kartu_pengaturan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(150) NOT NULL,
  `alamat_sekolah` varchar(255) NOT NULL,
  `kepala_sekolah` varchar(120) NOT NULL,
  `nip_kepsek` varchar(50) NOT NULL,
  `ketua_tpmps` varchar(120) NOT NULL,
  `nip_tpmps` varchar(50) NOT NULL,
  `masa_berlaku` varchar(100) NOT NULL DEFAULT 'Berlaku Selama Aktif',
  `catatan_belakang` text DEFAULT NULL,
  `default_code_mode` varchar(20) NOT NULL DEFAULT 'both',
  `default_side_mode` varchar(20) NOT NULL DEFAULT 'duplex',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kartu_pengaturan` WRITE;
/*!40000 ALTER TABLE `kartu_pengaturan` DISABLE KEYS */;
INSERT INTO `kartu_pengaturan` VALUES
(1,'SMK NEGERI 1 MASBAGIK','Jl. Raya Masbagik - Selong, Masbagik Selatan, Lombok Timur, NTB','Makbuludin, S.Pd., M.Pd.','197005121998021001','Ahmad Hidayat, S.Kom.','198504102010011002','Berlaku Selama Aktif','Kartu ini merupakan identitas resmi warga SMKN 1 Masbagik untuk E-Presensi, Bengkel, dan Perpustakaan.','both','duplex');
/*!40000 ALTER TABLE `kartu_pengaturan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2026-12-29-000001','App\\Database\\Migrations\\CreateInitialSimSchema','default','App',1798540367,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `presensi_audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi_audit_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_presensi` int(10) unsigned DEFAULT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `aksi` varchar(60) NOT NULL,
  `nilai_lama` varchar(120) DEFAULT NULL,
  `nilai_baru` varchar(120) DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `actor_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `presensi_audit_log` WRITE;
/*!40000 ALTER TABLE `presensi_audit_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `presensi_audit_log` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `presensi_harian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi_harian` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` varchar(10) DEFAULT NULL,
  `jam_pulang` varchar(10) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Hadir',
  `metode_scan` varchar(30) NOT NULL DEFAULT 'usb_scanner',
  `catatan` varchar(255) DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_siswa_tanggal` (`id_siswa`,`tanggal`),
  KEY `id_tahun_ajaran_tanggal` (`id_tahun_ajaran`,`tanggal`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `presensi_harian` WRITE;
/*!40000 ALTER TABLE `presensi_harian` DISABLE KEYS */;
INSERT INTO `presensi_harian` VALUES
(1,1,1,'2026-12-29','07:04',NULL,'Hadir','usb_scanner','Tepat waktu',NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(2,1,2,'2026-12-29','07:19',NULL,'Terlambat','usb_scanner','Telat 4 menit',NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(3,1,3,'2026-12-29','06:58',NULL,'Hadir','usb_scanner','Tepat waktu',NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(4,1,5,'2026-12-29','07:02',NULL,'Hadir','kamera_hp','Tepat waktu',NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(5,1,6,'2026-12-29','07:05',NULL,'Hadir','usb_scanner','Tepat waktu',NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(6,1,1,'2026-12-28','07:01','15:02','Hadir','usb_scanner',NULL,NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(7,1,2,'2026-12-28','07:10','15:05','Hadir','usb_scanner',NULL,NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(8,1,4,'2026-12-28',NULL,NULL,'Sakit','izin_ortu','Demam (surat disetujui)',NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `presensi_harian` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `presensi_izin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi_izin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `jenis` varchar(15) NOT NULL DEFAULT 'Sakit',
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `alasan` text NOT NULL,
  `file_surat` varchar(255) DEFAULT NULL,
  `nama_pengaju` varchar(120) DEFAULT NULL,
  `no_wa_pengaju` varchar(30) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `validated_by` int(10) unsigned DEFAULT NULL,
  `validated_at` datetime DEFAULT NULL,
  `catatan_validasi` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_tahun_ajaran_status` (`id_tahun_ajaran`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `presensi_izin` WRITE;
/*!40000 ALTER TABLE `presensi_izin` DISABLE KEYS */;
INSERT INTO `presensi_izin` VALUES
(1,1,4,'Sakit','2026-12-29','2026-12-29','Demam tinggi, istirahat atas saran bidan desa.',NULL,'Zainal Abidin','081907200004','pending',NULL,NULL,NULL,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `presensi_izin` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `presensi_pengaturan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi_pengaturan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `jam_masuk_mulai` varchar(8) NOT NULL DEFAULT '06:00',
  `jam_masuk_batas` varchar(8) NOT NULL DEFAULT '07:15',
  `jam_pulang_mulai` varchar(8) NOT NULL DEFAULT '14:00',
  `wa_provider` varchar(30) NOT NULL DEFAULT 'fonnte',
  `wa_api_url` varchar(255) DEFAULT NULL,
  `wa_api_token` varchar(255) DEFAULT NULL,
  `wa_simulation_mode` tinyint(1) NOT NULL DEFAULT 1,
  `wa_sender_name` varchar(100) NOT NULL DEFAULT 'SMKN 1 Masbagik',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `presensi_pengaturan` WRITE;
/*!40000 ALTER TABLE `presensi_pengaturan` DISABLE KEYS */;
INSERT INTO `presensi_pengaturan` VALUES
(1,'06:00','07:15','14:00','fonnte','https://api.fonnte.com/send','',1,'SIM SMKN 1 Masbagik');
/*!40000 ALTER TABLE `presensi_pengaturan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rombel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rombel` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_jurusan` int(10) unsigned NOT NULL,
  `id_wali_kelas` int(10) unsigned DEFAULT NULL,
  `nama_rombel` varchar(50) NOT NULL,
  `tingkat` varchar(10) NOT NULL DEFAULT 'XI',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_tahun_ajaran` (`id_tahun_ajaran`),
  KEY `id_wali_kelas` (`id_wali_kelas`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rombel` WRITE;
/*!40000 ALTER TABLE `rombel` DISABLE KEYS */;
INSERT INTO `rombel` VALUES
(1,1,1,5,'XI TKJ 1','XI','2026-12-29 18:32:47'),
(2,1,2,6,'XI RPL 1','XI','2026-12-29 18:32:47'),
(3,1,3,7,'XI TKR 1','XI','2026-12-29 18:32:47'),
(4,1,4,8,'X KLN 1','X','2026-12-29 18:32:47'),
(5,2,1,5,'X TKJ 1','X','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `rombel` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_inval`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_inval` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_jadwal` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `id_guru_pengganti` int(10) unsigned NOT NULL,
  `alasan` varchar(255) DEFAULT NULL,
  `assigned_by` int(10) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_jadwal_tanggal` (`id_jadwal`,`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_inval` WRITE;
/*!40000 ALTER TABLE `siakad_inval` DISABLE KEYS */;
/*!40000 ALTER TABLE `siakad_inval` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_jadwal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_jadwal` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `hari` int(11) NOT NULL,
  `id_slot_mulai` int(10) unsigned NOT NULL,
  `id_slot_selesai` int(10) unsigned NOT NULL,
  `id_rombel` int(10) unsigned NOT NULL,
  `id_mapel` int(10) unsigned NOT NULL,
  `id_guru` int(10) unsigned NOT NULL,
  `ruang_bengkel` varchar(80) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_tahun_ajaran_hari` (`id_tahun_ajaran`,`hari`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_jadwal` WRITE;
/*!40000 ALTER TABLE `siakad_jadwal` DISABLE KEYS */;
INSERT INTO `siakad_jadwal` VALUES
(1,1,2,1,4,1,1,5,'Lab TKJ 1'),
(2,1,2,5,6,2,2,6,'Lab RPL 1'),
(3,1,2,1,3,3,3,7,'Bengkel TKR'),
(4,1,2,4,5,4,4,8,'Ruang Teori 04');
/*!40000 ALTER TABLE `siakad_jadwal` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_jurnal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_jurnal` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_jadwal` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `id_guru_pengisi` int(10) unsigned NOT NULL,
  `materi_atp` text NOT NULL,
  `catatan_kbm` text DEFAULT NULL,
  `foto_kbm` varchar(255) DEFAULT NULL,
  `is_inval` tinyint(1) NOT NULL DEFAULT 0,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `unlocked_by` int(10) unsigned DEFAULT NULL,
  `unlocked_until` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_jadwal_tanggal` (`id_jadwal`,`tanggal`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_jurnal` WRITE;
/*!40000 ALTER TABLE `siakad_jurnal` DISABLE KEYS */;
INSERT INTO `siakad_jurnal` VALUES
(1,1,1,'2026-12-29',5,'Konfigurasi DHCP Server, DNS & NAT Masquerade MikroTik RB750Gr3','Praktikum berjalan lancar, 1 siswa perlu pendampingan konfigurasi gateway.',NULL,0,0,NULL,NULL,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `siakad_jurnal` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_kalender_pkl`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_kalender_pkl` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `nama_kegiatan` varchar(150) NOT NULL,
  `id_rombel` int(10) unsigned DEFAULT NULL,
  `tingkat` varchar(10) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `lokasi_dudi` varchar(180) DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_kalender_pkl` WRITE;
/*!40000 ALTER TABLE `siakad_kalender_pkl` DISABLE KEYS */;
/*!40000 ALTER TABLE `siakad_kalender_pkl` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_mapel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_mapel` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_mapel` varchar(30) NOT NULL,
  `nama_mapel` varchar(150) NOT NULL,
  `kelompok` varchar(30) NOT NULL DEFAULT 'Kejuruan',
  `id_jurusan` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_mapel` (`kode_mapel`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_mapel` WRITE;
/*!40000 ALTER TABLE `siakad_mapel` DISABLE KEYS */;
INSERT INTO `siakad_mapel` VALUES
(1,'TKJ-AIJ','Administrasi Infrastruktur Jaringan','Kejuruan',1),
(2,'RPL-PWB','Pemrograman Web & Basis Data','Kejuruan',2),
(3,'TKR-PMS','Pemeliharaan Mesin Kendaraan Ringan','Kejuruan',3),
(4,'UMM-MTK','Matematika Terapan SMK','Umum',NULL);
/*!40000 ALTER TABLE `siakad_mapel` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_perangkat_ajar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_perangkat_ajar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_guru` int(10) unsigned NOT NULL,
  `id_mapel` int(10) unsigned NOT NULL,
  `tingkat` varchar(10) NOT NULL DEFAULT 'XI',
  `jenis` varchar(30) NOT NULL DEFAULT 'Modul Ajar',
  `judul` varchar(200) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status_validasi` varchar(20) NOT NULL DEFAULT 'pending',
  `catatan_waka` text DEFAULT NULL,
  `validated_by` int(10) unsigned DEFAULT NULL,
  `validated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_perangkat_ajar` WRITE;
/*!40000 ALTER TABLE `siakad_perangkat_ajar` DISABLE KEYS */;
INSERT INTO `siakad_perangkat_ajar` VALUES
(1,1,5,1,'XI','Modul Ajar','Modul Ajar Routing & NAT MikroTik Kelas XI',NULL,'disetujui',NULL,7,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(2,1,6,2,'XI','ATP','Alur Tujuan Pembelajaran Pemrograman Web CI4',NULL,'disetujui',NULL,7,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(3,1,7,3,'XI','CP','Capaian Pembelajaran Sistem EFI & OBD2',NULL,'pending',NULL,NULL,NULL,'2026-12-29 18:32:47'),
(4,1,8,4,'X','Prota','Program Tahunan Matematika Terapan X',NULL,'disetujui',NULL,7,'2026-12-29 18:32:47','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `siakad_perangkat_ajar` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_presensi_mapel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_presensi_mapel` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_jurnal` int(10) unsigned NOT NULL,
  `id_siswa` int(10) unsigned NOT NULL,
  `status_gerbang` varchar(25) DEFAULT NULL,
  `jam_gerbang` varchar(10) DEFAULT NULL,
  `status_mapel` varchar(25) NOT NULL DEFAULT 'Hadir',
  `sent_to_bk` tinyint(1) NOT NULL DEFAULT 0,
  `id_bk_pelanggaran` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_jurnal` (`id_jurnal`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_presensi_mapel` WRITE;
/*!40000 ALTER TABLE `siakad_presensi_mapel` DISABLE KEYS */;
INSERT INTO `siakad_presensi_mapel` VALUES
(1,1,1,'Hadir','07:04','Hadir',0,NULL),
(2,1,2,'Terlambat','07:19','Hadir',0,NULL),
(3,1,3,'Hadir','06:58','Hadir',0,NULL);
/*!40000 ALTER TABLE `siakad_presensi_mapel` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_slot_jam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_slot_jam` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `jam_ke` int(11) NOT NULL,
  `jam_mulai` varchar(8) NOT NULL,
  `jam_selesai` varchar(8) NOT NULL,
  `keterangan` varchar(80) DEFAULT NULL,
  `is_istirahat` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_slot_jam` WRITE;
/*!40000 ALTER TABLE `siakad_slot_jam` DISABLE KEYS */;
INSERT INTO `siakad_slot_jam` VALUES
(1,1,'07:15','08:00','Jam ke-1',0),
(2,2,'08:00','08:45','Jam ke-2',0),
(3,3,'08:45','09:30','Jam ke-3',0),
(4,4,'09:45','10:30','Jam ke-4',0),
(5,5,'10:30','11:15','Jam ke-5',0),
(6,6,'11:15','12:00','Jam ke-6',0);
/*!40000 ALTER TABLE `siakad_slot_jam` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siakad_supervisi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siakad_supervisi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_guru` int(10) unsigned NOT NULL,
  `id_mapel` int(10) unsigned NOT NULL,
  `id_rombel` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `skor_perencanaan` int(11) NOT NULL DEFAULT 85,
  `skor_pelaksanaan` int(11) NOT NULL DEFAULT 85,
  `skor_asesmen` int(11) NOT NULL DEFAULT 85,
  `skor_akhir` decimal(5,2) NOT NULL DEFAULT 85.00,
  `predikat` varchar(30) NOT NULL DEFAULT 'Baik',
  `rekomendasi` text DEFAULT NULL,
  `supervisor_user_id` int(10) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siakad_supervisi` WRITE;
/*!40000 ALTER TABLE `siakad_supervisi` DISABLE KEYS */;
INSERT INTO `siakad_supervisi` VALUES
(1,1,5,1,1,'2026-12-28',92,90,88,90.00,'Amat Baik','Pertahankan metode praktikum berbasis studi kasus industri jaringan.',7,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `siakad_supervisi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sirkulasi_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sirkulasi_detail` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_peminjaman` int(10) unsigned NOT NULL,
  `id_barang` int(10) unsigned NOT NULL,
  `kode_barcode` varchar(50) NOT NULL,
  `nama_barang` varchar(180) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `status_kembali` varchar(20) NOT NULL DEFAULT 'dipinjam',
  `kondisi_kembali` varchar(30) DEFAULT NULL,
  `catatan_kembali` varchar(255) DEFAULT NULL,
  `returned_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_peminjaman` (`id_peminjaman`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sirkulasi_detail` WRITE;
/*!40000 ALTER TABLE `sirkulasi_detail` DISABLE KEYS */;
INSERT INTO `sirkulasi_detail` VALUES
(1,1,1,'INV-TKJ-014','MikroTik RB750Gr3 Hex',1,'dipinjam',NULL,NULL,NULL),
(2,1,2,'INV-TKJ-022','Tang Crimping RJ45 Pro',1,'dipinjam',NULL,NULL,NULL),
(3,2,5,'BUKU-0421','Administrasi Infrastruktur Jaringan SMK XI',1,'dipinjam',NULL,NULL,NULL);
/*!40000 ALTER TABLE `sirkulasi_detail` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sirkulasi_peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sirkulasi_peminjaman` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `kode_transaksi` varchar(40) NOT NULL,
  `peminjam_tipe` varchar(20) NOT NULL DEFAULT 'siswa',
  `peminjam_id` int(10) unsigned NOT NULL,
  `peminjam_kode` varchar(40) NOT NULL,
  `peminjam_nama` varchar(120) NOT NULL,
  `peminjam_unit` varchar(80) NOT NULL,
  `id_unit` int(10) unsigned NOT NULL,
  `tanggal_pinjam` datetime NOT NULL,
  `batas_kembali` datetime NOT NULL,
  `tanggal_kembali` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'dipinjam',
  `officer_user_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_transaksi` (`kode_transaksi`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sirkulasi_peminjaman` WRITE;
/*!40000 ALTER TABLE `sirkulasi_peminjaman` DISABLE KEYS */;
INSERT INTO `sirkulasi_peminjaman` VALUES
(1,1,'PINJAM-20261229-001','siswa',1,'2026001','Baiq Aulia Rahma','XI TKJ 1',1,'2026-12-29 18:32:47','2026-12-29 15:00:00',NULL,'dipinjam',8),
(2,1,'PERPUS-20261229-002','siswa',1,'2026001','Baiq Aulia Rahma','XI TKJ 1',4,'2026-12-29 18:32:47','2027-01-05 15:00:00',NULL,'dipinjam',9);
/*!40000 ALTER TABLE `sirkulasi_peminjaman` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `siswa` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nis` varchar(30) NOT NULL,
  `nisn` varchar(30) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `jk` varchar(5) NOT NULL DEFAULT 'L',
  `tgl_lahir` date DEFAULT NULL,
  `nama_ortu` varchar(120) DEFAULT NULL,
  `no_wa_ortu` varchar(30) DEFAULT NULL,
  `id_rombel` int(10) unsigned NOT NULL,
  `id_guru_wali` int(10) unsigned DEFAULT NULL,
  `status_pkl` tinyint(1) NOT NULL DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  KEY `nisn` (`nisn`),
  KEY `id_rombel` (`id_rombel`),
  KEY `id_guru_wali` (`id_guru_wali`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES
(1,'2026001','0091000001','Baiq Aulia Rahma','P','2009-04-12','H. Lalu Rahmat','081907200001',1,8,0,NULL,1,'2026-12-29 18:32:47'),
(2,'2026002','0091000002','Lalu Rizky Pratama','L','2009-06-20','Lalu Darmawan','081907200002',1,8,0,NULL,1,'2026-12-29 18:32:47'),
(3,'2026003','0091000003','M. Fajar Ramadhan','L','2009-08-15','Samsul Hadi','081907200003',1,5,0,NULL,1,'2026-12-29 18:32:47'),
(4,'2026004','0091000004','Nadia Putri Lestari','P','2009-02-10','Zainal Abidin','081907200004',1,5,0,NULL,1,'2026-12-29 18:32:47'),
(5,'2026005','0091000005','Ahmad Dani Saputra','L','2009-11-03','H. Munir','081907200005',2,8,0,NULL,1,'2026-12-29 18:32:47'),
(6,'2026006','0091000006','Siti Aminah Zahra','P','2009-05-18','Abdul Majid','081907200006',2,6,0,NULL,1,'2026-12-29 18:32:47'),
(7,'2026007','0091000007','Rendi Kurniawan','L','2009-09-25','Kurnia Adi','081907200007',2,6,0,NULL,1,'2026-12-29 18:32:47'),
(8,'2026008','0091000008','Baiq Salsa Nabila','P','2009-07-08','Lalu Suparman','081907200008',2,8,0,NULL,1,'2026-12-29 18:32:47'),
(9,'2026009','0091000009','Yoga Pratama Putra','L','2009-03-14','Suhardi','081907200009',3,7,0,NULL,1,'2026-12-29 18:32:47'),
(10,'2026010','0091000010','Dika Ramadhan','L','2009-12-01','M. Nurdin','081907200010',3,7,0,NULL,1,'2026-12-29 18:32:47'),
(11,'2026011','0091000011','Fitria Handayani','P','2010-01-22','Hasan Basri','081907200011',4,8,0,NULL,1,'2026-12-29 18:32:47'),
(12,'2026012','0091000012','Rizka Amalia Putri','P','2010-03-30','H. Syamsudin','081907200012',4,8,0,NULL,1,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `spmi_audit_tindak_lanjut`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `spmi_audit_tindak_lanjut` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_indikator` int(10) unsigned NOT NULL,
  `tahap` varchar(30) NOT NULL DEFAULT 'AMI',
  `realisasi_snapshot` decimal(6,2) NOT NULL DEFAULT 0.00,
  `target_snapshot` decimal(6,2) NOT NULL DEFAULT 0.00,
  `temuan` text NOT NULL,
  `rencana_tindak_lanjut` text DEFAULT NULL,
  `pic_nama` varchar(120) DEFAULT NULL,
  `tenggat` date DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'proses',
  `disahkan_kepsek` tinyint(1) NOT NULL DEFAULT 0,
  `disahkan_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `spmi_audit_tindak_lanjut` WRITE;
/*!40000 ALTER TABLE `spmi_audit_tindak_lanjut` DISABLE KEYS */;
INSERT INTO `spmi_audit_tindak_lanjut` VALUES
(1,1,1,'AMI',75.00,85.00,'Masih terdapat 1 perangkat ajar CP yang belum divalidasi dan 3 jadwal harian belum terisi jurnal.','Waka Kurikulum mengaktifkan notifikasi WA pengingat revisi perangkat ajar dan monitoring jam kosong.','Ahmad Hidayat, S.Kom.','2027-01-12','proses',1,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(2,1,5,'RTL',100.00,95.00,'Seluruh pelanggaran valid telah memiliki catatan audit dan sesi pembinaan BK; 1 siswa melewati ambang 75 poin.','Terbitkan Surat Panggilan Orang Tua PDF dan jadwalkan konferensi kasus bersama Wali Kelas & Guru Wali.','Baiq Nurul Aini, S.Pd.','2027-01-05','proses',1,'2026-12-29 18:32:47','2026-12-29 18:32:47');
/*!40000 ALTER TABLE `spmi_audit_tindak_lanjut` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `spmi_dokumen_bukti`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `spmi_dokumen_bukti` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `id_indikator` int(10) unsigned DEFAULT NULL,
  `kategori` varchar(30) NOT NULL DEFAULT 'KSP',
  `judul_dokumen` varchar(180) NOT NULL,
  `nomor_dokumen` varchar(80) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'disahkan',
  `uploaded_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `spmi_dokumen_bukti` WRITE;
/*!40000 ALTER TABLE `spmi_dokumen_bukti` DISABLE KEYS */;
INSERT INTO `spmi_dokumen_bukti` VALUES
(1,1,3,'KSP','Kurikulum Satuan Pendidikan (KSP) SMKN 1 Masbagik 2026/2027','421.5/012/SMKN1-MBG/2026',NULL,'disahkan',7,'2026-12-29 18:32:47'),
(2,1,3,'SK','SK Tim Penjaminan Mutu Pendidikan Sekolah (TPMPS)','421.5/019/SMKN1-MBG/2026',NULL,'disahkan',10,'2026-12-29 18:32:47'),
(3,1,3,'SOP','SOP E-Presensi Gerbang, Izin Orang Tua & E-BK Humanis','SOP-MUTU-01/2026',NULL,'disahkan',7,'2026-12-29 18:32:47'),
(4,1,3,'SOP','SOP Sirkulasi Double-Scan Bengkel Praktik & Perpustakaan','SOP-MUTU-02/2026',NULL,'disahkan',8,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `spmi_dokumen_bukti` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `spmi_indikator`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `spmi_indikator` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_standar` int(10) unsigned NOT NULL,
  `kode_indikator` varchar(30) NOT NULL,
  `nama_indikator` varchar(180) NOT NULL,
  `target_nilai` decimal(6,2) NOT NULL DEFAULT 85.00,
  `satuan` varchar(20) NOT NULL DEFAULT '%',
  `metric_key` varchar(60) NOT NULL,
  `tipe_bukti` varchar(30) NOT NULL DEFAULT 'live_query',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `spmi_indikator` WRITE;
/*!40000 ALTER TABLE `spmi_indikator` DISABLE KEYS */;
INSERT INTO `spmi_indikator` VALUES
(1,1,'K1.01','Perangkat Ajar & Jurnal Mengajar Guru',85.00,'%','siakad_jurnal_perangkat_rate','live_query'),
(2,2,'K2.01','Utilisasi Bengkel Jurusan & Perpustakaan',50.00,'%','sarpras_utilisasi_rate','live_query'),
(3,2,'K2.02','Dokumen Kebijakan KSP, SK & SOP Mutu',4.00,'File','spmi_dokumen_count','dokumen_statis'),
(4,3,'K3.01','Disiplin Kehadiran, WA Ortu & Penanganan BK',90.00,'%','presensi_disiplin_rate','live_query'),
(5,3,'K3.02','Penanganan Kasus Kedisiplinan & E-BK Teraudit',95.00,'%','bk_penanganan_rate','live_query'),
(6,4,'K4.01','Prestasi & Piagam Siswa Terverifikasi',3.00,'Lmb','bk_prestasi_count','galeri');
/*!40000 ALTER TABLE `spmi_indikator` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `spmi_standar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `spmi_standar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_tahun_ajaran` int(10) unsigned NOT NULL,
  `komponen` varchar(10) NOT NULL,
  `kode_standar` varchar(30) NOT NULL,
  `nama_standar` varchar(180) NOT NULL,
  `target_mutu` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `spmi_standar` WRITE;
/*!40000 ALTER TABLE `spmi_standar` DISABLE KEYS */;
INSERT INTO `spmi_standar` VALUES
(1,1,'K1','STD-K1','Kinerja Pendidik dalam Pengelolaan Pembelajaran','≥ 85% perangkat ajar & jurnal harian terverifikasi','Mengukur konsistensi perencanaan, pelaksanaan KBM, dan supervisi akademik.'),
(2,1,'K2','STD-K2','Kepemimpinan Kepala Sekolah & Pengelolaan Sarpras SMK','≥ 75% utilisasi bengkel/perpustakaan & 100% dokumen kebijakan KSP/SK/SOP','Membuktikan utilisasi nyata alat praktik dan tata kelola kebijakan sekolah.'),
(3,1,'K3','STD-K3','Iklim Lingkungan Belajar Aman, Disiplin & Humanis','≥ 90% disiplin kehadiran & 100% kasus BK tertangani teraudit','Mengukur budaya disiplin gerbang, kemitraan WA orang tua, dan pembinaan BK.'),
(4,1,'K4','STD-K4','Kompetensi & Hasil Belajar / Prestasi Peserta Didik','Minimal 3 prestasi terverifikasi per semester','Mengukur capaian lomba LKS, kompetensi keahlian, dan apresiasi bakat siswa.');
/*!40000 ALTER TABLE `spmi_standar` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tahun_ajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tahun_ajaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `semester` varchar(20) NOT NULL DEFAULT 'Ganjil',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tahun_ajaran` WRITE;
/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` VALUES
(1,'2026/2027','Ganjil',1,'2026-12-29 18:32:47'),
(2,'2025/2026','Genap',0,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `tahun_ajaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama_lengkap` varchar(120) NOT NULL,
  `role` varchar(40) NOT NULL DEFAULT 'guru',
  `extra_roles` text DEFAULT NULL,
  `guru_id` int(10) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'admin','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Satriawan (Admin Operator)','admin',NULL,NULL,1,'2026-12-29 18:32:47'),
(2,'piket','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Hendra Wijaya, A.Md.','piket',NULL,9,1,'2026-12-29 18:32:47'),
(3,'walikelas','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Satriawan, S.Kom.','guru',NULL,5,1,'2026-12-29 18:32:47'),
(4,'guruwali','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Rina Kartika, S.Pd.','guru',NULL,8,1,'2026-12-29 18:32:47'),
(5,'kesiswaan','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Lalu Herman, S.Pd.','kesiswaan',NULL,3,1,'2026-12-29 18:32:47'),
(6,'bk','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Baiq Nurul Aini, S.Pd.','bk',NULL,4,1,'2026-12-29 18:32:47'),
(7,'kurikulum','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Ahmad Hidayat, S.Kom.','waka_kurikulum','[\"tpmps\"]',2,1,'2026-12-29 18:32:47'),
(8,'sarpras','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Muhammad Iqbal, S.T.','sarpras',NULL,7,1,'2026-12-29 18:32:47'),
(9,'perpus','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Laila Fitriani, S.IP.','perpus',NULL,10,1,'2026-12-29 18:32:47'),
(10,'kepsek','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Makbuludin, S.Pd., M.Pd.','kepsek','[\"tpmps\"]',1,1,'2026-12-29 18:32:47'),
(11,'asesor','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Asesor BAN-PDM (Guest)','asesor',NULL,NULL,1,'2026-12-29 18:32:47'),
(12,'guru_rpl','$2y$10$ypffrQn0sLIPjSQjtk3mROYn06HUYh5nuTp6jT7rYKiasUp7IzA1S','Siti Rohani, S.Kom.','guru',NULL,6,1,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `wa_outbox`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `wa_outbox` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tujuan` varchar(30) NOT NULL,
  `nama_penerima` varchar(120) DEFAULT NULL,
  `kategori` varchar(40) NOT NULL,
  `pesan` text NOT NULL,
  `ref_id` int(10) unsigned DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `attempts` int(11) NOT NULL DEFAULT 0,
  `last_error` varchar(255) DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `wa_outbox` WRITE;
/*!40000 ALTER TABLE `wa_outbox` DISABLE KEYS */;
INSERT INTO `wa_outbox` VALUES
(1,'081907200001','H. Lalu Rahmat','presensi_masuk','[SMKN 1 Masbagik] Baiq Aulia Rahma (XI TKJ 1) tercatat MASUK pukul 07:04 WITA (Tepat Waktu).',NULL,'sent',1,NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(2,'081907200002','Lalu Darmawan','presensi_masuk','[SMKN 1 Masbagik] Lalu Rizky Pratama (XI TKJ 1) tercatat MASUK pukul 07:19 WITA (Terlambat).',NULL,'sent',1,NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(3,'081907100004','Baiq Nurul Aini','bk_pelanggaran_berat','[ALERT BERAT] Lalu Rizky Pratama (XI TKJ 1) dilaporkan merokok oleh Ahmad Hidayat, S.Kom. Mohon segera validasi di /bk/validasi.',NULL,'sent',1,NULL,'2026-12-29 18:32:47','2026-12-29 18:32:47'),
(4,'081907100005','Satriawan, S.Kom.','izin_ortu','[Portal Izin] Pengajuan Sakit a.n Nadia Putri Lestari (XI TKJ 1) menunggu validasi Wali Kelas.',NULL,'pending',0,NULL,NULL,'2026-12-29 18:32:47');
/*!40000 ALTER TABLE `wa_outbox` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

