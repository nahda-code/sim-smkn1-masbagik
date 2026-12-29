<?php

declare(strict_types=1);

if (! function_exists('sim_detect_base_url')) {
    function sim_detect_base_url(): string
    {
        if (PHP_SAPI === 'cli' || empty($_SERVER['HTTP_HOST'])) {
            return 'http://localhost:8080/';
        }

        $isHttps = (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['SERVER_PORT'] ?? null) === '443')
            || (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');

        $scheme = $isHttps ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'];

        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $dir        = rtrim(dirname($scriptName), '/');
        if (str_ends_with($dir, '/public')) {
            $dir = substr($dir, 0, -7);
        }

        return $scheme . '://' . $host . ($dir === '' ? '/' : $dir . '/');
    }
}

if (! function_exists('sim_format_date_id')) {
    function sim_format_date_id(?string $date): string
    {
        if (! $date) {
            return '-';
        }
        $ts = strtotime($date);
        if ($ts === false) {
            return $date;
        }
        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return date('d', $ts) . ' ' . ($months[(int) date('n', $ts)] ?? date('M', $ts)) . ' ' . date('Y', $ts);
    }
}

if (! function_exists('sim_badge_class')) {
    function sim_badge_class(string $status): string
    {
        $s = strtolower(trim($status));
        return match (true) {
            in_array($s, ['hadir', 'tepat waktu', 'valid', 'disetujui', 'terkirim', 'sent', 'baik', 'selesai', 'terverifikasi', 'disahkan', 'aktif', 'terisi'], true) => 'sim-badge-emerald',
            in_array($s, ['terlambat', 'pending', 'menunggu', 'revisi', 'rusak ringan', 'berjalan', 'sedang', 'izin', 'sakit', 'dipinjam'], true) => 'sim-badge-amber',
            in_array($s, ['alfa', 'ditolak', 'berat', 'bolos', 'bolos jam', 'rusak berat', 'hilang', 'gagal', 'failed', 'kosong', 'jam kosong'], true) => 'sim-badge-rose',
            in_array($s, ['siswa', 'indikator', 'pkl', 'masuk', 'pulang'], true) => 'sim-badge-indigo',
            default => 'sim-badge-slate',
        };
    }
}

if (! function_exists('sim_role_label')) {
    function sim_role_label(string $role): string
    {
        return match ($role) {
            'admin'          => 'Admin / Operator',
            'piket'          => 'Petugas Piket',
            'guru'           => 'Guru Mapel',
            'wali_kelas'     => 'Wali Kelas',
            'guru_wali'      => 'Guru Wali',
            'kesiswaan'      => 'Kesiswaan',
            'bk'             => 'Guru BK',
            'waka_kurikulum' => 'Waka Kurikulum',
            'sarpras'        => 'Sarpras Bengkel',
            'perpus'         => 'Perpustakaan',
            'kepsek'         => 'Kepala Sekolah',
            'tpmps'          => 'Ketua / Tim TPMPS',
            'asesor'         => 'Asesor BAN-PDM (Read-Only)',
            default          => ucfirst($role),
        };
    }
}
