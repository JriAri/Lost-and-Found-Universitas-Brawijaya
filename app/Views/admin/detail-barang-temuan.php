<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang Hilang - UB Lost and Found</title>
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
            border-radius: 10px;
        }

        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-color);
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

        .detail-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .item-image {
            max-width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .status-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-verified {
            background-color: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-returned {
            background-color: #cce5ff;
            color: #004085;
        }

        .detail-row {
            display: flex;
            margin-bottom: 1rem;
            align-items: flex-start;
        }

        .detail-label {
            width: 180px;
            font-weight: 600;
            color: #495057;
            flex-shrink: 0;
        }

        .detail-value {
            flex: 1;
            color: #212529;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-collapsed-width);
            }
            .main-content {
                margin-left: var(--sidebar-collapsed-width);
            }
            .detail-row {
                flex-direction: column;
            }
            .detail-label {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="/assets/LogoUB.png" alt="UB Logo">
            <span class="logo-text">UB Lost & Found</span>
        </div>
        
        <div class="menu">
            <a href="<?= base_url('admin/dashboard') ?>" class="menu-item">
                <i class='bx bxs-dashboard'></i>
                <span class="menu-text">Dashboard</span>
            </a>
            <a href="<?= base_url('admin/laporan-barang-hilang') ?>" class="menu-item">
                <i class='bx bxs-package'></i>
                <span class="menu-text">Barang Hilang</span>
            </a>
            <a href="<?= base_url('admin/laporan-barang-temuan') ?>" class="menu-item active">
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
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <a href="<?= base_url('admin/laporan-barang-temuan') ?>" class="btn btn-outline-primary">
                    <i class='bx bx-arrow-back'></i> Kembali ke Daftar Barang temuan
                </a>
            </div>

            <div class="detail-card">
                <div class="row">
                    <div class="col-md-4">
                        <?php if (!empty($item['image'])) : ?>
                            <img src="<?= base_url('uploads/found_items/' . $item['image']) ?>" alt="<?= $item['item_name'] ?>" class="item-image">
                        <?php else : ?>
                            <div class="d-flex align-items-center justify-content-center bg-light item-image">
                                <i class='bx bx-image' style="font-size: 4rem; color: #ccc;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h2><?= $item['item_name'] ?></h2>
                            <span class="status-badge status-<?= $item['status'] ?>">
                                <?php 
                                    $statusText = [
                                        'pending' => 'Menunggu Verifikasi',
                                        'verified' => 'Terverifikasi',
                                        'rejected' => 'Ditolak',
                                        'returned' => 'Sudah Dikembalikan'
                                    ];
                                    echo $statusText[$item['status']] ?? $item['status'];
                                ?>
                            </span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">ID Laporan:</span>
                            <span class="detail-value">#LH<?= str_pad($item['id'], 4, '0', STR_PAD_LEFT) ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Kategori:</span>
                            <span class="detail-value"><?= $item['category_name'] ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Pelapor:</span>
                            <span class="detail-value"><?= $item['user_name'] ?></span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Tanggal Ditemukan:</span>
                            <span class="detail-value"><?= date('d M Y, H:i', strtotime($item['found_date'])) ?> WIB</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Lokasi Ditemukan:</span>
                            <span class="detail-value"><?= $item['location_name'] ?></span>
                        </div>

                        <?php if (!empty($item['location_detail'])) : ?>
                        <div class="detail-row">
                            <span class="detail-label">Detail Lokasi:</span>
                            <span class="detail-value"><?= $item['location_detail'] ?></span>
                        </div>
                        <?php endif; ?>

                        <div class="detail-row">
                            <span class="detail-label">Tanggal Laporan:</span>
                            <span class="detail-value"><?= date('d M Y, H:i', strtotime($item['created_at'])) ?> WIB</span>
                        </div>

                        <?php if (!empty($item['updated_at']) && $item['updated_at'] != $item['created_at']) : ?>
                        <div class="detail-row">
                            <span class="detail-label">Terakhir Diupdate:</span>
                            <span class="detail-value"><?= date('d M Y, H:i', strtotime($item['updated_at'])) ?> WIB</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-12">
                        <h5>Deskripsi Barang</h5>
                        <p class="text-justify"><?= nl2br(htmlspecialchars($item['description'])) ?></p>
                    </div>
                </div>

                <?php if (!empty($item['admin_notes'])) : ?>
                <hr class="my-4">
                <div class="row">
                    <div class="col-12">
                        <h5>Catatan Admin</h5>
                        <div class="alert alert-info">
                            <?= nl2br(htmlspecialchars($item['admin_notes'])) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <hr class="my-4">

                <div class="action-buttons">
                    <?php if ($item['status'] == 'pending') : ?>
                        <form action="<?= base_url('admin/updateStatusFoundItem/' . $item['id']) ?>" method="post" style="display: inline;">
                            <input type="hidden" name="status" value="verified">
                            <button type="submit" class="btn btn-success">
                                <i class='bx bx-check'></i> Verifikasi Laporan
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class='bx bx-x'></i> Tolak Laporan
                        </button>
                    <?php elseif ($item['status'] == 'verified') : ?>
                        <form action="<?= base_url('admin/updateStatusFoundItem/' . $item['id']) ?>" method="post" style="display: inline;">
                            <input type="hidden" name="status" value="returned">
                            <button type="submit" class="btn btn-primary">
                                <i class='bx bx-check-circle'></i> Tandai Sudah Dikembalikan
                            </button>
                        </form>
                    <?php endif; ?>
                    
                    <a href="<?= base_url('admin/laporan-barang-temuan') ?>" class="btn btn-outline-secondary">
                        <i class='bx bx-arrow-back'></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Alasan Penolakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('admin/updateStatusFoundItem/' . $item['id']) ?>" method="post">
                        <input type="hidden" name="status" value="rejected">
                        <div class="mb-3">
                            <label for="admin_notes" class="form-label">Alasan Penolakan</label>
                            <textarea class="form-control" name="admin_notes" id="admin_notes" rows="4" required></textarea>
                            <div class="form-text">Berikan alasan mengapa laporan ini ditolak.</div>
                        </div>
                        <button type="submit" class="btn btn-danger">Konfirmasi Penolakan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('toggle-sidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
            document.getElementById('main-content').classList.toggle('expanded');
        });
    </script>
</body>
</html>