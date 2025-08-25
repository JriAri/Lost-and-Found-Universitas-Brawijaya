<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - UB Lost and Found</title>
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
        
        .notification-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .notification-tabs {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        
        .notification-tabs .nav-link {
            border: none;
            color: #495057;
            font-weight: 500;
            padding: 15px 20px;
            border-radius: 0;
        }
        
        .notification-tabs .nav-link.active {
            color: #1e4b7e;
            background-color: white;
            border-bottom: 3px solid #1e4b7e;
        }
        
        .notification-item {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            transition: all 0.3s;
        }
        
        .notification-item:hover {
            background-color: #f8f9fa;
        }
        
        .notification-item.unread {
            border-left: 4px solid #1e4b7e;
        }
        
        .notification-item.unread .notification-title {
            font-weight: 600;
        }
        
        .notification-time {
            color: #6c757d;
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .notification-title {
            margin-bottom: 5px;
            font-size: 16px;
            color: #212529;
        }
        
        .notification-text {
            color: #6c757d;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .notification-actions a {
            font-size: 13px;
            margin-right: 15px;
            color: #1e4b7e;
            text-decoration: none;
        }
        
        .notification-actions a:hover {
            text-decoration: underline;
        }
        
        .notification-badge {
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 30px;
        }
        
        .badge-lost {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-found {
            background-color: #28a745;
            color: white;
        }
        
        .badge-info {
            background-color: #0dcaf0;
            color: white;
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
        
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }
        
        .empty-state i {
            font-size: 60px;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .empty-state h4 {
            color: #6c757d;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #adb5bd;
            max-width: 300px;
            margin: 0 auto;
        }
        
        .pagination {
            margin-top: 20px;
            justify-content: center;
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
            <a href="<?= base_url('user/notifikasi') ?>" class="active"><i class="bi bi-bell"></i> <span>Notifikasi</span></a>
            <a href="<?= base_url('user/bantuan') ?>"><i class="bi bi-question-circle"></i> <span>Bantuan</span></a>
            <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> <span>Keluar</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h4>Notifikasi</h4>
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
                        <?php if(isset($notifications) && count($notifications) > 0): ?>
                            <?php foreach($notifications as $notification): ?>
                                <li>
                                    <a class="dropdown-item notification-item" href="<?= site_url('user/notifikasi/view/'.$notification['id']) ?>">
                                        <small class="text-muted">
                                            <?= date('d M Y, H:i', strtotime($notification['created_at'])) ?>
                                        </small>
                                        <p class="mb-0"><?= $notification['message'] ?></p>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><p class="dropdown-item text-muted">Tidak ada notifikasi</p></li>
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
        
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3>Semua Notifikasi</h3>
                    <p class="text-muted">Anda memiliki <?= $notification_count ?? '0' ?> notifikasi yang belum dibaca</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="<?= site_url('user/markAllNotificationsRead') ?>" class="btn btn-outline-secondary me-2">
                        <i class="bi bi-check-all"></i> Tandai Semua Dibaca
                    </a>
                </div>
            </div>
        </div>

        <?php
        $unread_count = $notification_count ?? 0;
        $lost_count = 0;
        $found_count = 0;
        $system_count = 0;
        
        if(isset($notifications) && count($notifications) > 0) {
            foreach($notifications as $notif) {
                if(isset($notif['related_item_type'])) {
                    if($notif['related_item_type'] == 'lost') {
                        $lost_count++;
                    } elseif($notif['related_item_type'] == 'found') {
                        $found_count++;
                    } else {
                        $system_count++;
                    }
                } else {
                    $system_count++;
                }
            }
        }
        ?>

        <div class="notification-container">
            <ul class="nav nav-tabs notification-tabs">
                <li class="nav-item">
                    <a class="nav-link <?= (!isset($_GET['filter']) || $_GET['filter'] == '') ? 'active' : '' ?>" 
                       href="<?= site_url('user/notifikasi') ?>">Semua</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['filter']) && $_GET['filter'] == 'lost') ? 'active' : '' ?>" 
                       href="<?= site_url('user/notifikasi?filter=lost') ?>">
                       Kehilangan <?= $lost_count > 0 ? "<span class=\"badge bg-danger rounded-pill ms-1\">$lost_count</span>" : "" ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['filter']) && $_GET['filter'] == 'found') ? 'active' : '' ?>" 
                       href="<?= site_url('user/notifikasi?filter=found') ?>">
                       Temuan <?= $found_count > 0 ? "<span class=\"badge bg-success rounded-pill ms-1\">$found_count</span>" : "" ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($_GET['filter']) && $_GET['filter'] == 'system') ? 'active' : '' ?>" 
                       href="<?= site_url('user/notifikasi?filter=system') ?>">
                       Sistem <?= $system_count > 0 ? "<span class=\"badge bg-info rounded-pill ms-1\">$system_count</span>" : "" ?>
                    </a>
                </li>
            </ul>
            
            <div class="notification-list">
                <?php if(isset($notifications) && count($notifications) > 0): ?>
                    <?php foreach($notifications as $notification): ?>
                        <?php
                        $badge_class = 'badge-info';
                        $badge_text = 'Sistem';
                        
                        if(isset($notification['related_item_type'])) {
                            if($notification['related_item_type'] == 'lost') {
                                $badge_class = 'badge-lost';
                                $badge_text = 'Kehilangan';
                            } elseif($notification['related_item_type'] == 'found') {
                                $badge_class = 'badge-found';
                                $badge_text = 'Temuan';
                            }
                        }
                        
                        $time_ago = time_elapsed_string($notification['created_at']);
                        ?>
                        <div class="notification-item <?= $notification['is_read'] == 0 ? 'unread' : '' ?>">
                            <div class="notification-time"><?= $time_ago ?></div>
                            <div class="d-flex justify-content-between">
                                <h5 class="notification-title"><?= $notification['title'] ?></h5>
                                <span class="badge notification-badge <?= $badge_class ?>"><?= $badge_text ?></span>
                            </div>
                            <p class="notification-text"><?= $notification['message'] ?></p>
                            <div class="notification-actions">
                                <?php if(isset($notification['related_item_id']) && isset($notification['related_item_type'])): ?>
                                    <?php if($notification['related_item_type'] == 'lost'): ?>
                                        <a href="<?= site_url('user/view-lost-item/'.$notification['related_item_id']) ?>"><i class="bi bi-eye"></i> Lihat Laporan</a>
                                    <?php elseif($notification['related_item_type'] == 'found'): ?>
                                        <a href="<?= site_url('user/view-found-item/'.$notification['related_item_id']) ?>"><i class="bi bi-eye"></i> Lihat Laporan</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php if($notification['is_read'] == 0): ?>
                                    <a href="<?= site_url('user/markNotificationRead/'.$notification['id']) ?>"><i class="bi bi-check-circle"></i> Tandai Dibaca</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-bell-slash"></i>
                        <h4>Tidak Ada Notifikasi</h4>
                        <p>Saat ini Anda tidak memiliki notifikasi. Notifikasi akan muncul di sini ketika ada aktivitas terkait laporan Anda.</p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if(isset($pager)): ?>
                <?= $pager->links() ?>
            <?php else: ?>
                <?php if(isset($notifications) && count($notifications) > 0): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>