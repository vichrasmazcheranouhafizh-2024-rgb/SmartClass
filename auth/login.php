<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Jika sudah login, arahkan ke dashboard
if (is_logged_in()) {
    safe_redirect('../admin/dashboard.php');
}

include '../includes/header.php';
?>

<div class="container py-5" style="max-width: 440px;">
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <i class="bi bi-mortarboard-fill text-primary" style="font-size: 3rem;"></i>
                <h3 class="mt-2 mb-1">SmartClass Scheduler</h3>
                <p class="text-muted small mb-0">Silakan masuk untuk melanjutkan</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger py-2">
                    <i class="bi bi-exclamation-circle"></i>
                    Username atau password salah.
                </div>
            <?php endif; ?>

            <?php
            $flash = get_flash();
            if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> py-2"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <form action="process_login.php" method="post" autocomplete="off">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>

            <hr class="my-4">
            <div class="text-center text-muted small">
                <p class="mb-1"><strong>Akun Default:</strong></p>
                <p class="mb-0">Username: <code>admin</code> &middot; Password: <code>admin123</code></p>
            </div>
        </div>
    </div>
    <p class="text-center text-muted small mt-3 mb-0">
        &copy; <?= date('Y') ?> Universitas Muhammadiyah Surabaya
    </p>
</div>

<?php include '../includes/footer.php'; ?>
