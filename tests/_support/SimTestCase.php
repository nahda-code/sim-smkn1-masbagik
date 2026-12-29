<?php

declare(strict_types=1);

namespace Tests\Support;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;
use RuntimeException;

abstract class SimTestCase
{
    protected BaseConnection $db;
    public int $assertions = 0;

    public function setUp(): void
    {
        $this->db = Database::connect('tests', true);

        // Fresh in-memory sqlite schema on every test
        $migrations = Services::migrations(null, $this->db, false);
        $migrations->setNamespace('App');
        $migrations->regress(0, 'tests');
        $migrations->latest('tests');

        $seeder = new \App\Database\Seeds\SimMasbagikSeeder(new \Config\Database(), $this->db);
        $seeder->run();

        // Reset session array for clean auth state
        $_SESSION = [];
    }

    protected function assertTrue(bool $cond, string $msg = 'Expected true'): void
    {
        $this->assertions++;
        if (! $cond) {
            throw new RuntimeException("Assertion failed: {$msg}");
        }
    }

    protected function assertFalse(bool $cond, string $msg = 'Expected false'): void
    {
        $this->assertTrue(! $cond, $msg);
    }

    protected function assertEquals(mixed $expected, mixed $actual, string $msg = ''): void
    {
        $this->assertions++;
        if ($expected != $actual) {
            $e = json_encode($expected);
            $a = json_encode($actual);
            throw new RuntimeException("Assertion failed ({$msg}): expected {$e}, got {$a}");
        }
    }

    protected function assertSame(mixed $expected, mixed $actual, string $msg = ''): void
    {
        $this->assertions++;
        if ($expected !== $actual) {
            $e = json_encode($expected);
            $a = json_encode($actual);
            throw new RuntimeException("Assertion failed ({$msg}): expected strict {$e}, got {$a}");
        }
    }

    protected function assertContains(mixed $needle, array|string $haystack, string $msg = ''): void
    {
        $this->assertions++;
        $ok = is_array($haystack) ? in_array($needle, $haystack, true) : str_contains($haystack, (string) $needle);
        if (! $ok) {
            throw new RuntimeException("Assertion failed ({$msg}): did not contain " . json_encode($needle));
        }
    }

    protected function assertNotContains(mixed $needle, array|string $haystack, string $msg = ''): void
    {
        $this->assertions++;
        $ok = is_array($haystack) ? ! in_array($needle, $haystack, true) : ! str_contains($haystack, (string) $needle);
        if (! $ok) {
            throw new RuntimeException("Assertion failed ({$msg}): unexpectedly contained " . json_encode($needle));
        }
    }

    protected function assertGreaterThan(int|float $min, int|float $actual, string $msg = ''): void
    {
        $this->assertions++;
        if (! ($actual > $min)) {
            throw new RuntimeException("Assertion failed ({$msg}): expected > {$min}, got {$actual}");
        }
    }

    protected function assertThrows(callable $fn, string $expectedClass = \Throwable::class, string $msg = ''): \Throwable
    {
        $this->assertions++;
        try {
            $fn();
        } catch (\Throwable $e) {
            if ($e instanceof $expectedClass) {
                return $e;
            }
            throw new RuntimeException("Assertion failed ({$msg}): expected {$expectedClass}, got " . get_class($e) . ': ' . $e->getMessage());
        }
        throw new RuntimeException("Assertion failed ({$msg}): expected exception {$expectedClass} was not thrown");
    }
}
