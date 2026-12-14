<?php
namespace App\Controllers;
use App\Models\RiwayatPoinModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public const BONUS_POIN_REGISTER = 500;

    protected $helpers = ['cookie', 'form', 'url'];
    protected $userModel;

    public function __construct()
    {
        helper(['cookie', 'form', 'url']);
        $this->userModel = new UserModel();
    }

    /**
     * Menyimpan sesi autentikasi pengguna dan menentukan tujuan redirect.
     */
    private function setUserSession(array $user): void
    {
        session()->set([
            'id'        => $user['id'],
            'username'  => $user['username'],
            'nama'      => $user['nama'],
            'role'      => $user['role'] ?? 'member',
            'logged_in' => true,
        ]);
    }

    /**
     * Menentukan URL tujuan setelah login/register berhasil.
     */
    private function resolveRedirectAfterAuth(string $role): string
    {
        $intended = session()->get('redirect_after_login');
        if (!empty($intended)) {
            session()->remove('redirect_after_login');
            return $intended;
        }

        return $role === 'admin' ? '/dashboard' : '/';
    }

    // =============================================
    // LOGIN
    // =============================================
    public function login()
    {
        // Cek remember me cookie - auto login jika ada
        $rememberToken = get_cookie('remember_token');
        if ($rememberToken) {
            $user = $this->userModel->where('remember_token', $rememberToken)->first();
            if ($user && $user['aktif'] == 'Y') {
                $this->setUserSession($user);
                return redirect()->to($this->resolveRedirectAfterAuth($user['role'] ?? 'member'));
            }
        }

        // Jika sudah login, langsung ke halaman tujuan
        if (session()->get('logged_in')) {
            return redirect()->to($this->resolveRedirectAfterAuth(session()->get('role') ?? 'member'));
        }

        $data = [
            'title' => 'Login Sistem'
        ];
        return view('auth/login', $data);
    }

    public function prosesLogin()
    {
        // Validasi input
        if (!$this->validate([
            'username' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Username wajib diisi']
            ],
            'password' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Password wajib diisi']
            ]
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('gagal', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->withInput()
                ->with('gagal', ['Username tidak sesuai atau belum terdaftar.']);
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()
                ->with('gagal', ['Password tidak sesuai.']);
        }

        //Validasi akun aktif
        if ($user['aktif'] != 'Y') {
            return redirect()->back()->withInput()
                ->with('gagal', ['Akun Anda belum aktif atau telah dinonaktifkan. Hubungi administrator.']);
        }

        // Set session
        $this->setUserSession($user);

        //Remember Me
        $rememberMe = $this->request->getPost('remember_me');
        if ($rememberMe) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->update($user['id'], ['remember_token' => $token]);

            // Set cookie selama 30 hari
            set_cookie('remember_token', $token, 60 * 60 * 24 * 30);
        }

        $target = $this->resolveRedirectAfterAuth($user['role'] ?? 'member');
        return redirect()->to($target)->with('pesan', 'Login berhasil, selamat datang!');
    }

    // logout
    public function logout()
    {
        // Hapus remember token dari database
        $userId = session()->get('id');
        if ($userId) {
            $this->userModel->update($userId, ['remember_token' => null]);
        }

        // Hapus cookie remember me
        delete_cookie('remember_token');

        session()->destroy();
        return redirect()->to('/')->with('pesan', 'Anda berhasil logout.');
    }

    // register
    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $data = [
            'title' => 'Register Akun Baru'
        ];
        return view('auth/register', $data);
    }

    public function prosesRegister()
    {
        if (!$this->validate([
            'nama' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi',
                    'min_length' => 'Nama minimal 3 karakter',
                ]
            ],
            'username' => [
                'rules'  => 'required|min_length[4]|is_unique[users.username]',
                'errors' => [
                    'required'   => 'Username wajib diisi',
                    'min_length' => 'Username minimal 4 karakter',
                    'is_unique'  => 'Username sudah digunakan, pilih yang lain',
                ]
            ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid',
                    'is_unique'   => 'Email sudah terdaftar',
                ]
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password wajib diisi',
                    'min_length' => 'Password minimal 6 karakter',
                ]
            ],
            'konfirmasi_password' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi',
                    'matches'  => 'Konfirmasi password tidak cocok',
                ]
            ],
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('gagal', $this->validator->getErrors());
        }

        $userId = $this->userModel->insert([
            'nama'          => $this->request->getPost('nama'),
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'no_hp'         => $this->request->getPost('no_hp') ?: null,
            'alamat'        => $this->request->getPost('alamat') ?: null,
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'aktif'         => 'Y',
            'role'          => 'member',
            'poin'          => self::BONUS_POIN_REGISTER,
            'tier'          => 'Bronze',
            'total_belanja' => 0,
        ]);

        $riwayatPoin = new RiwayatPoinModel();
        $riwayatPoin->catatPoin(
            (int) $userId,
            null,
            'bonus',
            self::BONUS_POIN_REGISTER,
            'Bonus pendaftaran member baru CRM DMBotzZ'
        );

        // Jika daftar dari alur checkout, langsung masuk sesi dan kembali ke checkout
        if (session()->get('redirect_after_login')) {
            $newUser = $this->userModel->find($userId);
            $this->setUserSession($newUser);
            $target = $this->resolveRedirectAfterAuth('member');
            return redirect()->to($target)
                ->with('pesan', 'Pendaftaran member berhasil & Anda mendapat ' . self::BONUS_POIN_REGISTER . ' poin bonus!');
        }

        return redirect()->to('/login')
            ->with('success', 'Registrasi member berhasil! Anda mendapat ' . self::BONUS_POIN_REGISTER . ' poin bonus. Silakan login.');
    }

    // reset password
    public function forgotPassword()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $data = [
            'title' => 'Lupa Password'
        ];
        return view('auth/forgot_password', $data);
    }

    public function prosesForgotPassword()
    {
        if (!$this->validate([
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid',
                ]
            ]
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('gagal', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $user  = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->withInput()
                ->with('gagal', ['Email tidak ditemukan dalam sistem kami.']);
        }

        // Generate token reset dan simpan ke database
        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->userModel->update($user['id'], [
            'reset_token'         => $token,
            'reset_token_expires' => $expires,
        ]);

        // Buat link reset password
        $resetLink = site_url("reset-password/{$token}");

        // Coba kirim email jika memungkinkan (aman untuk simulasi localhost/offline)
        $emailSent = false;
        try {
            $emailService = \Config\Services::email();
            $emailService->SMTPTimeout = 3;
            $emailService->setFrom(config('Email')->fromEmail ?: 'noreply@example.com', config('Email')->fromName ?: 'Sistem Admin');
            $emailService->setTo($email);
            $emailService->setSubject('Reset Password - Sistem Admin');
            $emailService->setMessage("
                <h2>Reset Password</h2>
                <p>Halo <strong>" . esc($user['nama']) . "</strong>,</p>
                <p>Anda menerima email ini karena ada permintaan reset password untuk akun Anda.</p>
                <p>Klik link berikut untuk mereset password Anda:</p>
                <p><a href='{$resetLink}'>{$resetLink}</a></p>
                <p>Link ini berlaku selama <strong>1 jam</strong>.</p>
                <p>Jika Anda tidak merasa meminta reset password, abaikan email ini.</p>
            ");
            $emailService->setMailType('html');
            $emailSent = @$emailService->send();
        } catch (\Throwable $e) {
            $emailSent = false;
        }

        // Redirect ke halaman lupa password dengan data pop-up link reset (simulasi localhost)
        return redirect()->to('/forgot-password')->with('reset_popup', [
            'link'       => $resetLink,
            'email'      => $email,
            'nama'       => $user['nama'],
            'email_sent' => $emailSent,
        ]);
    }

    public function resetPassword($token)
    {
        $user = $this->userModel->where('reset_token', $token)
            ->where('reset_token_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('/login')
                ->with('gagal', ['Link reset password tidak valid atau sudah kedaluwarsa.']);
        }

        $data = [
            'title' => 'Reset Password',
            'token' => $token,
        ];
        return view('auth/reset_password', $data);
    }

    public function prosesResetPassword()
    {
        $token = $this->request->getPost('token');

        if (!$this->validate([
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password baru wajib diisi',
                    'min_length' => 'Password minimal 6 karakter',
                ]
            ],
            'konfirmasi_password' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi',
                    'matches'  => 'Konfirmasi password tidak cocok',
                ]
            ],
        ])) {
            return redirect()->back()
                ->with('gagal', $this->validator->getErrors());
        }

        $user = $this->userModel->where('reset_token', $token)
            ->where('reset_token_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('/login')
                ->with('gagal', ['Link reset password tidak valid atau sudah kedaluwarsa.']);
        }

        // Update password dan hapus token
        $this->userModel->update($user['id'], [
            'password'            => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token'         => null,
            'reset_token_expires' => null,
        ]);

        return redirect()->to('/login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');
    }
}
