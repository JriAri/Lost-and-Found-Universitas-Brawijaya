<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Percakapan - UB Lost and Found</title>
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
        
        .conversation-header {
            background-color: white;
            border-radius: 10px 10px 0 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 15px;
            border-bottom: 1px solid #f1f1f1;
        }
        
        .message-container {
            background-color: white;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            height: calc(100vh - 300px);
            overflow-y: auto;
            padding: 20px;
        }
        
        .message {
            display: flex;
            margin-bottom: 15px;
        }
        
        .message.outgoing {
            justify-content: flex-end;
        }
        
        .message-content {
            max-width: 70%;
            border-radius: 10px;
            padding: 10px 15px;
            position: relative;
        }
        
        .message.incoming .message-content {
            background-color: #f1f1f1;
            color: #333;
        }
        
        .message.outgoing .message-content {
            background-color: #1e4b7e;
            color: white;
        }
        
        .message-time {
            font-size: 0.7rem;
            margin-top: 5px;
            color: #6c757d;
            text-align: right;
        }
        
        .message-attachment {
            margin-top: 8px;
        }
        
        .message-attachment img {
            max-width: 200px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .message-attachment img:hover {
            transform: scale(1.02);
        }
        
        .message-form {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 15px;
            margin-top: 20px;
        }
        
        .message-form textarea {
            resize: none;
            border-radius: 20px;
        }
        
        .message-form .btn {
            border-radius: 20px;
        }
        
        .attachment-input {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        
        .attachment-input input[type=file] {
            position: absolute;
            left: -9999px;
        }
        
        .attachment-preview {
            margin-top: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
            display: none;
        }
        
        .attachment-preview img {
            max-width: 100px;
            border-radius: 4px;
        }
        
        .attachment-remove {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            position: absolute;
            top: -5px;
            right: -5px;
            cursor: pointer;
        }
        
        .image-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
        }
        
        .image-modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            position: relative;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .image-modal-close {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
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
            <a href="/user/dashboard"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
            <a href="/user/laporan-kehilangan"><i class="bi bi-search"></i> <span>Laporan Kehilangan</span></a>
            <a href="/user/laporan-temuan"><i class="bi bi-box-seam"></i> <span>Laporan Temuan</span></a>
            <a href="/user/laporan-saya"><i class="bi bi-journal-text"></i> <span>Laporan Saya</span></a>
            <a href="/user/messages" class="active"><i class="bi bi-chat-dots"></i> <span>Pesan</span>
                <?php if(isset($unread_messages) && $unread_messages > 0): ?>
                    <span class="badge rounded-pill bg-danger ms-1"><?= $unread_messages ?></span>
                <?php endif; ?>
            </a>
            <a href="/user/notifikasi"><i class="bi bi-bell"></i> <span>Notifikasi</span></a>
            <a href="/user/bantuan"><i class="bi bi-question-circle"></i> <span>Bantuan</span></a>
            <a href="/logout"><i class="bi bi-box-arrow-right"></i> <span>Keluar</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <div class="d-flex align-items-center">
                <a href="<?= site_url('user/messages') ?>" class="btn btn-light me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h4 class="mb-0">Percakapan</h4>
            </div>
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
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Keluar</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="conversation-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5><?= $other_user['name'] ?></h5>
                    <div class="text-muted small"><?= $conversation['subject'] ?></div>
                </div>
            </div>
        </div>
        
        <div class="message-container" id="message-container">
            <?php if(isset($messages) && !empty($messages)): ?>
                <?php foreach($messages as $message): ?>
                    <?php 
                        $isOutgoing = ($message['sender_id'] == session()->get('user_id'));
                        $messageClass = $isOutgoing ? 'outgoing' : 'incoming';
                        $messageTime = date('d M Y H:i', strtotime($message['created_at']));
                    ?>
                    <div class="message <?= $messageClass ?>">
                        <div class="message-content">
                            <?php if(!empty($message['message'])): ?>
                                <div><?= nl2br(esc($message['message'])) ?></div>
                            <?php endif; ?>
                            
                            <?php if(isset($message['attachment_path']) && !empty($message['attachment_path'])): ?>
                                <div class="message-attachment">
                                    <?php if($message['attachment_type'] == 'image'): ?>
                                        <img src="<?= base_url($message['attachment_path']) ?>" 
                                             alt="Attachment" 
                                             onclick="openImageModal(this.src)"
                                             loading="lazy">
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="message-time"><?= $messageTime ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-muted p-5">
                    <i class="bi bi-chat-text fs-1 mb-3"></i>
                    <p>Belum ada pesan. Mulai percakapan sekarang.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="message-form">
            <form action="<?= site_url('user/messages/reply') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="conversation_id" value="<?= $conversation['id'] ?>">
                <input type="hidden" name="recipient_id" value="<?= $other_user['id'] ?>">
                
                <div class="attachment-preview" id="attachmentPreview">
                    <div class="d-flex align-items-center">
                        <img id="previewImage" src="" alt="Preview">
                        <div class="ms-3">
                            <small class="text-muted">Foto akan dikirim</small>
                            <button type="button" class="attachment-remove" onclick="removeAttachment()">×</button>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <textarea class="form-control" name="message" rows="3" placeholder="Tulis pesan..."></textarea>
                </div>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div class="attachment-input">
                        <label for="attachment" class="btn btn-outline-secondary">
                            <i class="bi bi-plus-circle"></i> Foto
                        </label>
                        <input type="file" 
                               id="attachment" 
                               name="attachment" 
                               accept="image/*" 
                               onchange="previewAttachment(this)">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="imageModal" class="image-modal" onclick="closeImageModal()">
        <span class="image-modal-close">&times;</span>
        <img class="image-modal-content" id="modalImage">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function scrollToBottom() {
            const messageContainer = document.getElementById('message-container');
            messageContainer.scrollTop = messageContainer.scrollHeight;
        }
        
        function previewAttachment(input) {
            const preview = document.getElementById('attachmentPreview');
            const previewImage = document.getElementById('previewImage');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function removeAttachment() {
            const input = document.getElementById('attachment');
            const preview = document.getElementById('attachmentPreview');
            
            input.value = '';
            preview.style.display = 'none';
        }
        
        function openImageModal(src) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            
            modal.style.display = 'block';
            modalImage.src = src;
        }
        
        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.style.display = 'none';
        }
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });
        
        window.onload = function() {
            scrollToBottom();
        };
        
        document.getElementById('attachment').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 5MB.');
                    e.target.value = '';
                    return;
                }
                
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
                    e.target.value = '';
                    return;
                }
            }
        });
    </script>
</body>
</html>