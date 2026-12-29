<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::loginForm');
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->post('logout', 'AuthController::logout');
$routes->post('switch-ta', 'AuthController::switchTa', ['filter' => 'auth']);

// Cron WA endpoint (token-protected)
$routes->get('cron/wa', 'Wa\WaOutboxController::cronEndpoint');

// Public Parent Leave Portal (No login)
$routes->get('presensi/izin-ortu', 'Presensi\IzinOrtuController::index');
$routes->post('presensi/izin-ortu/verify', 'Presensi\IzinOrtuController::verify');
$routes->post('presensi/izin-ortu/submit', 'Presensi\IzinOrtuController::submit');

// Protected Routes
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('portal', 'PortalController::index');
    $routes->get('files/(:segment)/(:segment)', 'FileController::show/$1/$2');

    // WA Outbox
    $routes->get('wa', 'Wa\WaOutboxController::index', ['filter' => 'role:admin,piket,kesiswaan,bk']);
    $routes->post('wa/process', 'Wa\WaOutboxController::process', ['filter' => 'role:admin']);

    // Master Data (Admin)
    $routes->group('master', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
        $routes->get('ta-jurusan', 'Master\MasterController::taJurusan');
        $routes->post('tahun-ajaran/store', 'Master\MasterController::storeTa');
        $routes->post('tahun-ajaran/activate/(:num)', 'Master\MasterController::activateTa/$1');
        $routes->post('jurusan/store', 'Master\MasterController::storeJurusan');
        $routes->get('guru', 'Master\MasterController::guru');
        $routes->post('guru/store', 'Master\MasterController::storeGuru');
        $routes->post('guru/delete/(:num)', 'Master\MasterController::deleteGuru/$1');
        $routes->get('rombel', 'Master\MasterController::rombel');
        $routes->post('rombel/store', 'Master\MasterController::storeRombel');
        $routes->get('siswa', 'Master\MasterController::siswa');
        $routes->post('siswa/store', 'Master\MasterController::storeSiswa');
        $routes->post('siswa/delete/(:num)', 'Master\MasterController::deleteSiswa/$1');
        $routes->get('import-csv', 'Master\MasterController::importCsvForm');
        $routes->post('import-csv/preview', 'Master\MasterController::importCsvPreview');
        $routes->post('import-csv/commit', 'Master\MasterController::importCsvCommit');
        $routes->get('import-csv/template/(:segment)', 'Master\MasterController::downloadCsvTemplate/$1');
        $routes->get('users', 'Master\MasterController::users');
        $routes->post('users/store', 'Master\MasterController::storeUser');
    });

    // Cetak Kartu Warga CR80
    $routes->get('kartu', 'Kartu\KartuController::index', ['filter' => 'role:admin,piket']);
    $routes->get('kartu/print', 'Kartu\KartuController::printCards', ['filter' => 'role:admin,piket']);
});
