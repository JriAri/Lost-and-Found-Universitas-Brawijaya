<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UB Lost and Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            --header-height: 60px;
            --primary-color: #1e4b7e;
            --secondary-color: #173d68;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: var(--sidebar-width);
            background: var(--primary-color);
            padding: 0.5rem;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            padding: 1rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sidebar-header img {
            width: 40px;
            height: 40px;
        }

        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .menu-text {
            display: none;
        }

        .menu-item {
            padding: 0.8rem 1rem;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
        }

        .menu-item:hover {
            background: var(--secondary-color);
            color: white;
        }

        .menu-item i {
            font-size: 1.2rem;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
            padding: 1rem;
            background: #f8f9fa;
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        .header {
            height: var(--header-height);
            background: white;
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-color);
            cursor: pointer;
        }

        .profile-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-section i {
            font-size: 2.5rem;
            color: var(--primary-color);
        }

        .dashboard-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }

        .card-icon {
            font-size: 2rem;
            color: var(--primary-color);
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-collapsed-width);
            }
            .main-content {
                margin-left: var(--sidebar-collapsed-width);
            }
            .sidebar.expanded {
                width: var(--sidebar-width);
            }
            .sidebar.expanded .logo-text,
            .sidebar.expanded .menu-text {
                display: block;
            }
        }
    </style>
</head>
<body>
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="<?= base_url('assets/LogoUB.png') ?>" alt="UB Logo">
            <span class="logo-text">UB Lost & Found</span>
        </div>
        
        <div class="menu">
            <a href="<?= base_url('admin/dashboard') ?>" class="menu-item active">
                <i class='bx bxs-dashboard'></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="<?= base_url('admin/laporan-barang-hilang') ?>" class="menu-item">
                <i class='bx bxs-package'></i>
                <span class="menu-text">Barang Hilang</span>
            </a>
            <a href="<?= base_url('admin/laporan-barang-temuan') ?>" class="menu-item">
                <i class='bx bxs-box'></i>
                <span class="menu-text">Barang Temuan</span>
            </a>
            <a href="<?= base_url('admin/verifikasi') ?>" class="menu-item">
                <i class='bx bxs-check-shield'></i>
                <span class="menu-text">Verifikasi Laporan</span>
            </a>
            <a href="<?= base_url('admin/pengguna') ?>" class="menu-item">
                <i class='bx bxs-user'></i>
                <span class="menu-text">Kelola Pengguna</span>
            </a>
            <a href="<?= base_url('admin/kategori') ?>" class="menu-item">
                <i class='bx bxs-category'></i>
                <span class="menu-text">Daftar Kategori</span>
            </a>
            <a href="<?= base_url('admin/lokasi') ?>" class="menu-item">
                <i class='bx bxs-map'></i>
                <span class="menu-text">Daftar Lokasi</span>
            </a>
            <a href="<?= base_url('admin/faq') ?>" class="menu-item">
                <i class='bx bxs-help-circle'></i>
                <span class="menu-text">Kelola FAQ</span>
            </a>
            <a href="<?= base_url('auth/logout') ?>" class="menu-item">
                <i class='bx bxs-log-out'></i>
                <span class="menu-text">Keluar</span>
            </a>
        </div>
    </nav>

    <div class="main-content" id="main-content">
        <div class="header">
            <button class="toggle-sidebar" id="toggle-sidebar">
                <i class='bx bx-menu'></i>
            </button>
            <div class="profile-section">
                <i class="bi bi-person-circle"></i>
            </div>
        </div>

        <div class="container-fluid">
            <h2 class="mb-4">Dashboard Overview</h2>
            
            <div class="row">
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Total Barang Hilang</h6>
                                <div class="stat-number"><?= $totalLostItems ?></div>
                            </div>
                            <i class='bx bxs-package card-icon'></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Total Barang Temuan</h6>
                                <div class="stat-number"><?= $totalFoundItems ?></div>
                            </div>
                            <i class='bx bxs-box card-icon'></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Menunggu Verifikasi</h6>
                                <div class="stat-number"><?= $pendingVerification ?></div>
                            </div>
                            <i class='bx bxs-time card-icon'></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Total Pengguna</h6>
                                <div class="stat-number"><?= $totalUsers ?></div>
                            </div>
                            <i class='bx bxs-user card-icon'></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Laporan Barang Hilang Terbaru</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Barang</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentLostItems)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data barang hilang</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentLostItems as $item): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($item['created_at'])) ?></td>
                                            <td><?= esc($item['item_name']) ?></td>
                                            <td>
                                                <?php if ($item['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning">Menunggu</span>
                                                <?php elseif ($item['status'] == 'verified'): ?>
                                                    <span class="badge bg-info">Terverifikasi</span>
                                                <?php elseif ($item['status'] == 'found'): ?>
                                                    <span class="badge bg-success">Ditemukan</span>
                                                <?php elseif ($item['status'] == 'rejected'): ?>
                                                    <span class="badge bg-danger">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?= esc($item['status']) ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('admin/detailBarangHilang/' . $item['id']) ?>" class="btn btn-sm btn-primary">
                                                    <i class='bx bx-show'></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="text-end mt-2">
                            <a href="<?= base_url('admin/laporan-barang-hilang') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <h5>Laporan Barang Temuan Terbaru</h5>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Barang</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentFoundItems)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data barang temuan</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentFoundItems as $item): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($item['created_at'])) ?></td>
                                            <td><?= esc($item['item_name']) ?></td>
                                            <td>
                                                <?php if ($item['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning">Menunggu</span>
                                                <?php elseif ($item['status'] == 'verified'): ?>
                                                    <span class="badge bg-info">Terverifikasi</span>
                                                <?php elseif ($item['status'] == 'claimed'): ?>
                                                    <span class="badge bg-success">Diklaim</span>
                                                <?php elseif ($item['status'] == 'rejected'): ?>
                                                    <span class="badge bg-danger">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?= esc($item['status']) ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('admin/detailBarangTemuan/' . $item['id']) ?>" class="btn btn-sm btn-primary">
                                                    <i class='bx bx-show'></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="text-end mt-2">
                            <a href="<?= base_url('admin/laporan-barang-temuan') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const toggleBtn = document.getElementById('toggle-sidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        function checkWidth() {
            if (window.innerWidth <= 768) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            }
        }

        window.addEventListener('resize', checkWidth);
        checkWidth();
    </script>
</body>
</html>