<?php
// Change this only if your folder name is not "member" inside htdocs.
if (!defined('BASE_URL')) {
    define('BASE_URL', '/member');
}

if (!defined('APP_NAME')) {
    define('APP_NAME', 'Member Project Dashboard');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect_to($path) {
    header('Location: ' . BASE_URL . $path);
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect_to('/views/auth/login.php');
    }
}
?>
