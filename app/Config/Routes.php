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
});
