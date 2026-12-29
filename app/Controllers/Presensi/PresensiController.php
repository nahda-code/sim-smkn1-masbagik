<?php

declare(strict_types=1);

namespace App\Controllers\Presensi;

use App\Controllers\BaseSimController;
use App\Libraries\PresensiService;

class PresensiController extends BaseSimController
{
    public function scan()
    {
        $taId  = (int) $this->auth->activeTahunAjaran()['id'];
        $today = date('Y-m-d');
        $logs  = $this->db->table('presensi_harian ph')
            ->select('ph.*, s.nis, s.nama, r.nama_rombel')
            ->join('siswa s', 's.id = ph.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('ph.id_tahun_ajaran', $taId)
            ->where('ph.tanggal', $today)
            ->orderBy('ph.updated_at', 'DESC')
            ->limit(25)
            ->get()->getResultArray();

        $siswas = $this->db->table('siswa s')
            ->select('s.nis, s.nama, r.nama_rombel')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->orderBy('s.nama', 'ASC')
            ->get()->getResultArray();

        return view('presensi/scan', $this->viewData('Kios Scan E-Presensi Dual-Device', 'presensi_scan', [
            'logs'   => $logs,
            'siswas' => $siswas,
            'cfg'    => (new PresensiService($this->db))->getSettings(),
        ]));
    }

    public function processScan()
    {
        $t0     = microtime(true);
        $code   = trim((string) $this->request->getPost('code'));
        $method = (string) ($this->request->getPost('method') ?: 'usb_scanner');
        $svc    = new PresensiService($this->db);
        $res    = $svc->recordScan($code, $method, (int) ($this->auth->currentUser()['id'] ?? 0));
        $res['elapsed_ms'] = round((microtime(true) - $t0) * 1000, 1);

        if ($this->request->isAJAX() || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json')) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(site_url('presensi/scan'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function closeAlfa()
    {
        $tanggal = (string) ($this->request->getPost('tanggal') ?: date('Y-m-d'));
        $svc     = new PresensiService($this->db);
        $res     = $svc->closeDailyAlfa($tanggal, (int) ($this->auth->currentUser()['id'] ?? 0));
        return redirect()->back()->with('success', "Tutup presensi tgl {$tanggal}: {$res['marked_alfa']} siswa ditandai Alfa & diantrekan ke WA Outbox.");
    }

    public function rekap()
    {
        $taId  = (int) $this->auth->activeTahunAjaran()['id'];
        $from  = (string) ($this->request->getGet('from') ?: date('Y-m-01'));
        $to    = (string) ($this->request->getGet('to') ?: date('Y-m-d'));
        $tab   = (string) ($this->request->getGet('tab') ?: 'rekap');
        $rombelFilter = (int) $this->request->getGet('rombel');

        $user   = $this->auth->currentUser();
        $roles  = $this->auth->effectiveRoles($user);
        $guruId = (int) ($user['guru_id'] ?? 0);

        $isGlobal   = $this->auth->hasAnyRole(['admin', 'piket', 'kesiswaan', 'bk', 'kepsek', 'tpmps'], $user);
        $lockedRombels = ! $isGlobal && in_array('wali_kelas', $roles, true) ? $this->auth->managedRombelIds($guruId, $taId) : [];
        $lockedSiswas  = ! $isGlobal && $lockedRombels === [] && in_array('guru_wali', $roles, true) ? $this->auth->mentoredSiswaIds($guruId) : [];

        $siswaBuilder = $this->db->table('siswa s')
            ->select('s.id, s.nis, s.nama, r.nama_rombel, s.id_rombel')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('s.status_aktif', 1)
            ->where('r.id_tahun_ajaran', $taId)
            ->orderBy('r.nama_rombel', 'ASC')
            ->orderBy('s.nama', 'ASC');

        if ($lockedRombels !== []) {
            $siswaBuilder->whereIn('s.id_rombel', $lockedRombels);
        } elseif ($lockedSiswas !== []) {
            $siswaBuilder->whereIn('s.id', $lockedSiswas);
        } elseif ($rombelFilter > 0) {
            $siswaBuilder->where('s.id_rombel', $rombelFilter);
        }
        $siswaList = $siswaBuilder->get()->getResultArray();
        $siswaIds  = array_map(static fn (array $r): int => (int) $r['id'], $siswaList);

        $logs = [];
        $rekapRows = [];
        if ($siswaIds !== []) {
            $logs = $this->db->table('presensi_harian ph')
                ->select('ph.*, s.nis, s.nama, r.nama_rombel')
                ->join('siswa s', 's.id = ph.id_siswa')
                ->join('rombel r', 'r.id = s.id_rombel', 'left')
                ->where('ph.id_tahun_ajaran', $taId)
                ->where('ph.tanggal >=', $from)
                ->where('ph.tanggal <=', $to)
                ->whereIn('ph.id_siswa', $siswaIds)
                ->orderBy('ph.tanggal', 'DESC')
                ->orderBy('ph.id', 'DESC')
                ->get()->getResultArray();

            $bySiswa = [];
            foreach ($logs as $l) {
                $sid = (int) $l['id_siswa'];
                $bySiswa[$sid][] = $l;
            }
            foreach ($siswaList as $s) {
                $sid = (int) $s['id'];
                $c   = ['H' => 0, 'T' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
                foreach (($bySiswa[$sid] ?? []) as $l) {
                    match ($l['status']) {
                        'Hadir'     => $c['H']++,
                        'Terlambat' => $c['T']++,
                        'Sakit'     => $c['S']++,
                        'Izin'      => $c['I']++,
                        'Alfa'      => $c['A']++,
                        default     => null,
                    };
                }
                $tot = array_sum($c);
                $pct = $tot > 0 ? round((($c['H'] + $c['T']) / $tot) * 100, 1) : 100.0;
                $rekapRows[] = array_merge($s, $c, ['pct' => $pct]);
            }
        }

        $izinBuilder = $this->db->table('presensi_izin pi')
            ->select('pi.*, s.nama AS nama_siswa, s.nis, r.nama_rombel')
            ->join('siswa s', 's.id = pi.id_siswa')
            ->join('rombel r', 'r.id = s.id_rombel', 'left')
            ->where('pi.id_tahun_ajaran', $taId)
            ->orderBy('pi.id', 'DESC');
        if ($lockedRombels !== []) {
            $izinBuilder->whereIn('s.id_rombel', $lockedRombels);
        } elseif ($lockedSiswas !== []) {
            $izinBuilder->whereIn('s.id', $lockedSiswas);
        }

        $auditBuilder = $this->db->table('presensi_audit_log al')
            ->select('al.*, s.nama AS nama_siswa, u.nama_lengkap AS actor_nama')
            ->join('siswa s', 's.id = al.id_siswa', 'left')
            ->join('users u', 'u.id = al.actor_user_id', 'left')
            ->orderBy('al.id', 'DESC')
            ->limit(40);
        if ($lockedRombels !== []) {
            $auditBuilder->whereIn('s.id_rombel', $lockedRombels);
        } elseif ($lockedSiswas !== []) {
            $auditBuilder->whereIn('al.id_siswa', $lockedSiswas);
        }
        $auditLogs = $auditBuilder->get()->getResultArray();

        return view('presensi/rekap', $this->viewData('Rekap Presensi, Log WA & Validasi Izin', 'presensi_rekap', [
            'from'          => $from,
            'to'            => $to,
            'tab'           => $tab,
            'rombelFilter'  => $rombelFilter,
            'rombels'       => $this->db->table('rombel')->where('id_tahun_ajaran', $taId)->orderBy('nama_rombel', 'ASC')->get()->getResultArray(),
            'rekapRows'     => $rekapRows,
            'logs'          => $logs,
            'izinList'      => $izinBuilder->get()->getResultArray(),
            'auditLogs'     => $auditLogs,
            'scopeLocked'   => ! $isGlobal,
            'canValidateIzin' => $this->auth->can('presensi.izin_valid', $user),
        ]));
    }

    public function validateIzin(int $id)
    {
        $decision = (string) ($this->request->getPost('decision') ?: 'disetujui');
        $note     = trim((string) $this->request->getPost('catatan_validasi'));
        $svc      = new PresensiService($this->db);
        $res      = $svc->approveIzin($id, (int) ($this->auth->currentUser()['id'] ?? 0), $decision, $note);

        if (! $res['ok']) {
            if (($res['code'] ?? 400) === 403) {
                return $this->denyForbidden($res['message']);
            }
            return redirect()->back()->with('error', $res['message']);
        }

        return redirect()->to(site_url('presensi/rekap?tab=izin'))->with('success', "Pengajuan izin berhasil {$res['status']}.");
    }

    public function manualCorrection()
    {
        $siswaId = (int) $this->request->getPost('id_siswa');
        $tanggal = (string) ($this->request->getPost('tanggal') ?: date('Y-m-d'));
        $status  = (string) ($this->request->getPost('status') ?: 'Hadir');
        $alasan  = trim((string) $this->request->getPost('alasan'));
        $taId    = (int) $this->auth->activeTahunAjaran()['id'];
        $user    = $this->auth->currentUser();
        $actorId = (int) ($user['id'] ?? 0);
        $now     = date('Y-m-d H:i:s');

        $siswa = $this->db->table('siswa')->where('id', $siswaId)->get()->getRowArray();
        if (! $siswa) {
            return redirect()->back()->with('error', 'Siswa tidak ditemukan.');
        }
        if (! $this->auth->hasAnyRole(['admin', 'piket'], $user)) {
            $managed = $this->auth->managedRombelIds((int) ($user['guru_id'] ?? 0), $taId);
            if (! in_array((int) $siswa['id_rombel'], $managed, true)) {
                return $this->denyForbidden('Wali Kelas hanya dapat mengoreksi presensi siswa di kelasnya sendiri.');
            }
        }

        $ex = $this->db->table('presensi_harian')->where('id_siswa', $siswaId)->where('tanggal', $tanggal)->get()->getRowArray();
        if ($ex) {
            $this->db->table('presensi_harian')->where('id', (int) $ex['id'])->update([
                'status' => $status, 'catatan' => 'Edit manual: ' . $alasan, 'updated_by' => $actorId, 'updated_at' => $now,
            ]);
            $pId = (int) $ex['id'];
        } else {
            $this->db->table('presensi_harian')->insert([
                'id_tahun_ajaran' => $taId, 'id_siswa' => $siswaId, 'tanggal' => $tanggal,
                'status' => $status, 'metode_scan' => 'manual_audit', 'catatan' => 'Edit manual: ' . $alasan,
                'updated_by' => $actorId, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $pId = (int) $this->db->insertID();
        }
        $this->db->table('presensi_audit_log')->insert([
            'id_presensi' => $pId, 'id_siswa' => $siswaId, 'tanggal' => $tanggal, 'aksi' => 'koreksi_manual',
            'nilai_lama' => $ex['status'] ?? 'kosong', 'nilai_baru' => $status, 'alasan' => $alasan,
            'actor_user_id' => $actorId, 'created_at' => $now,
        ]);

        return redirect()->to(site_url('presensi/rekap?tab=log'))->with('success', 'Koreksi presensi tersimpan lengkap dengan jejak audit.');
    }

    public function pengaturan()
    {
        return view('presensi/pengaturan', $this->viewData('Pengaturan Jam Sekolah & WA Gateway', 'presensi_pengaturan', [
            'cfg' => (new PresensiService($this->db))->getSettings(),
        ]));
    }

    public function savePengaturan()
    {
        $payload = [
            'jam_masuk_mulai'    => (string) $this->request->getPost('jam_masuk_mulai'),
            'jam_masuk_batas'    => (string) $this->request->getPost('jam_masuk_batas'),
            'jam_pulang_mulai'   => (string) $this->request->getPost('jam_pulang_mulai'),
            'wa_provider'        => (string) $this->request->getPost('wa_provider'),
            'wa_api_url'         => trim((string) $this->request->getPost('wa_api_url')),
            'wa_api_token'       => trim((string) $this->request->getPost('wa_api_token')),
            'wa_simulation_mode' => (int) ($this->request->getPost('wa_simulation_mode') ? 1 : 0),
            'wa_sender_name'     => trim((string) $this->request->getPost('wa_sender_name')),
        ];
        $this->db->table('presensi_pengaturan')->where('id', 1)->update($payload);
        return redirect()->to(site_url('presensi/pengaturan'))->with('success', 'Pengaturan jam sekolah & WA Gateway disimpan.');
    }
}
