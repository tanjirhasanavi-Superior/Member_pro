<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../functions/csrf.php';
require_once __DIR__ . '/../models/Notification.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$conn = getDB();
$notificationModel = new Notification($conn);
$userId = (int)$_SESSION['user_id'];
$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    echo json_encode(['status' => 'success', 'items' => $notificationModel->listForUser($userId)]);
    exit();
}

if ($action === 'mark_read' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF token']);
        exit();
    }

    $id = (int)($_POST['id'] ?? 0);
    $ok = $notificationModel->markRead($id, $userId);
    echo json_encode(['status' => $ok ? 'success' : 'error']);
    exit();
}

echo json_encode(['status' => 'error', 'message' => 'Unknown action']);
exit();
?>
