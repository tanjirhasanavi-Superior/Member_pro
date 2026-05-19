<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white"><h5 class="fw-bold mb-0">Send Message</h5></div>
                <div class="card-body">
                    <?php if (isset($_GET['success'])): ?><div class="alert alert-success">Message sent.</div><?php endif; ?>
                    <?php if (isset($_GET['error'])): ?><div class="alert alert-danger">Message failed.</div><?php endif; ?>
                    <form method="POST" action="<?= BASE_URL ?>/controllers/MessageController.php">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <label class="form-label">Send To</label>
                        <select name="receiver_id" class="form-select mb-3" required>
                            <option value="">Select member</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int)$u['id'] ?>"><?= e($u['name']) ?> (<?= e($u['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control mb-3" rows="4" required></textarea>
                        <button class="btn btn-primary">Send</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white"><h5 class="fw-bold mb-0">Inbox</h5></div>
                <div class="card-body">
                    <?php if (count($inbox) > 0): ?>
                        <?php foreach ($inbox as $msg): ?>
                            <div class="message-box">
                                <b>From: <?= e($msg['sender_name']) ?></b>
                                <p class="mb-1"><?= e($msg['message']) ?></p>
                                <small><?= e($msg['created_at']) ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No inbox messages.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white"><h5 class="fw-bold mb-0">Sent</h5></div>
                <div class="card-body">
                    <?php if (count($sent) > 0): ?>
                        <?php foreach ($sent as $msg): ?>
                            <div class="message-box">
                                <b>To: <?= e($msg['receiver_name']) ?></b>
                                <p class="mb-1"><?= e($msg['message']) ?></p>
                                <small><?= e($msg['created_at']) ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No sent messages.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
