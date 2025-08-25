<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - UB Lost and Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            background-color: #1e4b7e;
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 250px;
        }
        
        .sidebar-logo {
            padding: 20px 0;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-logo img {
            width: 80px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 25px;
        }
        
        .sidebar-menu i {
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .dashboard-header {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card .icon {
            font-size: 40px;
            opacity: 0.2;
            position: absolute;
            right: 20px;
            bottom: 20px;
        }
        
        .stat-card h3 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #6c757d;
            margin-bottom: 0;
        }
        
        .action-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .action-card i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #1e4b7e;
        }
        
        .action-card h4 {
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .action-card p {
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .recent-items {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
        }
        
        .recent-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        
        .recent-item:last-child {
            border-bottom: none;
        }
        
        .recent-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 15px;
        }
        
        .recent-item-info h5 {
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .recent-item-info p {
            margin-bottom: 5px;
            color: #6c757d;
            font-size: 14px;
        }
        
        .badge-lost {
            background-color: #dc3545;
        }
        
        .badge-found {
            background-color: #28a745;
        }
        
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            margin-bottom: 20px;
        }
        
        .notification-dropdown .dropdown-menu {
            width: 350px;
            padding: 0;
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            word-wrap: break-word;
            white-space: normal;
        }

        .notification-item p {
            margin-bottom: 0;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .notification-item small {
            display: block;
            margin-bottom: 5px;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .sidebar-logo span, .sidebar-menu span {
                display: none;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .sidebar-menu a {
                text-align: center;
                padding: 15px;
            }
            
            .sidebar-menu i {
                margin-right: 0;
                font-size: 20px;
            }
            
            .sidebar-menu a:hover, .sidebar-menu a.active {
                padding-left: 15px;
            }
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 10px;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                min-height: auto;
            }
            
            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                padding: 10px;
            }
            
            .sidebar-menu a {
                padding: 10px 15px;
                white-space: nowrap;
            }
            
            .sidebar-menu i {
                margin-right: 5px;
            }
            
            .sidebar-logo {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <img src="<?= base_url('assets/LogoUB.png') ?>" alt="UB Logo">
            <h5 class="mt-2">UB Lost and Found</h5>
        </div>
        <div class="sidebar-menu">
            <a href="<?= base_url('user/dashboard') ?>" class="active"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('user/laporan-kehilangan') ?>"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
            <a href="<?= base_url('user/laporan-temuan') ?>"><i class="bi bi-box-seam"></i> <span>Laporan Temuan</span></a>
            <a href="<?= base_url('user/laporan-saya') ?>"><i class="bi bi-journal-text"></i> <span>Laporan Saya</span></a>
            <a href="<?= base_url('user/messages') ?>"><i class="bi bi-chat-dots"></i> <span>Pesan</span>
                <?php if(isset($unread_messages) && $unread_messages > 0): ?>
                    <span class="badge rounded-pill bg-danger ms-1"><?= $unread_messages ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= base_url('user/notifikasi') ?>"><i class="bi bi-bell"></i> <span>Notifikasi</span></a>
            <a href="<?= base_url('user/bantuan') ?>"><i class="bi bi-question-circle"></i> <span>Bantuan</span></a>
            <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> <span>Keluar</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h4>Dashboard Pengguna</h4>
            <div class="d-flex align-items-center">
            <div class="dropdown notification-dropdown me-3">
                    <button class="btn btn-light position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= isset($notification_count) ? $notification_count : '0' ?>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Notifikasi</h6></li>
                        <?php if(isset($notifications) && !empty($notifications)): ?>
                            <?php foreach($notifications as $notification): ?>
                                <li>
                                    <a class="dropdown-item notification-item" href="<?= base_url('user/notifikasi/'.$notification['id']) ?>">
                                        <small class="text-muted">
                                            <?= isset($notification['time']) ? $notification['time'] : (isset($notification['created_at']) ? $notification['created_at'] : 'No time data') ?>
                                        </small>
                                        <p class="mb-0"><?= $notification['message'] ?></p>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center" href="<?= base_url('user/notifikasi') ?>">Lihat semua notifikasi</a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-4"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= base_url('user/laporan-saya') ?>">Laporan Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= base_url('logout') ?>">Keluar</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                <h1>Selamat Datang, <?= isset($user['fullname']) ? $user['fullname'] : 'User' ?>!</h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="stat-card">
                    <p>Total Laporan Saya</p>
                    <h3><?= $my_reports ?? 0 ?></h3>
                    <div class="icon">
                        <i class="bi bi-journals"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card">
                    <p>Laporan Kehilangan</p>
                    <h3><?= isset($user_lost_items) ? count($user_lost_items) : 0 ?></h3>
                    <div class="icon">
                        <i class="bi bi-search"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="stat-card">
                    <p>Laporan Temuan</p>
                    <h3><?= isset($user_found_items) ? count($user_found_items) : 0 ?></h3>
                    <div class="icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="mb-3">Aksi Cepat</h4>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="action-card">
                    <i class="bi bi-search"></i>
                    <h4>Laporkan Kehilangan</h4>
                    <p>Buat laporan barang yang hilang di lingkungan kampus</p>
                    <a href="<?= base_url('user/laporan-kehilangan') ?>" class="btn btn-primary">Buat Laporan</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="action-card">
                    <i class="bi bi-box-seam"></i>
                    <h4>Laporkan Temuan</h4>
                    <p>Laporkan barang yang Anda temukan di kampus</p>
                    <a href="<?= base_url('user/laporan-temuan') ?>" class="btn btn-success">Laporkan</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="action-card">
                    <i class="bi bi-list-check"></i>
                    <h4>Lihat Laporan Saya</h4>
                    <p>Lihat status dan detail laporan yang telah Anda buat</p>
                    <a href="<?= base_url('user/laporan-saya') ?>" class="btn btn-info">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelector('.sidebar-menu a.active').classList.remove('active');
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>