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
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-bg">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="auth-card shadow-lg">
        <div class="text-center mb-4">
            <div class="logo-circle mx-auto mb-2">M</div>
            <h3 class="fw-bold mb-1">Create Account</h3>
            <p class="text-muted mb-0">Register as a project member</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2">Registration failed. Email may already exist.</div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/controllers/AuthController.php?action=register">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control mb-3" required>

            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control mb-3">

            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-4" required>

            <button class="btn btn-success w-100 py-2">Register</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Already have account? <a href="<?= BASE_URL ?>/views/auth/login.php">Login</a>
        </p>
    </div>
</div>
</body>
</html>
