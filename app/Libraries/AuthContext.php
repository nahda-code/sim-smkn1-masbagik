<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class AuthContext
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    private function storeGet(string $key, mixed $default = null): mixed
    {
        if (ENVIRONMENT === 'testing' || PHP_SAPI === 'cli') {
            return $_SESSION[$key] ?? $default;
        }
        return session()->get($key) ?? $default;
    }

    private function storeSet(string $key, mixed $value): void
    {
        if (ENVIRONMENT === 'testing' || PHP_SAPI === 'cli') {
            $_SESSION[$key] = $value;
            return;
        }
        session()->set($key, $value);
    }

    private function storeClear(): void
    {
        if (ENVIRONMENT === 'testing' || PHP_SAPI === 'cli') {
            $_SESSION = [];
            return;
        }
        session()->destroy();
    }

    public function attempt(string $username, string $password): array
    {
        $user = $this->db->table('users')
            ->where('username', trim($username))
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (! $user || ! password_verify($password, (string) $user['password_hash'])) {
            return ['ok' => false, 'message' => 'Username atau kata sandi tidak valid.'];
        }

        unset($user['password_hash']);
        if (ENVIRONMENT !== 'testing' && PHP_SAPI !== 'cli') {
            session()->regenerate(true);
        }
        $this->storeSet('sim_user', $user);

        $activeTa = $this->db->table('tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        if ($activeTa) {
            $this->storeSet('sim_ta_id', (int) $activeTa['id']);
        }

        return ['ok' => true, 'user' => $user];
    }

    public function loginById(int $userId): bool
    {
        $user = $this->db->table('users')->where('id', $userId)->where('is_active', 1)->get()->getRowArray();
        if (! $user) {
            return false;
        }
        unset($user['password_hash']);
        $this->storeSet('sim_user', $user);
        return true;
    }

    public function logout(): void
    {
        $this->storeClear();
    }

    public function currentUser(): ?array
    {
        $u = $this->storeGet('sim_user');
        return is_array($u) ? $u : null;
    }

    public function setViewingTahunAjaran(int $taId): void
    {
        $exists = $this->db->table('tahun_ajaran')->where('id', $taId)->get()->getRowArray();
        if ($exists) {
            $this->storeSet('sim_ta_id', (int) $exists['id']);
        }
    }

    public function activeTahunAjaran(): array
    {
        $taId = (int) $this->storeGet('sim_ta_id', 0);
        if ($taId > 0) {
            $row = $this->db->table('tahun_ajaran')->where('id', $taId)->get()->getRowArray();
            if ($row) {
                return $row;
            }
        }
        $row = $this->db->table('tahun_ajaran')->where('is_active', 1)->get()->getRowArray()
            ?? $this->db->table('tahun_ajaran')->orderBy('id', 'DESC')->get()->getRowArray();

        return $row ?? ['id' => 1, 'nama' => '2026/2027', 'semester' => 'Ganjil', 'is_active' => 1];
    }

    public function allTahunAjaran(): array
    {
        return $this->db->table('tahun_ajaran')->orderBy('is_active', 'DESC')->orderBy('id', 'DESC')->get()->getResultArray();
    }

    public function isArchiveMode(): bool
    {
        $ta = $this->activeTahunAjaran();
        return (int) ($ta['is_active'] ?? 1) !== 1;
    }

    /** @return list<string> */
    public function effectiveRoles(?array $user = null): array
    {
        $user ??= $this->currentUser();
        if (! $user) {
            return [];
        }

        $roles = [(string) ($user['role'] ?? 'guru')];

        if (! empty($user['extra_roles'])) {
            $extra = is_array($user['extra_roles'])
                ? $user['extra_roles']
                : json_decode((string) $user['extra_roles'], true);
            if (is_array($extra)) {
                foreach ($extra as $r) {
                    if (is_string($r) && $r !== '') {
                        $roles[] = $r;
                    }
                }
            }
        }

        $guruId = (int) ($user['guru_id'] ?? 0);
        if ($guruId > 0) {
            $guruRow = $this->db->table('guru')->where('id', $guruId)->get()->getRowArray();
            if ($guruRow && strtolower((string) ($guruRow['jenis'] ?? 'Guru')) === 'guru') {
                $roles[] = 'guru';
            }

            $taId = (int) $this->activeTahunAjaran()['id'];
            if ($this->managedRombelIds($guruId, $taId) !== []) {
                $roles[] = 'wali_kelas';
            }
            if ($this->mentoredSiswaIds($guruId) !== []) {
                $roles[] = 'guru_wali';
            }
        }

        return array_values(array_unique($roles));
    }

    /** @return list<int> */
    public function managedRombelIds(int $guruId, int $taId): array
    {
        if ($guruId <= 0) {
            return [];
        }
        $rows = $this->db->table('rombel')
            ->select('id')
            ->where('id_wali_kelas', $guruId)
            ->where('id_tahun_ajaran', $taId)
            ->get()
            ->getResultArray();

        return array_map(static fn (array $r): int => (int) $r['id'], $rows);
    }

    /** @return list<int> */
    public function mentoredSiswaIds(int $guruId): array
    {
        if ($guruId <= 0) {
            return [];
        }
        $rows = $this->db->table('siswa')
            ->select('id')
            ->where('id_guru_wali', $guruId)
            ->where('status_aktif', 1)
            ->get()
            ->getResultArray();

        return array_map(static fn (array $r): int => (int) $r['id'], $rows);
    }

    public function hasAnyRole(array $allowed, ?array $user = null): bool
    {
        $roles = $this->effectiveRoles($user);
        foreach ($allowed as $r) {
            if (in_array($r, $roles, true)) {
                return true;
            }
        }
        return false;
    }

    public function can(string $permission, ?array $user = null): bool
    {
        $roles = $this->effectiveRoles($user);
        if ($roles === []) {
            return false;
        }
        if (in_array('asesor', $roles, true) && ! in_array($permission, ['spmi.view', 'asesor.view'], true)) {
            return false;
        }

        return match ($permission) {
            'master.manage', 'wa.manage', 'siakad.admin' => in_array('admin', $roles, true),
            'kartu.print'          => $this->hasAnyRole(['admin', 'piket'], $user),
            'presensi.scan'        => $this->hasAnyRole(['admin', 'piket'], $user),
            'presensi.rekap'       => $this->hasAnyRole(['admin', 'piket', 'wali_kelas', 'guru_wali', 'kesiswaan', 'bk', 'kepsek', 'tpmps'], $user),
            'presensi.izin_valid'  => $this->hasAnyRole(['admin', 'wali_kelas', 'kesiswaan'], $user),
            'lapor.submit'         => $this->hasAnyRole(['admin', 'guru', 'wali_kelas', 'guru_wali', 'kesiswaan', 'bk', 'waka_kurikulum', 'sarpras', 'kepsek', 'piket'], $user),
            'bk.validate'          => $this->hasAnyRole(['wali_kelas', 'kesiswaan', 'bk', 'admin'], $user),
            'bk.manage'            => $this->hasAnyRole(['bk', 'kesiswaan', 'admin', 'wali_kelas', 'guru_wali'], $user),
            'bk.konseling_private' => in_array('bk', $roles, true),
            'sarpras.manage'       => $this->hasAnyRole(['admin', 'sarpras'], $user),
            'perpus.manage'        => $this->hasAnyRole(['admin', 'perpus'], $user),
            'siakad.manage'        => $this->hasAnyRole(['admin', 'waka_kurikulum', 'kepsek'], $user),
            'siakad.guru'          => $this->hasAnyRole(['guru', 'waka_kurikulum', 'admin'], $user),
            'spmi.manage'          => $this->hasAnyRole(['admin', 'tpmps', 'kepsek', 'waka_kurikulum'], $user),
            'spmi.view', 'asesor.view' => $this->hasAnyRole(['admin', 'tpmps', 'kepsek', 'waka_kurikulum', 'asesor'], $user),
            default                => in_array('admin', $roles, true),
        };
    }
}
