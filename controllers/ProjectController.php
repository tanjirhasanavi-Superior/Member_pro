<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../functions/csrf.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/Comment.php';

require_login();

$conn = getDB();
$userId = (int)$_SESSION['user_id'];
$projectId = (int)($_GET['id'] ?? 0);

$projectModel = new Project($conn);
$taskModel = new Task($conn);
$commentModel = new Comment($conn);

$project = $projectModel->getProjectByIdForMember($projectId, $userId);

if (!$project) {
    http_response_code(404);
    die('Project not found or not assigned to you.');
}

$tasks = $taskModel->getTasksByProject($projectId, $userId);
$commentsByTask = [];

foreach ($tasks as $task) {
    $commentsByTask[$task['id']] = $commentModel->getByTask((int)$task['id']);
}

$csrfToken = generate_csrf_token();

require_once __DIR__ . '/../views/project/project_details.php';
?>
