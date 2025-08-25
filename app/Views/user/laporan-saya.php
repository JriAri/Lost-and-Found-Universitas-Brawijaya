<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - UB Lost and Found</title>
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
        
        .page-header {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .report-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .report-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .report-body {
            padding: 20px;
            display: flex;
        }
        
        .report-image {
            width: 120px;
            height: 120px;
            border-radius: 5px;
            object-fit: cover;
            margin-right: 20px;
        }
        
        .report-footer {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            background-color: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .badge-draft {
            background-color: #6c757d;
        }
        
        .badge-pending {
            background-color: #ffc107;
        }
        
        .badge-verified {
            background-color: #17a2b8;
        }
        
        .badge-returned {
            background-color: #20c997;
        }
        
        .badge-cancelled {
            background-color: #dc3545;
        }
        
        .badge-lost {
            background-color: #dc3545;
        }
        
        .badge-found {
            background-color: #28a745;
        }
        
        .report-info h5 {
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .report-info p {
            margin-bottom: 5px;
            color: #6c757d;
        }
        
        .filters {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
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

        .modal-body p {
            color: #dc3545;
            font-weight: 500;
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
            
            .report-body {
                flex-direction: column;
            }
            
            .report-image {
                width: 100%;
                height: 180px;
                margin-right: 0;
                margin-bottom: 15px;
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
            <a href="<?= base_url('user/laporan-kehilangan') ?>"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
            <a href="<?= base_url('user/laporan-temuan') ?>"><i class="bi bi-box-seam"></i> <span>Laporan Temuan</span></a>
            <a href="<?= base_url('user/laporan-saya') ?>" class="active"><i class="bi bi-journal-text"></i> <span>Laporan Saya</span></a>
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
            <h4>Laporan Saya</h4>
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
                            <li><a class="dropdown-item">Tidak ada notifikasi baru</a></li>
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
        
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2>Laporan Saya</h2>
                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success mt-2">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger mt-2">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="filters">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="form-label">Jenis Laporan</label>
                    <select class="form-select" id="filter-type">
                        <option selected value="all">Semua</option>
                        <option value="lost">Kehilangan</option>
                        <option value="found">Temuan</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="filter-status">
                        <option selected value="all">Semua</option>
                        <option value="draft">Draft</option>
                        <option value="pending">Pending</option>
                        <option value="verified">Terverifikasi</option>
                        <option value="returned">Dikembalikan</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Urutkan</label>
                    <select class="form-select" id="filter-sort">
                        <option selected value="newest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-8 mb-3 mb-md-0">
                    <div class="input-group">
                        <input type="text" class="form-control" id="search-input" placeholder="Cari berdasarkan nama barang, lokasi, atau deskripsi...">
                        <button class="btn btn-outline-secondary" type="button" id="search-button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-outline-secondary w-100" id="reset-filter">
                        <i class="bi bi-funnel me-1"></i> Reset Filter
                    </button>
                </div>
            </div>
        </div>
        
        <div class="report-list">
            <?php if(empty($reports)): ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle me-2"></i>Anda belum memiliki laporan. 
                    <a href="<?= base_url('user/buat-laporan-kehilangan') ?>" class="alert-link">Buat laporan kehilangan</a> atau 
                    <a href="<?= base_url('user/buat-laporan-temuan') ?>" class="alert-link">laporan temuan</a>.
                </div>
            <?php else: ?>
                <?php foreach($reports as $report): ?>
                    <div class="report-card report-item" 
                         data-type="<?= $report['report_type'] ?>" 
                         data-status="<?= $report['status'] ?>">
                        <div class="report-header">
                            <div>
                                <span class="badge badge-<?= $report['report_type'] ?>">
                                    <?= $report['report_type'] == 'lost' ? 'Kehilangan' : 'Temuan' ?>
                                </span>
                                <span class="badge badge-<?= $report['status'] ?>">
                                    <?php
                                    switch($report['status']) {
                                        case 'draft': echo 'Draft'; break;
                                        case 'pending': echo 'Pending'; break;
                                        case 'verified': echo 'Terverifikasi'; break;
                                        case 'returned': echo 'Dikembalikan'; break;
                                        case 'cancelled': echo 'Dibatalkan'; break;
                                        default: echo ucfirst($report['status']);
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php 
                                    $viewUrl = $report['report_type'] == 'lost' 
                                        ? base_url('user/view-lost-item/' . $report['id'])
                                        : base_url('user/view-found-item/' . $report['id']);
                                    
                                    $messageUrl = $report['status'] != 'draft'
                                        ? base_url('user/messages/' . $report['report_type'] . '/' . $report['id'])
                                        : '#';
                                    
                                    $cancelUrl = $report['status'] != 'resolved' && $report['status'] != 'cancelled'
                                        ? ($report['report_type'] == 'lost' 
                                            ? base_url('user/cancelLostReport/' . $report['id'])
                                            : base_url('user/cancelFoundReport/' . $report['id']))
                                        : '#';
                                    ?>
                                    
                                    <li><a class="dropdown-item" href="<?= $viewUrl ?>"><i class="bi bi-eye me-2"></i>Lihat Detail</a></li>
                                    
                                    <?php if($report['status'] != 'draft'): ?>
                                        <li><a class="dropdown-item" href="<?= $messageUrl ?>"><i class="bi bi-chat-dots me-2"></i>Lihat Pesan</a></li>
                                    <?php endif; ?>
                                    
                                    <li><hr class="dropdown-divider"></li>
                                    
                                    <?php if($report['status'] != 'resolved' && $report['status'] != 'cancelled'): ?>
                                        <li>
                                            <a class="dropdown-item text-danger cancel-report" href="<?= $cancelUrl ?>" 
                                            data-bs-toggle="modal" data-bs-target="#cancelConfirmModal" 
                                            data-id="<?= $report['id'] ?>" 
                                            data-type="<?= $report['report_type'] ?>"
                                            data-url="<?= $cancelUrl ?>">
                                                <i class="bi bi-trash me-2"></i>Hapus Laporan
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="report-body">
                            <?php 
                            $imagePath = $report['report_type'] == 'lost' 
                                ? base_url('uploads/lost_items/' . $report['image'])
                                : base_url('uploads/found_items/' . $report['image']);
                            ?>
                            <img src="<?= $imagePath ?>" alt="Item Image" class="report-image">
                            <div class="report-info">
                                <h5><?= esc($report['item_name']) ?></h5>
                                <p><i class="bi bi-geo-alt me-2"></i><?= esc($report['location_name']) ?> <?= !empty($report['location_detail']) ? '(' . esc($report['location_detail']) . ')' : '' ?></p>
                                
                                <?php if($report['report_type'] == 'lost'): ?>
                                    <p><i class="bi bi-calendar-event me-2"></i>Hilang pada: <?= date('d F Y, H:i', strtotime($report['lost_date'])) ?> WIB</p>
                                <?php else: ?>
                                    <p><i class="bi bi-calendar-event me-2"></i>Ditemukan pada: <?= date('d F Y, H:i', strtotime($report['found_date'])) ?> WIB</p>
                                <?php endif; ?>
                                
                                <p><i class="bi bi-card-text me-2"></i><?= substr(esc($report['description']), 0, 100) . (strlen($report['description']) > 100 ? '...' : '') ?></p>
                                
                                <?php if(!empty($report['category_name'])): ?>
                                    <div class="mt-2">
                                        <span class="badge bg-secondary me-1"><?= esc($report['category_name']) ?></span>
                                        <?php if(!empty($report['tags'])): ?>
                                            <?php $tags = explode(',', $report['tags']); ?>
                                            <?php foreach($tags as $tag): ?>
                                                <span class="badge bg-secondary me-1"><?= trim(esc($tag)) ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="report-footer">
                            <small class="text-muted">Dilaporkan: <?= date('d F Y, H:i', strtotime($report['created_at'])) ?> WIB</small>
                            <div>
                                <a href="<?= $viewUrl ?>" class="btn btn-sm btn-outline-primary me-1">Lihat Detail</a>
                                
                                <?php if($report['status'] == 'verified'): ?>
                                    <?php 
                                    $markResolvedUrl = base_url('user/mark-resolved/' . $report['report_type'] . '/' . $report['id']);
                                    ?>
                                    <a href="<?= $markResolvedUrl ?>" class="btn btn-sm btn-outline-success">Tandai Dikembalikan</a>
                                <?php elseif($report['status'] == 'draft'): ?>
                                    <?php 
                                    $submitUrl = $report['report_type'] == 'lost' 
                                        ? base_url('user/submit-lost-draft/' . $report['id'])
                                        : base_url('user/submit-found-draft/' . $report['id']);
                                    ?>
                                    <a href="<?= $submitUrl ?>" class="btn btn-sm btn-primary">Kirim Laporan</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if(isset($pagination) && $pagination['total_pages'] > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php if($pagination['has_prev']): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>">Sebelumnya</a>
                        </li>
                    <?php endif; ?>
                    
                    <?php 
                    $start = max(1, $pagination['current_page'] - 2);
                    $end = min($pagination['total_pages'], $pagination['current_page'] + 2);
                    
                    if($start > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page=1">1</a></li>
                        <?php if($start > 2): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for($i = $start; $i <= $end; $i++): ?>
                        <li class="page-item <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if($end < $pagination['total_pages']): ?>
                        <?php if($end < $pagination['total_pages'] - 1): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                        <li class="page-item"><a class="page-link" href="?page=<?= $pagination['total_pages'] ?>"><?= $pagination['total_pages'] ?></a></li>
                    <?php endif; ?>
                    
                    <?php if($pagination['has_next']): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>">Selanjutnya</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <div class="text-center text-muted mt-2">
                Menampilkan <?= (($pagination['current_page'] - 1) * $pagination['per_page']) + 1 ?> - 
                <?= min($pagination['current_page'] * $pagination['per_page'], $pagination['total_items']) ?> 
                dari <?= $pagination['total_items'] ?> laporan
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                }
                const activeLink = document.querySelector('.sidebar-menu a.active');
                if (activeLink) {
                    activeLink.classList.remove('active');
                }
                this.classList.add('active');
            });
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const filterType = document.getElementById('filter-type');
            const filterStatus = document.getElementById('filter-status');
            const filterSort = document.getElementById('filter-sort');
            const searchInput = document.getElementById('search-input');
            const searchButton = document.getElementById('search-button');
            const resetButton = document.getElementById('reset-filter');
            const reportItems = document.querySelectorAll('.report-item');
            const cancelButtons = document.querySelectorAll('.cancel-report');
            const confirmCancelBtn = document.getElementById('confirmCancelBtn');
            
            function applyFilters() {
                const typeValue = filterType.value;
                const statusValue = filterStatus.value;
                const searchValue = searchInput.value.toLowerCase();
                
                reportItems.forEach(item => {
                    const itemType = item.getAttribute('data-type');
                    const itemStatus = item.getAttribute('data-status');
                    const itemContent = item.textContent.toLowerCase();
                    
                    const typeMatch = typeValue === 'all' || itemType === typeValue;
                    const statusMatch = statusValue === 'all' || itemStatus === statusValue;
                    const searchMatch = searchValue === '' || itemContent.includes(searchValue);
                    
                    if (typeMatch && statusMatch && searchMatch) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }
            
            function resetFilters() {
                filterType.value = 'all';
                filterStatus.value = 'all';
                filterSort.value = 'newest';
                searchInput.value = '';
                reportItems.forEach(item => item.style.display = '');
            }
            
            function sortItems() {
                const sortValue = filterSort.value;
                const reportList = document.querySelector('.report-list');
                const items = Array.from(reportItems);
                
                items.sort((a, b) => {
                    const dateA = new Date(a.querySelector('.text-muted').textContent.replace('Dilaporkan: ', '').replace(' WIB', ''));
                    const dateB = new Date(b.querySelector('.text-muted').textContent.replace('Dilaporkan: ', '').replace(' WIB', ''));
                    
                    return sortValue === 'newest' ? dateB - dateA : dateA - dateB;
                });
                
                items.forEach(item => reportList.appendChild(item));
            }
            
            filterType.addEventListener('change', applyFilters);
            filterStatus.addEventListener('change', applyFilters);
            searchButton.addEventListener('click', applyFilters);
            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    applyFilters();
                }
            });
            resetButton.addEventListener('click', resetFilters);
            filterSort.addEventListener('change', sortItems);

            cancelButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const cancelUrl = this.getAttribute('data-url');
                    confirmCancelBtn.setAttribute('href', cancelUrl);
                });
            });
        });
    </script>

    <div class="modal fade" id="cancelConfirmModal" tabindex="-1" aria-labelledby="cancelConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cancelConfirmModalLabel">Konfirmasi Penghapusan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><i class="bi bi-exclamation-triangle me-2"></i>Apakah Anda yakin ingin menghapus laporan ini dari sistem? Tindakan ini tidak dapat dibatalkan dan semua data akan dihapus secara permanen.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="#" class="btn btn-danger" id="confirmCancelBtn">Ya, Hapus Laporan</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>