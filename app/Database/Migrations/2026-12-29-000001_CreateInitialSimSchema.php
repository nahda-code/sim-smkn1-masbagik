<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInitialSimSchema extends Migration
{
    public function up(): void
    {
        $isMysql = strtolower($this->db->DBDriver) === 'mysqli';
        $attrs   = $isMysql ? ['ENGINE' => 'InnoDB'] : [];

        // 1. tahun_ajaran
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'semester'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Ganjil'],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tahun_ajaran', true, $attrs);

        // 2. jurusan
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama_jurusan' => ['type' => 'VARCHAR', 'constraint' => 120],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('jurusan', true, $attrs);

        // 3. guru
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nip'        => ['type' => 'VARCHAR', 'constraint' => 40],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'jenis'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Guru'], // Guru | Staf
            'jabatan'    => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'no_wa'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'foto'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nip');
        $this->forge->createTable('guru', true, $attrs);

        // 4. rombel
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'id_jurusan'      => ['type' => 'INT', 'unsigned' => true],
            'id_wali_kelas'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'nama_rombel'     => ['type' => 'VARCHAR', 'constraint' => 50],
            'tingkat'         => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'XI'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('id_tahun_ajaran');
        $this->forge->addKey('id_wali_kelas');
        $this->forge->createTable('rombel', true, $attrs);

        // 5. siswa
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nis'          => ['type' => 'VARCHAR', 'constraint' => 30],
            'nisn'         => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'jk'           => ['type' => 'VARCHAR', 'constraint' => 5, 'default' => 'L'],
            'tgl_lahir'    => ['type' => 'DATE', 'null' => true],
            'nama_ortu'    => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'no_wa_ortu'   => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'id_rombel'    => ['type' => 'INT', 'unsigned' => true],
            'id_guru_wali' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status_pkl'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'foto'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status_aktif' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nis');
        $this->forge->addKey('nisn');
        $this->forge->addKey('id_rombel');
        $this->forge->addKey('id_guru_wali');
        $this->forge->createTable('siswa', true, $attrs);

        // 6. users
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'username'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'nama_lengkap'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'role'          => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'guru'],
            'extra_roles'   => ['type' => 'TEXT', 'null' => true],
            'guru_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users', true, $attrs);

        // 7. kartu_pengaturan
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_sekolah'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'alamat_sekolah'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'kepala_sekolah'    => ['type' => 'VARCHAR', 'constraint' => 120],
            'nip_kepsek'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'ketua_tpmps'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'nip_tpmps'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'masa_berlaku'      => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'Berlaku Selama Aktif'],
            'catatan_belakang'  => ['type' => 'TEXT', 'null' => true],
            'default_code_mode' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'both'],
            'default_side_mode' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'duplex'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kartu_pengaturan', true, $attrs);

        // 8. presensi_pengaturan
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'jam_masuk_mulai'    => ['type' => 'VARCHAR', 'constraint' => 8, 'default' => '06:00'],
            'jam_masuk_batas'    => ['type' => 'VARCHAR', 'constraint' => 8, 'default' => '07:15'],
            'jam_pulang_mulai'   => ['type' => 'VARCHAR', 'constraint' => 8, 'default' => '14:00'],
            'wa_provider'        => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'fonnte'],
            'wa_api_url'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'wa_api_token'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'wa_simulation_mode' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'wa_sender_name'     => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'SMKN 1 Masbagik'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('presensi_pengaturan', true, $attrs);

        // 9. hari_libur
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'tanggal_mulai'   => ['type' => 'DATE'],
            'tanggal_selesai' => ['type' => 'DATE'],
            'keterangan'      => ['type' => 'VARCHAR', 'constraint' => 180],
            'tipe'            => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'libur_nasional'],
            'id_rombel'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'tingkat'         => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['tanggal_mulai', 'tanggal_selesai']);
        $this->forge->createTable('hari_libur', true, $attrs);

        // 10. presensi_harian
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'        => ['type' => 'INT', 'unsigned' => true],
            'tanggal'         => ['type' => 'DATE'],
            'jam_masuk'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'jam_pulang'      => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Hadir'],
            'metode_scan'     => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'usb_scanner'],
            'catatan'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'updated_by'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_siswa', 'tanggal']);
        $this->forge->addKey(['id_tahun_ajaran', 'tanggal']);
        $this->forge->createTable('presensi_harian', true, $attrs);

        // 11. presensi_izin
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'  => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'         => ['type' => 'INT', 'unsigned' => true],
            'jenis'            => ['type' => 'VARCHAR', 'constraint' => 15, 'default' => 'Sakit'],
            'tanggal_mulai'    => ['type' => 'DATE'],
            'tanggal_selesai'  => ['type' => 'DATE'],
            'alasan'           => ['type' => 'TEXT'],
            'file_surat'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nama_pengaju'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'no_wa_pengaju'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'validated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'validated_at'     => ['type' => 'DATETIME', 'null' => true],
            'catatan_validasi' => ['type' => 'TEXT', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['id_tahun_ajaran', 'status']);
        $this->forge->createTable('presensi_izin', true, $attrs);

        // 12. presensi_audit_log
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_presensi'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'id_siswa'      => ['type' => 'INT', 'unsigned' => true],
            'tanggal'       => ['type' => 'DATE'],
            'aksi'          => ['type' => 'VARCHAR', 'constraint' => 60],
            'nilai_lama'    => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'nilai_baru'    => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'alasan'        => ['type' => 'TEXT', 'null' => true],
            'actor_user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('presensi_audit_log', true, $attrs);

        // 13. bk_master_pelanggaran
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode'             => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_pelanggaran' => ['type' => 'VARCHAR', 'constraint' => 180],
            'kategori'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Ringan'],
            'poin'             => ['type' => 'INT', 'default' => 5],
            'is_system'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('bk_master_pelanggaran', true, $attrs);

        // 14. bk_pelanggaran
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'       => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'              => ['type' => 'INT', 'unsigned' => true],
            'id_master_pelanggaran' => ['type' => 'INT', 'unsigned' => true],
            'tanggal'               => ['type' => 'DATE'],
            'kategori_snapshot'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'poin_snapshot'         => ['type' => 'INT', 'default' => 0],
            'kronologi'             => ['type' => 'TEXT'],
            'foto_bukti'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'pelapor_user_id'       => ['type' => 'INT', 'unsigned' => true],
            'pelapor_nama_snapshot' => ['type' => 'VARCHAR', 'constraint' => 120],
            'sumber'                => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'lapor_guru'],
            'status_validasi'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'status_penanganan'     => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'belum'],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['id_tahun_ajaran', 'status_validasi']);
        $this->forge->addKey('id_siswa');
        $this->forge->createTable('bk_pelanggaran', true, $attrs);

        // 15. bk_log_validasi
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_pelanggaran'    => ['type' => 'INT', 'unsigned' => true],
            'validator_user_id' => ['type' => 'INT', 'unsigned' => true],
            'validator_role'    => ['type' => 'VARCHAR', 'constraint' => 40],
            'keputusan'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'catatan_audit'     => ['type' => 'TEXT'],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('id_pelanggaran');
        $this->forge->createTable('bk_log_validasi', true, $attrs);

        // 16. bk_aturan_ambang
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_ambang'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'min_poin'              => ['type' => 'INT'],
            'tindakan'              => ['type' => 'VARCHAR', 'constraint' => 180],
            'kirim_wa_wk_gw'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'wajib_konseling'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'wajib_surat_panggilan' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bk_aturan_ambang', true, $attrs);

        // 17. bk_log_eskalasi
        $this->forge->addField([
            'id'                       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'          => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'                 => ['type' => 'INT', 'unsigned' => true],
            'id_aturan_ambang'         => ['type' => 'INT', 'unsigned' => true],
            'total_poin_saat_eskalasi' => ['type' => 'INT'],
            'status'                   => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'terbuka'],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_tahun_ajaran', 'id_siswa', 'id_aturan_ambang']);
        $this->forge->createTable('bk_log_eskalasi', true, $attrs);

        // 18. bk_konseling
        $this->forge->addField([
            'id'                        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'           => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'                  => ['type' => 'INT', 'unsigned' => true],
            'id_pelanggaran'            => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'tanggal'                   => ['type' => 'DATE'],
            'topik'                     => ['type' => 'VARCHAR', 'constraint' => 180],
            'catatan_privat_psikologis' => ['type' => 'TEXT'],
            'tindak_lanjut'             => ['type' => 'TEXT', 'null' => true],
            'status'                    => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'selesai'],
            'bk_user_id'                => ['type' => 'INT', 'unsigned' => true],
            'created_at'                => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bk_konseling', true, $attrs);

        // 19. bk_template_surat
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode'         => ['type' => 'VARCHAR', 'constraint' => 40],
            'judul'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'perihal'      => ['type' => 'VARCHAR', 'constraint' => 180],
            'isi_template' => ['type' => 'TEXT'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bk_template_surat', true, $attrs);

        // 20. bk_surat_panggilan
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'   => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'          => ['type' => 'INT', 'unsigned' => true],
            'nomor_surat'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'tanggal_surat'     => ['type' => 'DATE'],
            'tanggal_panggilan' => ['type' => 'DATE'],
            'waktu_panggilan'   => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => '09:00 WITA'],
            'tempat'            => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'Ruang BK SMKN 1 Masbagik'],
            'perihal'           => ['type' => 'VARCHAR', 'constraint' => 180],
            'total_poin'        => ['type' => 'INT', 'default' => 0],
            'file_pdf'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'wa_sent'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'        => ['type' => 'INT', 'unsigned' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bk_surat_panggilan', true, $attrs);

        // 21. bk_prestasi
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'   => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'          => ['type' => 'INT', 'unsigned' => true],
            'nama_prestasi'     => ['type' => 'VARCHAR', 'constraint' => 180],
            'tingkat'           => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Kabupaten'],
            'peringkat'         => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Juara 1'],
            'tanggal'           => ['type' => 'DATE'],
            'poin_apresiasi'    => ['type' => 'INT', 'default' => 20],
            'file_piagam'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status_verifikasi' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'terverifikasi'],
            'input_by'          => ['type' => 'INT', 'unsigned' => true],
            'verified_by'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bk_prestasi', true, $attrs);

        // 22. aset_unit
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode_unit'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_unit'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'jenis'            => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'bengkel'],
            'penanggung_jawab' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode_unit');
        $this->forge->createTable('aset_unit', true, $attrs);

        // 23. aset_barang
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_unit'       => ['type' => 'INT', 'unsigned' => true],
            'kode_barcode'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'nama_barang'   => ['type' => 'VARCHAR', 'constraint' => 180],
            'kategori'      => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'stok_total'    => ['type' => 'INT', 'default' => 1],
            'stok_tersedia' => ['type' => 'INT', 'default' => 1],
            'kondisi_baik'  => ['type' => 'INT', 'default' => 1],
            'lokasi_rak'    => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode_barcode');
        $this->forge->addKey('id_unit');
        $this->forge->createTable('aset_barang', true, $attrs);

        // 24. sirkulasi_peminjaman
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'kode_transaksi'  => ['type' => 'VARCHAR', 'constraint' => 40],
            'peminjam_tipe'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'siswa'],
            'peminjam_id'     => ['type' => 'INT', 'unsigned' => true],
            'peminjam_kode'   => ['type' => 'VARCHAR', 'constraint' => 40],
            'peminjam_nama'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'peminjam_unit'   => ['type' => 'VARCHAR', 'constraint' => 80],
            'id_unit'         => ['type' => 'INT', 'unsigned' => true],
            'tanggal_pinjam'  => ['type' => 'DATETIME'],
            'batas_kembali'   => ['type' => 'DATETIME'],
            'tanggal_kembali' => ['type' => 'DATETIME', 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'dipinjam'],
            'officer_user_id' => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode_transaksi');
        $this->forge->createTable('sirkulasi_peminjaman', true, $attrs);

        // 25. sirkulasi_detail
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_peminjaman'   => ['type' => 'INT', 'unsigned' => true],
            'id_barang'       => ['type' => 'INT', 'unsigned' => true],
            'kode_barcode'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'nama_barang'     => ['type' => 'VARCHAR', 'constraint' => 180],
            'qty'             => ['type' => 'INT', 'default' => 1],
            'status_kembali'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'dipinjam'],
            'kondisi_kembali' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'catatan_kembali' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'returned_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('id_peminjaman');
        $this->forge->createTable('sirkulasi_detail', true, $attrs);

        // 26. aset_maintenance
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_barang'           => ['type' => 'INT', 'unsigned' => true],
            'id_sirkulasi_detail' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'tanggal_lapor'       => ['type' => 'DATE'],
            'jenis_kerusakan'     => ['type' => 'VARCHAR', 'constraint' => 40],
            'deskripsi'           => ['type' => 'TEXT'],
            'status'              => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'terbuka'],
            'reported_by'         => ['type' => 'INT', 'unsigned' => true],
            'resolved_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('aset_maintenance', true, $attrs);

        // 27. siakad_slot_jam
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'jam_ke'       => ['type' => 'INT'],
            'jam_mulai'    => ['type' => 'VARCHAR', 'constraint' => 8],
            'jam_selesai'  => ['type' => 'VARCHAR', 'constraint' => 8],
            'keterangan'   => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'is_istirahat' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('siakad_slot_jam', true, $attrs);

        // 28. siakad_mapel
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kode_mapel' => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_mapel' => ['type' => 'VARCHAR', 'constraint' => 150],
            'kelompok'   => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Kejuruan'],
            'id_jurusan' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode_mapel');
        $this->forge->createTable('siakad_mapel', true, $attrs);

        // 29. siakad_jadwal
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'hari'            => ['type' => 'INT'], // 1=Senin..6=Sabtu
            'id_slot_mulai'   => ['type' => 'INT', 'unsigned' => true],
            'id_slot_selesai' => ['type' => 'INT', 'unsigned' => true],
            'id_rombel'       => ['type' => 'INT', 'unsigned' => true],
            'id_mapel'        => ['type' => 'INT', 'unsigned' => true],
            'id_guru'         => ['type' => 'INT', 'unsigned' => true],
            'ruang_bengkel'   => ['type' => 'VARCHAR', 'constraint' => 80],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['id_tahun_ajaran', 'hari']);
        $this->forge->createTable('siakad_jadwal', true, $attrs);

        // 30. siakad_inval
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'   => ['type' => 'INT', 'unsigned' => true],
            'id_jadwal'         => ['type' => 'INT', 'unsigned' => true],
            'tanggal'           => ['type' => 'DATE'],
            'id_guru_pengganti' => ['type' => 'INT', 'unsigned' => true],
            'alasan'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'assigned_by'       => ['type' => 'INT', 'unsigned' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_jadwal', 'tanggal']);
        $this->forge->createTable('siakad_inval', true, $attrs);

        // 31. siakad_jurnal
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'id_jadwal'       => ['type' => 'INT', 'unsigned' => true],
            'tanggal'         => ['type' => 'DATE'],
            'id_guru_pengisi' => ['type' => 'INT', 'unsigned' => true],
            'materi_atp'      => ['type' => 'TEXT'],
            'catatan_kbm'     => ['type' => 'TEXT', 'null' => true],
            'foto_kbm'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_inval'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_locked'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'unlocked_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'unlocked_until'  => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_jadwal', 'tanggal']);
        $this->forge->createTable('siakad_jurnal', true, $attrs);

        // 32. siakad_presensi_mapel
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_jurnal'         => ['type' => 'INT', 'unsigned' => true],
            'id_siswa'          => ['type' => 'INT', 'unsigned' => true],
            'status_gerbang'    => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'jam_gerbang'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'status_mapel'      => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => 'Hadir'],
            'sent_to_bk'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'id_bk_pelanggaran' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('id_jurnal');
        $this->forge->createTable('siakad_presensi_mapel', true, $attrs);

        // 33. siakad_perangkat_ajar
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'id_guru'         => ['type' => 'INT', 'unsigned' => true],
            'id_mapel'        => ['type' => 'INT', 'unsigned' => true],
            'tingkat'         => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'XI'],
            'jenis'           => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Modul Ajar'],
            'judul'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'file_path'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status_validasi' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'catatan_waka'    => ['type' => 'TEXT', 'null' => true],
            'validated_by'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'validated_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('siakad_perangkat_ajar', true, $attrs);

        // 34. siakad_supervisi
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'    => ['type' => 'INT', 'unsigned' => true],
            'id_guru'            => ['type' => 'INT', 'unsigned' => true],
            'id_mapel'           => ['type' => 'INT', 'unsigned' => true],
            'id_rombel'          => ['type' => 'INT', 'unsigned' => true],
            'tanggal'            => ['type' => 'DATE'],
            'skor_perencanaan'   => ['type' => 'INT', 'default' => 85],
            'skor_pelaksanaan'   => ['type' => 'INT', 'default' => 85],
            'skor_asesmen'       => ['type' => 'INT', 'default' => 85],
            'skor_akhir'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 85.00],
            'predikat'           => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Baik'],
            'rekomendasi'        => ['type' => 'TEXT', 'null' => true],
            'supervisor_user_id' => ['type' => 'INT', 'unsigned' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('siakad_supervisi', true, $attrs);

        // 35. siakad_kalender_pkl
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'nama_kegiatan'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'id_rombel'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'tingkat'         => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'tanggal_mulai'   => ['type' => 'DATE'],
            'tanggal_selesai' => ['type' => 'DATE'],
            'lokasi_dudi'     => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'created_by'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('siakad_kalender_pkl', true, $attrs);

        // 36. wa_outbox
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'tujuan'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_penerima' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'kategori'      => ['type' => 'VARCHAR', 'constraint' => 40],
            'pesan'         => ['type' => 'TEXT'],
            'ref_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'attempts'      => ['type' => 'INT', 'default' => 0],
            'last_error'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'sent_at'       => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->createTable('wa_outbox', true, $attrs);

        // 37. spmi_standar
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'komponen'        => ['type' => 'VARCHAR', 'constraint' => 10], // K1..K4
            'kode_standar'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_standar'    => ['type' => 'VARCHAR', 'constraint' => 180],
            'target_mutu'     => ['type' => 'VARCHAR', 'constraint' => 120],
            'deskripsi'       => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('spmi_standar', true, $attrs);

        // 38. spmi_indikator
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_standar'     => ['type' => 'INT', 'unsigned' => true],
            'kode_indikator' => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_indikator' => ['type' => 'VARCHAR', 'constraint' => 180],
            'target_nilai'   => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 85.00],
            'satuan'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '%'],
            'metric_key'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'tipe_bukti'     => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'live_query'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('spmi_indikator', true, $attrs);

        // 39. spmi_dokumen_bukti
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran' => ['type' => 'INT', 'unsigned' => true],
            'id_indikator'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'kategori'        => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'KSP'],
            'judul_dokumen'   => ['type' => 'VARCHAR', 'constraint' => 180],
            'nomor_dokumen'   => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'file_path'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'disahkan'],
            'uploaded_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('spmi_dokumen_bukti', true, $attrs);

        // 40. spmi_audit_tindak_lanjut
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_tahun_ajaran'       => ['type' => 'INT', 'unsigned' => true],
            'id_indikator'          => ['type' => 'INT', 'unsigned' => true],
            'tahap'                 => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'AMI'],
            'realisasi_snapshot'    => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0],
            'target_snapshot'       => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0],
            'temuan'                => ['type' => 'TEXT'],
            'rencana_tindak_lanjut' => ['type' => 'TEXT', 'null' => true],
            'pic_nama'              => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'tenggat'               => ['type' => 'DATE', 'null' => true],
            'status'                => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'proses'],
            'disahkan_kepsek'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'disahkan_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('spmi_audit_tindak_lanjut', true, $attrs);
    }

    public function down(): void
    {
        $tables = [
            'spmi_audit_tindak_lanjut', 'spmi_dokumen_bukti', 'spmi_indikator', 'spmi_standar',
            'wa_outbox', 'siakad_kalender_pkl', 'siakad_supervisi', 'siakad_perangkat_ajar',
            'siakad_presensi_mapel', 'siakad_jurnal', 'siakad_inval', 'siakad_jadwal',
            'siakad_mapel', 'siakad_slot_jam', 'aset_maintenance', 'sirkulasi_detail',
            'sirkulasi_peminjaman', 'aset_barang', 'aset_unit', 'bk_prestasi',
            'bk_surat_panggilan', 'bk_template_surat', 'bk_konseling', 'bk_log_eskalasi',
            'bk_aturan_ambang', 'bk_log_validasi', 'bk_pelanggaran', 'bk_master_pelanggaran',
            'presensi_audit_log', 'presensi_izin', 'presensi_harian', 'hari_libur',
            'presensi_pengaturan', 'kartu_pengaturan', 'users', 'siswa', 'rombel',
            'guru', 'jurusan', 'tahun_ajaran',
        ];
        foreach ($tables as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
