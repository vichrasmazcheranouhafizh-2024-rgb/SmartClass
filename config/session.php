<?php
/**
 * Helper session & autentikasi
 * Panggil sekali di awal setiap halaman yang butuh login.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login.
 */
function is_logged_in(): bool {
    return isset($_SESSION['id_user'], $_SESSION['role']);
}

/**
 * Wajib login — redirect ke halaman login jika belum.
 * Dipanggil di awal setiap halaman admin.
 */
function require_login(string $redirect = '../auth/login.php'): void {
    if (!is_logged_in()) {
        header("Location: " . $redirect);
        exit;
    }
}

/**
 * Wajib role tertentu — bisa string tunggal atau array.
 */
function require_role($roles): void {
    require_login();
    $roles = (array)$roles;
    if (!in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        die("<div style='font-family:sans-serif;text-align:center;padding:50px;'>
                <h2>403 — Akses Ditolak</h2>
                <p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>
                <a href='../admin/dashboard.php'>Kembali ke Dashboard</a>
             </div>");
    }
}

/**
 * URL redirect yang aman (hanya path internal, cegah open redirect).
 */
function safe_redirect(string $path): void {
    if (preg_match('#^https?://#i', $path)) {
        // Jangan izinkan redirect absolut eksternal
        $path = 'dashboard.php';
    }
    header("Location: " . $path);
    exit;
}
