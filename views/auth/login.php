<?php
require_once __DIR__ . '/../../config/app.php';
if (is_logged_in()) {
    redirect_to('/controllers/DashboardController.php');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-bg">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="auth-card shadow-lg">
        <div class="text-center mb-4">
            <div class="logo-circle mx-auto mb-2">M</div>
            <h3 class="fw-bold mb-1">Member Login</h3>
            <p class="text-muted mb-0">Login to see your dashboard and features</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2">Wrong email or password.</div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success py-2">Registration successful. Please login.</div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/controllers/AuthController.php?action=login">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" placeholder="Enter email" required>

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-4" placeholder="Enter password" required>

            <button class="btn btn-primary w-100 py-2">Login</button>
        </form>

        <p class="text-center mt-3 mb-0">
            No account? <a href="<?= BASE_URL ?>/views/auth/register.php">Register</a>
        </p>

        <div class="small text-muted text-center mt-3">
            Test login: <b>mamrin@example.com</b> / <b>123456</b>
        </div>
    </div>
</div>
</body>
</html>
