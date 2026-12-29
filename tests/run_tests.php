#!/usr/bin/env php
<?php

declare(strict_types=1);

define('ENVIRONMENT', 'testing');
$_SERVER['CI_ENVIRONMENT'] = 'testing';
putenv('CI_ENVIRONMENT=testing');

require_once __DIR__ . '/../app/Config/Paths.php';
$paths = new Config\Paths();
$appDir = realpath(__DIR__ . '/..');

define('FCPATH', $appDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
define('TESTPATH', realpath(__DIR__) . DIRECTORY_SEPARATOR);
define('SUPPORTPATH', TESTPATH . '_support' . DIRECTORY_SEPARATOR);
define('COMPOSER_PATH', $appDir . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php');
chdir(FCPATH);

require_once $paths->systemDirectory . '/Boot.php';
require_once COMPOSER_PATH;
require_once $paths->systemDirectory . '/Config/DotEnv.php';
define('APPPATH', realpath($paths->appDirectory) . DIRECTORY_SEPARATOR);
define('ROOTPATH', realpath($appDir) . DIRECTORY_SEPARATOR);
define('SYSTEMPATH', realpath($paths->systemDirectory) . DIRECTORY_SEPARATOR);
define('WRITEPATH', realpath($paths->writableDirectory) . DIRECTORY_SEPARATOR);
require_once $paths->appDirectory . '/Config/Constants.php';
require_once APPPATH . 'Config/Boot/testing.php';

require_once SYSTEMPATH . 'Common.php';
require_once APPPATH . 'Common.php';
require_once APPPATH . 'Helpers/sim_helper.php';

$autoloader = Config\Services::autoloader();
$autoloader->initialize(new Config\Autoload(), new Config\Modules())->register();
$autoloader->addNamespace('Tests\Support', TESTPATH . '_support');
$autoloader->addNamespace('Tests\Feature', TESTPATH . 'feature');

$targets = array_slice($argv, 1);
if ($targets === []) {
    $targets = glob(TESTPATH . 'feature/*Test.php') ?: [];
}
sort($targets);

$passed = 0;
$failed = 0;
$totalAssertions = 0;

foreach ($targets as $file) {
    $full = is_file($file) ? realpath($file) : realpath(ROOTPATH . $file);
    if (! $full || ! is_file($full)) {
        fwrite(STDERR, "Test file not found: {$file}\n");
        exit(1);
    }
    require_once $full;
    $className = 'Tests\\Feature\\' . basename($full, '.php');
    if (! class_exists($className)) {
        fwrite(STDERR, "Class {$className} not found in {$full}\n");
        exit(1);
    }

    $methods = array_filter(
        get_class_methods($className),
        static fn (string $m): bool => str_starts_with($m, 'test')
    );

    echo "\n▶ {$className}\n";
    foreach ($methods as $method) {
        $instance = new $className();
        try {
            $instance->setUp();
            $instance->$method();
            $passed++;
            $totalAssertions += $instance->assertions;
            echo "  ✓ {$method} ({$instance->assertions} assertions)\n";
        } catch (\Throwable $e) {
            $failed++;
            echo "  ✗ {$method}\n    " . $e->getMessage() . "\n    at " . $e->getFile() . ':' . $e->getLine() . "\n";
        }
    }
}

echo "\n========================================\n";
echo "Results: {$passed} passed, {$failed} failed ({$totalAssertions} assertions)\n";
echo "========================================\n";

exit($failed > 0 ? 1 : 0);
