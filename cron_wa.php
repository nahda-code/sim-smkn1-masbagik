#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Worker Cron Job Asinkron WA Outbox — SIM SMKN 1 Masbagik
 * Jalankan tiap 1 menit di cPanel Cron Jobs:
 *   * * * * * /usr/local/bin/php /home/USER/public_html/cron_wa.php >/dev/null 2>&1
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden: CLI only.\n");
}

require_once __DIR__ . '/app/Config/Paths.php';
$paths  = new Config\Paths();
$appDir = __DIR__;

define('FCPATH', $appDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
define('APPPATH', realpath($paths->appDirectory) . DIRECTORY_SEPARATOR);
define('ROOTPATH', realpath($appDir) . DIRECTORY_SEPARATOR);
define('SYSTEMPATH', realpath($paths->systemDirectory) . DIRECTORY_SEPARATOR);
define('WRITEPATH', realpath($paths->writableDirectory) . DIRECTORY_SEPARATOR);
define('COMPOSER_PATH', $appDir . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php');

require_once COMPOSER_PATH;
require_once SYSTEMPATH . 'Config/DotEnv.php';
(new CodeIgniter\Config\DotEnv(ROOTPATH))->load();
define('ENVIRONMENT', $_ENV['CI_ENVIRONMENT'] ?? getenv('CI_ENVIRONMENT') ?: 'production');
require_once APPPATH . 'Config/Constants.php';
require_once APPPATH . 'Config/Boot/' . (is_file(APPPATH . 'Config/Boot/' . ENVIRONMENT . '.php') ? ENVIRONMENT : 'production') . '.php';
require_once SYSTEMPATH . 'Common.php';
require_once APPPATH . 'Common.php';

$autoloader = Config\Services::autoloader();
$autoloader->initialize(new Config\Autoload(), new Config\Modules())->register();

$wa  = new App\Libraries\WaQueueService();
$res = $wa->processBatch(25);
echo '[' . date('Y-m-d H:i:s') . '] WA Outbox processed=' . $res['processed'] . ' sent=' . $res['sent'] . ' failed=' . $res['failed'] . PHP_EOL;
