<?php
$grouped = [
    'todo' => [],
    'in_progress' => [],
    'review' => [],
    'blocked' => [],
    'done' => []
];
foreach ($tasks as $task) {
    $grouped[$task['status']][] = $task;
}
$labels = [
    'todo' => 'To Do',
    'in_progress' => 'In Progress',
    'review' => 'Review',
    'blocked' => 'Blocked',
    'done' => 'Done'
];
?>
<div class="kanban-scroll">
    <div class="kanban-board">
        <?php foreach ($labels as $statusKey => $statusLabel): ?>
            <div class="kanban-column">
                <div class="kanban-title">
                    <span><?= e($statusLabel) ?></span>
                    <span class="badge text-bg-light"><?= count($grouped[$statusKey]) ?></span>
                </div>

                <?php if (count($grouped[$statusKey]) === 0): ?>
                    <div class="empty-task">No task</div>
                <?php endif; ?>

                <?php foreach ($grouped[$statusKey] as $task): ?>
                    <div class="task-card status-<?= e($task['status']) ?>">
                        <h6 class="fw-bold mb-1"><?= e($task['title']) ?></h6>
                        <p class="small text-muted mb-2"><?= e($task['description']) ?></p>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="badge text-bg-secondary"><?= e($task['priority']) ?></span>
                            <span><?= e($task['due_date'] ?: '-') ?></span>
                        </div>

                        <?php if ((int)$task['assigned_to'] === (int)$_SESSION['user_id']): ?>
                            <select class="form-select form-select-sm task-status mb-2" data-task-id="<?= (int)$task['id'] ?>">
                                <?php foreach ($labels as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= $task['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <div class="small text-muted mb-2">Assigned to: <?= e($task['assigned_name'] ?? 'Member') ?></div>
                        <?php endif; ?>

                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#comments<?= (int)$task['id'] ?>">Comments</button>
                        <div class="collapse mt-2" id="comments<?= (int)$task['id'] ?>">
                            <form class="comment-form mb-2">
                                <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
                                <textarea name="comment" class="form-control form-control-sm mb-2" placeholder="Write comment" required></textarea>
                                <button class="btn btn-primary btn-sm">Add</button>
                            </form>
                            <?php foreach (($commentsByTask[$task['id']] ?? []) as $comment): ?>
                                <div class="comment-box">
                                    <b><?= e($comment['user_name']) ?></b>
                                    <p class="mb-1"><?= e($comment['comment']) ?></p>
                                    <small><?= e($comment['created_at']) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
