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

    // E-Presensi
    $routes->get('presensi/scan', 'Presensi\PresensiController::scan', ['filter' => 'role:admin,piket']);
    $routes->post('presensi/scan/process', 'Presensi\PresensiController::processScan', ['filter' => 'role:admin,piket']);
    $routes->post('presensi/close-alfa', 'Presensi\PresensiController::closeAlfa', ['filter' => 'role:admin,piket']);
    $routes->get('presensi/rekap', 'Presensi\PresensiController::rekap', ['filter' => 'role:admin,piket,wali_kelas,guru_wali,kesiswaan,bk,kepsek,tpmps']);
    $routes->post('presensi/izin/validate/(:num)', 'Presensi\PresensiController::validateIzin/$1', ['filter' => 'role:admin,wali_kelas,kesiswaan']);
    $routes->post('presensi/koreksi', 'Presensi\PresensiController::manualCorrection', ['filter' => 'role:admin,piket,wali_kelas']);
    $routes->get('presensi/pengaturan', 'Presensi\PresensiController::pengaturan', ['filter' => 'role:admin']);
    $routes->post('presensi/pengaturan', 'Presensi\PresensiController::savePengaturan', ['filter' => 'role:admin']);

    // Portal Lapor Guru & E-BK
    $routes->get('lapor', 'Lapor\LaporController::index');
    $routes->post('lapor/store', 'Lapor\LaporController::store');

    $routes->get('bk/validasi', 'Bk\BkController::validasi', ['filter' => 'role:admin,kesiswaan,bk,wali_kelas']);
    $routes->post('bk/validasi/decide/(:num)', 'Bk\BkController::decideValidasi/$1', ['filter' => 'role:admin,kesiswaan,bk,wali_kelas']);
    $routes->get('bk', 'Bk\BkController::index', ['filter' => 'role:admin,kesiswaan,bk,wali_kelas,guru_wali']);
    $routes->post('bk/ambang/store', 'Bk\BkController::storeAmbang', ['filter' => 'role:admin,kesiswaan,bk']);
    $routes->post('bk/surat/generate', 'Bk\BkController::generateSurat', ['filter' => 'role:admin,kesiswaan,bk']);
    $routes->post('bk/prestasi/store', 'Bk\BkController::storePrestasi', ['filter' => 'role:admin,kesiswaan,bk,guru']);
    $routes->get('bk/konseling', 'Bk\BkController::konseling', ['filter' => 'role:bk']);
    $routes->post('bk/konseling/store', 'Bk\BkController::storeKonseling', ['filter' => 'role:bk']);

    // Sarpras Bengkel & Perpustakaan
    $routes->get('sarpras', 'Sarpras\SarprasController::index', ['filter' => 'role:admin,sarpras']);
    $routes->get('perpus', 'Sarpras\SarprasController::perpus', ['filter' => 'role:admin,perpus']);
    $routes->post('sarpras/barang/store', 'Sarpras\SarprasController::storeBarang', ['filter' => 'role:admin,sarpras,perpus']);
    $routes->post('sarpras/borrow', 'Sarpras\SarprasController::borrow', ['filter' => 'role:admin,sarpras,perpus']);
    $routes->post('sarpras/return/(:num)', 'Sarpras\SarprasController::returnItems/$1', ['filter' => 'role:admin,sarpras,perpus']);
    $routes->get('sarpras/maintenance', 'Sarpras\SarprasController::maintenance', ['filter' => 'role:admin,sarpras,perpus']);
    $routes->post('sarpras/maintenance/resolve/(:num)', 'Sarpras\SarprasController::resolveMaintenance/$1', ['filter' => 'role:admin,sarpras,perpus']);
    $routes->get('sarpras/stiker', 'Sarpras\SarprasController::printStickers', ['filter' => 'role:admin,sarpras,perpus']);

    // SIAKAD & Kurikulum
    $routes->get('siakad', 'Siakad\SiakadController::dashboard', ['filter' => 'role:admin,waka_kurikulum,kepsek,guru']);
    $routes->post('siakad/inval/assign', 'Siakad\SiakadController::assignInval', ['filter' => 'role:admin,waka_kurikulum']);
    $routes->get('siakad/jadwal', 'Siakad\SiakadController::jadwal', ['filter' => 'role:admin,waka_kurikulum,kepsek']);
    $routes->post('siakad/jadwal/store', 'Siakad\SiakadController::storeJadwal', ['filter' => 'role:admin,waka_kurikulum']);
    $routes->post('siakad/slot/store', 'Siakad\SiakadController::storeSlot', ['filter' => 'role:admin']);
    $routes->post('siakad/pkl/store', 'Siakad\SiakadController::storePkl', ['filter' => 'role:admin,waka_kurikulum']);
    $routes->get('siakad/perangkat', 'Siakad\SiakadController::perangkat', ['filter' => 'role:admin,waka_kurikulum,kepsek,guru']);
    $routes->post('siakad/perangkat/store', 'Siakad\SiakadController::storePerangkat', ['filter' => 'role:admin,waka_kurikulum,guru']);
    $routes->post('siakad/perangkat/validate/(:num)', 'Siakad\SiakadController::validatePerangkat/$1', ['filter' => 'role:admin,waka_kurikulum']);
    $routes->get('siakad/jurnal', 'Siakad\SiakadController::jurnal', ['filter' => 'role:admin,waka_kurikulum,guru']);
    $routes->post('siakad/jurnal/store', 'Siakad\SiakadController::storeJurnal', ['filter' => 'role:admin,waka_kurikulum,guru']);
    $routes->post('siakad/jurnal/unlock', 'Siakad\SiakadController::unlockJurnal', ['filter' => 'role:admin']);
    $routes->get('siakad/supervisi', 'Siakad\SiakadController::supervisi', ['filter' => 'role:admin,waka_kurikulum,kepsek']);
    $routes->post('siakad/supervisi/store', 'Siakad\SiakadController::storeSupervisi', ['filter' => 'role:admin,waka_kurikulum,kepsek']);
    $routes->get('siakad/supervisi/pdf/(:num)', 'Siakad\SiakadController::supervisiPdf/$1', ['filter' => 'role:admin,waka_kurikulum,kepsek,asesor']);

    // Portal SPMI & Mode Asesor
    $routes->get('spmi', 'Spmi\SpmiController::index', ['filter' => 'role:admin,tpmps,kepsek,waka_kurikulum']);
    $routes->get('spmi/asesor', 'Spmi\SpmiController::asesor', ['filter' => 'role:admin,tpmps,kepsek,waka_kurikulum,asesor']);
    $routes->get('spmi/drilldown/(:segment)', 'Spmi\SpmiController::drilldown/$1', ['filter' => 'role:admin,tpmps,kepsek,waka_kurikulum,asesor']);
    $routes->post('spmi/standar/store', 'Spmi\SpmiController::storeStandar', ['filter' => 'role:admin,tpmps,kepsek,waka_kurikulum']);
    $routes->post('spmi/dokumen/store', 'Spmi\SpmiController::storeDokumen', ['filter' => 'role:admin,tpmps,kepsek,waka_kurikulum']);
    $routes->post('spmi/rtl/store', 'Spmi\SpmiController::storeAuditRtl', ['filter' => 'role:admin,tpmps,kepsek,waka_kurikulum']);
    $routes->post('spmi/rtl/approve/(:num)', 'Spmi\SpmiController::approveKepsek/$1', ['filter' => 'role:admin,kepsek']);
});
