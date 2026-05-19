<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="dashboard-hero mb-4">
        <div>
            <p class="mb-1 text-white-50">Welcome back</p>
            <h2 class="fw-bold mb-1"><?= e($_SESSION['user_name'] ?? 'Member') ?></h2>
            <p class="mb-0 text-white-50">Hello.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card blue"><i class="bi bi-folder2-open"></i><div><h3><?= $totalProjects ?></h3><p>Projects</p></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card purple"><i class="bi bi-list-task"></i><div><h3><?= $taskStats['total'] ?></h3><p>Total Tasks</p></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card orange"><i class="bi bi-hourglass-split"></i><div><h3><?= $taskStats['in_progress'] ?></h3><p>In Progress</p></div></div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card green"><i class="bi bi-check2-circle"></i><div><h3><?= $taskStats['done'] ?></h3><p>Done</p></div></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">My Projects</h5>
                    <span class="badge text-bg-primary"><?= count($projects) ?> assigned</span>
                </div>
                <div class="card-body">
                    <?php if (count($projects) > 0): ?>
                        <div class="row g-3">
                            <?php foreach ($projects as $project): ?>
                                <?php
                                    $total = (int)($project['total_tasks'] ?? 0);
                                    $done = (int)($project['done_tasks'] ?? 0);
                                    $percent = $total > 0 ? round(($done / $total) * 100) : 0;
                                ?>
                                <div class="col-md-6">
                                    <div class="feature-card h-100">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="fw-bold mb-1"><?= e($project['name']) ?></h5>
                                            <span class="badge rounded-pill text-bg-light"><?= e($project['role']) ?></span>
                                        </div>
                                        <p class="text-muted small mb-3"><?= e($project['description'] ?: 'No description') ?></p>
                                        <div class="progress mb-2" style="height: 8px;">
                                            <div class="progress-bar" style="width: <?= $percent ?>%"></div>
                                        </div>
                                        <div class="small text-muted mb-3"><?= $done ?> of <?= $total ?> tasks done</div>
                                        <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>/controllers/ProjectController.php?id=<?= (int)$project['id'] ?>">Open Project</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">No projects assigned to you.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">My Tasks</h5>
                    <span id="taskUpdateMsg" class="small"></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Task</th>
                                <th>Project</th>
                                <th>Priority</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($tasks) > 0): ?>
                            <?php foreach ($tasks as $task): ?>
                                <tr>
                                    <td><strong><?= e($task['title']) ?></strong><br><small class="text-muted"><?= e($task['description']) ?></small></td>
                                    <td><?= e($task['project_name']) ?></td>
                                    <td><span class="badge text-bg-secondary"><?= e($task['priority']) ?></span></td>
                                    <td><?= e($task['due_date'] ?: '-') ?></td>
                                    <td>
                                        <select class="form-select form-select-sm task-status" data-task-id="<?= (int)$task['id'] ?>">
                                            <?php foreach (['todo'=>'To Do','in_progress'=>'In Progress','review'=>'Review','blocked'=>'Blocked','done'=>'Done'] as $value => $label): ?>
                                                <option value="<?= $value ?>" <?= $task['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No tasks assigned to you.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Features After Login</h5>
                </div>
                <div class="card-body feature-list">
                    <a href="<?= BASE_URL ?>/controllers/DashboardController.php"><i class="bi bi-speedometer2"></i> Dashboard Overview</a>
                    <a href="#"><i class="bi bi-list-task"></i> Task Status Update</a>
                    <a href="<?= BASE_URL ?>/controllers/MessageController.php"><i class="bi bi-chat-dots"></i> Member Messages</a>
                    <a href="<?= BASE_URL ?>/views/member/profile.php"><i class="bi bi-person"></i> Profile Update</a>
                    <a href="#notifications"><i class="bi bi-bell"></i> Notifications <span class="badge text-bg-danger ms-1"><?= $unreadNotifications ?></span></a>
                </div>
            </div>

            <div class="card border-0 shadow-sm" id="notifications">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Notifications</h5>
                    <span class="badge text-bg-danger"><?= $unreadNotifications ?> unread</span>
                </div>
                <div class="card-body">
                    <?php if (count($notifications) > 0): ?>
                        <?php foreach ($notifications as $note): ?>
                            <div class="notification-item <?= !$note['is_read'] ? 'unread' : '' ?>">
                                <p class="mb-1"><?= e($note['message']) ?></p>
                                <small><?= e($note['created_at']) ?></small>
                                <?php if (!$note['is_read']): ?>
                                    <button class="btn btn-link btn-sm p-0 mark-read" data-id="<?= (int)$note['id'] ?>">Mark read</button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No notifications.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const csrfToken = <?= json_encode($csrfToken) ?>;

document.querySelectorAll('.task-status').forEach(function(selectBox) {
    selectBox.addEventListener('change', function() {
        const msg = document.getElementById('taskUpdateMsg');
        const formData = new FormData();
        formData.append('task_id', this.dataset.taskId);
        formData.append('status', this.value);
        formData.append('csrf_token', csrfToken);

        fetch('<?= BASE_URL ?>/controllers/TaskController.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            msg.textContent = data.message || '';
            msg.className = data.status === 'success' ? 'small text-success' : 'small text-danger';
        })
        .catch(() => {
            msg.textContent = 'Update failed';
            msg.className = 'small text-danger';
        });
    });
});

document.querySelectorAll('.mark-read').forEach(function(button) {
    button.addEventListener('click', function() {
        const formData = new FormData();
        formData.append('id', this.dataset.id);
        formData.append('csrf_token', csrfToken);

        fetch('<?= BASE_URL ?>/controllers/NotificationController.php?action=mark_read', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            }
        });
    });
});
</script>

<?php include __DIR__ . '/../partials/footer.php'; ?>
