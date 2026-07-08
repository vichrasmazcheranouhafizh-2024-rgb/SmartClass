<?php
require_once __DIR__ . '/config/session.php';
if (is_logged_in()) {
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SmartClass Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-login">
<div class="text-center" style="max-width:600px;margin:80px auto;padding:0 20px;">
    <i class="bi bi-mortarboard-fill text-primary" style="font-size:4rem;"></i>
    <h1 class="fw-bold mt-3">SmartClass Scheduler</h1>
    <p class="lead text-muted">Sistem manajemen jadwal kelas dengan deteksi bentrok otomatis & rekomendasi slot kosong.</p>
    <a href="auth/login.php" class="btn btn-primary btn-lg mt-3"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
</div>
</body>
</html>
