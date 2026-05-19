<?php
require_once __DIR__ . '/../../controllers/ProfileController.php';
include __DIR__ . '/../partials/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="fw-bold mb-0">My Profile</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success">Profile updated successfully.</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">Profile update failed. Check your input.</div>
                    <?php endif; ?>

                    <div class="text-center mb-4">
                        <?php if (!empty($user['profile_pic'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/profile/<?= e($user['profile_pic']) ?>" class="profile-img" alt="Profile picture">
                        <?php else: ?>
                            <div class="profile-placeholder mx-auto"><?= strtoupper(substr($user['name'] ?? 'M', 0, 1)) ?></div>
                        <?php endif; ?>
                    </div>

                    <form action="<?= BASE_URL ?>/views/member/profile.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control mb-3" value="<?= e($user['name'] ?? '') ?>" required>

                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control mb-3" value="<?= e($user['phone'] ?? '') ?>">

                        <label class="form-label">Email</label>
                        <input type="email" class="form-control mb-3" value="<?= e($user['email'] ?? '') ?>" readonly>

                        <label class="form-label">Profile Picture</label>
                        <input type="file" name="profile_pic" class="form-control mb-3" accept="image/png,image/jpeg,image/webp">

                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control mb-4" placeholder="Leave empty if you do not want to change password">

                        <button class="btn btn-primary px-4">Update Profile</button>
                        <a class="btn btn-light" href="<?= BASE_URL ?>/controllers/DashboardController.php">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
