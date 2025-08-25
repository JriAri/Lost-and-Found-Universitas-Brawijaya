<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - UB Lost and Found</title>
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

        .welcome-container {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 1.8rem;
            width: 420px;
            margin: 0;
            max-height: 90vh;
        }

        .ub-logo {
            width: 80px;
            margin-bottom: 1rem;
        }

        .welcome-title {
            color: #1e4b7e;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .welcome-subtitle {
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .option-card {
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 1.2rem;
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .option-card:hover {
            background: rgba(255, 255, 255, 0.95);
            border-color: #1e4b7e;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(30, 75, 126, 0.15);
            color: inherit;
            text-decoration: none;
        }

        .option-icon {
            font-size: 2rem;
            color: #1e4b7e;
            margin-bottom: 0.3rem;
        }

        .option-title {
            color: #1e4b7e;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.3rem;
        }

        .option-description {
            color: #666;
            font-size: 0.8rem;
            margin: 0;
        }

        .footer-text {
            text-align: center;
            margin-top: 1.2rem;
            color: #666;
            font-size: 0.7rem;
        }

        @media (max-width: 480px) {
            .welcome-container {
                width: 90%;
                margin: 20px;
                padding: 1.5rem;
            }
            
            .option-icon {
                font-size: 1.8rem;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-container">
            <div class="text-center">
                <img src="<?= base_url('assets/LogoUB.png') ?>" alt="UB Logo">
                <h2 class="welcome-title">Selamat Datang di</h2>
                <h1 class="welcome-title">UB Lost and Found</h1>
            </div>

            <div class="options-container">
                <a href="<?= base_url('guest') ?>" class="option-card">
                    <div class="text-center">
                        <div class="option-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <h3 class="option-title">Masuk sebagai Pengunjung</h3>
                        <p class="option-description">
                            Akses terbatas untuk melihat daftar barang hilang dan barang yang ditemukan
                        </p>
                    </div>
                </a>

                <a href="<?= base_url('auth/login') ?>" class="option-card">
                    <div class="text-center">
                        <div class="option-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="option-title">Masuk sebagai pelapor</h3>
                        <p class="option-description">
                            Akses penuh untuk melaporkan kehilangan, menemukan barang, dan mengelola laporan
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple hover effects only
        document.querySelectorAll('.option-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>