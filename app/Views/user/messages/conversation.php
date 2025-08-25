<?= $this->extend('user/layout/default') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <a href="<?= site_url('messages') ?>" class="btn btn-sm btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Semua Pesan
            </a>
            
            <?php if ($conversation): ?>
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0"><?= esc($conversation['subject']) ?></h5>
                            <small>Percakapan dengan <?= esc($other_user['name']) ?></small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="message-container" style="max-height: 500px; overflow-y: auto; margin-bottom: 20px;">
                            <?php if (!empty($messages)): ?>
                                <?php foreach ($messages as $message): ?>
                                    <?php $isCurrentUser = $message['sender_id'] == session()->get('user_id'); ?>
                                    <div class="message-bubble mb-3 <?= $isCurrentUser ? 'text-end' : '' ?>">
                                        <div class="d-inline-block p-3 rounded <?= $isCurrentUser ? 'bg-primary text-white' : 'bg-light' ?>" 
                                             style="max-width: 75%; text-align: left;">
                                            <?= nl2br(esc($message['message'])) ?>
                                            <div class="mt-1">
                                                <small class="<?= $isCurrentUser ? 'text-white-50' : 'text-muted' ?>">
                                                    <?= date('d M Y H:i', strtotime($message['created_at'])) ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-5">
                                    Belum ada pesan dalam percakapan ini.
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <form action="<?= site_url('messages/reply') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="conversation_id" value="<?= $conversation['id'] ?>">
                            <input type="hidden" name="recipient_id" value="<?= $other_user['id'] ?>">
                            
                            <div class="form-group mb-3">
                                <textarea name="message" class="form-control" rows="3" placeholder="Tulis pesan Anda..." required></textarea>
                            </div>
                            
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Kirim Pesan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    Percakapan tidak ditemukan atau Anda tidak memiliki akses.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>