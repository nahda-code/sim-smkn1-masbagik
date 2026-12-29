<?php

declare(strict_types=1);

namespace App\Filters;

use App\Libraries\AuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $auth = new AuthContext();
        if ($auth->currentUser() === null) {
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk dengan akun SSO Anda terlebih dahulu.');
        }
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
