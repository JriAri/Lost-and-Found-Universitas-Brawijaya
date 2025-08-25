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
        
        .badge-lost {
            background-color: #dc3545;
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

        .status-pending {
            background-color: #ffc107;
            color: #212529;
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
            <a href="<?= base_url('user/dashboard') ?>" ><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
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
            <h4>Laporan Kehilangan</h4>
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
                                    <a class="dropdown-item notification-item" href="<?= site_url('user/notifikasi/'.$notification['id']) ?>">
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
                        <li><a class="dropdown-item text-center" href="<?= site_url('user/notifikasi') ?>">Lihat semua notifikasi</a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-4"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= site_url('user/laporan-saya') ?>">Laporan Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Keluar</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="search-filter-section">
            <form action="<?= site_url('user/laporan-kehilangan') ?>" method="get">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>" placeholder="Cari barang hilang...">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end">
                            <select class="form-select me-2" style="max-width: 200px;" name="category">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $id => $name): ?>
                                    <option value="<?= $id ?>" <?= (isset($_GET['category']) && $_GET['category'] == $id) ? 'selected' : '' ?>>
                                        <?= $name ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <select class="form-select" style="max-width: 200px;" name="location">
                                <option value="">Semua Lokasi</option>
                                <?php foreach ($locations as $id => $name): ?>
                                    <option value="<?= $id ?>" <?= (isset($_GET['location']) && $_GET['location'] == $id) ? 'selected' : '' ?>>
                                        <?= $name ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Daftar Barang Hilang</h5>
            <a href="<?= site_url('user/buat-laporan-kehilangan') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Laporan Kehilangan
            </a>
        </div>
        
        <div class="row">
            <?php if (isset($lost_items) && count($lost_items) > 0): ?>
                <?php foreach ($lost_items as $item): ?>
                    <div class="col-md-4 col-sm-6" onclick="showDetail('<?= $item['id'] ?>')">
                        <div class="list-item">
                            <?php if (isset($item['image']) && $item['image']): ?>
                                <img src="<?= base_url('uploads/lost_items/' . $item['image']) ?>" alt="<?= $item['item_name'] ?>">
                            <?php else: ?>
                                <img src="<?= base_url('assets/img/placeholder.jpg') ?>" alt="Image Placeholder">
                            <?php endif; ?>
                            <div class="list-item-info">
                                <h5><?= $item['item_name'] ?></h5>
                                <p><i class="bi bi-geo-alt"></i> <?= $item['location_name'] ?></p>
                                <small class="text-muted">Hilang: <?= date('d F Y', strtotime($item['lost_date'])) ?></small>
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
                        Tidak ada laporan kehilangan yang dilaporkan.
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
                        <p><strong>Lokasi Hilang:</strong> <span id="detailLocation"></span></p>
                        <p><strong>Detail Lokasi:</strong> <span id="detailLocationDetail"></span></p>
                        <p><strong>Tanggal Hilang:</strong> <span id="detailDate"></span></p>
                        <p><strong>Dilaporkan Oleh:</strong> <span id="detailReporter"></span></p>
                    </div>
                    
                    <div class="mb-4">
                        <h5>Deskripsi</h5>
                        <p id="detailDescription"></p>
                    </div>
                    
                    <button class="btn btn-primary w-100" id="contactButton">
                        <i class="bi bi-chat-dots"></i> Hubungi Pelapor
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const lostItems = <?= json_encode(isset($lost_items) ? $lost_items : []) ?>;
        
        function showDetail(itemId) {
            fetch(`<?= site_url('user/get-lost-item-detail/') ?>${itemId}`)
                .then(response => response.json())
                .then(item => {
                    if (item) {
                        document.getElementById('detailTitle').textContent = item.item_name;
                        document.getElementById('detailCategory').textContent = item.category_name;
                        document.getElementById('detailLocation').textContent = item.location_name;
                        document.getElementById('detailLocationDetail').textContent = item.location_detail || '-';
                        document.getElementById('detailDate').textContent = new Date(item.lost_date).toLocaleDateString('id-ID', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        });
                        document.getElementById('detailReporter').textContent = item.user_name;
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
                            document.getElementById('detailImage').src = `<?= base_url('uploads/lost_items/') ?>/${item.image}`;
                        } else {
                            document.getElementById('detailImage').src = `<?= base_url('assets/img/placeholder.jpg') ?>`;
                        }
                        
                        const contactButton = document.getElementById('contactButton');
                        const userId = <?= session()->get('user_id') ?>;
                        
                        if (item.user_id === userId) {
                            contactButton.style.display = 'none';
                        } else {
                            contactButton.style.display = 'block';
                            contactButton.onclick = function() {
                                window.location.href = `<?= site_url('user/messages/create/') ?>${item.user_id}?subject=Laporan Kehilangan: ${item.item_name}`;
                            };
                        }
                        
                        document.getElementById('itemDetailModal').style.display = 'flex';
                    }
                })
                .catch(error => {
                    console.error('Error fetching item details:', error);
                    alert('Gagal memuat detail barang. Silakan coba lagi.');
                });
        }
        
        function closeDetail() {
            document.getElementById('itemDetailModal').style.display = 'none';
        }
        
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!e.currentTarget.href.includes('laporan-kehilangan')) {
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