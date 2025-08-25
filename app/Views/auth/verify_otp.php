<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - UB Lost and Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .otp-container {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            width: 400px;
            margin: 0;
            backdrop-filter: blur(3px);
        }

        .ub-logo {
            width: 120px;
            margin-bottom: 1.5rem;
        }

        .otp-title {
            color: #1e4b7e;
            font-weight: 600;
            margin-bottom: 1rem;
            text-shadow: 0 0 3px rgba(255, 255, 255, 0.9);
        }

        .otp-subtitle {
            color: #333;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
            text-align: center;
            font-size: 1.2rem;
            letter-spacing: 0.5rem;
            background-color: rgba(255, 255, 255, 0.95);
        }

        .form-control:focus {
            border-color: #1e4b7e;
            box-shadow: 0 0 0 0.2rem rgba(30, 75, 126, 0.25);
        }

        .btn-verify {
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

        .btn-verify:hover {
            background: #173d68;
            transform: translateY(-2px);
        }

        .btn-resend {
            background: transparent;
            border: 1px solid #1e4b7e;
            border-radius: 8px;
            padding: 0.8rem;
            color: #1e4b7e;
            font-weight: 500;
            width: 100%;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-resend:hover:not(:disabled) {
            background: #f0f5fa;
            transform: translateY(-2px);
        }

        .btn-resend:disabled {
            background: transparent;
            border: 1px solid #ccc;
            color: #999;
            cursor: not-allowed;
        }

        .timer {
            font-size: 0.9rem;
            color: #333;
            text-align: center;
            margin-top: 0.5rem;
        }

        .login-link {
            color: #1e4b7e;
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
            text-align: center;
            margin-top: 1rem;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        #otpHelp {
            color: #333;
        }

        @media (max-width: 480px) {
            .otp-container {
                width: 90%;
                margin: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="otp-container">
            <div class="text-center">
                <img src="<?= base_url('assets/LogoUB.png') ?>" alt="UB Logo">
                <h2 class="otp-title">Verifikasi OTP</h2>
                <p class="otp-subtitle">Masukkan 6 digit kode OTP yang telah dikirim ke email Anda</p>
            </div>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/checkOTP') ?>" method="post" id="otpForm">
                <div class="mb-3">
                    <input type="text" class="form-control" name="otp" id="otp" 
                           placeholder="- - - - - -" required maxlength="6" 
                           pattern="[0-9]{6}" inputmode="numeric">
                    <div id="otpHelp" class="form-text text-center mt-2">
                        Kode hanya berlaku selama 10 menit
                    </div>
                </div>
                <button type="submit" class="btn btn-verify">Verifikasi</button>
            </form>
            
            <div class="timer text-center mt-3" id="countdown">
                Dapat mengirim ulang dalam <span id="timer">60</span> detik
            </div>
            
            <form action="<?= base_url('auth/resendOTP') ?>" method="post" id="resendForm">
                <button type="submit" class="btn btn-resend mt-2" id="resendBtn" disabled>
                    Kirim Ulang Kode OTP
                </button>
            </form>
            
            <a href="<?= base_url('auth/login') ?>" class="login-link mt-3">Kembali ke halaman login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        let timeLeft = 60;
        const timerElement = document.getElementById('timer');
        const resendBtn = document.getElementById('resendBtn');
        const countdownElement = document.getElementById('countdown');
        
        function updateTimer() {
            if (timeLeft <= 0) {
                clearInterval(timerId);
                resendBtn.disabled = false;
                countdownElement.style.display = 'none';
            } else {
                timerElement.textContent = timeLeft;
                timeLeft -= 1;
            }
        }
        
        let timerId = setInterval(updateTimer, 1000);
        
        document.getElementById('otpForm').addEventListener('submit', function() {
            document.querySelector('.btn-verify').innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memverifikasi...';
            document.querySelector('.btn-verify').disabled = true;
        });
        
        document.getElementById('resendForm').addEventListener('submit', function() {
            document.querySelector('.btn-resend').innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengirim...';
            document.querySelector('.btn-resend').disabled = true;
        });
        
        window.onload = function() {
            document.getElementById('otp').focus();
        };
    </script>
</body>
</html>