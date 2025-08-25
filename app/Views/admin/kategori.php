<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Barang - UB Lost and Found</title>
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

        .category-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }

        .category-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--primary-color);
            color: white;
            font-size: 1.5rem;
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
            <a href="<?= base_url('admin/verifikasi') ?>" class="menu-item">
                <i class='bx bxs-check-shield'></i>
                <span class="menu-text">Verifikasi Laporan</span>
            </a>
            <a href="<?= base_url('admin/pengguna') ?>" class="menu-item">
                <i class='bx bxs-user'></i>
                <span class="menu-text">Kelola Pengguna</span>
            </a>
            <a href="<?= base_url('admin/kategori') ?>" class="menu-item active">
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
                <h2>Kategori Barang</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class='bx bx-plus'></i> Tambah Kategori
                </button>
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="category-card">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Kategori</th>
                                        <th>Jumlah Item</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($categories)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada kategori</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $i = 1; foreach($categories as $category): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= esc($category['name']) ?></td>
                                                <td><?= $category['item_count'] ?? 0 ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-info me-1 edit-category-btn" 
                                                            data-id="<?= $category['id'] ?>"
                                                            data-name="<?= esc($category['name']) ?>"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editCategoryModal">
                                                        <i class='bx bx-edit'></i>
                                                    </button>
                                                    <a href="<?= base_url('admin/kategori/delete/' . $category['id']) ?>" 
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                        <i class='bx bx-trash'></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="category-card">
                        <h5>Statistik Kategori</h5>
                        <div class="mt-3">
                            <p>Total Kategori: <strong><?= $totalCategories ?></strong></p>
                            <p>Kategori Aktif: <strong><?= $totalCategories ?></strong></p>
                            <p>Total Item: <strong><?= $totalItems ?></strong></p>
                        </div>
                        <hr>
                        <h6>Kategori Terpopuler</h6>
                        <div class="mt-3">
                            <?php 
                            $topCategories = array_slice($categoryStats, 0, 3);
                            $maxCount = !empty($categoryStats) ? max(array_column($categoryStats, 'count')) : 0;
                            
                            foreach($topCategories as $stat): 
                                $percentage = $maxCount > 0 ? ($stat['count'] / $maxCount) * 100 : 0;
                            ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?= esc($stat['name']) ?></span>
                                    <span><?= $stat['count'] ?> item</span>
                                </div>
                                <div class="progress mb-3">
                                    <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%"></div>
                                </div>
                            <?php endforeach; ?>
                            
                            <?php if(empty($topCategories)): ?>
                                <p class="text-muted">Belum ada data kategori</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('admin/kategori/add') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name" class="form-control" required maxlength="50" 
                                   placeholder="Masukkan nama kategori">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('admin/kategori/update') ?>" method="POST" id="editCategoryForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="edit_category_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required maxlength="50" 
                                   placeholder="Masukkan nama kategori">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggle-sidebar');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                });
            }
            
            document.querySelectorAll('.edit-category-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const categoryId = this.getAttribute('data-id');
                    const categoryName = this.getAttribute('data-name');
                    
                    document.getElementById('edit_category_id').value = categoryId;
                    document.getElementById('edit_name').value = categoryName;
                    
                    setTimeout(() => {
                        document.getElementById('edit_name').focus();
                        document.getElementById('edit_name').select();
                    }, 300);
                });
            });
            
            const addForm = document.querySelector('#addCategoryModal form');
            if (addForm) {
                addForm.addEventListener('submit', function(e) {
                    const nameInput = this.querySelector('input[name="name"]');
                    const name = nameInput.value.trim();
                    
                    if (name.length < 3) {
                        e.preventDefault();
                        alert('Nama kategori minimal 3 karakter');
                        nameInput.focus();
                        return false;
                    }
                    
                    if (name.length > 50) {
                        e.preventDefault();
                        alert('Nama kategori maksimal 50 karakter');
                        nameInput.focus();
                        return false;
                    }
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...';
                    submitBtn.disabled = true;
                });
            }
            
            const editForm = document.querySelector('#editCategoryForm');
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    const nameInput = this.querySelector('input[name="name"]');
                    const idInput = this.querySelector('input[name="id"]');
                    const name = nameInput.value.trim();
                    const id = idInput.value;
                    
                    if (!id || id === '' || id === '0') {
                        e.preventDefault();
                        alert('ID kategori tidak valid');
                        return false;
                    }
                    
                    if (name.length < 3) {
                        e.preventDefault();
                        alert('Nama kategori minimal 3 karakter');
                        nameInput.focus();
                        return false;
                    }
                    
                    if (name.length > 50) {
                        e.preventDefault();
                        alert('Nama kategori maksimal 50 karakter');
                        nameInput.focus();
                        return false;
                    }
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...';
                    submitBtn.disabled = true;
                });
            }
            
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>