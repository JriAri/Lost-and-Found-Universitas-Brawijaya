<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Temuan - UB Lost and Found</title>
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
        
        .item-details {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .item-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        
        .item-info {
            padding: 20px;
        }
        
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .badge-found {
            background-color: #dc3545;
        }
        
        .badge-draft {
            background-color: #6c757d;
        }
        
        .badge-pending {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-verified {
            background-color: #17a2b8;
        }
        
        .badge-resolved {
            background-color: #28a745;
        }
        
        .badge-cancelled {
            background-color: #dc3545;
        }
        
        .item-actions {
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-top: 1px solid #eee;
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
        
        .similar-items {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-top: 20px;
        }
        
        .similar-item-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .similar-item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .similar-item-image {
            height: 150px;
            object-fit: cover;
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
            <a href="<?= base_url('user/laporan-kehilangan') ?>"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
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
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= site_url('user/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('user/laporan-saya') ?>">Laporan Saya</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Laporan Temuan</li>
                </ol>
            </nav>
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
                            <li><a class="dropdown-item">Tidak ada notifikasi baru</a></li>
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
                        <li><a class="dropdown-item" href="<?= site_url('user/profile') ?>">Profil Saya</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('user/laporan-saya') ?>">Laporan Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Keluar</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2>Detail Laporan Temuan</h2>
                    <p class="text-muted">Informasi lengkap mengenai barang yang ditemukan</p>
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
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="<?= site_url('user/laporan-saya') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <div class="item-details">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="<?= base_url('uploads/found_items/' . $item['image']) ?>" alt="<?= $item['item_name'] ?>" class="item-image">
                </div>
                <div class="col-md-7">
                    <div class="item-info">
                        <div class="item-header">
                            <div>
                                <h3><?= $item['item_name'] ?></h3>
                                <div class="mb-3">
                                    <span class="badge badge-found">Ditemukan</span>
                                    <span class="badge badge-<?= $item['status'] ?>">
                                        <?php
                                        switch($item['status']) {
                                            case 'draft': echo 'Draft'; break;
                                            case 'pending': echo 'Pending'; break;
                                            case 'verified': echo 'Terverifikasi'; break;
                                            case 'resolved': echo 'Selesai'; break;
                                            case 'cancelled': echo 'Dibatalkan'; break;
                                            default: echo ucfirst($item['status']);
                                        }
                                        ?>
                                    </span>
                                </div>
                            </div>
                            
                            <?php if($item['status'] != 'resolved' && $item['status'] != 'cancelled'): ?>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-gear"></i> Aksi
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <?php if($item['status'] == 'draft'): ?>
                                            <li><a class="dropdown-item" href="<?= site_url('user/submit-found-draft/' . $item['id']) ?>"><i class="bi bi-send me-2"></i> Kirim Laporan</a></li>
                                        <?php endif; ?>
                                        
                                        <?php if($item['status'] == 'verified'): ?>
                                            <li><a class="dropdown-item" href="<?= site_url('user/mark-resolved/found/' . $item['id']) ?>"><i class="bi bi-check-circle me-2"></i> Tandai Selesai</a></li>
                                        <?php endif; ?>
                                        
                                        <?php if($item['status'] != 'cancelled'): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#cancelConfirmModal">
                                                    <i class="bi bi-x-circle me-2"></i> Batalkan Laporan
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Kategori:</strong></p>
                                <p><?= $item['category_name'] ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Status:</strong></p>
                                <p>
                                    <?php
                                    switch($item['status']) {
                                        case 'draft': echo 'Draft (belum dikirim)'; break;
                                        case 'pending': echo 'Menunggu verifikasi admin'; break;
                                        case 'verified': echo 'Terverifikasi'; break;
                                        case 'resolved': echo 'Selesai'; break;
                                        case 'cancelled': echo 'Dibatalkan'; break;
                                        default: echo ucfirst($item['status']);
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Lokasi Ditemukan:</strong></p>
                                <p><?= $item['location_name'] ?> <?= !empty($item['location_detail']) ? '(' . $item['location_detail'] . ')' : '' ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Tanggal & Waktu Ditemukan:</strong></p>
                                <p><?= date('d F Y, H:i', strtotime($item['found_date'])) ?> WIB</p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Dilaporkan oleh:</strong></p>
                                <p><?= $item['user_name'] ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Dilaporkan pada:</strong></p>
                                <p><?= date('d F Y, H:i', strtotime($item['created_at'])) ?> WIB</p>
                            </div>
                        </div>
                        
                        <?php if(!empty($item['tags'])): ?>
                            <div class="mb-3">
                                <p class="mb-1"><strong>Tags:</strong></p>
                                <div>
                                    <?php $tags = explode(',', $item['tags']); ?>
                                    <?php foreach($tags as $tag): ?>
                                        <span class="badge bg-secondary me-1"><?= trim($tag) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <p class="mb-1"><strong>Deskripsi:</strong></p>
                            <p><?= nl2br($item['description']) ?></p>
                        </div>
                        
                        <?php if($item['status'] == 'resolved'): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle me-2"></i> Laporan ini telah ditandai selesai pada <?= date('d F Y, H:i', strtotime($item['resolved_at'])) ?> WIB
                            </div>
                        <?php elseif($item['status'] == 'cancelled'): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-x-circle me-2"></i> Laporan ini telah dibatalkan pada <?= date('d F Y, H:i', strtotime($item['cancelled_at'])) ?> WIB
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="item-actions">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <?php if($item['status'] != 'draft'): ?>
                                    <a href="<?= site_url('user/messages/found/' . $item['id']) ?>" class="btn btn-outline-primary">
                                        <i class="bi bi-chat-dots me-1"></i> Lihat Pesan
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div>
                                <?php if($item['status'] == 'draft'): ?>
                                    <a href="<?= site_url('user/submit-found-draft/' . $item['id']) ?>" class="btn btn-primary">
                                        <i class="bi bi-send me-1"></i> Kirim Laporan
                                    </a>
                                <?php elseif($item['status'] == 'verified'): ?>
                                    <a href="<?= site_url('user/mark-resolved/found/' . $item['id']) ?>" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i> Tandai Selesai
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if(isset($similar_items) && !empty($similar_items)): ?>
            <div class="similar-items">
                <h4 class="mb-4">Barang Temuan Serupa</h4>
                <div class="row">
                    <?php foreach($similar_items as $similar): ?>
                        <div class="col-md-3 mb-4">
                            <div class="similar-item-card">
                                <img src="<?= base_url('uploads/found_items/' . $similar['image']) ?>" alt="<?= $similar['item_name'] ?>" class="card-img-top similar-item-image">
                                <div class="card-body p-3">
                                    <h6 class="card-title"><?= $similar['item_name'] ?></h6>
                                    <p class="card-text small">
                                        <i class="bi bi-geo-alt me-1"></i> <?= $similar['location_name'] ?>
                                    </p>
                                    <p class="card-text small">
                                        <i class="bi bi-calendar-event me-1"></i> <?= date('d F Y', strtotime($similar['found_date'])) ?>
                                    </p>
                                    <a href="<?= site_url('user/view-found-item/' . $similar['id']) ?>" class="btn btn-sm btn-outline-primary w-100">
                                        <i class="bi bi-eye me-1"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="cancelConfirmModal" tabindex="-1" aria-labelledby="cancelConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cancelConfirmModalLabel">Konfirmasi Pembatalan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin membatalkan laporan ini? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="<?= site_url('user/cancelFoundReport/' . $item['id']) ?>" class="btn btn-danger">Ya, Batalkan Laporan</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>