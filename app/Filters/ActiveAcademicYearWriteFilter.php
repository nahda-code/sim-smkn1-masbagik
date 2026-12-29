<?php

declare(strict_types=1);

namespace App\Filters;

use App\Libraries\AuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ActiveAcademicYearWriteFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $method = strtoupper($request->getMethod());
        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return null;
        }

        $uri  = $request->getUri();
        $path = method_exists($uri, 'getRoutePath') ? (string) $uri->getRoutePath() : (string) $uri->getPath();
        $path = ltrim($path, '/');
        if (str_starts_with($path, 'index.php/')) {
            $path = substr($path, 10);
        }
        $path = trim($path, '/');

        if (
            in_array($path, ['login', 'logout', 'switch-ta', 'cron/wa'], true)
            || str_starts_with($path, 'presensi/izin-ortu')
            || str_starts_with($path, 'master/tahun-ajaran')
        ) {
            return null;
        }

        $auth = new AuthContext();
        if ($auth->currentUser() !== null && $auth->isArchiveMode()) {
            return Services::response()
                ->setStatusCode(403)
                ->setBody('403 Forbidden — Mode Arsip (Tahun Ajaran lampau) bersifat Read-Only. Kembali ke Tahun Ajaran aktif untuk mengubah data.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
