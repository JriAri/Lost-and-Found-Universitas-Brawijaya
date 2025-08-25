<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kelola FAQ' ?> - UB Lost and Found</title>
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

        .faq-card {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }

        .category-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            white-space: nowrap;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.6rem;
            border-radius: 12px;
            white-space: nowrap;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .filter-section {
            background: white;
            border-radius: 8px;
            padding: 0.75rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .table {
            font-size: 13px;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
            padding: 0.5rem 0.3rem;
            vertical-align: middle;
        }

        .table td {
            padding: 0.5rem 0.3rem;
            vertical-align: middle;
        }

        .text-truncate-custom {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            cursor: pointer;
        }

        .text-truncate-answer {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            cursor: pointer;
        }

        .btn-sm {
            padding: 0.25rem 0.4rem;
            font-size: 0.75rem;
        }

        .action-buttons {
            display: flex;
            gap: 2px;
            flex-wrap: nowrap;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.5rem;
            margin: 0;
            flex: 1;
        }

        .filter-row {
            display: flex;
            gap: 0.5rem;
            align-items: end;
            flex-wrap: wrap;
        }

        .filter-col {
            flex: 1;
            min-width: 120px;
        }

        @media (max-width: 1200px) {
            .text-truncate-custom {
                max-width: 120px;
            }
            .text-truncate-answer {
                max-width: 150px;
            }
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
            
            .table-responsive {
                font-size: 12px;
            }
            
            .text-truncate-custom {
                max-width: 100px;
            }
            .text-truncate-answer {
                max-width: 120px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 1px;
            }
        }

        .tooltip-inner {
            max-width: 300px;
            text-align: left;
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
            <a href="<?= base_url('admin/faq') ?>" class="menu-item active">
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

        <div class="container-fluid px-2">
            <div class="page-header">
                <h2 class="page-title"><?= $title ?? 'Kelola FAQ' ?></h2>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                    <i class='bx bx-plus'></i> Tambah FAQ
                </button>
            </div>

            <!-- Alert Messages -->
            <div id="alert-container">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form method="GET" action="<?= base_url('admin/faq') ?>">
                    <div class="filter-row">
                        <div class="filter-col">
                            <label class="form-label mb-1">Kategori</label>
                            <select name="category" id="filterCategory" class="form-select form-select-sm">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $key => $label): ?>
                                    <option value="<?= $key ?>" <?= ($currentCategory == $key) ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filter-col">
                            <label class="form-label mb-1">Cari</label>
                            <input type="text" name="search" id="searchInput" class="form-control form-control-sm" 
                                   placeholder="Cari pertanyaan..." value="<?= $currentSearch ?>">
                        </div>
                        <div>
                            <label class="form-label mb-1">&nbsp;</label>
                            <button type="submit" class="btn btn-outline-primary btn-sm d-block">
                                <i class='bx bx-search'></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- FAQ Table -->
            <div class="faq-card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th style="width: 200px;">Pertanyaan</th>
                                <th style="width: 250px;">Jawaban</th>
                                <th style="width: 100px;">Kategori</th>
                                <th style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="faqTableBody">
                            <?php if (!empty($faqs)): ?>
                                <?php $no = 1 + (($pager->getCurrentPage() - 1) * $pager->getPerPage()); ?>
                                <?php foreach ($faqs as $faq): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <div class="text-truncate-custom" data-bs-toggle="tooltip" 
                                                title="<?= strip_tags($faq['question']) ?>">
                                                <?= strip_tags($faq['question']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate-answer" data-bs-toggle="tooltip" 
                                                title="<?= strip_tags($faq['answer']) ?>">
                                                <?= strip_tags(substr($faq['answer'], 0, 100)) ?><?= strlen($faq['answer']) > 100 ? '...' : '' ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $categoryColors = [
                                                'general' => 'bg-success text-white',
                                                'lost_report' => 'bg-info text-white',
                                                'found_report' => 'bg-primary text-white',
                                                'claim' => 'bg-warning text-dark',
                                                'notification' => 'bg-secondary text-white',
                                                'account' => 'bg-dark text-white'
                                            ];
                                            $colorClass = $categoryColors[$faq['category']] ?? 'bg-light text-dark';
                                            ?>
                                            <span class="category-badge <?= $colorClass ?>">
                                                <?= $categories[$faq['category']] ?? $faq['category'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-info edit-faq-btn" 
                                                        data-id="<?= $faq['id'] ?>" data-bs-toggle="modal" data-bs-target="#editFaqModal">
                                                    <i class='bx bx-edit'></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger delete-faq-btn" data-id="<?= $faq['id'] ?>">
                                                    <i class='bx bx-trash'></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data FAQ</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($pager): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            Menampilkan <?= ($pager->getCurrentPage() - 1) * $pager->getPerPage() + 1 ?>-<?= min($pager->getCurrentPage() * $pager->getPerPage(), $pager->getTotal()) ?> dari <?= $pager->getTotal() ?> data
                        </small>
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add FAQ Modal -->
    <div class="modal fade" id="addFaqModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah FAQ Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addFaqForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                            <input type="text" name="question" class="form-control" required maxlength="500">
                            <div class="form-text">Maksimal 500 karakter</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jawaban <span class="text-danger">*</span></label>
                            <textarea name="answer" class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach ($categories as $key => $label): ?>
                                            <option value="<?= $key ?>"><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                            </div>
                            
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

    <!-- Edit FAQ Modal -->
    <div class="modal fade" id="editFaqModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editFaqForm">
                    <input type="hidden" name="id" id="edit_faq_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                            <input type="text" name="question" id="edit_question" class="form-control" required maxlength="500">
                            <div class="form-text">Maksimal 500 karakter</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jawaban <span class="text-danger">*</span></label>
                            <textarea name="answer" id="edit_answer" class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select name="category" id="edit_category" class="form-select" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php foreach ($categories as $key => $label): ?>
                                            <option value="<?= $key ?>"><?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                            </div>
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
        const baseUrl = '<?= base_url() ?>';
        
        // Perbaiki bagian JavaScript di view FAQ Anda
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Toggle sidebar
    const toggleBtn = document.getElementById('toggle-sidebar');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    
    toggleBtn.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
    });

    // Show alert function
    function showAlert(message, type = 'success') {
        const alertContainer = document.getElementById('alert-container');
        const alert = document.createElement('div');
        alert.className = `alert alert-${type} alert-dismissible fade show`;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        alertContainer.appendChild(alert);
        
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }

    // Add FAQ Form Submit
    document.getElementById('addFaqForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(baseUrl + 'admin/faqStore', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                showAlert(data.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('addFaqModal')).hide();
                this.reset();
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showAlert(data.message, 'danger');
                if (data.errors) {
                    console.log('Validation errors:', data.errors);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Terjadi kesalahan sistem: ' + error.message, 'danger');
        });
    });

    // Edit FAQ buttons
    document.querySelectorAll('.edit-faq-btn').forEach(button => {
        button.addEventListener('click', function() {
            const faqId = this.getAttribute('data-id');
            
            fetch(baseUrl + 'admin/faqGet/' + faqId, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    const faq = data.data;
                    document.getElementById('edit_faq_id').value = faq.id;
                    document.getElementById('edit_question').value = faq.question;
                    document.getElementById('edit_answer').value = faq.answer;
                    document.getElementById('edit_category').value = faq.category;
                } else {
                    showAlert(data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Gagal mengambil data FAQ: ' + error.message, 'danger');
            });
        });
    });

    // Edit FAQ Form Submit - PERBAIKAN UTAMA ADA DI SINI
    document.getElementById('editFaqForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const faqId = document.getElementById('edit_faq_id').value;
        
        // PERBAIKI URL - sesuaikan dengan method di controller
        fetch(baseUrl + 'admin/faqUpdate/' + faqId, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                showAlert(data.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('editFaqModal')).hide();
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showAlert(data.message, 'danger');
                if (data.errors) {
                    console.log('Validation errors:', data.errors);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Terjadi kesalahan sistem: ' + error.message, 'danger');
        });
    });

    // Delete FAQ buttons
    document.querySelectorAll('.delete-faq-btn').forEach(button => {
        button.addEventListener('click', function() {
            const faqId = this.getAttribute('data-id');
            
            if (confirm('Apakah Anda yakin ingin menghapus FAQ ini? Tindakan ini tidak dapat dibatalkan.')) {
                fetch(baseUrl + 'admin/faqDelete/' + faqId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        showAlert(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showAlert(data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Terjadi kesalahan sistem: ' + error.message, 'danger');
                });
            }
        });
    });
});
    </script>
</body>
</html>