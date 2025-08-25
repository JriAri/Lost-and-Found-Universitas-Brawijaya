<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan - UB Lost and Found</title>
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

        .verification-tabs {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .verification-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid var(--primary-color);
        }

        .verification-card.urgent {
            border-left-color: #dc3545;
        }

        .verification-card img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 0.5rem;
        }

        .detail-label {
            width: 150px;
            font-weight: 500;
        }

        .verification-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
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
            <a href="<?= base_url('admin/laporan-barang-temuan') ?>" class="menu-item">
                <i class='bx bxs-box'></i>
                <span class="menu-text">Barang Temuan</span>
            </a>
            <a href="<?= base_url('admin/verifikasi') ?>" class="menu-item active">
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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Verifikasi Laporan</h2>
            </div>
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6>Menunggu</h6>
                            <h3 class="text-warning"><?= $pendingVerification ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6>Hari Ini</h6>
                            <h3 class="text-success"><?= $todayVerified ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6>Total Ditolak</h6>
                            <h3 class="text-danger"><?= $rejectedCount ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <h6>Total Diproses</h6>
                            <h3 class="text-primary"><?= $totalProcessed ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <ul class="nav nav-tabs mb-4" id="verificationTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="lost-tab" data-bs-toggle="tab" data-bs-target="#lost-items" type="button" role="tab" aria-controls="lost-items" aria-selected="true">
                        Barang Hilang 
                        <span class="badge bg-warning ms-2"><?= count($pendingLostItems) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="found-tab" data-bs-toggle="tab" data-bs-target="#found-items" type="button" role="tab" aria-controls="found-items" aria-selected="false">
                        Barang Temuan
                        <span class="badge bg-warning ms-2"><?= count($pendingFoundItems) ?></span>
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="verificationTabsContent">
                <div class="tab-pane fade show active" id="lost-items" role="tabpanel" aria-labelledby="lost-tab">
                    <?php if (empty($pendingLostItems)) : ?>
                        <div class="alert alert-info">Tidak ada barang hilang yang menunggu verifikasi.</div>
                    <?php else : ?>
                        <?php foreach ($pendingLostItems as $item) : ?>
                            <div class="verification-card <?= isset($item['is_urgent']) && $item['is_urgent'] ? 'urgent' : '' ?>">
                                <div class="row">
                                    <div class="col-md-3">
                                        <?php if (!empty($item['image'])) : ?>
                                            <img src="<?= base_url('uploads/lost_items/' . $item['image']) ?>" alt="<?= $item['item_name'] ?>" class="img-fluid mb-3">
                                        <?php else : ?>
                                            <img src="/api/placeholder/120/120" alt="No Image" class="img-fluid mb-3">
                                        <?php endif; ?>
                                        
                                        <?php if (isset($item['is_urgent']) && $item['is_urgent']) : ?>
                                            <span class="badge bg-danger">Urgensi Tinggi</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <h5><?= $item['item_name'] ?></h5>
                                        <div class="detail-row">
                                            <span class="detail-label">Kategori:</span>
                                            <span><?= $item['category_name'] ?></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Pelapor:</span>
                                            <span><?= $item['user_name'] ?></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Tanggal Hilang:</span>
                                            <span><?= date('d M Y, H:i', strtotime($item['lost_date'])) ?></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Lokasi:</span>
                                            <span><?= $item['location_name'] ?></span>
                                        </div>
                                        <div class="mt-3">
                                            <h6>Deskripsi:</h6>
                                            <p><?= $item['description'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="verification-actions d-flex flex-column">
                                            <a href="<?= base_url('admin/detailBarangHilang/' . $item['id']) ?>" class="btn btn-info mb-2">
                                                <i class='bx bx-detail'></i> Detail Lengkap
                                            </a>
                                            
                                            <form action="<?= base_url('admin/updateStatusLostItem/' . $item['id']) ?>" method="post">
                                                <input type="hidden" name="status" value="verified">
                                                <button type="submit" class="btn btn-success mb-2 w-100">
                                                    <i class='bx bx-check'></i> Verifikasi
                                                </button>
                                            </form>
                                            
                                            <button type="button" class="btn btn-danger mb-2" data-bs-toggle="modal" data-bs-target="#rejectModal" data-id="<?= $item['id'] ?>" data-type="lost">
                                                <i class='bx bx-x'></i> Tolak
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="tab-pane fade" id="found-items" role="tabpanel" aria-labelledby="found-tab">
                    <?php if (empty($pendingFoundItems)) : ?>
                        <div class="alert alert-info">Tidak ada barang temuan yang menunggu verifikasi.</div>
                    <?php else : ?>
                        <?php foreach ($pendingFoundItems as $item) : ?>
                            <div class="verification-card">
                                <div class="row">
                                    <div class="col-md-3">
                                        <?php if (!empty($item['image'])) : ?>
                                            <img src="<?= base_url('uploads/found_items/' . $item['image']) ?>" alt="<?= $item['item_name'] ?>" class="img-fluid mb-3">
                                        <?php else : ?>
                                            <img src="/api/placeholder/120/120" alt="No Image" class="img-fluid mb-3">
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <h5><?= $item['item_name'] ?></h5>
                                        <div class="detail-row">
                                            <span class="detail-label">Kategori:</span>
                                            <span><?= $item['category_name'] ?></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Penemu:</span>
                                            <span><?= $item['user_name'] ?></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Tanggal Temuan:</span>
                                            <span><?= date('d M Y, H:i', strtotime($item['found_date'])) ?></span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Lokasi Temuan:</span>
                                            <span><?= $item['location_name'] ?></span>
                                        </div>
                                        <div class="mt-3">
                                            <h6>Deskripsi:</h6>
                                            <p><?= $item['description'] ?></p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="verification-actions d-flex flex-column">
                                            <a href="<?= base_url('admin/detailBarangTemuan/' . $item['id']) ?>" class="btn btn-info mb-2">
                                                <i class='bx bx-detail'></i> Detail Lengkap
                                            </a>
                                            
                                            <form action="<?= base_url('admin/updateStatusFoundItem/' . $item['id']) ?>" method="post">
                                                <input type="hidden" name="status" value="verified">
                                                <button type="submit" class="btn btn-success mb-2 w-100">
                                                    <i class='bx bx-check'></i> Verifikasi
                                                </button>
                                            </form>
                                            
                                            <button type="button" class="btn btn-danger mb-2" data-bs-toggle="modal" data-bs-target="#rejectModal" data-id="<?= $item['id'] ?>" data-type="found">
                                                <i class='bx bx-x'></i> Tolak
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
                    <form id="rejectForm" method="post">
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

        const rejectModal = document.getElementById('rejectModal');
        if (rejectModal) {
            rejectModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const type = button.getAttribute('data-type');
                
                const form = document.getElementById('rejectForm');
                if (type === 'lost') {
                    form.action = '<?= base_url('admin/updateStatusLostItem/') ?>' + id;
                } else {
                    form.action = '<?= base_url('admin/updateStatusFoundItem/') ?>' + id;
                }
            });
        }

        const reportTypeFilter = document.getElementById('reportTypeFilter');
        if (reportTypeFilter) {
            reportTypeFilter.addEventListener('change', function() {
                const value = this.value;
                
                if (value === 'lost') {
                    document.getElementById('lost-tab').click();
                } else if (value === 'found') {
                    document.getElementById('found-tab').click();
                }
            });
        }
    </script>
</body>
</html>