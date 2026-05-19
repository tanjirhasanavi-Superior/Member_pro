<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../functions/csrf.php';
require_once __DIR__ . '/../models/User.php';

require_login();

$conn = getDB();
$userModel = new User($conn);
$userId = (int)$_SESSION['user_id'];
$user = $userModel->getById($userId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        redirect_to('/views/member/profile.php?error=csrf');
    }

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') {
        redirect_to('/views/member/profile.php?error=name');
    }

    $profilePic = $user['profile_pic'] ?? null;

    if (!empty($_FILES['profile_pic']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/profile/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = mime_content_type($_FILES['profile_pic']['tmp_name']);

        if (!isset($allowed[$mime])) {
            redirect_to('/views/member/profile.php?error=image');
        }

        if ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            redirect_to('/views/member/profile.php?error=size');
        }

        $fileName = 'user_' . $userId . '_' . time() . '.' . $allowed[$mime];
        $target = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
            $profilePic = $fileName;
        }
    }

    $userModel->updateProfile($userId, $name, $phone, $profilePic);
    $_SESSION['user_name'] = $name;

    if (!empty($_POST['new_password'])) {
        $userModel->changePassword($userId, $_POST['new_password']);
    }

    redirect_to('/views/member/profile.php?success=1');
}

$csrfToken = generate_csrf_token();
?>
