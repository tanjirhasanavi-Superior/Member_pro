<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2 align-items-start">
                <div>
                    <h3 class="fw-bold mb-1"><?= e($project['name']) ?></h3>
                    <p class="text-muted mb-2"><?= e($project['description']) ?></p>
                    <span class="badge text-bg-primary">Role: <?= e($project['role']) ?></span>
                    <span class="badge text-bg-light">Status: <?= e($project['status']) ?></span>
                </div>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/controllers/DashboardController.php">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/task_board.php'; ?>
</div>

<script>
const csrfToken = <?= json_encode($csrfToken) ?>;

document.querySelectorAll('.task-status').forEach(function(selectBox) {
    selectBox.addEventListener('change', function() {
        const card = this.closest('.task-card');
        const formData = new FormData();
        formData.append('task_id', this.dataset.taskId);
        formData.append('status', this.value);
        formData.append('csrf_token', csrfToken);

        fetch('<?= BASE_URL ?>/controllers/TaskController.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    card.classList.add('task-updated');
                    setTimeout(() => card.classList.remove('task-updated'), 900);
                } else {
                    alert(data.message || 'Update failed');
                }
            })
            .catch(() => alert('Update failed'));
    });
});

document.querySelectorAll('.comment-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        formData.append('csrf_token', csrfToken);
        fetch('<?= BASE_URL ?>/controllers/CommentController.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') location.reload();
                else alert(data.message || 'Comment failed');
            })
            .catch(() => alert('Comment failed'));
    });
});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
