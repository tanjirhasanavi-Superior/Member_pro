<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../functions/csrf.php';
require_once __DIR__ . '/../models/Task.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit();
}

$token = $_POST['csrf_token'] ?? '';
if (!verify_csrf_token($token)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF token']);
    exit();
}

$conn = getDB();
$taskModel = new Task($conn);

$taskId = (int)($_POST['task_id'] ?? 0);
$status = trim($_POST['status'] ?? '');
$userId = (int)$_SESSION['user_id'];

if ($taskId <= 0 || $status === '') {
    echo json_encode(['status' => 'error', 'message' => 'Missing data']);
    exit();
}

$ok = $taskModel->updateStatus($taskId, $status, $userId);

echo json_encode([
    'status' => $ok ? 'success' : 'error',
    'message' => $ok ? 'Task updated successfully' : 'Task update failed'
]);
exit();
?>
