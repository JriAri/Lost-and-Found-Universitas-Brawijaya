<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        if (session()->get('logged_in')) {
            if (session()->get('status') === 'admin') {
                return redirect()->to(base_url('admin/dashboard'));
            } else {
                return redirect()->to(base_url('user/dashboard'));
            }
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email' => [
                'rules' => 'required|valid_email',
                'errors' => [
                    'required' => 'Email harus diisi',
                    'valid_email' => 'Format email tidak valid'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[5]',
                'errors' => [
                    'required' => 'Password harus diisi',
                    'min_length' => 'Password minimal 5 karakter'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', $validation->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $user = $this->userModel->where('email', $email)->first();
        
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $sessionData = [
                    'user_id' => $user['id'],
                    'email' => $user['email'],
                    'name' => $user['fullname'],
                    'role' => $user['status'],
                    'logged_in' => true
                ];
                
                session()->set($sessionData);
                if ($user['status'] === 'admin') {
                    return redirect()->to(base_url('admin/dashboard'));
                } else {
                    return redirect()->to(base_url('user/dashboard'));
                }
            }
        }
        
        return redirect()->back()->withInput()->with('error', 'Email atau password salah');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $request = $this->request;

        $fullname = $request->getPost('fullname');
        $email = $request->getPost('email');
        $password = $request->getPost('password');
        $confirm = $request->getPost('confirm_password');

        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'Password dan konfirmasi tidak cocok.');
        }

        $userModel = new UserModel();

        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->with('error', 'Email sudah digunakan.');
        }

        $otp = random_int(100000, 999999);
        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        $userData = [
            'fullname' => $fullname,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'status' => 'user',
            'otp_code' => $otp,
            'otp_expiry' => $expiry,
        ];
        
        session()->set('pending_user_data', $userData);
        session()->set('register_email', $email);

        $this->sendOTPEmail($email, $otp);

        return redirect()->to('/auth/verify');
    }

    public function verify()
    {
        $email = session()->get('register_email');
        if (!$email || !session()->get('pending_user_data')) {
            return redirect()->to('/auth/login')->with('error', 'Sesi pendaftaran tidak valid.');
        }
        
        return view('auth/verify_otp');
    }

    public function checkOTP()
    {
        $otp = $this->request->getPost('otp');
        $email = session()->get('register_email');
        $pendingUserData = session()->get('pending_user_data');

        if (!$email || !$pendingUserData) {
            return redirect()->to('/auth/login')->with('error', 'Sesi pendaftaran tidak valid.');
        }

        if ($pendingUserData['otp_code'] != $otp) {
            return redirect()->back()->with('error', 'Kode OTP tidak valid.');
        }

        if (strtotime($pendingUserData['otp_expiry']) < time()) {
            return redirect()->back()->with('error', 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.');
        }

        $userModel = new UserModel();
        
        $pendingUserData['is_verified'] = 1;
        $pendingUserData['otp_code'] = null;
        $pendingUserData['otp_expiry'] = null;
        
        $userModel->save($pendingUserData);

        session()->remove('pending_user_data');
        session()->remove('register_email');

        return redirect()->to(base_url('auth/login'))->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function resendOTP()
    {
        $email = session()->get('register_email');
        $pendingUserData = session()->get('pending_user_data');
        
        if (!$email || !$pendingUserData) {
            return redirect()->to('/auth/login')->with('error', 'Sesi pendaftaran tidak valid.');
        }

        $otp = random_int(100000, 999999);
        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        $pendingUserData['otp_code'] = $otp;
        $pendingUserData['otp_expiry'] = $expiry;
        session()->set('pending_user_data', $pendingUserData);

        $this->sendOTPEmail($email, $otp);

        return redirect()->back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    protected function sendOTPEmail($toEmail, $otp)
    {
        $email = \Config\Services::email();

        $email->setTo($toEmail);
        $email->setFrom('noreply@ublostfound.com', 'UB Lost and Found');
        $email->setSubject('Kode OTP Pendaftaran');
        
        $message = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #1e4b7e; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .otp-code { font-size: 32px; font-weight: bold; text-align: center; 
                            color: #1e4b7e; letter-spacing: 5px; margin: 20px 0; }
                .footer { text-align: center; font-size: 12px; color: #999; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>Verifikasi Akun UB Lost and Found</h2>
                </div>
                <div class="content">
                    <p>Halo,</p>
                    <p>Terima kasih sudah mendaftar di UB Lost and Found. Untuk menyelesaikan pendaftaran, masukkan kode OTP berikut:</p>
                    <div class="otp-code">' . $otp . '</div>
                    <p>Kode ini berlaku selama 10 menit.</p>
                    <p>Jika Anda tidak melakukan pendaftaran, abaikan email ini.</p>
                </div>
                <div class="footer">
                    <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
                    <p>&copy; ' . date('Y') . ' UB Lost and Found - Universitas Brawijaya</p>
                </div>
            </div>
        </body>
        </html>';
        
        $email->setMessage($message);
        $email->setMailType('html');

        return $email->send();
    }

    public function forgotPassword()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        return view('auth/forgot-password');
    }

    public function sendResetOTP()
    {
        if (!$this->request->isAJAX() && $this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method tidak diizinkan'
            ]);
        }

        $this->response->setContentType('application/json');

        try {
            $email = $this->request->getPost('email');
            
            if (!$email) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email harus diisi'
                ]);
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Format email tidak valid'
                ]);
            }

            $user = $this->userModel->getUserByEmail($email);
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email tidak terdaftar dalam sistem'
                ]);
            }

            $otp = random_int(100000, 999999);
            $expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));

            $updateResult = $this->userModel->update($user['id'], [
                'otp_code' => $otp,
                'otp_expiry' => $expiry
            ]);

            if (!$updateResult) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menyimpan kode OTP'
                ]);
            }

            $emailSent = $this->sendResetOTPEmail($email, $otp);

            if ($emailSent) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Kode OTP telah dikirim ke email Anda',
                    'csrf_token' => csrf_hash(),
                    'debug_otp' => $otp
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal mengirim email. Silakan coba lagi',
                    'csrf_token' => csrf_hash()
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in sendResetOTP: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
                'csrf_token' => csrf_hash()
            ]);
        }
    }

    public function verifyResetOTP()
    {
        $this->response->setContentType('application/json');

        try {
            $email = $this->request->getPost('email');
            $otp = $this->request->getPost('otp');

            if (!$email || !$otp) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak lengkap'
                ]);
            }

            $user = $this->userModel->getUserByEmail($email);
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak valid'
                ]);
            }

            if ($user['otp_code'] != $otp) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Kode OTP tidak valid'
                ]);
            }

            if (strtotime($user['otp_expiry']) < time()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Kode OTP sudah kadaluarsa'
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'OTP berhasil diverifikasi'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in verifyResetOTP: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    public function resetPassword()
    {
        $this->response->setContentType('application/json');

        try {
            $email = $this->request->getPost('email');
            $otp = $this->request->getPost('otp');
            $newPassword = $this->request->getPost('new_password');
            $confirmPassword = $this->request->getPost('confirm_password');

            if (!$email || !$otp || !$newPassword || !$confirmPassword) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Semua field harus diisi'
                ]);
            }

            if (strlen($newPassword) < 5) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Password minimal 5 karakter'
                ]);
            }

            if ($newPassword !== $confirmPassword) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Konfirmasi password tidak cocok'
                ]);
            }

            $user = $this->userModel->getUserByEmail($email);
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak valid'
                ]);
            }

            if ($user['otp_code'] != $otp) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Kode OTP tidak valid'
                ]);
            }

            if (strtotime($user['otp_expiry']) < time()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Kode OTP sudah kadaluarsa'
                ]);
            }

            $updateData = [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                'otp_code' => null,
                'otp_expiry' => null
            ];

            $updated = $this->userModel->update($user['id'], $updateData);

            if ($updated) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Password berhasil direset. Silakan login dengan password baru'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal mereset password. Silakan coba lagi'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in resetPassword: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    private function sendResetOTPEmail($email, $otp)
    {
        
        try {
            $emailService = \Config\Services::email();
            
            $emailService->setFrom('noreply@yourdomain.com', 'UB Lost and Found');
            $emailService->setTo($email);
            $emailService->setSubject('Kode Reset Password');
            
            $message = "
                <h3>Reset Password UB Lost and Found</h3>
                <p>Kode OTP Anda adalah: <strong>{$otp}</strong></p>
                <p>Kode ini berlaku selama 5 menit.</p>
                <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
            ";
            
            $emailService->setMessage($message);
            
            return $emailService->send();
            
        } catch (\Exception $e) {
            log_message('error', 'Error sending email: ' . $e->getMessage());
            return false;
        }
    }

    public function logout()
    {
        session()->destroy();
        
        return redirect()->to('/auth/login');
    }
}