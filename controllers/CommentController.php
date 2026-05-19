<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../functions/csrf.php';
require_once __DIR__ . '/../models/Comment.php';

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

$taskId = (int)($_POST['task_id'] ?? 0);
$commentText = trim($_POST['comment'] ?? '');

if ($taskId <= 0 || $commentText === '') {
    echo json_encode(['status' => 'error', 'message' => 'Comment cannot be empty']);
    exit();
}

$conn = getDB();
$commentModel = new Comment($conn);
$ok = $commentModel->add($taskId, (int)$_SESSION['user_id'], $commentText);

echo json_encode(['status' => $ok ? 'success' : 'error']);
exit();
?>
