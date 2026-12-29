<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class BkService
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

    public function submitReport(array $payload, int $reporterUserId): int
    {
        $siswa = $this->db->table('siswa s')
            ->select('s.*, r.nama_rombel, r.id_wali_kelas, r.id_tahun_ajaran')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.id', (int) $payload['id_siswa'])
            ->get()
            ->getRowArray();

        $master = $this->db->table('bk_master_pelanggaran')
            ->where('id', (int) $payload['id_master_pelanggaran'])
            ->get()
            ->getRowArray();

        $reporter = $this->db->table('users')->where('id', $reporterUserId)->get()->getRowArray();
        $repName  = (string) ($reporter['nama_lengkap'] ?? 'Guru Pelapor');
        $taId     = (int) ($payload['id_tahun_ajaran'] ?? ($siswa['id_tahun_ajaran'] ?? 1));
        $kategori = (string) ($master['kategori'] ?? 'Ringan');
        $poin     = (int) ($master['poin'] ?? 5);

        $this->db->table('bk_pelanggaran')->insert([
            'id_tahun_ajaran'       => $taId,
            'id_siswa'              => (int) $payload['id_siswa'],
            'id_master_pelanggaran' => (int) $payload['id_master_pelanggaran'],
            'tanggal'               => (string) ($payload['tanggal'] ?? date('Y-m-d')),
            'kategori_snapshot'     => $kategori,
            'poin_snapshot'         => $poin,
            'kronologi'             => trim((string) ($payload['kronologi'] ?? '')),
            'foto_bukti'            => $payload['foto_bukti'] ?? null,
            'pelapor_user_id'       => $reporterUserId,
            'pelapor_nama_snapshot' => $repName,
            'sumber'                => (string) ($payload['sumber'] ?? 'lapor_guru'),
            'status_validasi'       => 'pending',
            'status_penanganan'     => 'belum',
            'created_at'            => date('Y-m-d H:i:s'),
        ]);
        $repId = (int) $this->db->insertID();

        // Pelanggaran BERAT -> langsung WA otomatis ke Wali Kelas, Guru Wali, dan BK mencantumkan nama pelapor
        if (strtolower($kategori) === 'berat' && $siswa) {
            $msg = "[ALERT PELANGGARAN BERAT] Siswa {$siswa['nama']} ({$siswa['nama_rombel']}) dilaporkan '{$master['nama_pelanggaran']}' (+{$poin} poin) oleh {$repName}. Mohon segera validasi & koordinasi di /bk/validasi.";

            // 1. Wali Kelas
            if (! empty($siswa['id_wali_kelas'])) {
                $wk = $this->db->table('guru')->where('id', (int) $siswa['id_wali_kelas'])->get()->getRowArray();
                if ($wk && ! empty($wk['no_wa'])) {
                    $this->wa->enqueue((string) $wk['no_wa'], $msg, 'bk_pelanggaran_berat_wk', $repId, (string) $wk['nama']);
                }
            }
            // 2. Guru Wali
            if (! empty($siswa['id_guru_wali'])) {
                $gw = $this->db->table('guru')->where('id', (int) $siswa['id_guru_wali'])->get()->getRowArray();
                if ($gw && ! empty($gw['no_wa'])) {
                    $this->wa->enqueue((string) $gw['no_wa'], $msg, 'bk_pelanggaran_berat_gw', $repId, (string) $gw['nama']);
                }
            }
            // 3. Guru BK
            $bkUsers = $this->db->table('users u')
                ->select('g.no_wa, g.nama')
                ->join('guru g', 'g.id = u.guru_id', 'left')
                ->where('u.role', 'bk')
                ->where('u.is_active', 1)
                ->get()
                ->getResultArray();
            foreach ($bkUsers as $bk) {
                if (! empty($bk['no_wa'])) {
                    $this->wa->enqueue((string) $bk['no_wa'], $msg, 'bk_pelanggaran_berat_bk', $repId, (string) $bk['nama']);
                }
            }
        }

        return $repId;
    }

    public function validViolationPoints(int $siswaId, int $taId): int
    {
        $row = $this->db->table('bk_pelanggaran')
            ->selectSum('poin_snapshot', 'total')
            ->where('id_siswa', $siswaId)
            ->where('id_tahun_ajaran', $taId)
            ->where('status_validasi', 'valid')
            ->get()
            ->getRowArray();

        return (int) ($row['total'] ?? 0);
    }

    public function verifiedPrestasiPoints(int $siswaId, int $taId): int
    {
        $row = $this->db->table('bk_prestasi')
            ->selectSum('poin_apresiasi', 'total')
            ->where('id_siswa', $siswaId)
            ->where('id_tahun_ajaran', $taId)
            ->where('status_verifikasi', 'terverifikasi')
            ->get()
            ->getRowArray();

        return (int) ($row['total'] ?? 0);
    }

    public function validateReport(int $reportId, int $validatorUserId, string $decision, string $auditNote): array
    {
        $auditNote = trim($auditNote);
        if ($auditNote === '') {
            return ['ok' => false, 'code' => 422, 'message' => 'Catatan validasi wajib diisi untuk jejak audit SPMI.'];
        }

        $rep = $this->db->table('bk_pelanggaran')->where('id', $reportId)->get()->getRowArray();
        if (! $rep) {
            return ['ok' => false, 'code' => 404, 'message' => 'Laporan pelanggaran tidak ditemukan.'];
        }
        if (($rep['status_validasi'] ?? '') !== 'pending') {
            return ['ok' => false, 'code' => 409, 'message' => 'Laporan ini sudah divalidasi sebelumnya dan tidak dapat diubah ulang.'];
        }

        $siswa = $this->db->table('siswa')->where('id', (int) $rep['id_siswa'])->get()->getRowArray();
        $user  = $this->db->table('users')->where('id', $validatorUserId)->get()->getRowArray();
        if (! $siswa || ! $user) {
            return ['ok' => false, 'code' => 404, 'message' => 'Data tidak ditemukan.'];
        }

        $roles    = $this->auth->effectiveRoles($user);
        $isGlobal = in_array('admin', $roles, true) || in_array('kesiswaan', $roles, true) || in_array('bk', $roles, true);
        if (! $isGlobal) {
            $managed = $this->auth->managedRombelIds((int) ($user['guru_id'] ?? 0), (int) $rep['id_tahun_ajaran']);
            if (! in_array((int) $siswa['id_rombel'], $managed, true)) {
                return ['ok' => false, 'code' => 403, 'message' => 'Wali Kelas hanya dapat memvalidasi laporan siswa di kelasnya.'];
            }
        }

        $status = $decision === 'valid' ? 'valid' : 'ditolak';
        $now    = date('Y-m-d H:i:s');

        $projectedTotal = $this->validViolationPoints((int) $rep['id_siswa'], (int) $rep['id_tahun_ajaran']) + ($status === 'valid' ? (int) $rep['poin_snapshot'] : 0);
        $penanganan = $status === 'ditolak'
            ? 'selesai'
            : ($projectedTotal >= 50 ? 'menunggu_konseling' : 'dalam_pembinaan');

        $this->db->table('bk_pelanggaran')->where('id', $reportId)->update([
            'status_validasi'   => $status,
            'status_penanganan' => $penanganan,
        ]);

        $this->db->table('bk_log_validasi')->insert([
            'id_pelanggaran'    => $reportId,
            'validator_user_id' => $validatorUserId,
            'validator_role'    => (string) ($user['role'] ?? 'validator'),
            'keputusan'         => $status,
            'catatan_audit'     => $auditNote,
            'created_at'        => $now,
        ]);

        $escalated = [];
        if ($status === 'valid') {
            $escalated = $this->evaluateThresholds((int) $rep['id_siswa'], (int) $rep['id_tahun_ajaran']);
        }

        return ['ok' => true, 'code' => 200, 'status' => $status, 'escalated' => $escalated];
    }

    public function evaluateThresholds(int $siswaId, int $taId): array
    {
        $total   = $this->validViolationPoints($siswaId, $taId);
        $rules   = $this->db->table('bk_aturan_ambang')->orderBy('min_poin', 'ASC')->get()->getResultArray();
        $siswa   = $this->db->table('siswa s')
            ->select('s.*, r.nama_rombel, r.id_wali_kelas')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.id', $siswaId)
            ->get()
            ->getRowArray();

        $triggered = [];
        foreach ($rules as $rule) {
            if ($total < (int) $rule['min_poin']) {
                continue;
            }
            $exists = $this->db->table('bk_log_eskalasi')
                ->where('id_tahun_ajaran', $taId)
                ->where('id_siswa', $siswaId)
                ->where('id_aturan_ambang', (int) $rule['id'])
                ->get()
                ->getRowArray();

            if ($exists) {
                continue;
            }

            $this->db->table('bk_log_eskalasi')->insert([
                'id_tahun_ajaran'          => $taId,
                'id_siswa'                 => $siswaId,
                'id_aturan_ambang'         => (int) $rule['id'],
                'total_poin_saat_eskalasi' => $total,
                'status'                   => 'terbuka',
                'created_at'               => date('Y-m-d H:i:s'),
            ]);
            $escId       = (int) $this->db->insertID();
            $triggered[] = $rule['nama_ambang'];

            if ((int) $rule['kirim_wa_wk_gw'] === 1 && $siswa) {
                $msg = "[ESKALASI E-BK] {$siswa['nama']} ({$siswa['nama_rombel']}) mencapai {$total} poin valid ({$rule['nama_ambang']}). Tindakan: {$rule['tindakan']}.";
                if (! empty($siswa['id_wali_kelas'])) {
                    $wk = $this->db->table('guru')->where('id', (int) $siswa['id_wali_kelas'])->get()->getRowArray();
                    if ($wk && ! empty($wk['no_wa'])) {
                        $this->wa->enqueue((string) $wk['no_wa'], $msg, 'bk_eskalasi', $escId, (string) $wk['nama']);
                    }
                }
                if (! empty($siswa['id_guru_wali'])) {
                    $gw = $this->db->table('guru')->where('id', (int) $siswa['id_guru_wali'])->get()->getRowArray();
                    if ($gw && ! empty($gw['no_wa'])) {
                        $this->wa->enqueue((string) $gw['no_wa'], $msg, 'bk_eskalasi', $escId, (string) $gw['nama']);
                    }
                }
            }
        }

        return $triggered;
    }

    public function generateSuratPanggilanPdf(int $siswaId, int $issuerUserId, array $details = []): array
    {
        $siswa = $this->db->table('siswa s')
            ->select('s.*, r.nama_rombel, r.id_tahun_ajaran')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.id', $siswaId)
            ->get()
            ->getRowArray();
        if (! $siswa) {
            return ['ok' => false, 'message' => 'Siswa tidak ditemukan.'];
        }

        $taId  = (int) ($siswa['id_tahun_ajaran'] ?: 1);
        $total = $this->validViolationPoints($siswaId, $taId);
        $tpl   = $this->db->table('bk_template_surat')->get()->getRowArray() ?? [];
        $cfg   = $this->db->table('kartu_pengaturan')->get()->getRowArray() ?? [];

        $seq   = (int) $this->db->table('bk_surat_panggilan')->countAllResults() + 1;
        $nomor = sprintf('421.5/%03d/BK-SMKN1MBG/%s', $seq, date('Y'));
        $tglP  = (string) ($details['tanggal_panggilan'] ?? date('Y-m-d', strtotime('+3 days')));
        $wktP  = (string) ($details['waktu_panggilan'] ?? '09:00 WITA');
        $tmpP  = (string) ($details['tempat'] ?? 'Ruang BK SMK Negeri 1 Masbagik');
        $hal   = (string) ($details['perihal'] ?? ($tpl['perihal'] ?? 'Panggilan Orang Tua / Wali Peserta Didik'));

        $pdfBinary = SimplePdfBuilder::renderDocument([
            'school_name'        => $cfg['nama_sekolah'] ?? 'SMK NEGERI 1 MASBAGIK',
            'school_address'     => $cfg['alamat_sekolah'] ?? 'Jl. Raya Masbagik - Selong, Lombok Timur, NTB',
            'title'              => 'SURAT PANGGILAN ORANG TUA / WALI',
            'subtitle'           => 'Nomor: ' . $nomor . '  |  Perihal: ' . $hal,
            'signer_left_title'  => 'Kepala Sekolah',
            'signer_left_name'   => $cfg['kepala_sekolah'] ?? 'Makbuludin, S.Pd., M.Pd.',
            'signer_left_nip'    => $cfg['nip_kepsek'] ?? '197005121998021001',
            'signer_right_title' => 'Koordinator Guru BK',
            'signer_right_name'  => 'Baiq Nurul Aini, S.Pd.',
            'signer_right_nip'   => '199003212015032004',
        ], [
            [
                'heading' => 'Kepada Yth. Bapak/Ibu Orang Tua / Wali dari:',
                'lines'   => [
                    'Nama Peserta Didik : ' . $siswa['nama'],
                    'NIS / NISN         : ' . $siswa['nis'] . ' / ' . $siswa['nisn'],
                    'Kelas / Rombel     : ' . ($siswa['nama_rombel'] ?? '-'),
                    'Akumulasi Poin BK  : ' . $total . ' poin pelanggaran tervalidasi',
                ],
            ],
            [
                'heading' => 'Dengan hormat,',
                'lines'   => [
                    (string) ($tpl['isi_template'] ?? 'Kami mengundang Bapak/Ibu untuk berkoordinasi mengenai pembinaan kedisiplinan putra/putri Bapak/Ibu.'),
                    '',
                    'Hari / Tanggal : ' . $tglP,
                    'Waktu          : ' . $wktP,
                    'Tempat         : ' . $tmpP,
                    '',
                    'Demikian surat undangan pembinaan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.',
                ],
            ],
        ]);

        $dir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'surat';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $fname = 'surat_panggilan_' . $siswa['nis'] . '_' . date('Ymd_His') . '.pdf';
        file_put_contents($dir . DIRECTORY_SEPARATOR . $fname, $pdfBinary);
        $relPath = 'surat/' . $fname;

        $this->db->table('bk_surat_panggilan')->insert([
            'id_tahun_ajaran'   => $taId,
            'id_siswa'          => $siswaId,
            'nomor_surat'       => $nomor,
            'tanggal_surat'     => date('Y-m-d'),
            'tanggal_panggilan' => $tglP,
            'waktu_panggilan'   => $wktP,
            'tempat'            => $tmpP,
            'perihal'           => $hal,
            'total_poin'        => $total,
            'file_pdf'          => $relPath,
            'wa_sent'           => 1,
            'created_by'        => $issuerUserId,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);
        $suratId = (int) $this->db->insertID();

        if (! empty($siswa['no_wa_ortu'])) {
            $this->wa->enqueue(
                (string) $siswa['no_wa_ortu'],
                "[SMKN 1 Masbagik] Yth. Orang Tua/Wali {$siswa['nama']} ({$siswa['nama_rombel']}). Surat Panggilan Pembinaan No. {$nomor} telah diterbitkan untuk tanggal {$tglP} pukul {$wktP} di {$tmpP}.",
                'bk_surat_panggilan',
                $suratId,
                (string) ($siswa['nama_ortu'] ?? 'Orang Tua')
            );
        }

        // Tandai eskalasi & pelanggaran terkait dalam penanganan
        $this->db->table('bk_log_eskalasi')->where('id_siswa', $siswaId)->where('id_tahun_ajaran', $taId)->update(['status' => 'ditindaklanjuti']);

        return ['ok' => true, 'id' => $suratId, 'nomor_surat' => $nomor, 'file_pdf' => $relPath];
    }
}
