<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Kehilangan - UB Lost and Found</title>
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
            z-index: 1000;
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
        
        .form-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 20px;
        }
        
        .image-preview {
            width: 100%;
            height: 200px;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            cursor: pointer;
            overflow: hidden;
            position: relative;
        }
        
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        
        .preview-placeholder {
            text-align: center;
            color: #6c757d;
        }
        
        .preview-placeholder i {
            font-size: 48px;
            margin-bottom: 10px;
        }
        
        .form-label {
            font-weight: 500;
        }
        
        .required-field::after {
            content: "*";
            color: #dc3545;
            margin-left: 4px;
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
            <a href="<?= base_url('user/dashboard') ?>"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('user/laporan-kehilangan') ?>" class="active"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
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
            <h4>Buat Laporan Kehilangan</h4>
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
        
        <div class="form-container">
            <h5 class="mb-4">Informasi Barang Hilang</h5>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                <?php if ($errors = session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ((array)$errors as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <?= form_open_multipart(base_url('user/submit-kehilangan')) ?>
                <div class="mb-4">
                    <label class="form-label">Foto Barang</label>
                    <div class="image-preview" id="imagePreview">
                        <img src="" id="previewImg">
                        <div class="preview-placeholder">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <p>Klik untuk mengunggah foto barang</p>
                            <small class="text-muted">Format: JPG, PNG, JPEG (Max 5MB)</small>
                        </div>
                    </div>
                    <input type="file" id="imageInput" name="image" class="d-none" accept="image/*">
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="item_name" class="form-label required-field">Nama Barang</label>
                        <input type="text" class="form-control" id="item_name" name="item_name" placeholder="Contoh: Laptop Dell XPS 13" value="<?= old('item_name') ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label required-field">Kategori</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="" selected disabled>Pilih kategori</option>
                            <?php foreach ($categories as $id => $name): ?>
                                <?php if ($name === 'Lainnya'): ?>
                                    <option value="custom" <?= old('category') == 'custom' ? 'selected' : '' ?>><?= esc($name) ?></option>
                                <?php else: ?>
                                    <option value="<?= esc($id) ?>" <?= old('category') == $id ? 'selected' : '' ?>><?= esc($name) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3" id="customCategoryDiv" style="display: none;">
                        <label for="custom_category" class="form-label required-field">Kategori Lainnya</label>
                        <input type="text" class="form-control" id="custom_category" name="custom_category" placeholder="Masukkan kategori barang" value="<?= old('custom_category') ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="location" class="form-label required-field">Lokasi Kehilangan</label>
                        <select name="location_id" class="form-select" required>
                            <option value="" selected disabled>Pilih Lokasi</option>
                            <?php foreach ($locations as $id => $name): ?>
                                <option value="<?= esc($id) ?>" <?= old('location_id') == $id ? 'selected' : '' ?>><?= esc($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
              
                    <div class="col-md-6 mb-3">
                        <label for="lost_date" class="form-label required-field">Tanggal Kehilangan</label>
                        <input type="date" class="form-control" id="lost_date" name="lost_date" value="<?= old('lost_date') ?>" max="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="location_detail" class="form-label">Detail Lokasi</label>
                    <input type="text" class="form-control" id="location_detail" name="location_detail" placeholder="Contoh: Ruang laboratorium lantai 3" value="<?= old('location_detail') ?>">
                </div>
                
                <div class="mb-4">
                    <label for="description" class="form-label required-field">Deskripsi Barang</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Deskripsikan barang Anda secara detail, termasuk ciri khas, warna, merek, dll." required><?= old('description') ?></textarea>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('user/laporan-saya') ?>" class="btn btn-light">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Kirim Laporan
                    </button>
                </div>
            <?= form_close() ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const imagePreview = document.getElementById('imagePreview');
        const imageInput = document.getElementById('imageInput');
        const previewImg = document.getElementById('previewImg');
        const previewPlaceholder = document.querySelector('.preview-placeholder');
        
        imagePreview.addEventListener('click', function() {
            imageInput.click();
        });
        
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'block';
                    previewPlaceholder.style.display = 'none';
                }
                
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Set max date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('lost_date').setAttribute('max', today);
        
        // Handle custom category functionality
        const categorySelect = document.getElementById('category');
        const customCategoryDiv = document.getElementById('customCategoryDiv');
        const customCategoryInput = document.getElementById('custom_category');

        // Function to toggle custom category field
        function toggleCustomCategory() {
            if (categorySelect.value === 'custom') { // Ganti dari 'other' ke 'custom'
                customCategoryDiv.style.display = 'block';
                customCategoryInput.required = true;
            } else {
                customCategoryDiv.style.display = 'none';
                customCategoryInput.required = false;
                customCategoryInput.value = '';
            }
        }

        // Initial check on page load (for old input values)
        toggleCustomCategory();

        // Listen for category change
        categorySelect.addEventListener('change', toggleCustomCategory);
    });
    </script>
</body>
</html>