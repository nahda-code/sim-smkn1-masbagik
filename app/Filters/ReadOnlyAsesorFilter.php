<?php

declare(strict_types=1);

namespace App\Filters;

use App\Libraries\AuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ReadOnlyAsesorFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $method = strtoupper($request->getMethod());
        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return null;
        }

        $path = $this->normalizedRoutePath($request);
        if (in_array($path, ['login', 'logout', 'switch-ta'], true)) {
            return null;
        }

        $auth = new AuthContext();
        $user = $auth->currentUser();
        if ($user && in_array('asesor', $auth->effectiveRoles($user), true)) {
            return Services::response()
                ->setStatusCode(403)
                ->setBody('403 Forbidden — Akun Guest Asesor BAN-PDM bersifat 100% Read-Only.');
        }

        return null;
    }

    private function normalizedRoutePath(RequestInterface $request): string
    {
        $uri  = $request->getUri();
        $path = method_exists($uri, 'getRoutePath') ? (string) $uri->getRoutePath() : (string) $uri->getPath();
        $path = ltrim($path, '/');
        if (str_starts_with($path, 'index.php/')) {
            $path = substr($path, 10);
        }
        return trim($path, '/');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
