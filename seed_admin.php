<?php
/**
 * Seed admin awal
 * Jalankan sekali di browser: http://localhost/jadwal-kelas/seed_admin.php
 * Setelah itu HAPUS file ini dari server.
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$nama           = "Administrator";
$username       = "admin";
$password_plain = "admin123";

$stmt = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    echo "<div style='font-family:sans-serif;padding:30px;'>
            <h3>ℹ️ Akun admin sudah ada.</h3>
            <p>Silakan login langsung.</p>
            <p><strong>Username:</strong> admin<br><strong>Password:</strong> admin123</p>
          </div>";
} else {
    $password = password_hash($password_plain, PASSWORD_DEFAULT);
    $stmt_ins = mysqli_prepare($conn, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'admin')");
    mysqli_stmt_bind_param($stmt_ins, 'sss', $nama, $username, $password);

    if (mysqli_stmt_execute($stmt_ins)) {
        echo "<div style='font-family:sans-serif;padding:30px;'>
                <h3>✅ Admin berhasil dibuat!</h3>
                <p><strong>Username:</strong> admin<br><strong>Password:</strong> admin123</p>
                <p style='color:#dc3545;'><strong>PENTING:</strong> Hapus file <code>seed_admin.php</code> ini dari server setelah selesai.</p>
              </div>";
    } else {
        echo "<div style='font-family:sans-serif;padding:30px;color:#dc3545;'>
                <h3>❌ Gagal membuat admin.</h3>
                <p>Error: " . e(mysqli_error($conn)) . "</p>
              </div>";
    }
    mysqli_stmt_close($stmt_ins);
}
mysqli_stmt_close($stmt);
