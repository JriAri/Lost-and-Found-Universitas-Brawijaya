<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Barang Hilang - UB Lost and Found</title>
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

        .search-section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .report-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }

        .report-card .item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }

        .item-details h5 {
            color: var(--primary-color);
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .item-details .detail-row {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .item-details .detail-row i {
            color: var(--primary-color);
            font-size: 0.9rem;
            width: 16px;
        }

        .item-details .detail-text {
            color: #6c757d;
            font-size: 0.9rem;
            margin: 0;
        }

        .status-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 1rem;
            height: 100%;
            justify-content: space-between;
        }

        .status-badge {
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            min-width: 130px;
            text-align: center;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .action-buttons .btn {
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-weight: 500;
        }

        .action-buttons .btn i {
            font-size: 0.9rem;
            margin-right: 0.25rem;
        }

        /* Status Colors */
        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-verified {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .status-found {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-closed {
            background: #cce5ff;
            color: #004085;
            border: 1px solid #b3d7ff;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
            
            .report-card .row {
                text-align: center;
            }
            
            .status-actions {
                align-items: center;
                margin-top: 1rem;
            }
            
            .action-buttons {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .report-card {
                padding: 1rem;
            }
            
            .item-image {
                width: 80px !important;
                height: 80px !important;
            }
            
            .action-buttons .btn {
                font-size: 0.8rem;
                padding: 0.4rem 0.6rem;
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
            <a href="<?= base_url('admin/dashboard') ?>" class="menu-item">
                <i class='bx bxs-dashboard'></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="<?= base_url('admin/laporan-barang-hilang') ?>" class="menu-item active">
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Laporan Barang Hilang</h2>
            </div>

            <div class="search-section">
                <form action="<?= base_url('admin/laporan-barang-hilang') ?>" method="get">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" placeholder="Cari laporan barang hilang..." value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class='bx bx-search'></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                                <option value="verified" <?= (isset($_GET['status']) && $_GET['status'] == 'verified') ? 'selected' : '' ?>>Terverifikasi</option>
                                <option value="found" <?= (isset($_GET['status']) && $_GET['status'] == 'found') ? 'selected' : '' ?>>Ditemukan</option>
                                <option value="closed" <?= (isset($_GET['status']) && $_GET['status'] == 'closed') ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                <?php 
                                $categories = model('CategoryModel')->findAll();
                                foreach($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : '' ?>>
                                        <?= $category['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="date" name="start_date" class="form-control" placeholder="Tanggal Mulai" value="<?= isset($_GET['start_date']) ? $_GET['start_date'] : '' ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="date" name="end_date" class="form-control" placeholder="Tanggal Akhir" value="<?= isset($_GET['end_date']) ? $_GET['end_date'] : '' ?>">
                        </div>
                    </div>
                </form>
            </div>

            <?php if (!empty($lostItems)): ?>
                <?php foreach ($lostItems as $item): ?>
                    <div class="report-card">
                        <div class="row align-items-start">
                            <div class="col-md-2 col-sm-3 mb-3 mb-md-0 text-center">
                                <?php if (!empty($item['image']) && file_exists(FCPATH . 'uploads/lost_items/' . $item['image'])): ?>
                                    <img src="<?= base_url('uploads/lost_items/' . $item['image']) ?>" alt="<?= $item['item_name'] ?>" class="item-image">
                                <?php else: ?>
                                    <img src="/api/placeholder/100/100" alt="Item Image Placeholder" class="item-image">
                                <?php endif; ?>
                            </div>
                            <div class="col-md-7 col-sm-9 mb-3 mb-md-0">
                                <div class="item-details">
                                    <h5><?= esc($item['item_name']) ?></h5>
                                    <div class="detail-row">
                                        <i class='bx bx-category'></i>
                                        <p class="detail-text">Kategori: <?= esc($item['category_name']) ?></p>
                                    </div>
                                    <div class="detail-row">
                                        <i class='bx bx-map'></i>
                                        <p class="detail-text">Lokasi: <?= esc($item['location_name']) ?> - <?= esc($item['location_detail']) ?></p>
                                    </div>
                                    <div class="detail-row">
                                        <i class='bx bx-user'></i>
                                        <p class="detail-text">Dilaporkan oleh: <?= esc($item['user_name']) ?></p>
                                    </div>
                                    <div class="detail-row">
                                        <i class='bx bx-calendar'></i>
                                        <p class="detail-text">Tanggal Hilang: <?= date('d F Y', strtotime($item['lost_date'])) ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-12">
                                <div class="status-actions">
                                    <?php 
                                    $statusClass = 'status-rejected';
                                    $statusText = 'Unknown';
                                    
                                    switch($item['status']) {
                                        case 'pending':
                                            $statusClass = 'status-pending';
                                            $statusText = 'Menunggu Verifikasi';
                                            break;
                                        case 'verified':
                                            $statusClass = 'status-verified';
                                            $statusText = 'Terverifikasi';
                                            break;
                                        case 'returned':
                                            $statusClass = 'status-found';
                                            $statusText = 'Ditemukan';
                                            break;
                                        case 'closed':
                                            $statusClass = 'status-closed';
                                            $statusText = 'Selesai';
                                            break;
                                        case 'rejected':
                                            $statusClass = 'status-rejected';
                                            $statusText = 'Ditolak';
                                            break;
                                    }
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                                    <div class="action-buttons">
                                        <a href="<?= base_url('admin/detailBarangHilang/'.$item['id']) ?>" class="btn btn-outline-primary btn-sm">
                                            <i class='bx bx-show'></i> Detail
                                        </a>
                                        <?php if($item['status'] == 'pending'): ?>
                                        <a href="<?= base_url('admin/verifikasi-barang-hilang/'.$item['id']) ?>" class="btn btn-outline-success btn-sm">
                                            <i class='bx bx-check'></i> Verifikasi
                                        </a>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $item['id'] ?>">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="deleteModal<?= $item['id'] ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $item['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel<?= $item['id'] ?>">Konfirmasi Hapus</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Apakah Anda yakin ingin menghapus laporan barang hilang "<?= esc($item['item_name']) ?>"?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <a href="<?= base_url('admin/hapus-barang-hilang/'.$item['id']) ?>" class="btn btn-danger">Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">
                    Tidak ada laporan barang hilang yang ditemukan.
                </div>
            <?php endif; ?>

            <?php if(isset($pager)): ?>
                <nav class="d-flex justify-content-center mt-4">
                    <?= $pager->links() ?>
                </nav>
            <?php endif; ?>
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