<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan - UB Lost and Found</title>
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
        
        .help-header {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .faq-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .category-section {
            margin-bottom: 30px;
        }
        
        .category-title {
            color: #1e4b7e;
            border-bottom: 2px solid #e7f1ff;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: #e7f1ff;
            color: #1e4b7e;
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0,0,0,.125);
        }
        
        .accordion-item {
            border-radius: 6px !important;
            overflow: hidden;
            margin-bottom: 10px;
            border: 1px solid #eee;
        }
        
        .search-faq {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .popular-faq {
            background-color: #e7f1ff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .popular-faq h5 {
            color: #1e4b7e;
            margin-bottom: 15px;
        }
        
        .popular-faq-item {
            padding: 10px 0;
            border-bottom: 1px solid rgba(30, 75, 126, 0.1);
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .popular-faq-item:hover {
            color: #1e4b7e;
        }
        
        .popular-faq-item:last-child {
            border-bottom: none;
        }
        
        .contact-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        
        .contact-card i {
            font-size: 48px;
            color: #1e4b7e;
            margin-bottom: 15px;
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
            <a href="<?= base_url('user/laporan-kehilangan') ?>"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
            <a href="<?= base_url('user/laporan-temuan') ?>"><i class="bi bi-box-seam"></i> <span>Laporan Temuan</span></a>
            <a href="<?= base_url('user/laporan-saya') ?>"><i class="bi bi-journal-text"></i> <span>Laporan Saya</span></a>
            <a href="<?= base_url('user/messages') ?>"><i class="bi bi-chat-dots"></i> <span>Pesan</span>
                <?php if(isset($unread_messages) && $unread_messages > 0): ?>
                    <span class="badge rounded-pill bg-danger ms-1"><?= $unread_messages ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= base_url('user/notifikasi') ?>"><i class="bi bi-bell"></i> <span>Notifikasi</span></a>
            <a href="<?= base_url('user/bantuan') ?>" class="active"><i class="bi bi-question-circle"></i> <span>Bantuan</span></a>
            <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> <span>Keluar</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h4>Bantuan</h4>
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
                            <li><p class="dropdown-item">Tidak ada notifikasi baru</p></li>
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
        
        <div class="help-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h1>Pusat Bantuan</h1>
                    <p class="lead">Temukan jawaban untuk pertanyaan umum tentang layanan UB Lost and Found</p>
                </div>
            </div>
        </div>
        
        <!-- Search FAQ Section -->
        <div class="search-faq">
            <h5 class="mb-3"><i class="bi bi-search me-2"></i>Cari Pertanyaan</h5>
            <div class="input-group">
                <input type="text" class="form-control" id="searchFaq" placeholder="Ketik kata kunci untuk mencari FAQ...">
                <button class="btn btn-outline-primary" type="button" id="searchButton">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
        
        <!-- Popular FAQ Section -->
        <?php if(isset($popularFaqs) && !empty($popularFaqs)): ?>
        <div class="popular-faq">
            <h5><i class="bi bi-star me-2"></i>FAQ Populer</h5>
            <?php foreach($popularFaqs as $faq): ?>
                <div class="popular-faq-item" data-faq-id="faq-<?= $faq['id'] ?>">
                    <i class="bi bi-chevron-right me-2"></i><?= esc($faq['question']) ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- FAQ by Category Section -->
        <div class="faq-container">
            <h3 class="mb-4">Pertanyaan Berdasarkan Kategori</h3>
            
            <?php if(isset($faqsByCategory) && !empty($faqsByCategory)): ?>
                <?php foreach($faqsByCategory as $categoryName => $faqs): ?>
                    <div class="category-section">
                        <h4 class="category-title"><?= esc($categoryName) ?></h4>
                        <div class="accordion" id="faqAccordion<?= str_replace(' ', '', $categoryName) ?>">
                            <?php foreach($faqs as $index => $faq): ?>
                                <div class="accordion-item" id="faq-<?= $faq['id'] ?>">
                                    <h2 class="accordion-header" id="heading<?= $faq['id'] ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $faq['id'] ?>" aria-expanded="false" aria-controls="collapse<?= $faq['id'] ?>">
                                            <?= esc($faq['question']) ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $faq['id'] ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $faq['id'] ?>" data-bs-parent="#faqAccordion<?= str_replace(' ', '', $categoryName) ?>">
                                        <div class="accordion-body">
                                            <?= $faq['answer'] ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-question-circle fs-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada FAQ yang tersedia</h5>
                    <p class="text-muted">Silakan hubungi admin untuk menambahkan FAQ.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="contact-card">
            <i class="bi bi-headset"></i>
            <h3>Butuh Bantuan Lebih Lanjut?</h3>
            <p class="mb-4">Jika Anda memiliki pertanyaan lain yang tidak terjawab di sini, silakan hubungi tim dukungan kami.</p>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-envelope fs-3 text-primary mb-3"></i>
                            <h5>Email</h5>
                            <p>lostandfound@ub.ac.id</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-telephone fs-3 text-primary mb-3"></i>
                            <h5>Telepon</h5>
                            <p>(0341) 123456</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-geo-alt fs-3 text-primary mb-3"></i>
                            <h5>Lokasi</h5>
                            <p>Gedung Rektorat Lt. 1, UB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar menu active state
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelector('.sidebar-menu a.active').classList.remove('active');
                this.classList.add('active');
            });
        });
        
        // Search FAQ functionality
        document.getElementById('searchButton').addEventListener('click', function() {
            searchFaq();
        });
        
        document.getElementById('searchFaq').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchFaq();
            }
        });
        
        function searchFaq() {
            const searchTerm = document.getElementById('searchFaq').value.toLowerCase().trim();
            const accordionItems = document.querySelectorAll('.accordion-item');
            
            if (searchTerm === '') {
                // Show all items
                accordionItems.forEach(item => {
                    item.style.display = 'block';
                });
                document.querySelectorAll('.category-section').forEach(section => {
                    section.style.display = 'block';
                });
                return;
            }
            
            let hasVisibleItems = false;
            
            accordionItems.forEach(item => {
                const question = item.querySelector('.accordion-button').textContent.toLowerCase();
                const answer = item.querySelector('.accordion-body').textContent.toLowerCase();
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                    hasVisibleItems = true;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Hide empty categories
            document.querySelectorAll('.category-section').forEach(section => {
                const visibleItems = section.querySelectorAll('.accordion-item[style="display: block;"]');
                section.style.display = visibleItems.length > 0 ? 'block' : 'none';
            });
            
            if (!hasVisibleItems) {
                // Show no results message
                showNoResultsMessage();
            } else {
                hideNoResultsMessage();
            }
        }
        
        function showNoResultsMessage() {
            let noResultsDiv = document.getElementById('noResultsMessage');
            if (!noResultsDiv) {
                noResultsDiv = document.createElement('div');
                noResultsDiv.id = 'noResultsMessage';
                noResultsDiv.className = 'text-center py-5';
                noResultsDiv.innerHTML = `
                    <i class="bi bi-search fs-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada hasil ditemukan</h5>
                    <p class="text-muted">Coba gunakan kata kunci yang berbeda atau hubungi tim dukungan kami.</p>
                `;
                document.querySelector('.faq-container').appendChild(noResultsDiv);
            }
            noResultsDiv.style.display = 'block';
        }
        
        function hideNoResultsMessage() {
            const noResultsDiv = document.getElementById('noResultsMessage');
            if (noResultsDiv) {
                noResultsDiv.style.display = 'none';
            }
        }
        
        // Popular FAQ click functionality
        document.querySelectorAll('.popular-faq-item').forEach(item => {
            item.addEventListener('click', function() {
                const faqId = this.getAttribute('data-faq-id');
                const targetElement = document.getElementById(faqId);
                
                if (targetElement) {
                    // Scroll to the FAQ item
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    
                    // Open the accordion
                    const collapseButton = targetElement.querySelector('.accordion-button');
                    const collapseElement = targetElement.querySelector('.accordion-collapse');
                    
                    if (collapseButton && collapseElement) {
                        if (collapseElement.classList.contains('show')) {
                            // Already open, just highlight
                            targetElement.style.backgroundColor = '#fff3cd';
                            setTimeout(() => {
                                targetElement.style.backgroundColor = '';
                            }, 2000);
                        } else {
                            // Open the accordion
                            collapseButton.click();
                            setTimeout(() => {
                                targetElement.style.backgroundColor = '#fff3cd';
                                setTimeout(() => {
                                    targetElement.style.backgroundColor = '';
                                }, 2000);
                            }, 300);
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>