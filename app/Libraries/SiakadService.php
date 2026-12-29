<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class SiakadService
{
    private BaseConnection $db;
    private WaQueueService $wa;
    private BkService $bk;
    private AuthContext $auth;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db   = $db ?? Database::connect();
        $this->wa   = new WaQueueService($this->db);
        $this->bk   = new BkService($this->db);
        $this->auth = new AuthContext($this->db);
    }

    public function createSchedule(array $data): array
    {
        $editId  = (int) ($data['id'] ?? 0);
        $taId    = (int) ($data['id_tahun_ajaran'] ?? $this->auth->activeTahunAjaran()['id']);
        $hari    = (int) $data['hari'];
        $start   = (int) $data['id_slot_mulai'];
        $end     = max($start, (int) $data['id_slot_selesai']);
        $guruId  = (int) $data['id_guru'];
        $rombel  = (int) $data['id_rombel'];
        $ruang   = trim((string) $data['ruang_bengkel']);

        // Validasi anti-bentrok guru
        $gb = $this->db->table('siakad_jadwal')
            ->where('id_tahun_ajaran', $taId)
            ->where('hari', $hari)
            ->where('id_guru', $guruId)
            ->where('id_slot_mulai <=', $end)
            ->where('id_slot_selesai >=', $start);
        if ($editId > 0) {
            $gb->where('id !=', $editId);
        }
        $guruConflict = $gb->get()->getRowArray();
        if ($guruConflict) {
            return ['ok' => false, 'message' => "Bentrok Jadwal Guru! Guru tersebut sudah terjadwal pada jam ke-{$guruConflict['id_slot_mulai']}–{$guruConflict['id_slot_selesai']}."];
        }

        // Validasi anti-bentrok ruang / bengkel
        $rb = $this->db->table('siakad_jadwal')
            ->where('id_tahun_ajaran', $taId)
            ->where('hari', $hari)
            ->where('ruang_bengkel', $ruang)
            ->where('id_slot_mulai <=', $end)
            ->where('id_slot_selesai >=', $start);
        if ($editId > 0) {
            $rb->where('id !=', $editId);
        }
        $roomConflict = $rb->get()->getRowArray();
        if ($roomConflict) {
            return ['ok' => false, 'message' => "Bentrok Ruang/Bengkel! {$ruang} sudah dipakai pada jam ke-{$roomConflict['id_slot_mulai']}–{$roomConflict['id_slot_selesai']}."];
        }

        // Validasi anti-bentrok rombel
        $rmb = $this->db->table('siakad_jadwal')
            ->where('id_tahun_ajaran', $taId)
            ->where('hari', $hari)
            ->where('id_rombel', $rombel)
            ->where('id_slot_mulai <=', $end)
            ->where('id_slot_selesai >=', $start);
        if ($editId > 0) {
            $rmb->where('id !=', $editId);
        }
        $rombelConflict = $rmb->get()->getRowArray();
        if ($rombelConflict) {
            return ['ok' => false, 'message' => 'Bentrok Rombel! Kelas tersebut sudah memiliki jadwal pada jam yang sama.'];
        }

        $rowPayload = [
            'id_tahun_ajaran' => $taId,
            'hari'            => $hari,
            'id_slot_mulai'   => $start,
            'id_slot_selesai' => $end,
            'id_rombel'       => $rombel,
            'id_mapel'        => (int) $data['id_mapel'],
            'id_guru'         => $guruId,
            'ruang_bengkel'   => $ruang,
        ];

        if ($editId > 0) {
            $this->db->table('siakad_jadwal')->where('id', $editId)->update($rowPayload);
            return ['ok' => true, 'id' => $editId, 'updated' => true];
        }

        $this->db->table('siakad_jadwal')->insert($rowPayload);
        return ['ok' => true, 'id' => (int) $this->db->insertID()];
    }

    public function syncPklPeriod(array $pklData, int $actorUserId): int
    {
        $editId  = (int) ($pklData['id'] ?? 0);
        $taId    = (int) ($pklData['id_tahun_ajaran'] ?? $this->auth->activeTahunAjaran()['id']);
        $rombel  = ! empty($pklData['id_rombel']) ? (int) $pklData['id_rombel'] : null;
        $tingkat = ! empty($pklData['tingkat']) ? (string) $pklData['tingkat'] : null;
        $mulai   = (string) $pklData['tanggal_mulai'];
        $selesai = (string) $pklData['tanggal_selesai'];
        $nama    = trim((string) $pklData['nama_kegiatan']);

        if ($editId > 0) {
            $old = $this->db->table('siakad_kalender_pkl')->where('id', $editId)->get()->getRowArray();
            $this->db->table('siakad_kalender_pkl')->where('id', $editId)->update([
                'nama_kegiatan'   => $nama,
                'id_rombel'       => $rombel,
                'tingkat'         => $tingkat,
                'tanggal_mulai'   => $mulai,
                'tanggal_selesai' => $selesai,
                'lokasi_dudi'     => trim((string) ($pklData['lokasi_dudi'] ?? '')),
            ]);
            if ($old) {
                $this->db->table('hari_libur')
                    ->where('id_tahun_ajaran', $taId)
                    ->where('tipe', 'pkl')
                    ->where('keterangan', 'PKL: ' . (string) $old['nama_kegiatan'])
                    ->where('tanggal_mulai', (string) $old['tanggal_mulai'])
                    ->update([
                        'tanggal_mulai'   => $mulai,
                        'tanggal_selesai' => $selesai,
                        'keterangan'      => 'PKL: ' . $nama,
                        'id_rombel'       => $rombel,
                        'tingkat'         => $tingkat,
                    ]);
            }
            return $editId;
        }

        $this->db->table('siakad_kalender_pkl')->insert([
            'id_tahun_ajaran' => $taId,
            'nama_kegiatan'   => $nama,
            'id_rombel'       => $rombel,
            'tingkat'         => $tingkat,
            'tanggal_mulai'   => $mulai,
            'tanggal_selesai' => $selesai,
            'lokasi_dudi'     => trim((string) ($pklData['lokasi_dudi'] ?? '')),
            'created_by'      => $actorUserId,
        ]);
        $id = (int) $this->db->insertID();

        // Auto-sync ke hari_libur (scoped per rombel/tingkat agar tidak meliburkan kelas non-PKL)
        $this->db->table('hari_libur')->insert([
            'id_tahun_ajaran' => $taId,
            'tanggal_mulai'   => $mulai,
            'tanggal_selesai' => $selesai,
            'keterangan'      => 'PKL: ' . $nama,
            'tipe'            => 'pkl',
            'id_rombel'       => $rombel,
            'tingkat'         => $tingkat,
        ]);

        // Jika periode PKL mencakup hari ini, perbarui status_pkl siswa pada rombel/tingkat tersebut
        $today = date('Y-m-d');
        if ($today >= $mulai && $today <= $selesai && $rombel !== null) {
            $this->db->table('siswa')->where('id_rombel', $rombel)->update(['status_pkl' => 1]);
        }

        return $id;
    }

    public function assignInval(int $jadwalId, string $tanggal, int $penggantiGuruId, string $alasan, int $assignedBy): int
    {
        $taId = (int) $this->auth->activeTahunAjaran()['id'];
        $existing = $this->db->table('siakad_inval')->where('id_jadwal', $jadwalId)->where('tanggal', $tanggal)->get()->getRowArray();
        if ($existing) {
            $this->db->table('siakad_inval')->where('id', (int) $existing['id'])->update([
                'id_guru_pengganti' => $penggantiGuruId,
                'alasan'            => $alasan,
                'assigned_by'       => $assignedBy,
            ]);
            $id = (int) $existing['id'];
        } else {
            $this->db->table('siakad_inval')->insert([
                'id_tahun_ajaran'   => $taId,
                'id_jadwal'         => $jadwalId,
                'tanggal'           => $tanggal,
                'id_guru_pengganti' => $penggantiGuruId,
                'alasan'            => $alasan,
                'assigned_by'       => $assignedBy,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);
            $id = (int) $this->db->insertID();
        }

        $guru = $this->db->table('guru')->where('id', $penggantiGuruId)->get()->getRowArray();
        $jdw  = $this->db->table('siakad_jadwal j')
            ->select('j.*, r.nama_rombel, m.nama_mapel')
            ->join('rombel r', 'r.id = j.id_rombel', 'left')
            ->join('siakad_mapel m', 'm.id = j.id_mapel', 'left')
            ->where('j.id', $jadwalId)->get()->getRowArray();

        if ($guru && ! empty($guru['no_wa']) && $jdw) {
            $this->wa->enqueue(
                (string) $guru['no_wa'],
                "[Penugasan Inval SIAKAD] Yth. {$guru['nama']}, Anda ditugaskan sebagai guru inval untuk {$jdw['nama_mapel']} kelas {$jdw['nama_rombel']} ({$jdw['ruang_bengkel']}) tgl {$tanggal}. Silakan isi jurnal di /siakad/jurnal.",
                'siakad_inval',
                $id,
                (string) $guru['nama']
            );
        }

        return $id;
    }

    public function submitJournal(array $payload, int $actorUserId): array
    {
        $jadwalId = (int) $payload['id_jadwal'];
        $tanggal  = (string) ($payload['tanggal'] ?? date('Y-m-d'));
        $today    = date('Y-m-d');

        $jadwal = $this->db->table('siakad_jadwal j')
            ->select('j.*, r.nama_rombel, m.nama_mapel')
            ->join('rombel r', 'r.id = j.id_rombel', 'left')
            ->join('siakad_mapel m', 'm.id = j.id_mapel', 'left')
            ->where('j.id', $jadwalId)
            ->get()->getRowArray();
        if (! $jadwal) {
            return ['ok' => false, 'message' => 'Jadwal pelajaran tidak ditemukan.'];
        }

        $user    = $this->db->table('users')->where('id', $actorUserId)->get()->getRowArray();
        $roles   = $this->auth->effectiveRoles($user);
        $isAdmin = in_array('admin', $roles, true);
        $isWaka  = in_array('waka_kurikulum', $roles, true);

        $inval = $this->db->table('siakad_inval')
            ->where('id_jadwal', $jadwalId)
            ->where('tanggal', $tanggal)
            ->get()->getRowArray();

        $guruId  = (int) ($user['guru_id'] ?? 0);
        $isOwner = $guruId > 0 && (int) $jadwal['id_guru'] === $guruId;
        $isInval = ($inval && $guruId > 0 && (int) $inval['id_guru_pengganti'] === $guruId) ? 1 : 0;

        if (! $isAdmin && ! $isWaka && ! $isOwner && $isInval === 0) {
            return ['ok' => false, 'code' => 403, 'message' => 'Anda bukan guru pengampu maupun guru inval untuk jadwal kelas ini.'];
        }

        $existing = $this->db->table('siakad_jurnal')
            ->where('id_jadwal', $jadwalId)
            ->where('tanggal', $tanggal)
            ->get()->getRowArray();

        // Kunci jurnal tanggal lampau kecuali Admin atau telah di-unlock
        if ($tanggal < $today && ! $isAdmin) {
            $isUnlocked = $existing && ! empty($existing['unlocked_until']) && $existing['unlocked_until'] >= date('Y-m-d H:i:s');
            if (! $isUnlocked) {
                return ['ok' => false, 'code' => 423, 'message' => 'Jurnal tanggal lampau terkunci otomatis. Minta Admin membuka kunci (Unlock) jika diperlukan.'];
            }
        }

        $effectiveGuruId = $guruId > 0 ? $guruId : (int) $jadwal['id_guru'];
        $taId = (int) $jadwal['id_tahun_ajaran'];
        if ($existing) {
            $this->db->table('siakad_jurnal')->where('id', (int) $existing['id'])->update([
                'id_guru_pengisi' => $effectiveGuruId,
                'materi_atp'      => trim((string) ($payload['materi_atp'] ?? '')),
                'catatan_kbm'     => trim((string) ($payload['catatan_kbm'] ?? '')),
                'foto_kbm'        => $payload['foto_kbm'] ?? $existing['foto_kbm'],
                'is_inval'        => $isInval,
            ]);
            $jurnalId = (int) $existing['id'];
            $this->db->table('siakad_presensi_mapel')->where('id_jurnal', $jurnalId)->delete();
        } else {
            $this->db->table('siakad_jurnal')->insert([
                'id_tahun_ajaran' => $taId,
                'id_jadwal'       => $jadwalId,
                'tanggal'         => $tanggal,
                'id_guru_pengisi' => $effectiveGuruId,
                'materi_atp'      => trim((string) ($payload['materi_atp'] ?? '')),
                'catatan_kbm'     => trim((string) ($payload['catatan_kbm'] ?? '')),
                'foto_kbm'        => $payload['foto_kbm'] ?? null,
                'is_inval'        => $isInval,
                'is_locked'       => 0,
                'created_at'      => date('Y-m-d H:i:s'),
            ]);
            $jurnalId = (int) $this->db->insertID();
        }

        $allowedSiswaIds = array_map(
            static fn (array $r): int => (int) $r['id'],
            $this->db->table('siswa')->select('id')->where('id_rombel', (int) $jadwal['id_rombel'])->get()->getResultArray()
        );
        $bolosMaster = $this->db->table('bk_master_pelanggaran')->where('kode', 'BOLOS_JAM')->get()->getRowArray();
        $forwardedBk = 0;

        foreach ((array) ($payload['presensi'] ?? []) as $siswaId => $pRow) {
            $sid = (int) $siswaId;
            if (! in_array($sid, $allowedSiswaIds, true)) {
                continue;
            }
            $gate = $this->db->table('presensi_harian')
                ->where('id_siswa', $sid)
                ->where('tanggal', $tanggal)
                ->get()->getRowArray();

            $statusMapel = (string) ($pRow['status_mapel'] ?? 'Hadir');
            $sendToBk    = ! empty($pRow['send_to_bk']) && $statusMapel === 'Bolos Jam';
            $bkRepId     = null;

            if ($sendToBk && $bolosMaster) {
                $alreadyReported = $this->db->table('bk_pelanggaran')
                    ->where('id_siswa', $sid)
                    ->where('tanggal', $tanggal)
                    ->where('sumber', 'siakad_bolos')
                    ->where('id_master_pelanggaran', (int) $bolosMaster['id'])
                    ->get()->getRowArray();
                if (! $alreadyReported) {
                    $jamG = $gate['jam_masuk'] ?? '-';
                    $bkRepId = $this->bk->submitReport([
                        'id_tahun_ajaran'       => $taId,
                        'id_siswa'              => $sid,
                        'id_master_pelanggaran' => (int) $bolosMaster['id'],
                        'tanggal'               => $tanggal,
                        'kronologi'             => "Deteksi Bolos Jam pada mapel {$jadwal['nama_mapel']} ({$jadwal['nama_rombel']}, jam ke-{$jadwal['id_slot_mulai']}–{$jadwal['id_slot_selesai']}). Tercatat hadir di gerbang pukul {$jamG} WITA namun tidak berada di kelas.",
                        'sumber'                => 'siakad_bolos',
                    ], $actorUserId);
                    $forwardedBk++;
                } else {
                    $bkRepId = (int) $alreadyReported['id'];
                }
            }

            $this->db->table('siakad_presensi_mapel')->insert([
                'id_jurnal'         => $jurnalId,
                'id_siswa'          => $sid,
                'status_gerbang'    => $gate['status'] ?? 'Belum Scan',
                'jam_gerbang'       => $gate['jam_masuk'] ?? null,
                'status_mapel'      => $statusMapel,
                'sent_to_bk'        => $sendToBk ? 1 : 0,
                'id_bk_pelanggaran' => $bkRepId,
            ]);
        }

        return ['ok' => true, 'id' => $jurnalId, 'forwarded_bk' => $forwardedBk];
    }

    public function unlockJournal(int $jadwalId, string $tanggal, int $adminUserId, string $reason = ''): int
    {
        $jadwal = $this->db->table('siakad_jadwal')->where('id', $jadwalId)->get()->getRowArray();
        $taId   = (int) ($jadwal['id_tahun_ajaran'] ?? 1);
        $until  = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $existing = $this->db->table('siakad_jurnal')
            ->where('id_jadwal', $jadwalId)
            ->where('tanggal', $tanggal)
            ->get()->getRowArray();

        if ($existing) {
            $this->db->table('siakad_jurnal')->where('id', (int) $existing['id'])->update([
                'is_locked'      => 0,
                'unlocked_by'    => $adminUserId,
                'unlocked_until' => $until,
            ]);
            return (int) $existing['id'];
        }

        $this->db->table('siakad_jurnal')->insert([
            'id_tahun_ajaran' => $taId,
            'id_jadwal'       => $jadwalId,
            'tanggal'         => $tanggal,
            'id_guru_pengisi' => (int) ($jadwal['id_guru'] ?? 1),
            'materi_atp'      => '[Dibuka Admin: ' . ($reason ?: 'Override pengisian jurnal susulan') . ']',
            'is_inval'        => 0,
            'is_locked'       => 0,
            'unlocked_by'     => $adminUserId,
            'unlocked_until'  => $until,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
        return (int) $this->db->insertID();
    }

    public function validatePerangkat(int $perangkatId, string $status, string $catatan, int $validatorUserId): array
    {
        $row = $this->db->table('siakad_perangkat_ajar p')
            ->select('p.*, g.nama AS nama_guru, g.no_wa')
            ->join('guru g', 'g.id = p.id_guru', 'left')
            ->where('p.id', $perangkatId)
            ->get()->getRowArray();
        if (! $row) {
            return ['ok' => false, 'message' => 'Perangkat ajar tidak ditemukan.'];
        }

        $st = in_array($status, ['disetujui', 'revisi'], true) ? $status : 'revisi';
        $this->db->table('siakad_perangkat_ajar')->where('id', $perangkatId)->update([
            'status_validasi' => $st,
            'catatan_waka'    => $catatan,
            'validated_by'    => $validatorUserId,
            'validated_at'    => date('Y-m-d H:i:s'),
        ]);

        if ($st === 'revisi' && ! empty($row['no_wa'])) {
            $this->wa->enqueue(
                (string) $row['no_wa'],
                "[SIAKAD Perangkat Ajar] Yth. {$row['nama_guru']}, perangkat ajar '{$row['judul']}' memerlukan REVISI dari Waka Kurikulum. Catatan: {$catatan}",
                'siakad_perangkat_revisi',
                $perangkatId,
                (string) $row['nama_guru']
            );
        }

        return ['ok' => true, 'status' => $st];
    }

    public function renderSupervisiPdf(int $supervisiId): string
    {
        $sup = $this->db->table('siakad_supervisi sp')
            ->select('sp.*, g.nama AS nama_guru, g.nip, m.nama_mapel, r.nama_rombel, u.nama_lengkap AS nama_supervisor')
            ->join('guru g', 'g.id = sp.id_guru', 'left')
            ->join('siakad_mapel m', 'm.id = sp.id_mapel', 'left')
            ->join('rombel r', 'r.id = sp.id_rombel', 'left')
            ->join('users u', 'u.id = sp.supervisor_user_id', 'left')
            ->where('sp.id', $supervisiId)
            ->get()->getRowArray();

        $cfg = $this->db->table('kartu_pengaturan')->get()->getRowArray() ?? [];

        return SimplePdfBuilder::renderDocument([
            'school_name'        => $cfg['nama_sekolah'] ?? 'SMK NEGERI 1 MASBAGIK',
            'school_address'     => $cfg['alamat_sekolah'] ?? 'Masbagik, Lombok Timur, NTB',
            'title'              => 'BERITA ACARA SUPERVISI AKADEMIK GURU',
            'subtitle'           => 'Tanggal Supervisi: ' . ($sup['tanggal'] ?? date('Y-m-d')),
            'signer_left_title'  => 'Kepala Sekolah',
            'signer_left_name'   => $cfg['kepala_sekolah'] ?? 'Makbuludin, S.Pd., M.Pd.',
            'signer_left_nip'    => $cfg['nip_kepsek'] ?? '197005121998021001',
            'signer_right_title' => 'Supervisor / Waka Kurikulum',
            'signer_right_name'  => $sup['nama_supervisor'] ?? 'Ahmad Hidayat, S.Kom.',
            'signer_right_nip'   => $cfg['nip_tpmps'] ?? '198504102010011002',
        ], [
            [
                'heading' => 'Identitas Pendidik Disupervisi',
                'lines'   => [
                    'Nama Pendidik  : ' . ($sup['nama_guru'] ?? '-'),
                    'NIP            : ' . ($sup['nip'] ?? '-'),
                    'Mata Pelajaran : ' . ($sup['nama_mapel'] ?? '-'),
                    'Kelas / Rombel : ' . ($sup['nama_rombel'] ?? '-'),
                ],
            ],
            [
                'heading' => 'Hasil Penilaian Rubrik Digital',
                'lines'   => [
                    '1. Perencanaan Pembelajaran (CP/ATP/Modul) : ' . ($sup['skor_perencanaan'] ?? 0) . ' / 100',
                    '2. Pelaksanaan KBM & Pendampingan Praktik  : ' . ($sup['skor_pelaksanaan'] ?? 0) . ' / 100',
                    '3. Asesmen & Umpan Balik Peserta Didik     : ' . ($sup['skor_asesmen'] ?? 0) . ' / 100',
                    'Skor Akhir Rata-Rata                       : ' . ($sup['skor_akhir'] ?? 0) . ' (' . ($sup['predikat'] ?? '-') . ')',
                ],
            ],
            [
                'heading' => 'Rekomendasi & Tindak Lanjut Pembinaan',
                'lines'   => [(string) ($sup['rekomendasi'] ?? '-')],
            ],
        ]);
    }
}
