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

        $path = trim($request->getUri()->getPath(), '/');
        if (in_array($path, ['login', 'logout', 'switch-ta'], true)) {
            return null;
        }

        $auth = new AuthContext();
        $user = $auth->currentUser();
        if ($user && ($user['role'] ?? '') === 'asesor') {
            return Services::response()
                ->setStatusCode(403)
                ->setBody('403 Forbidden — Akun Guest Asesor BAN-PDM bersifat 100% Read-Only.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
