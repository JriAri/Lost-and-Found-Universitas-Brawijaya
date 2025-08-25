<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kehilangan - UB Lost and Found</title>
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
        
        .guest-info {
            background: linear-gradient(135deg, #1e4b7e, #2c6aa0);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .list-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s;
            margin-bottom: 20px;
            cursor: pointer;
        }
        
        .list-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .list-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        
        .list-item-info {
            padding: 15px;
        }
        
        .list-item-info h5 {
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .list-item-info p {
            margin-bottom: 5px;
            color: #6c757d;
            font-size: 14px;
        }
        
        .search-filter-section {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .badge-found {
            background-color: #198754;
        }
        
        .modal-detail {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }
        
        .modal-detail-content {
            background-color: white;
            border-radius: 10px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            padding: 30px;
        }
        
        .close-button {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            color: #6c757d;
        }
        
        .item-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .detail-item-info {
            margin-bottom: 20px;
        }
        
        .detail-item-info p {
            margin-bottom: 10px;
        }
        
        .status-badge {
            font-size: 14px;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        .status-active {
            background-color: #0d6efd;
            color: white;
        }

        .status-success {
            background-color: #198754;
            color: white;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            display: inline-block;
        }
        
        .login-prompt {
            background-color: #fff3cd;
            border: 1px solid #ffecb5;
            color: #664d03;
            padding: 15px;
            border-radius: 8px;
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
            <a href="<?= base_url('guest') ?>"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
            <a href="<?= base_url('guest/laporan-kehilangan') ?>"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
            <a href="<?= base_url('guest/laporan-temuan') ?>" class="active"><i class="bi bi-box-seam"></i> <span>Laporan Temuan</span></a>
            <a href="<?= base_url('auth/login') ?>"><i class="bi bi-box-arrow-in-right"></i> <span>Masuk</span></a>
            <a href="<?= base_url('auth/register') ?>"><i class="bi bi-person-plus"></i> <span>Daftar</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h4>Laporan Temuan</h4>
        </div>
        
        <div class="guest-info">
            <h5><i class="bi bi-info-circle me-2"></i>Mode Tamu</h5>
            <p class="mb-0">Anda sedang melihat laporan sebagai tamu. <a href="/auth/login" class="text-white text-decoration-underline">Masuk</a> untuk membuat laporan atau menghubungi pelapor.</p>
        </div>
        
        <div class="search-filter-section">
            <form action="/guest/laporan-temuan" method="get">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>" placeholder="Cari barang temuan...">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end">
                            <select class="form-select me-2" style="max-width: 200px;" name="category">
                                <option value="">Semua Kategori</option>
                                <?php if(isset($categories)): ?>
                                    <?php foreach ($categories as $id => $name): ?>
                                        <option value="<?= $id ?>" <?= (isset($_GET['category']) && $_GET['category'] == $id) ? 'selected' : '' ?>>
                                            <?= $name ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <select class="form-select" style="max-width: 200px;" name="location">
                                <option value="">Semua Lokasi</option>
                                <?php if(isset($locations)): ?>
                                    <?php foreach ($locations as $id => $name): ?>
                                        <option value="<?= $id ?>" <?= (isset($_GET['location']) && $_GET['location'] == $id) ? 'selected' : '' ?>>
                                            <?= $name ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Daftar Barang Temuan</h5>
            <span class="badge bg-secondary">Mode Tamu - Hanya Lihat</span>
        </div>
        
        <div class="row">
            <?php if (isset($found_items) && count($found_items) > 0): ?>
                <?php foreach ($found_items as $item): ?>
                    <div class="col-md-4 col-sm-6" onclick="showDetail('<?= $item['id'] ?>')">
                        <div class="list-item">
                            <?php if (isset($item['image']) && $item['image']): ?>
                                <img src="<?= base_url('uploads/lost_items/'.$item['image']) ?>" ?>" alt="<?= $item['item_name'] ?>">
                            <?php else: ?>
                                <img src="<?= base_url('assets/no-image.png') ?>" alt="Image Placeholder">
                            <?php endif; ?>
                            <div class="list-item-info">
                                <h5><?= $item['item_name'] ?></h5>
                                <p><i class="bi bi-geo-alt"></i> <?= $item['location_name'] ?></p>
                                <small class="text-muted">Ditemukan: <?= date('d F Y', strtotime($item['found_date'])) ?></small>
                                <small class="badge <?= $item['status'] == 'returned' ? 'bg-success' : 'bg-primary' ?> mt-1">
                                    <?= $item['status'] == 'returned' ? 'Ditemukan' : 'Terverifikasi' ?>
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Tidak ada laporan temuan yang diunggah.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (isset($pager)): ?>
            <?= $pager->links() ?>
        <?php endif; ?>
    </div>
    
    <div class="modal-detail" id="itemDetailModal">
        <div class="modal-detail-content">
            <button class="close-button" onclick="closeDetail()">
                <i class="bi bi-x-lg"></i>
            </button>
            
            <div class="row">
                <div class="col-md-6">
                    <img src="" alt="Item Image" class="item-image" id="detailImage">
                </div>
                <div class="col-md-6">
                    <h4 id="detailTitle"></h4>
                    <span class="status-badge" id="detailStatusBadge">
                        <span id="detailStatus"></span>
                    </span>
                    
                    <div class="detail-item-info">
                        <p><strong>Kategori:</strong> <span id="detailCategory"></span></p>
                        <p><strong>Lokasi Ditemukan:</strong> <span id="detailLocation"></span></p>
                        <p><strong>Detail Lokasi:</strong> <span id="detailLocationDetail"></span></p>
                        <p><strong>Tanggal Ditemukan:</strong> <span id="detailDate"></span></p>
                        <p><strong>Dilaporkan Oleh:</strong> <span id="detailReporter"></span></p>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Deskripsi</h5>
                        <p id="detailDescription"></p>
                    </div>
                    
                    <div class="login-prompt">
                        <p class="mb-2"><strong>Ingin menghubungi pelapor?</strong></p>
                        <p class="mb-3">Anda perlu masuk terlebih dahulu untuk dapat menghubungi pelapor barang ini.</p>
                        <a href="/auth/login" class="btn btn-primary me-2">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </a>
                        <a href="/auth/register" class="btn btn-outline-primary">
                            <i class="bi bi-person-plus"></i> Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const foundItems = <?= json_encode(isset($found_items) ? $found_items : []) ?>;
        const baseUrl = "<?= base_url() ?>";
        
        function showDetail(itemId) {
            const item = foundItems.find(i => i.id == itemId);
            if (item) {
                document.getElementById('detailTitle').textContent = item.item_name;
                document.getElementById('detailCategory').textContent = item.category_name;
                document.getElementById('detailLocation').textContent = item.location_name;
                document.getElementById('detailLocationDetail').textContent = item.location_detail || '-';
                document.getElementById('detailDate').textContent = new Date(item.found_date).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
                document.getElementById('detailReporter').textContent = item.user_name || 'Pengguna';
                document.getElementById('detailDescription').textContent = item.description;
                
                const status = item.status;
                let statusText = '';
                
                if (status === 'verified') {
                    statusText = 'Terverifikasi';
                    document.getElementById('detailStatusBadge').className = 'status-badge status-active';
                } else if (status === 'returned') {
                    statusText = 'Ditemukan';
                    document.getElementById('detailStatusBadge').className = 'status-badge status-success';
                }
                
                document.getElementById('detailStatus').textContent = statusText;
                
                if (item.image) {
                    document.getElementById('detailImage').src = `<?= base_url('uploads/lost_items/') ?>${item.image}`;
                } else {
                    document.getElementById('detailImage').src = `<?= base_url('assets/no-image.png') ?>`;
                }
                
                document.getElementById('itemDetailModal').style.display = 'flex';
            }
        }
        
        function closeDetail() {
            document.getElementById('itemDetailModal').style.display = 'none';
        }
        
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!e.currentTarget.href.includes('laporan-temuan')) {
                    document.querySelector('.sidebar-menu a.active').classList.remove('active');
                    this.classList.add('active');
                }
            });
        });
        
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('itemDetailModal');
            if (event.target === modal) {
                closeDetail();
            }
        });
    </script>
</body>
</html>