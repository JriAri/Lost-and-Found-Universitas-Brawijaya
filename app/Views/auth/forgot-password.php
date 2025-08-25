<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - UB Lost and Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <meta name="<?= csrf_token() ?>" content="<?= csrf_hash() ?>">
    
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background: url("<?= base_url('assets/bg_ub.jpg') ?>") no-repeat center center/cover;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 0;
        }

        .forgot-password-container {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            width: 450px;
            margin: 0;
        }

        .ub-logo {
            width: 120px;
            margin-bottom: 1.5rem;
        }

        .title {
            color: #1e4b7e;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #1e4b7e;
            box-shadow: 0 0 0 0.2rem rgba(30, 75, 126, 0.25);
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .btn-primary {
            background: #1e4b7e;
            border: none;
            border-radius: 8px;
            padding: 0.8rem;
            color: white;
            font-weight: 500;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover:not(:disabled) {
            background: #173d68;
            transform: translateY(-2px);
        }

        .btn-primary:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 0.8rem;
            color: white;
            font-weight: 500;
            width: 100%;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .back-to-login {
            color: #1e4b7e;
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
            text-align: center;
            margin-top: 1rem;
        }

        .back-to-login:hover {
            color: #173d68;
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .step::after {
            content: '';
            position: absolute;
            top: 15px;
            right: -50%;
            width: 100%;
            height: 2px;
            background: #ddd;
            z-index: -1;
        }

        .step:last-child::after {
            display: none;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ddd;
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .step.active .step-number {
            background: #1e4b7e;
        }

        .step.completed .step-number {
            background: #28a745;
        }

        .step-text {
            font-size: 0.8rem;
            color: #666;
        }

        .step.active .step-text {
            color: #1e4b7e;
            font-weight: 500;
        }

        .otp-input-group {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1rem 0;
        }

        .otp-digit {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .otp-digit:focus {
            border-color: #1e4b7e;
            box-shadow: 0 0 0 0.2rem rgba(30, 75, 126, 0.25);
        }

        .countdown {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .resend-link {
            color: #1e4b7e;
            text-decoration: none;
            cursor: pointer;
        }

        .resend-link:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 480px) {
            .forgot-password-container {
                width: 90%;
                margin: 20px;
            }

            .otp-digit {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="forgot-password-container">
            <div class="text-center">
                <img src="<?= base_url('assets/LogoUB.png') ?>" alt="UB Logo">
                <h2 class="title">Reset Password</h2>
            </div>
            <div class="step-indicator">
                <div class="step active" id="step1">
                    <div class="step-number">1</div>
                    <div class="step-text">Email</div>
                </div>
                <div class="step" id="step2">
                    <div class="step-number">2</div>
                    <div class="step-text">Verifikasi</div>
                </div>
                <div class="step" id="step3">
                    <div class="step-number">3</div>
                    <div class="step-text">Password Baru</div>
                </div>
            </div>

            <div id="alert-container"></div>

            <form id="csrf-form">
                <?= csrf_field() ?>
                
                <div id="email-step">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email UB</label>
                        <input type="email" class="form-control" id="email" placeholder="Masukkan email UB Anda" required>
                    </div>
                    <button type="button" class="btn btn-primary" id="send-otp-btn" disabled>
                        <i class="bi bi-envelope me-2"></i>Kirim Kode OTP
                    </button>
                </div>
            </form>

            <div id="otp-step" class="hidden">
                <p class="text-center mb-3">Masukkan kode OTP yang dikirim ke email:</p>
                <p class="text-center fw-bold mb-3" id="email-display"></p>
                
                <div class="otp-input-group">
                    <input type="text" class="otp-digit" maxlength="1" data-index="0">
                    <input type="text" class="otp-digit" maxlength="1" data-index="1">
                    <input type="text" class="otp-digit" maxlength="1" data-index="2">
                    <input type="text" class="otp-digit" maxlength="1" data-index="3">
                    <input type="text" class="otp-digit" maxlength="1" data-index="4">
                    <input type="text" class="otp-digit" maxlength="1" data-index="5">
                </div>

                <div class="countdown" id="countdown-display">
                    Kode berlaku selama: <span id="countdown-timer">5:00</span>
                </div>

                <button type="button" class="btn btn-primary" id="verify-otp-btn" disabled>
                    <i class="bi bi-shield-check me-2"></i>Verifikasi OTP
                </button>

                <div class="text-center mt-3">
                    <span class="resend-link hidden" id="resend-otp">Kirim ulang kode OTP</span>
                </div>
            </div>

            <div id="password-step" class="hidden">
                <div class="mb-3">
                    <label for="new-password" class="form-label">Password Baru</label>
                    <div class="password-wrapper">
                        <input type="password" class="form-control" id="new-password" placeholder="Masukkan password baru" required>
                        <span class="toggle-password" onclick="togglePassword('new-password', 'eye-icon-1')">
                            <i id="eye-icon-1" class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="confirm-password" class="form-label">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" class="form-control" id="confirm-password" placeholder="Konfirmasi password baru" required>
                        <span class="toggle-password" onclick="togglePassword('confirm-password', 'eye-icon-2')">
                            <i id="eye-icon-2" class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                </div>
                <button type="button" class="btn btn-primary" id="reset-password-btn" disabled>
                    <i class="bi bi-key me-2"></i>Reset Password
                </button>
            </div>

            <a href="<?= base_url('auth/login') ?>" class="back-to-login">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentStep = 1;
        let countdownInterval;
        let userEmail = '';
        let userOTP = '';

        const emailInput = document.getElementById('email');
        const sendOtpBtn = document.getElementById('send-otp-btn');
        const verifyOtpBtn = document.getElementById('verify-otp-btn');
        const resetPasswordBtn = document.getElementById('reset-password-btn');
        const otpDigits = document.querySelectorAll('.otp-digit');
        const newPasswordInput = document.getElementById('new-password');
        const confirmPasswordInput = document.getElementById('confirm-password');

        function getCSRFToken() {
            const tokenName = document.querySelector('meta[name*="csrf"]').getAttribute('name');
            const tokenValue = document.querySelector('meta[name*="csrf"]').getAttribute('content');
            return { name: tokenName, value: tokenValue };
        }

        document.addEventListener('DOMContentLoaded', function() {
            setupEventListeners();
        });

        function setupEventListeners() {
            emailInput.addEventListener('input', validateEmail);
            
            sendOtpBtn.addEventListener('click', sendOTP);
            
            otpDigits.forEach(setupOTPInput);
            
            verifyOtpBtn.addEventListener('click', verifyOTP);
            
            newPasswordInput.addEventListener('input', validatePasswords);
            confirmPasswordInput.addEventListener('input', validatePasswords);
            
            resetPasswordBtn.addEventListener('click', resetPassword);
            
            document.getElementById('resend-otp').addEventListener('click', sendOTP);
        }

        function validateEmail() {
            const email = emailInput.value.trim();
            const isValid = email && email.includes('@') && email.includes('.');
            sendOtpBtn.disabled = !isValid;
        }

        function setupOTPInput(input, index) {
            input.addEventListener('input', function(e) {
                if (e.target.value.length === 1 && index < otpDigits.length - 1) {
                    otpDigits[index + 1].focus();
                }
                checkOTPComplete();
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
                    otpDigits[index - 1].focus();
                }
            });
        }

        function checkOTPComplete() {
            const otp = Array.from(otpDigits).map(input => input.value).join('');
            verifyOtpBtn.disabled = otp.length !== 6;
        }

        function validatePasswords() {
            const newPassword = newPasswordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const isValid = newPassword.length >= 6 && newPassword === confirmPassword;
            resetPasswordBtn.disabled = !isValid;
        }

        async function sendOTP() {
            const email = emailInput.value.trim();
            
            if (!email) {
                showAlert('Email harus diisi', 'danger');
                return;
            }

            if (!email.includes('@') || !email.includes('.')) {
                showAlert('Format email tidak valid', 'danger');
                return;
            }

            showLoading(sendOtpBtn, 'Mengirim...');

            try {
                const csrfToken = getCSRFToken();
                
                const formData = new FormData();
                formData.append('email', email);
                formData.append(csrfToken.name, csrfToken.value);

                const response = await fetch('<?= base_url('auth/sendResetOTP') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Response error:', errorText);
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const responseText = await response.text();
                    console.error('Non-JSON response:', responseText);
                    throw new Error('Response bukan JSON valid');
                }

                const result = await response.json();

                if (result.success) {
                    userEmail = email;
                    showAlert(result.message, 'success');
                    
                    if (result.csrf_token) {
                        updateCSRFToken(result.csrf_token);
                    }
                    
                    showStep(2);
                    startCountdown();
                } else {
                    showAlert(result.message || 'Terjadi kesalahan tidak diketahui', 'danger');
                    
                    if (result.csrf_token) {
                        updateCSRFToken(result.csrf_token);
                    }
                }
            } catch (error) {
                console.error('Fetch error:', error);
                
                if (error.message.includes('Failed to fetch')) {
                    showAlert('Tidak dapat terhubung ke server. Periksa koneksi internet.', 'danger');
                } else if (error.message.includes('JSON')) {
                    showAlert('Server mengembalikan response yang tidak valid.', 'danger');
                } else {
                    showAlert(`Error: ${error.message}`, 'danger');
                }
            } finally {
                hideLoading(sendOtpBtn, '<i class="bi bi-envelope me-2"></i>Kirim Kode OTP');
            }
        }

        async function verifyOTP() {
            const otp = Array.from(otpDigits).map(input => input.value).join('');
            const csrfToken = getCSRFToken();
            
            showLoading(verifyOtpBtn, 'Memverifikasi...');

            try {
                const formData = new FormData();
                formData.append('email', userEmail);
                formData.append('otp', otp);
                formData.append(csrfToken.name, csrfToken.value);

                const response = await fetch('<?= base_url('auth/verifyResetOTP') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    userOTP = otp;
                    showAlert(result.message, 'success');
                    showStep(3);
                    clearInterval(countdownInterval);
                } else {
                    showAlert(result.message, 'danger');
                }

                if (result.csrf_token) {
                    updateCSRFToken(result.csrf_token);
                }
            } catch (error) {
                showAlert('Terjadi kesalahan. Silakan coba lagi.', 'danger');
            } finally {
                hideLoading(verifyOtpBtn, '<i class="bi bi-shield-check me-2"></i>Verifikasi OTP');
            }
        }

        async function resetPassword() {
            const newPassword = newPasswordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const csrfToken = getCSRFToken();

            if (newPassword !== confirmPassword) {
                showAlert('Konfirmasi password tidak cocok', 'danger');
                return;
            }

            showLoading(resetPasswordBtn, 'Mereset...');

            try {
                const formData = new FormData();
                formData.append('email', userEmail);
                formData.append('otp', userOTP);
                formData.append('new_password', newPassword);
                formData.append('confirm_password', confirmPassword);
                formData.append(csrfToken.name, csrfToken.value);

                const response = await fetch('<?= base_url('auth/resetPassword') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showAlert(result.message, 'success');
                    setTimeout(() => {
                        window.location.href = '<?= base_url('auth/login') ?>';
                    }, 2000);
                } else {
                    showAlert(result.message, 'danger');
                }
            } catch (error) {
                showAlert('Terjadi kesalahan. Silakan coba lagi.', 'danger');
            } finally {
                hideLoading(resetPasswordBtn, '<i class="bi bi-key me-2"></i>Reset Password');
            }
        }

        function updateCSRFToken(newToken) {
            const metaTag = document.querySelector('meta[name*="csrf"]');
            metaTag.setAttribute('content', newToken);
            
            const csrfField = document.querySelector('input[name*="csrf"]');
            if (csrfField) {
                csrfField.value = newToken;
            }
        }

        function showStep(step) {
            document.getElementById('email-step').classList.add('hidden');
            document.getElementById('otp-step').classList.add('hidden');
            document.getElementById('password-step').classList.add('hidden');

            for (let i = 1; i <= 3; i++) {
                const stepEl = document.getElementById(`step${i}`);
                stepEl.classList.remove('active', 'completed');
                if (i < step) {
                    stepEl.classList.add('completed');
                } else if (i === step) {
                    stepEl.classList.add('active');
                }
            }

            switch(step) {
                case 1:
                    document.getElementById('email-step').classList.remove('hidden');
                    break;
                case 2:
                    document.getElementById('otp-step').classList.remove('hidden');
                    document.getElementById('email-display').textContent = userEmail;
                    otpDigits[0].focus();
                    break;
                case 3:
                    document.getElementById('password-step').classList.remove('hidden');
                    newPasswordInput.focus();
                    break;
            }

            currentStep = step;
        }

        function startCountdown() {
            let timeLeft = 300;
            const countdownTimer = document.getElementById('countdown-timer');
            const resendLink = document.getElementById('resend-otp');

            countdownInterval = setInterval(() => {
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                countdownTimer.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

                if (timeLeft <= 0) {
                    clearInterval(countdownInterval);
                    countdownTimer.textContent = 'Kadaluarsa';
                    resendLink.classList.remove('hidden');
                }

                timeLeft--;
            }, 1000);
        }

        function showAlert(message, type) {
            const alertContainer = document.getElementById('alert-container');
            const alertClass = type === 'info' ? 'alert-info' : `alert-${type}`;
            
            alertContainer.innerHTML = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }

        function showLoading(button, text) {
            button.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>${text}`;
            button.disabled = true;
        }

        function hideLoading(button, originalText) {
            button.innerHTML = originalText;
            button.disabled = false;
        }

        function togglePassword(fieldId, iconId) {
            const passwordField = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(iconId);

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove("bi-eye-slash");
                eyeIcon.classList.add("bi-eye");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove("bi-eye");
                eyeIcon.classList.add("bi-eye-slash");
            }
        }

        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.transform = 'translateY(-2px)';
            });
            input.addEventListener('blur', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>