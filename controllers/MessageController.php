<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../functions/csrf.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/User.php';

require_login();

$conn = getDB();
$userId = (int)$_SESSION['user_id'];
$messageModel = new Message($conn);
$userModel = new User($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        redirect_to('/controllers/MessageController.php?error=csrf');
    }

    $receiverId = (int)($_POST['receiver_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($receiverId > 0 && $message !== '') {
        $messageModel->send($userId, $receiverId, $message);
        redirect_to('/controllers/MessageController.php?success=1');
    }

    redirect_to('/controllers/MessageController.php?error=empty');
}

$users = $userModel->getAllExcept($userId);
$inbox = $messageModel->inbox($userId);
$sent = $messageModel->sent($userId);
$csrfToken = generate_csrf_token();

require_once __DIR__ . '/../views/member/messages.php';
?>
