<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthMiddleware implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            helper('cookie');
            $rememberToken = get_cookie('remember_token');
            if ($rememberToken) {
                $userModel = new UserModel();
                $user      = $userModel->where('remember_token', hash('sha256', $rememberToken))->first();
                if ($user && $user['aktif'] === 'Y') {
                    session()->regenerate(true);
                    session()->set([
                        'id'        => $user['id'],
                        'username'  => $user['username'],
                        'nama'      => $user['nama'],
                        'role'      => $user['role'] ?? 'member',
                        'logged_in' => true,
                    ]);

                    return;
                }
            }

            session()->set('redirect_after_login', current_url());

            return redirect()->to('/login')->with('gagal', ['Silakan login terlebih dahulu untuk mengakses halaman ini.']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
