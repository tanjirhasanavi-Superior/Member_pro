<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../functions/csrf.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../models/Message.php';

require_login();

$conn = getDB();
$userId = (int)$_SESSION['user_id'];

$projectModel = new Project($conn);
$taskModel = new Task($conn);
$notificationModel = new Notification($conn);
$messageModel = new Message($conn);

$projects = $projectModel->getProjectsByMember($userId);
$tasks = $taskModel->getTasksByMember($userId);
$taskStats = $taskModel->countStatsByMember($userId);
$totalProjects = $projectModel->countByMember($userId);
$notifications = $notificationModel->listForUser($userId, 6);
$unreadNotifications = $notificationModel->countUnread($userId);
$inboxMessages = $messageModel->inbox($userId);
$csrfToken = generate_csrf_token();

require_once __DIR__ . '/../views/member/dashboard.php';
?>
