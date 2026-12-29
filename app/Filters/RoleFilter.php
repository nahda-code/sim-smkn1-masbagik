<?php

declare(strict_types=1);

namespace App\Filters;

use App\Libraries\AuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $auth = new AuthContext();
        $user = $auth->currentUser();
        if ($user === null) {
            return redirect()->to(site_url('login'));
        }
        if (is_array($arguments) && $arguments !== [] && ! $auth->hasAnyRole($arguments, $user)) {
            return Services::response()
                ->setStatusCode(403)
                ->setBody('403 Forbidden — Peran akun Anda tidak memiliki izin mengakses halaman ini.');
        }
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
