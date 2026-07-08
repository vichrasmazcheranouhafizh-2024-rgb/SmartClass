<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$active_page = 'booking';

$pesan = '';
$pesan_type = 'info';
$rekomendasi = [];
$form_input = [];

// ====== PROSES BOOKING ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    $mata_kuliah = trim($_POST['mata_kuliah'] ?? '');
    $dosen       = trim($_POST['dosen']       ?? '');
    $hari        = $_POST['hari']             ?? '';
    $jam_mulai   = $_POST['jam_mulai']        ?? '';
    $jam_selesai = $_POST['jam_selesai']      ?? '';
    $ruangan     = trim($_POST['ruangan']     ?? '');
    $semester    = (int)($_POST['semester']   ?? 1);

    // Simpan input untuk re-populate form
    $form_input = compact('mata_kuliah', 'dosen', 'hari', 'jam_mulai', 'jam_selesai', 'ruangan', 'semester');

    if ($mata_kuliah === '' || $dosen === '' || $ruangan === '') {
        $pesan = 'Mata kuliah, dosen, dan ruangan wajib diisi.';
        $pesan_type = 'danger';
    } elseif (!in_array($hari, ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'], true)) {
        $pesan = 'Hari tidak valid.';
        $pesan_type = 'danger';
    } elseif ($jam_mulai >= $jam_selesai) {
        $pesan = 'Jam mulai harus lebih kecil dari jam selesai.';
        $pesan_type = 'danger';
    } elseif ($semester < 1 || $semester > 14) {
        $pesan = 'Semester harus antara 1 dan 14.';
        $pesan_type = 'danger';
    } else {
        $bentrok = cekBentrok($conn, $hari, $jam_mulai, $jam_selesai, $dosen, $ruangan);
        if ($bentrok) {
            $pesan = "BENTROK! Jadwal tabrakan dengan: <strong>" . e($bentrok['mata_kuliah']) .
                     "</strong> (" . e($bentrok['dosen']) . ", " . e($bentrok['ruangan']) . ") pukul " .
                     format_jam($bentrok['jam_mulai']) . "-" . format_jam($bentrok['jam_selesai']) .
                     ". Lihat rekomendasi slot kosong di bawah.";
            $pesan_type = 'danger';

            // ===== CARI REKOMENDASI SLOT KOSONG =====
            $rekomendasi = rekomendasi_slot_kosong($conn, $jam_mulai, $jam_selesai, $hari, 12);
        } else {
            // Tidak bentrok, simpan
            $stmt = mysqli_prepare($conn, "
                INSERT INTO jadwal
                    (mata_kuliah, dosen, hari, jam_mulai, jam_selesai, ruangan, semester, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')
            ");
            mysqli_stmt_bind_param($stmt, 'ssssssi',
                $mata_kuliah, $dosen, $hari,
                $jam_mulai, $jam_selesai, $ruangan, $semester
            );
            if (mysqli_stmt_execute($stmt)) {
                set_flash('success', "Booking berhasil! Jadwal \"$mata_kuliah\" tersimpan dengan status Pending.");
                safe_redirect('booking.php');
            } else {
                $pesan = 'Gagal menyimpan booking: ' . e(mysqli_error($conn));
                $pesan_type = 'danger';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// ====== AMBIL RIWAYAT BOOKING ======
$data_booking = mysqli_query($conn, "
    SELECT * FROM jadwal
    ORDER BY created_at DESC
    LIMIT 20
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
                <i class="bi bi-check-circle"></i> <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0"><i class="bi bi-calendar-plus text-primary"></i> Booking Jadwal</h3>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Ajukan jadwal baru di sini. Sistem otomatis cek bentrok (dosen atau ruangan sama di jam yang sama).
            Jika <strong>bentrok</strong>, sistem akan memberikan <strong>rekomendasi slot kosong</strong> yang bisa dipakai.
        </div>

        <!-- FORM BOOKING -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Ajukan Jadwal Baru</h5>
            </div>
            <div class="card-body">
                <form method="post" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Mata Kuliah</label>
                            <input type="text" name="mata_kuliah" class="form-control"
                                   placeholder="cth: Pemrograman Web"
                                   value="<?= e($form_input['mata_kuliah'] ?? '') ?>" required maxlength="150">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dosen</label>
                            <input type="text" name="dosen" class="form-control"
                                   placeholder="cth: Ashr Hafiizh Tantri"
                                   value="<?= e($form_input['dosen'] ?? '') ?>" required maxlength="100">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Semester</label>
                            <input type="number" name="semester" class="form-control" min="1" max="14"
                                   value="<?= e($form_input['semester'] ?? '1') ?>" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-select" required>
                                <option value="">-- Pilih Hari --</option>
                                <?php
                                $hari_list = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                                foreach ($hari_list as $h) {
                                    $selected = ($form_input['hari'] ?? '') === $h ? 'selected' : '';
                                    echo "<option value=\"$h\" $selected>$h</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control"
                                   value="<?= e($form_input['jam_mulai'] ?? '07:10') ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control"
                                   value="<?= e($form_input['jam_selesai'] ?? '08:50') ?>" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Ruangan</label>
                            <input type="text" name="ruangan" class="form-control"
                                   placeholder="cth: FT-402 - Ruang Teori"
                                   value="<?= e($form_input['ruangan'] ?? '') ?>" required maxlength="100">
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Cek & Kirim Booking
                        </button>
                        <button type="reset" class="btn btn-light">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PESAN ERROR / SUKSES -->
        <?php if ($pesan): ?>
            <div class="alert alert-<?= e($pesan_type) ?> alert-dismissible fade show">
                <i class="bi bi-<?= $pesan_type === 'danger' ? 'exclamation-triangle' : 'info-circle' ?>"></i>
                <?= $pesan ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- REKOMENDASI SLOT KOSONG (muncul saat bentrok) -->
        <?php if (!empty($rekomendasi)): ?>
            <div class="card mb-4 shadow-sm border-0 border-start border-success border-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-success">
                        <i class="bi bi-lightbulb"></i> Rekomendasi Slot Kosong
                    </h5>
                    <small class="text-muted">Slot alternatif yang tidak bentrok — klik untuk mengisi form otomatis.</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Ruangan</th>
                                    <th>Durasi</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($rekomendasi as $r) :
                                    $durasi_menit = (int)((strtotime($r['jam_selesai']) - strtotime($r['jam_mulai'])) / 60);
                                    $durasi_str = ($durasi_menit >= 60)
                                        ? floor($durasi_menit / 60) . 'j ' . ($durasi_menit % 60) . 'm'
                                        : $durasi_menit . 'm';
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><span class="badge bg-light text-dark"><?= e($r['hari']) ?></span></td>
                                    <td class="fw-semibold"><?= e($r['jam_mulai']) ?> - <?= e($r['jam_selesai']) ?></td>
                                    <td><?= e($r['ruangan']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= $durasi_str ?></span></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success btn-pakai-slot"
                                                data-hari="<?= e($r['hari']) ?>"
                                                data-jam-mulai="<?= e($r['jam_mulai']) ?>"
                                                data-jam-selesai="<?= e($r['jam_selesai']) ?>"
                                                data-ruangan="<?= e($r['ruangan']) ?>"
                                                onclick="pakaiSlot(this)">
                                            <i class="bi bi-arrow-right-circle"></i> Pakai
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- RIWAYAT BOOKING -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Booking Terbaru</h5>
                <a href="jadwal.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Ruangan</th>
                                <th>Sem</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($data_booking)) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($row['mata_kuliah']) ?></td>
                                <td><?= e($row['dosen']) ?></td>
                                <td><span class="badge bg-light text-dark"><?= e($row['hari']) ?></span></td>
                                <td class="fw-semibold"><?= format_jam($row['jam_mulai']) ?> - <?= format_jam($row['jam_selesai']) ?></td>
                                <td><?= e($row['ruangan']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= (int)$row['semester'] ?></span></td>
                                <td><?= labelStatus($row['status']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($data_booking) === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2 mb-0">Belum ada booking.</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function pakaiSlot(btn) {
    if (confirm('Pakai slot ini? Form akan diisi otomatis.')) {
        document.querySelector('[name="hari"]').value = btn.dataset.hari;
        document.querySelector('[name="jam_mulai"]').value = btn.dataset.jamMulai;
        document.querySelector('[name="jam_selesai"]').value = btn.dataset.jamSelesai;
        document.querySelector('[name="ruangan"]').value = btn.dataset.ruangan;
        window.scrollTo({top: 0, behavior: 'smooth'});
    }
}
</script>

<?php include '../includes/footer.php'; ?>
