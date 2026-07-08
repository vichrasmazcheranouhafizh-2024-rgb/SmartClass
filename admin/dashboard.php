<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$active_page = 'dashboard';

// Statistik
$total_jadwal = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM jadwal"))['total'];
$pending      = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM jadwal WHERE status='Pending'"))['total'];
$disetujui    = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM jadwal WHERE status='Disetujui'"))['total'];
$ditolak      = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM jadwal WHERE status='Ditolak'"))['total'];

// Jadwal hari ini (Disetujui)
$hariIni = hari_indonesia(date('l'));
$stmt = mysqli_prepare($conn, "
    SELECT * FROM jadwal
    WHERE hari = ? AND status = 'Disetujui'
    ORDER BY jam_mulai
");
mysqli_stmt_bind_param($stmt, 's', $hariIni);
mysqli_stmt_execute($stmt);
$jadwal_hari_ini = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);

// Statistik per semester
$per_semester = mysqli_query($conn, "
    SELECT semester, COUNT(*) AS jumlah
    FROM jadwal
    GROUP BY semester
    ORDER BY semester ASC
");

// Booking pending terbaru
$pending_list = mysqli_query($conn, "
    SELECT * FROM jadwal
    WHERE status = 'Pending'
    ORDER BY created_at DESC
    LIMIT 5
");

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main">
    <?php include '../includes/navbar.php'; ?>

    <div class="container-fluid mt-4 px-4">
        <?php
        $flash = get_flash();
        if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold mb-1">Dashboard</h2>
                <p class="text-muted mb-0">
                    Selamat datang, <strong><?= e($_SESSION['nama']) ?></strong> &middot;
                    Hari ini <?= e($hariIni . ', ' . date('d M Y')) ?>
                </p>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card card-stat shadow-sm border-0 h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Jadwal</h6>
                            <h2 class="fw-bold mb-0"><?= $total_jadwal ?></h2>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary rounded-3">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card card-stat shadow-sm border-0 bg-success text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 d-block">Disetujui</small>
                            <h2 class="fw-bold mb-0"><?= $disetujui ?></h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card card-stat shadow-sm border-0 bg-warning text-dark h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small class="d-block">Pending</small>
                            <h2 class="fw-bold mb-0"><?= $pending ?></h2>
                        </div>
                        <i class="bi bi-hourglass-split fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card card-stat shadow-sm border-0 bg-danger text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 d-block">Ditolak</small>
                            <h2 class="fw-bold mb-0"><?= $ditolak ?></h2>
                        </div>
                        <i class="bi bi-x-circle fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- JADWAL HARI INI -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-calendar-day text-primary"></i> Jadwal Hari Ini (<?= e($hariIni) ?>)</h5>
                        <a href="jadwal.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($jadwal_hari_ini) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Jam</th>
                                            <th>Mata Kuliah</th>
                                            <th>Dosen</th>
                                            <th>Ruangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($d = mysqli_fetch_assoc($jadwal_hari_ini)): ?>
                                            <tr>
                                                <td class="fw-semibold"><?= format_jam($d['jam_mulai']) ?> - <?= format_jam($d['jam_selesai']) ?></td>
                                                <td><?= e($d['mata_kuliah']) ?></td>
                                                <td><?= e($d['dosen']) ?></td>
                                                <td><?= e($d['ruangan']) ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i>
                                Tidak ada jadwal yang disetujui untuk hari ini.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- STATISTIK PER SEMESTER -->
                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0"><i class="bi bi-bar-chart text-primary"></i> Jumlah Jadwal per Semester</h5>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($per_semester) > 0): ?>
                            <?php while ($s = mysqli_fetch_assoc($per_semester)):
                                $persen = $total_jadwal > 0 ? ($s['jumlah'] / $total_jadwal) * 100 : 0; ?>
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between small">
                                        <span>Semester <?= (int)$s['semester'] ?></span>
                                        <span class="text-muted"><?= (int)$s['jumlah'] ?> jadwal</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: <?= $persen ?>%"></div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted mb-0">Belum ada data.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR KANAN -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0"><i class="bi bi-lightning-charge text-primary"></i> Menu Cepat</h5>
                    </div>
                    <div class="card-body d-grid gap-2">
                        <a href="booking.php" class="btn btn-primary">
                            <i class="bi bi-calendar-plus"></i> Booking Jadwal
                        </a>
                        <a href="jadwal.php" class="btn btn-outline-warning">
                            <i class="bi bi-calendar-week"></i> Kelola Jadwal
                        </a>
                    </div>
                </div>

                <!-- PENDING APPROVAL -->
                <?php if (mysqli_num_rows($pending_list) > 0): ?>
                    <div class="card shadow-sm border-0 mt-3 border-start border-warning border-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0"><i class="bi bi-hourglass-split text-warning"></i> Menunggu Approval</h5>
                        </div>
                        <div class="card-body">
                            <?php while ($p = mysqli_fetch_assoc($pending_list)): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                    <div>
                                        <div class="fw-semibold small"><?= e($p['mata_kuliah']) ?></div>
                                        <div class="text-muted small">
                                            <?= e($p['hari']) ?>, <?= format_jam($p['jam_mulai']) ?>-<?= format_jam($p['jam_selesai']) ?>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="jadwal.php?set_status=Disetujui&id=<?= (int)$p['id_jadwal'] ?>"
                                           class="btn btn-sm btn-success" onclick="return confirm('Setujui?')">
                                            <i class="bi bi-check"></i>
                                        </a>
                                        <a href="jadwal.php?set_status=Ditolak&id=<?= (int)$p['id_jadwal'] ?>"
                                           class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak?')">
                                            <i class="bi bi-x"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
