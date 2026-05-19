<?php
require_once __DIR__ . '/config/app.php';
if (is_logged_in()) {
    redirect_to('/controllers/DashboardController.php');
}
redirect_to('/views/auth/login.php');
?>
