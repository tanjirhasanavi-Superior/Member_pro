<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';

$conn = getDB();
$userModel = new User($conn);
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('/views/auth/login.php');
}

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = $userModel->findByEmail($email);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect_to('/controllers/DashboardController.php');
    }

    redirect_to('/views/auth/login.php?error=1');
}

if ($action === 'register') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        redirect_to('/views/auth/register.php?error=empty');
    }

    $ok = $userModel->create($name, $email, $phone, $password);

    if ($ok) {
        redirect_to('/views/auth/login.php?registered=1');
    }

    redirect_to('/views/auth/register.php?error=exists');
}

redirect_to('/views/auth/login.php');
?>
