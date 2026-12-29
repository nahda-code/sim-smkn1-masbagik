<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class PresensiService
{
    private BaseConnection $db;
    private WaQueueService $wa;
    private AuthContext $auth;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db   = $db ?? Database::connect();
        $this->wa   = new WaQueueService($this->db);
        $this->auth = new AuthContext($this->db);
    }

    public function getSettings(): array
    {
        return $this->db->table('presensi_pengaturan')->get()->getRowArray() ?? [
            'jam_masuk_mulai'    => '06:00',
            'jam_masuk_batas'    => '07:15',
            'jam_pulang_mulai'   => '14:00',
            'wa_provider'        => 'fonnte',
            'wa_api_url'         => '',
            'wa_api_token'       => '',
            'wa_simulation_mode' => 1,
            'wa_sender_name'     => 'SIM SMKN 1 Masbagik',
        ];
    }

    public function isHolidayOrPklForStudent(array $siswa, string $tanggal): bool
    {
        if ((int) date('N', strtotime($tanggal)) === 7) {
            return true; // Minggu
        }
        $rombel = $this->db->table('rombel')->where('id', (int) $siswa['id_rombel'])->get()->getRowArray();
        $tingkat = (string) ($rombel['tingkat'] ?? '');

        $holidays = $this->db->table('hari_libur')
            ->where('tanggal_mulai <=', $tanggal)
            ->where('tanggal_selesai >=', $tanggal)
            ->get()
            ->getResultArray();

        foreach ($holidays as $h) {
            $scopeRombel  = $h['id_rombel'] !== null ? (int) $h['id_rombel'] : null;
            $scopeTingkat = $h['tingkat'] !== null && $h['tingkat'] !== '' ? (string) $h['tingkat'] : null;
            if ($scopeRombel === null && $scopeTingkat === null) {
                if (($h['tipe'] ?? '') !== 'pkl') {
                    return true; // Libur seluruh sekolah
                }
                continue;
            }
            if ($scopeRombel !== null && $scopeRombel === (int) $siswa['id_rombel']) {
                return true;
            }
            if ($scopeTingkat !== null && $scopeTingkat === $tingkat) {
                return true;
            }
        }
        return false;
    }

    /**
     * Memproses scan gerbang < 100 ms (USB/Bluetooth Scanner, Kamera HP, atau Manual Lupa Kartu).
     */
    public function recordScan(
        string $code,
        string $method = 'usb_scanner',
        ?int $operatorId = null,
        ?string $nowOverride = null
    ): array {
        $code = trim($code);
        if ($code === '') {
            return ['ok' => false, 'message' => 'Kode kartu / NIS tidak boleh kosong.'];
        }

        $siswa = $this->db->table('siswa s')
            ->select('s.*, r.nama_rombel, r.id_tahun_ajaran')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->groupStart()
                ->where('s.nis', $code)
                ->orWhere('s.nisn', $code)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (! $siswa) {
            return ['ok' => false, 'message' => "Kartu dengan kode {$code} tidak ditemukan pada data siswa aktif."];
        }

        $nowTs   = $nowOverride ? strtotime($nowOverride) : time();
        $tanggal = date('Y-m-d', $nowTs);
        $jam     = date('H:i', $nowTs);
        $nowSql  = date('Y-m-d H:i:s', $nowTs);
        $taId    = (int) ($siswa['id_tahun_ajaran'] ?: $this->auth->activeTahunAjaran()['id']);
        $cfg     = $this->getSettings();

        $existing = $this->db->table('presensi_harian')
            ->where('id_siswa', (int) $siswa['id'])
            ->where('tanggal', $tanggal)
            ->get()
            ->getRowArray();

        // First scan of the day => MASUK
        if (! $existing || empty($existing['jam_masuk'])) {
            $status = strcmp($jam, (string) $cfg['jam_masuk_batas']) <= 0 ? 'Hadir' : 'Terlambat';
            $cat    = $status === 'Hadir' ? 'Tepat Waktu' : 'Terlambat melewati ' . $cfg['jam_masuk_batas'];

            if ($existing) {
                $this->db->table('presensi_harian')->where('id', (int) $existing['id'])->update([
                    'jam_masuk'   => $jam,
                    'status'      => $status,
                    'metode_scan' => $method,
                    'catatan'     => $cat,
                    'updated_by'  => $operatorId,
                    'updated_at'  => $nowSql,
                ]);
                $presId = (int) $existing['id'];
            } else {
                $this->db->table('presensi_harian')->insert([
                    'id_tahun_ajaran' => $taId,
                    'id_siswa'        => (int) $siswa['id'],
                    'tanggal'         => $tanggal,
                    'jam_masuk'       => $jam,
                    'status'          => $status,
                    'metode_scan'     => $method,
                    'catatan'         => $cat,
                    'updated_by'      => $operatorId,
                    'created_at'      => $nowSql,
                    'updated_at'      => $nowSql,
                ]);
                $presId = (int) $this->db->insertID();
            }

            if (! empty($siswa['no_wa_ortu'])) {
                $msg = "[SMKN 1 Masbagik] {$siswa['nama']} ({$siswa['nama_rombel']}) tercatat MASUK pukul {$jam} WITA ({$status}).";
                $this->wa->enqueue((string) $siswa['no_wa_ortu'], $msg, 'presensi_masuk', $presId, (string) ($siswa['nama_ortu'] ?? 'Orang Tua'));
            }

            return [
                'ok'      => true,
                'event'   => 'MASUK',
                'status'  => $status,
                'jam'     => $jam,
                'siswa'   => $siswa,
                'message' => "MASUK • {$jam} WITA — {$siswa['nama']} ({$siswa['nama_rombel']}) • {$status} → WA Outbox",
            ];
        }

        // Already scanned MASUK — check debounce (< 5 min) using full timestamp with seconds
        $masukFull = ! empty($existing['updated_at']) ? strtotime((string) $existing['updated_at']) : strtotime($tanggal . ' ' . $existing['jam_masuk'] . ':00');
        $diffMin   = ($nowTs - $masukFull) / 60;
        if ($diffMin < 5) {
            return [
                'ok'      => false,
                'event'   => 'DUPLICATE',
                'siswa'   => $siswa,
                'message' => "Sudah tercatat MASUK pukul {$existing['jam_masuk']} WITA (scan ganda diabaikan).",
            ];
        }

        // Checkout if >= jam_pulang_mulai OR >= 30 minutes after masuk
        if (strcmp($jam, (string) $cfg['jam_pulang_mulai']) >= 0 || $diffMin >= 30) {
            if (! empty($existing['jam_pulang'])) {
                return [
                    'ok'      => false,
                    'event'   => 'ALREADY_OUT',
                    'siswa'   => $siswa,
                    'message' => "Siswa sudah tercatat PULANG pukul {$existing['jam_pulang']} WITA.",
                ];
            }

            $this->db->table('presensi_harian')->where('id', (int) $existing['id'])->update([
                'jam_pulang' => $jam,
                'updated_by' => $operatorId,
                'updated_at' => $nowSql,
            ]);

            if (! empty($siswa['no_wa_ortu'])) {
                $msg = "[SMKN 1 Masbagik] {$siswa['nama']} ({$siswa['nama_rombel']}) tercatat PULANG pukul {$jam} WITA.";
                $this->wa->enqueue((string) $siswa['no_wa_ortu'], $msg, 'presensi_pulang', (int) $existing['id'], (string) ($siswa['nama_ortu'] ?? 'Orang Tua'));
            }

            return [
                'ok'      => true,
                'event'   => 'PULANG',
                'status'  => 'Pulang',
                'jam'     => $jam,
                'siswa'   => $siswa,
                'message' => "PULANG • {$jam} WITA — {$siswa['nama']} ({$siswa['nama_rombel']}) → WA Outbox",
            ];
        }

        return [
            'ok'      => false,
            'event'   => 'TOO_EARLY',
            'siswa'   => $siswa,
            'message' => "Sudah scan masuk pukul {$existing['jam_masuk']} WITA. Belum memasuki jam pulang ({$cfg['jam_pulang_mulai']}).",
        ];
    }

    public function verifyParentStudent(string $nisn, string $tglLahir): ?array
    {
        $nisn     = trim($nisn);
        $tglLahir = trim($tglLahir);
        if ($nisn === '' || $tglLahir === '') {
            return null;
        }
        $row = $this->db->table('siswa s')
            ->select('s.id, s.nis, s.nisn, s.nama, s.nama_ortu, s.no_wa_ortu, r.nama_rombel')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.nisn', $nisn)
            ->where('s.tgl_lahir', $tglLahir)
            ->where('s.status_aktif', 1)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function submitParentIzin(
        int $siswaId,
        string $jenis,
        string $tglMulai,
        string $tglSelesai,
        string $alasan,
        ?string $fileSurat = null,
        ?string $namaPengaju = null,
        ?string $noWaPengaju = null
    ): int {
        $siswa = $this->db->table('siswa s')
            ->select('s.*, r.id_tahun_ajaran, r.nama_rombel, r.id_wali_kelas')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.id', $siswaId)
            ->get()
            ->getRowArray();

        $taId = (int) ($siswa['id_tahun_ajaran'] ?? 1);
        $this->db->table('presensi_izin')->insert([
            'id_tahun_ajaran' => $taId,
            'id_siswa'        => $siswaId,
            'jenis'           => in_array($jenis, ['Sakit', 'Izin'], true) ? $jenis : 'Izin',
            'tanggal_mulai'   => $tglMulai,
            'tanggal_selesai' => $tglSelesai >= $tglMulai ? $tglSelesai : $tglMulai,
            'alasan'          => $alasan,
            'file_surat'      => $fileSurat,
            'nama_pengaju'    => $namaPengaju ?: ($siswa['nama_ortu'] ?? 'Orang Tua'),
            'no_wa_pengaju'   => $noWaPengaju ?: ($siswa['no_wa_ortu'] ?? ''),
            'status'          => 'pending',
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
        $izinId = (int) $this->db->insertID();

        if (! empty($siswa['id_wali_kelas'])) {
            $wali = $this->db->table('guru')->where('id', (int) $siswa['id_wali_kelas'])->get()->getRowArray();
            if ($wali && ! empty($wali['no_wa'])) {
                $this->wa->enqueue(
                    (string) $wali['no_wa'],
                    "[Portal Izin Ortu] Pengajuan {$jenis} a.n {$siswa['nama']} ({$siswa['nama_rombel']}) tgl {$tglMulai} s.d {$tglSelesai} menunggu validasi Wali Kelas.",
                    'izin_ortu_masuk',
                    $izinId,
                    (string) $wali['nama']
                );
            }
        }

        return $izinId;
    }

    public function approveIzin(int $izinId, int $validatorUserId, string $decision, string $note = ''): array
    {
        $izin = $this->db->table('presensi_izin')->where('id', $izinId)->get()->getRowArray();
        if (! $izin) {
            return ['ok' => false, 'code' => 404, 'message' => 'Pengajuan izin tidak ditemukan.'];
        }
        if (($izin['status'] ?? '') !== 'pending') {
            return ['ok' => false, 'code' => 409, 'message' => 'Pengajuan izin ini sudah diputuskan sebelumnya dan tidak dapat diubah ulang.'];
        }

        $siswa = $this->db->table('siswa')->where('id', (int) $izin['id_siswa'])->get()->getRowArray();
        $user  = $this->db->table('users')->where('id', $validatorUserId)->get()->getRowArray();
        if (! $siswa || ! $user) {
            return ['ok' => false, 'code' => 404, 'message' => 'Data siswa atau validator tidak valid.'];
        }

        $roles = $this->auth->effectiveRoles($user);
        $isGlobal = in_array('admin', $roles, true) || in_array('kesiswaan', $roles, true);
        if (! $isGlobal) {
            $managed = $this->auth->managedRombelIds((int) ($user['guru_id'] ?? 0), (int) $izin['id_tahun_ajaran']);
            if (! in_array((int) $siswa['id_rombel'], $managed, true)) {
                return ['ok' => false, 'code' => 403, 'message' => 'Wali Kelas hanya berwenang memvalidasi izin siswa kelasnya sendiri.'];
            }
        }

        $status = $decision === 'disetujui' ? 'disetujui' : 'ditolak';
        $now    = date('Y-m-d H:i:s');

        $this->db->table('presensi_izin')->where('id', $izinId)->update([
            'status'           => $status,
            'validated_by'     => $validatorUserId,
            'validated_at'     => $now,
            'catatan_validasi' => $note,
        ]);

        $insertedDays = 0;
        if ($status === 'disetujui') {
            $start = strtotime((string) $izin['tanggal_mulai']);
            $end   = min(strtotime((string) $izin['tanggal_selesai']), $start + (30 * 86400));
            for ($ts = $start; $ts <= $end; $ts += 86400) {
                $d = date('Y-m-d', $ts);
                if ($this->isHolidayOrPklForStudent($siswa, $d)) {
                    continue;
                }
                $ex = $this->db->table('presensi_harian')
                    ->where('id_siswa', (int) $siswa['id'])
                    ->where('tanggal', $d)
                    ->get()
                    ->getRowArray();
                // Do NOT overwrite an existing real gate scan
                if ($ex && ! empty($ex['jam_masuk'])) {
                    continue;
                }
                if ($ex) {
                    $this->db->table('presensi_harian')->where('id', (int) $ex['id'])->update([
                        'status'      => $izin['jenis'],
                        'metode_scan' => 'izin_ortu',
                        'catatan'     => 'Disetujui: ' . $note,
                        'updated_by'  => $validatorUserId,
                        'updated_at'  => $now,
                    ]);
                    $pId = (int) $ex['id'];
                } else {
                    $this->db->table('presensi_harian')->insert([
                        'id_tahun_ajaran' => (int) $izin['id_tahun_ajaran'],
                        'id_siswa'        => (int) $siswa['id'],
                        'tanggal'         => $d,
                        'status'          => $izin['jenis'],
                        'metode_scan'     => 'izin_ortu',
                        'catatan'         => 'Disetujui: ' . $note,
                        'updated_by'      => $validatorUserId,
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ]);
                    $pId = (int) $this->db->insertID();
                }

                $this->db->table('presensi_audit_log')->insert([
                    'id_presensi'   => $pId,
                    'id_siswa'      => (int) $siswa['id'],
                    'tanggal'       => $d,
                    'aksi'          => 'validasi_izin',
                    'nilai_lama'    => $ex['status'] ?? 'kosong',
                    'nilai_baru'    => $izin['jenis'],
                    'alasan'        => $note ?: 'Izin disetujui Wali Kelas',
                    'actor_user_id' => $validatorUserId,
                    'created_at'    => $now,
                ]);
                $insertedDays++;
            }
        }

        if (! empty($izin['no_wa_pengaju'])) {
            $label = $status === 'disetujui' ? 'DISETUJUI' : 'DITOLAK';
            $this->wa->enqueue(
                (string) $izin['no_wa_pengaju'],
                "[SMKN 1 Masbagik] Pengajuan {$izin['jenis']} a.n {$siswa['nama']} ({$izin['tanggal_mulai']} s.d {$izin['tanggal_selesai']}) telah {$label}. Catatan: {$note}",
                'izin_ortu_status',
                $izinId,
                (string) ($izin['nama_pengaju'] ?? 'Orang Tua')
            );
        }

        return ['ok' => true, 'code' => 200, 'status' => $status, 'days_filled' => $insertedDays];
    }

    public function closeDailyAlfa(string $tanggal, int $operatorId): array
    {
        $taId   = (int) $this->auth->activeTahunAjaran()['id'];
        $now    = date('Y-m-d H:i:s');
        $siswas = $this->db->table('siswa s')
            ->select('s.*, r.nama_rombel')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->where('r.id_tahun_ajaran', $taId)
            ->get()
            ->getResultArray();

        $marked = 0;
        foreach ($siswas as $s) {
            if ($this->isHolidayOrPklForStudent($s, $tanggal)) {
                continue;
            }
            $exists = $this->db->table('presensi_harian')
                ->where('id_siswa', (int) $s['id'])
                ->where('tanggal', $tanggal)
                ->get()
                ->getRowArray();
            if ($exists) {
                continue;
            }
            $this->db->table('presensi_harian')->insert([
                'id_tahun_ajaran' => $taId,
                'id_siswa'        => (int) $s['id'],
                'tanggal'         => $tanggal,
                'status'          => 'Alfa',
                'metode_scan'     => 'tutup_harian',
                'catatan'         => 'Tanpa keterangan hingga tutup presensi harian',
                'updated_by'      => $operatorId,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
            $pId = (int) $this->db->insertID();
            if (! empty($s['no_wa_ortu'])) {
                $this->wa->enqueue(
                    (string) $s['no_wa_ortu'],
                    "[SMKN 1 Masbagik] Informasi kehadiran tgl {$tanggal}: {$s['nama']} ({$s['nama_rombel']}) tercatat ALFA (tanpa keterangan). Jika sakit/izin, silakan ajukan melalui Portal Izin Orang Tua.",
                    'presensi_alfa',
                    $pId,
                    (string) ($s['nama_ortu'] ?? 'Orang Tua')
                );
            }
            $marked++;
        }

        return ['marked_alfa' => $marked, 'tanggal' => $tanggal];
    }
}
