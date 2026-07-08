<?php
/**
 * Navbar atas (di dalam area .main)
 */
$base = asset_base();
?>
<nav class="navbar navbar-expand-lg navbar-light navbar-custom">
    <div class="container-fluid">
        <button class="btn btn-light d-lg-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMobile" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>
        <h4 class="fw-bold mb-0">SmartClass Scheduler</h4>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-muted me-2 d-none d-sm-inline">Selamat Datang,</span>
            <strong class="me-3"><?= e($_SESSION['nama'] ?? 'Guest') ?></strong>
            <span class="badge bg-primary text-capitalize"><?= e($_SESSION['role'] ?? '') ?></span>
        </div>
    </div>
</nav>
