<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseSimController
{
    public function loginForm()
    {
        if ($this->auth->currentUser() !== null) {
            return $this->redirectAfterLogin();
        }
        return view('auth/login', [
            'pageTitle' => 'Masuk Portal SSO — SMKN 1 Masbagik',
        ]);
    }

    public function login(): RedirectResponse
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $res = $this->auth->attempt($username, $password);
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        return $this->redirectAfterLogin()->with('success', 'Selamat datang, ' . $res['user']['nama_lengkap'] . '!');
    }

    public function logout(): RedirectResponse
    {
        $this->auth->logout();
        return redirect()->to(site_url('login'))->with('success', 'Anda telah keluar dari Portal SSO.');
    }

    public function switchTa(): RedirectResponse
    {
        $taId = (int) $this->request->getPost('id_tahun_ajaran');
        if ($taId > 0) {
            $this->auth->setViewingTahunAjaran($taId);
        }
        return redirect()->back()->with('success', 'Periode Tahun Ajaran tampilan diperbarui.');
    }

    private function redirectAfterLogin(): RedirectResponse
    {
        $user = $this->auth->currentUser();
        $role = (string) ($user['role'] ?? 'guru');
        if ($role === 'asesor') {
            return redirect()->to(site_url('spmi/asesor'));
        }
        return redirect()->to(site_url('portal'));
    }
}
