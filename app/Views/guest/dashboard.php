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
        
        .guest-banner {
            background: linear-gradient(135deg, #1e4b7e, #2c6aa0);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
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
            <a href="<?= base_url('guest') ?>" class="active"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('guest/laporan-kehilangan') ?>"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
            <a href="<?= base_url('guest/laporan-temuan') ?>"><i class="bi bi-box-seam"></i> <span>Laporan Temuan</span></a>
            <a href="<?= base_url('auth/login') ?>"><i class="bi bi-box-arrow-in-right"></i> <span>Masuk</span></a>
            <a href="<?= base_url('auth/register') ?>"><i class="bi bi-person-plus"></i> <span>Daftar</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h4>Dashboard Tamu</h4>
        </div>
        
        <div class="guest-banner">
            <h3><i class="bi bi-info-circle me-2"></i>Selamat Datang di UB Lost and Found</h3>
            <p class="mb-0">Lihat laporan kehilangan dan temuan barang di lingkungan Universitas Brawijaya. <a href="<?= base_url('auth/login') ?>" class="text-white text-decoration-underline">Masuk</a> untuk membuat laporan.</p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <p>Total Laporan Kehilangan</p>
                    <h3><?= isset($stats['total_lost']) ? $stats['total_lost'] : 0 ?></h3>
                    <div class="icon">
                        <i class="bi bi-search"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="stat-card">
                    <p>Total Laporan Temuan</p>
                    <h3><?= isset($stats['total_found']) ? $stats['total_found'] : 0 ?></h3>
                    <div class="icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="mb-3">Jelajahi Laporan</h4>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="action-card">
                    <i class="bi bi-search"></i>
                    <h4>Lihat Laporan Kehilangan</h4>
                    <p>Lihat barang-barang yang hilang di lingkungan kampus</p>
                    <a href="<?= base_url('guest/laporan-kehilangan') ?>" class="btn btn-danger">Lihat Laporan</a>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="action-card">
                    <i class="bi bi-box-seam"></i>
                    <h4>Lihat Laporan Temuan</h4>
                    <p>Lihat barang-barang yang ditemukan di kampus</p>
                    <a href="<?= base_url('guest/laporan-temuan') ?>" class="btn btn-success">Lihat Laporan</a>
                </div>
            </div>
        </div>

        <?php if(isset($recent_lost_items) && !empty($recent_lost_items)): ?>
        <div class="recent-items">
            <h5 class="mb-3"><i class="bi bi-clock-history me-2"></i>Laporan Kehilangan Terbaru</h5>
            <?php foreach(array_slice($recent_lost_items, 0, 5) as $item): ?>
            <div class="recent-item">
                <img src="<?= isset($item['image']) && $item['image'] ? base_url('uploads/lost_items/'.$item['image']) : base_url('assets/no-image.png') ?>" alt="<?= $item['item_name'] ?>">
                <div class="recent-item-info flex-grow-1">
                    <h5><?= $item['item_name'] ?></h5>
                    <p><i class="bi bi-geo-alt"></i> <?= $item['location_name'] ?></p>
                </div>
                <span class="badge badge-lost">Hilang</span>
            </div>
            <?php endforeach; ?>
            <div class="text-center mt-3">
                <a href="<?= base_url('guest/laporan-kehilangan') ?>" class="btn btn-outline-primary">Lihat Semua Laporan Kehilangan</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if(isset($recent_found_items) && !empty($recent_found_items)): ?>
        <div class="recent-items">
            <h5 class="mb-3"><i class="bi bi-clock-history me-2"></i>Laporan Temuan Terbaru</h5>
            <?php foreach(array_slice($recent_found_items, 0, 5) as $item): ?>
            <div class="recent-item">
                <img src="<?= isset($item['image']) && $item['image'] ? base_url('uploads/found_items/'.$item['image']) : base_url('assets/no-image.png') ?>" alt="<?= $item['item_name'] ?>">
                <div class="recent-item-info flex-grow-1">
                    <h5><?= $item['item_name'] ?></h5>
                    <p><i class="bi bi-geo-alt"></i> <?= $item['location_name'] ?></p>
                </div>
                <span class="badge badge-found">Ditemukan</span>
            </div>
            <?php endforeach; ?>
            <div class="text-center mt-3">
                <a href="<?= base_url('guest/laporan-temuan') ?>" class="btn btn-outline-success">Lihat Semua Laporan Temuan</a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function() {
                const activeLink = document.querySelector('.sidebar-menu a.active');
                if (activeLink) {
                    activeLink.classList.remove('active');
                }
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>