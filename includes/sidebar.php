<?php
/**
 * Sidebar navigasi (versi sederhana)
 * $active_page di-set oleh tiap halaman admin sebelum include sidebar.
 */
$active_page = $active_page ?? '';
$base = asset_base();
?>
<div class="sidebar" id="sidebarDesktop">
    <div class="logo">
        <h3><i class="bi bi-mortarboard-fill"></i> SmartClass</h3>
        <small>Scheduler</small>
    </div>
    <hr>
    <a href="dashboard.php" class="<?= $active_page === 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="jadwal.php" class="<?= $active_page === 'jadwal' ? 'active' : '' ?>">
        <i class="bi bi-calendar-week"></i> Jadwal
    </a>
    <a href="booking.php" class="<?= $active_page === 'booking' ? 'active' : '' ?>">
        <i class="bi bi-calendar-plus"></i> Booking Jadwal
    </a>
    <hr>
    <a href="<?= $base ?>auth/logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</div>
