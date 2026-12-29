<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi integrasi dengan Portal Sekolah (chiryo93/paket-multiapp).
 * Semua nilai dapat ditimpa melalui file .env dengan awalan `paketMultiapp.`.
 */
class PaketMultiapp extends BaseConfig
{
    /**
     * Aktifkan jembatan integrasi ke paket-multiapp (db_sarpras + SSO + tautan berkas).
     */
    public bool $enabled = false;

    /**
     * URL dasar portal paket-multiapp (tanpa garis miring di akhir).
     * Contoh XAMPP: http://localhost/paket-multiapp
     */
    public string $portalUrl = 'http://localhost/paket-multiapp';

    /**
     * Kunci rahasia bersama (HMAC-SHA256) antara paket-multiapp/sso_ke_spmi.php dan SPMI.
     * Wajib diisi minimal 16 karakter pada .env saat SSO diaktifkan.
     */
    public string $sharedSecret = '';

    /**
     * Masa berlaku token SSO dalam detik (default 120 detik).
     */
    public int $ssoTtlSeconds = 120;

    /**
     * Buat akun SPMI otomatis saat pengguna valid dari paket-multiapp login via SSO.
     */
    public bool $autoCreateUser = true;

    /**
     * Pemetaan peran dari paket-multiapp (tabel admins/users) ke peran SPMI.
     *
     * @var array<string, string>
     */
    public array $roleMap = [
        'admin'      => 'admin',
        'superadmin' => 'admin',
        'kepsek'     => 'kepsek',
        'auditor'    => 'auditor',
        'kurikulum'  => 'unit',
        'sarpras'    => 'unit',
        'kabeng'     => 'unit',
        'toolman'    => 'unit',
        'pustakawan' => 'unit',
        'bk'         => 'unit',
        'uks'        => 'unit',
        'kesiswaan'  => 'unit',
        'piket'      => 'unit',
        'guru'       => 'guru',
    ];

    public function __construct()
    {
        parent::__construct();

        $enabled = env('paketMultiapp.enabled', env('paketmultiapp.enabled', null));
        if ($enabled !== null) {
            $this->enabled = filter_var($enabled, FILTER_VALIDATE_BOOLEAN);
        }

        $portalUrl = env('paketMultiapp.portalUrl', env('paketmultiapp.portalUrl', null));
        if (is_string($portalUrl) && trim($portalUrl) !== '') {
            $this->portalUrl = rtrim(trim($portalUrl), '/');
        }

        $secret = env('paketMultiapp.sharedSecret', env('paketmultiapp.sharedSecret', null));
        if (is_string($secret) && trim($secret) !== '') {
            $this->sharedSecret = trim($secret);
        }

        $ttl = env('paketMultiapp.ssoTtlSeconds', env('paketmultiapp.ssoTtlSeconds', null));
        if ($ttl !== null && is_numeric($ttl)) {
            $this->ssoTtlSeconds = max(30, (int) $ttl);
        }

        $autoCreate = env('paketMultiapp.autoCreateUser', env('paketmultiapp.autoCreateUser', null));
        if ($autoCreate !== null) {
            $this->autoCreateUser = filter_var($autoCreate, FILTER_VALIDATE_BOOLEAN);
        }
    }
}
