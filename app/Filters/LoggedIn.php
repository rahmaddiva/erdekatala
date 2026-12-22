<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\UserModel;

class LoggedIn implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();

        if ($session->get('logged_in')) {
            // Sesi dari perangkat lain tidak boleh tetap hidup setelah sandi diubah.
            $user = (new UserModel())->find($session->get('id_user'));
            $sessChanged = $session->get('pw_changed');
            if (!$user || ($sessChanged !== null && $sessChanged !== ($user['password_changed_at'] ?? null))) {
                $session->remove(['id_user', 'id_kecamatan', 'id_desa', 'nama_lengkap', 'username', 'role', 'logged_in', 'pw_default', 'pw_changed']);
                $session->regenerate(true);
                helper('cookie');
                return redirect()->to('/login')
                    ->deleteCookie('remember_token')
                    ->with('error', 'Sesi Anda berakhir karena kata sandi telah diubah. Silakan login kembali.');
            }
            return;
        }

        // Helper cookie tidak di-autoload; wajib dimuat eksplisit di konteks filter.
        // Urutan penting: helper('cookie') harus dipanggil SEBELUM get_cookie().
        helper('cookie');
        // Coba auto-login via remember_token cookie
        $token = get_cookie('remember_token');
        if ($token) {
            $userModel = new UserModel();
            $user = $userModel->where('remember_token', $token)->first();
            if ($user) {
                $session->regenerate(true);
                $session->set([
                    'id_user'      => $user['id_user'],
                    'id_kecamatan' => $user['id_kecamatan'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'id_desa'      => $user['id_desa'],
                    'username'     => $user['username'],
                    'role'         => $user['role'],
                    'logged_in'    => true,
                    'pw_default'   => password_verify(\App\Libraries\PasswordPolicy::DEFAULT_RESET, $user['password']),
                    'pw_changed'   => $user['password_changed_at'] ?? null,
                ]);
                return;
            }
        }

        return redirect()->to('/login');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action required after the request
    }
}
