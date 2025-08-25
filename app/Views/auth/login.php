<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UB Lost and Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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

        .login-container {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            width: 400px;
            margin: 0;
        }

        .ub-logo {
            width: 120px;
            margin-bottom: 1.5rem;
        }

        .login-title {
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

        .btn-login {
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

        .btn-login:hover {
            background: #173d68;
            transform: translateY(-2px);
        }

        .forgot-password, .register-link {
            color: #1e4b7e;
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
            text-align: center;
            margin-top: 1rem;
        }

        .forgot-password:hover, .register-link:hover {
            color: #173d68;
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        @media (max-width: 480px) {
            .login-container {
                width: 90%;
                margin: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="text-center">
                <img src="<?= base_url('assets/LogoUB.png') ?>" alt="UB Logo">
                <h2 class="login-title">UB Lost and Found</h2>
            </div>

            <?php if ($errors = session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?php if (is_array($errors)): ?>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <?= esc($errors) ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/attemptLogin') ?>" method="post">
                <div class="mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email UB" required>
                </div>
                <div class="mb-3 password-wrapper">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <i id="eyeIcon" class="bi bi-eye-slash"></i>
                    </span>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-login">Masuk</button>
                <a href="<?= base_url('auth/forgot-password') ?>" class="forgot-password">Lupa Password?</a>
                <a href="<?= base_url('auth/register') ?>" class="register-link">Belum punya akun? Daftar di sini</a>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
        const passwordField = document.getElementById("password");
        const eyeIcon = document.getElementById("eyeIcon");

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

        document.querySelector('form').addEventListener('submit', function(e) {
            document.querySelector('.btn-login').innerHTML = 'Memproses...';
            document.querySelector('.btn-login').disabled = true;
        });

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