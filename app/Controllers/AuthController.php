<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\NotifikasiModel;
use App\Models\KecamatanModel;
use App\Models\LaporanAgregatModel;
use App\Libraries\LoginThrottle;
use App\Libraries\PasswordPolicy;
use App\Libraries\SafeImageUpload;
class AuthController extends BaseController
{

    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
    }

    public function index()
    {
        return view('auth/login');
    }

    public function profile()
    {
        $user  = $this->userModel->find($this->session->get('id_user'));
        $scope = role_scope();

        $data = [
            'title' => 'Profile User',
            'user'  => $user,
            'scope' => $scope,
        ];

        if ($scope === 'kecamatan') {
            $data['kec'] = (new KecamatanModel())->find($this->session->get('id_kecamatan'));
        }

        // Ringkasan data sesuai cakupan user untuk panel "Ikhtisar".
        // Reuse agregasi "1 baris terbaru per desa" (jangan hitung SUM manual).
        $scopeKec  = $scope === 'kecamatan' ? (int) $this->session->get('id_kecamatan') : null;
        $scopeDesa = $scope === 'desa'      ? (int) $this->session->get('id_desa')      : null;

        $laporanModel     = new LaporanAgregatModel();
        $stats            = $laporanModel->getAggregatedStats($scopeKec, $scopeDesa);
        $data['chart']    = LaporanAgregatModel::statsToChartData($stats);
        $data['coverage'] = $laporanModel->getCoverage($scopeKec, $scopeDesa);

        $period = $laporanModel->getLatestPeriod();
        $bulanNames = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
        $data['periodeLabel'] = $period
            ? ($bulanNames[$period['bulan']] ?? $period['bulan']) . ' ' . $period['tahun']
            : null;

        return view('auth/profile', $data);
    }

    public function update_profile()
    {
        $id = $this->session->get('id_user');
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_lengkap' => 'required',
            'username' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', implode(' ', $validation->getErrors()));
        }

        $username = $this->request->getPost('username');
        $nama = $this->request->getPost('nama_lengkap');

        // check username uniqueness (except current user)
        $existing = $this->userModel->where('username', $username)->where('id_user !=', $id)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Username sudah digunakan oleh pengguna lain');
        }

        $this->userModel->update($id, [
            'username' => $username,
            'nama_lengkap' => $nama
        ]);

        // update session values
        $this->session->set('username', $username);
        $this->session->set('nama_lengkap', $nama);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui');
    }

    public function change_password()
    {
        $id = $this->session->get('id_user');
        $validation = \Config\Services::validation();
        $validation->setRules([
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'new_password_confirm' => 'required|matches[new_password]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', implode(' ', $validation->getErrors()));
        }

        $current = $this->request->getPost('current_password');
        $new = $this->request->getPost('new_password');

        $user = $this->userModel->find($id);
        if (!$user || !password_verify($current, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai');
        }

        $hash = password_hash($new, PASSWORD_DEFAULT);
        $now = date('Y-m-d H:i:s');
        // Sesi lama & remember-me tidak boleh tetap valid setelah password berubah.
        $this->userModel->update($id, ['password' => $hash, 'password_changed_at' => $now, 'remember_token' => null]);
        helper('cookie');
        $this->session->regenerate(true);
        $this->session->set('pw_changed', $now);
        $this->session->remove('pw_default');

        return redirect()->to('/profile')
            ->deleteCookie('remember_token')
            ->with('success', 'Password berhasil diubah');
    }

    /** User memilih lanjut dengan sandi default untuk sesi ini. */
    public function skipDefaultPassword()
    {
        $this->session->remove('pw_default');

        return redirect()->back();
    }

    public function updateKecamatanProfile()
    {
        if (role_scope() !== 'kecamatan') {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses');
        }

        $idKec = $this->session->get('id_kecamatan');
        $kec = (new KecamatanModel())->find($idKec);
        if (!$kec) {
            return redirect()->to('/profile')->with('error', 'Data kecamatan tidak ditemukan');
        }

        $slugRule = 'permit_empty|max_length[100]';
        $newSlug = $this->request->getPost('slug');
        if ($newSlug && $newSlug !== ($kec['slug'] ?? '')) {
            $slugRule .= '|is_unique[kecamatan.slug]';
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'slug'           => $slugRule,
            'foto'           => 'permit_empty|max_size[foto,2048]|ext_in[foto,jpg,jpeg,png,webp]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $foto = $this->request->getFile('foto');
        $safeName = null;
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $safeName = SafeImageUpload::safeName($foto);
            if ($safeName === null) {
                return redirect()->back()->withInput()->with('error', 'Foto harus berupa gambar JPG, PNG, atau WebP yang valid.');
            }
        }

        $data = [
            'slug'           => $newSlug ?: null,
            'page_title'     => $this->request->getPost('page_title') ?: null,
            'meta_description' => $this->request->getPost('meta_description') ?: null,
            'deskripsi'      => $this->request->getPost('deskripsi') ?: null,
            'nama_camat'     => $this->request->getPost('nama_camat') ?: null,
            'alamat_kantor'  => $this->request->getPost('alamat_kantor') ?: null,
            'telepon'        => $this->request->getPost('telepon') ?: null,
            'email'          => $this->request->getPost('email') ?: null,
            'jam_layanan'    => $this->request->getPost('jam_layanan') ?: null,
        ];

        if ($safeName !== null) {
            $uploadDir = FCPATH . 'assets/uploads/kecamatan';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (!$foto->move($uploadDir, $safeName)) {
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan foto.');
            }

            if (!empty($kec['foto']) && file_exists(FCPATH . $kec['foto'])) {
                unlink(FCPATH . $kec['foto']);
            }

            $data['foto'] = 'assets/uploads/kecamatan/' . $safeName;
        }

        (new KecamatanModel())->update($idKec, $data);

        return redirect()->to('/profile')->with('success', 'Data kecamatan berhasil diperbarui');
    }

    public function proses_login()
    {
        // validasi input login
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        // --- PROTEKSI BRUTE-FORCE ---
        $throttle = new LoginThrottle();
        $ip = $this->request->getIPAddress();

        if ($sisa = $throttle->isLocked($username, $ip)) {
            $menit = (int) ceil($sisa / 60);
            return redirect()->back()->withInput()->with(
                'error',
                "Terlalu banyak percobaan login yang gagal. Silakan coba lagi dalam {$menit} menit."
            );
        }

        $user = $this->userModel->where('username', $username)->first();
        if ($user && password_verify($password, $user['password'])) {
            $throttle->clear($username, $ip);

            // regenerate session ID to prevent session fixation
            $this->session->regenerate(true);
            $this->session->set([
                'id_user'      => $user['id_user'],
                'id_kecamatan' => $user['id_kecamatan'],
                'nama_lengkap' => $user['nama_lengkap'],
                'id_desa'      => $user['id_desa'],
                'username'     => $user['username'],
                'role'         => $user['role'],
                'logged_in'    => true,
                'pw_default'   => password_verify(PasswordPolicy::DEFAULT_RESET, $user['password']),
                'pw_changed'   => $user['password_changed_at'] ?? null,
            ]);

            // "Ingat Saya": simpan token di cookie selama 30 hari.
            // Cookie WAJIB ditempel ke response redirect (service('response')
            // bukan response yang dikirim oleh redirect()).
            $redirect = redirect()->to('/dashboard');
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $this->userModel->update($user['id_user'], ['remember_token' => $token]);
                // Secure hanya saat HTTPS; CI4 melempar SecurityException bila
                // cookie Secure dikirim lewat HTTP (mis. dev localhost).
                $secure = str_starts_with(base_url(), 'https://');
                $redirect->setCookie('remember_token', $token, 30 * 24 * 3600, '', '/', '', $secure, true);
            }

            // Generate notifikasi pengingat laporan bulan ini
            (new NotifikasiModel())->generateReminder($user['id_user'], role_scope(), $user['id_kecamatan'], $user['id_desa']);

            return $redirect;
        } else {
            $throttle->registerFailure($username, $ip);
            return redirect()->back()->withInput()->with('error', 'Username atau password salah');
        }
    }

    public function logout()
    {
        // Hapus remember_token dari DB dan cookie
        $id = $this->session->get('id_user');
        if ($id) {
            $this->userModel->update($id, ['remember_token' => null]);
        }

        $redirect = redirect()->to('/login');
        $redirect->deleteCookie('remember_token');

        $this->session->destroy();
        return $redirect;
    }
}
