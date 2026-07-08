<?php
/**
 * Konfigurasi koneksi database
 * SmartClass Scheduler
 */

// ====== KONFIGURASI ======
$host     = getenv('DB_HOST') ?: "localhost";
$user     = getenv('DB_USER') ?: "root";
$pass     = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : "";
$db       = getenv('DB_NAME') ?: "jadwal_kelas";
$port     = getenv('DB_PORT') ?: 3306;
$charset  = "utf8mb4";

// ====== KONEKSI ======
$conn = mysqli_init();
if (!$conn) {
    die("Koneksi gagal: mysqli_init() gagal dijalankan.");
}

if (!mysqli_real_connect($conn, $host, $user, $pass, $db, $port)) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke utf8mb4 agar mendukung emoji & karakter khusus
if (!mysqli_set_charset($conn, $charset)) {
    die("Gagal set charset: " . mysqli_error($conn));
}

// Aktifkan exception mode untuk error handling yang lebih baik
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
