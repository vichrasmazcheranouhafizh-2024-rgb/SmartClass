<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$active_page = 'jadwal';

$error = '';

// ====== UPDATE STATUS (approve / reject) ======
if (isset($_GET['set_status'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['set_status'];
    if (in_array($status, ['Pending', 'Disetujui', 'Ditolak'], true)) {
        $stmt = mysqli_prepare($conn, "UPDATE jadwal SET status = ? WHERE id_jadwal = ?");
        mysqli_stmt_bind_param($stmt, 'si', $status, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash('success', "Status jadwal diubah menjadi \"$status\".");
    }
    safe_redirect('jadwal.php');
}

// ====== HAPUS ======
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM jadwal WHERE id_jadwal = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash('success', 'Jadwal berhasil dihapus.');
    safe_redirect('jadwal.php');
}

// ====== TAMBAH / UPDATE ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    $mata_kuliah = trim($_POST['mata_kuliah'] ?? '');
    $dosen       = trim($_POST['dosen']       ?? '');
    $hari        = $_POST['hari']             ?? '';
    $jam_mulai   = $_POST['jam_mulai']        ?? '';
    $jam_selesai = $_POST['jam_selesai']      ?? '';
    $ruangan     = trim($_POST['ruangan']     ?? '');
    $semester    = (int)($_POST['semester']   ?? 0);
    $status      = $_POST['status']           ?? 'Disetujui';
    $id_jadwal   = (int)($_POST['id_jadwal']  ?? 0);

    // Validasi
    if ($mata_kuliah === '' || $dosen === '' || $ruangan === '') {
        $error = 'Mata kuliah, dosen, dan ruangan wajib diisi.';
    } elseif (!in_array($hari, ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'], true)) {
        $error = 'Hari tidak valid.';
    } elseif (!in_array($status, ['Pending','Disetujui','Ditolak'], true)) {
        $error = 'Status tidak valid.';
    } elseif ($jam_mulai >= $jam_selesai) {
        $error = 'Jam mulai harus lebih kecil dari jam selesai.';
    } elseif ($semester < 1 || $semester > 14) {
        $error = 'Semester harus antara 1 dan 14.';
    } else {
        $bentrok = cekBentrok($conn, $hari, $jam_mulai, $jam_selesai, $dosen, $ruangan, $id_jadwal);
        if ($bentrok) {
            $error = "BENTROK dengan: " . e($bentrok['mata_kuliah']) .
                     " (" . e($bentrok['dosen']) . ", " . e($bentrok['ruangan']) . ") pukul " .
                     format_jam($bentrok['jam_mulai']) . "-" . format_jam($bentrok['jam_selesai']);
        } else {
            if ($id_jadwal > 0) {
                $stmt = mysqli_prepare($conn, "
                    UPDATE jadwal SET
                        mata_kuliah = ?, dosen = ?, hari = ?,
                        jam_mulai = ?, jam_selesai = ?, ruangan = ?,
                        semester = ?, status = ?
                    WHERE id_jadwal = ?
                ");
                mysqli_stmt_bind_param($stmt, 'ssssssisi',
                    $mata_kuliah, $dosen, $hari,
                    $jam_mulai, $jam_selesai, $ruangan,
                    $semester, $status, $id_jadwal
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                set_flash('success', 'Jadwal berhasil diperbarui.');
            } else {
                $stmt = mysqli_prepare($conn, "
                    INSERT INTO jadwal
                        (mata_kuliah, dosen, hari, jam_mulai, jam_selesai, ruangan, semester, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                mysqli_stmt_bind_param($stmt, 'ssssssis',
                    $mata_kuliah, $dosen, $hari,
                    $jam_mulai, $jam_selesai, $ruangan,
                    $semester, $status
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                set_flash('success', 'Jadwal baru berhasil ditambahkan.');
            }
            safe_redirect('jadwal.php');
        }
    }
}

// ====== AMBIL DATA UNTUK EDIT ======
$data_edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM jadwal WHERE id_jadwal = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $data_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

// ====== FILTER SEMESTER ======
$filter_semester = $_GET['semester'] ?? '';
if ($filter_semester !== '' && $filter_semester !== 'all') {
    $filter_int = (int)$filter_semester;
    $stmt = mysqli_prepare($conn, "
        SELECT * FROM jadwal
        WHERE semester = ?
        ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jam_mulai ASC
    ");
    mysqli_stmt_bind_param($stmt, 'i', $filter_int);
    mysqli_stmt_execute($stmt);
    $data = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
} else {
    $data = mysqli_query($conn, "
        SELECT * FROM jadwal
        ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jam_mulai ASC
    ");
}

// Daftar semester unik untuk dropdown filter
$semesters = mysqli_query($conn, "SELECT DISTINCT semester FROM jadwal ORDER BY semester ASC");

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

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0"><i class="bi bi-calendar-week text-primary"></i> Data Jadwal</h3>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>
        </div>

        <!-- FORM TAMBAH/EDIT -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="bi <?= $data_edit ? 'bi-pencil-square' : 'bi-plus-circle' ?>"></i>
                    <?= $data_edit ? 'Edit Jadwal' : 'Tambah Jadwal Baru' ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="post" autocomplete="off">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_jadwal" value="<?= e($data_edit['id_jadwal'] ?? '') ?>">

                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Mata Kuliah</label>
                            <input type="text" name="mata_kuliah" class="form-control"
                                   placeholder="cth: Pemrograman Web"
                                   value="<?= e($data_edit['mata_kuliah'] ?? '') ?>" required maxlength="150">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dosen</label>
                            <input type="text" name="dosen" class="form-control"
                                   placeholder="cth: Ashr Hafiizh Tantri"
                                   value="<?= e($data_edit['dosen'] ?? '') ?>" required maxlength="100">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Semester</label>
                            <input type="number" name="semester" class="form-control" min="1" max="14"
                                   value="<?= e($data_edit['semester'] ?? '1') ?>" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-select" required>
                                <?php
                                $hari_list = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                                foreach ($hari_list as $h) {
                                    $selected = ($data_edit && $data_edit['hari'] == $h) ? 'selected' : '';
                                    echo "<option value=\"$h\" $selected>$h</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control"
                                   value="<?= e($data_edit['jam_mulai'] ?? '07:10') ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control"
                                   value="<?= e($data_edit['jam_selesai'] ?? '08:50') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Ruangan</label>
                            <input type="text" name="ruangan" class="form-control"
                                   placeholder="cth: FT-402 - Ruang Teori"
                                   value="<?= e($data_edit['ruangan'] ?? '') ?>" required maxlength="100">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <?php
                                $status_list = ['Disetujui' => 'Disetujui', 'Pending' => 'Pending', 'Ditolak' => 'Ditolak'];
                                foreach ($status_list as $s_val => $s_label) {
                                    $selected = ($data_edit && $data_edit['status'] == $s_val) ? 'selected' : '';
                                    echo "<option value=\"$s_val\" $selected>$s_label</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <?php if ($data_edit): ?>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Update
                            </button>
                            <a href="jadwal.php" class="btn btn-light">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        <?php else: ?>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Simpan Jadwal
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- FILTER + TABEL -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Jadwal</h5>
                <form method="get" class="d-flex align-items-center gap-2">
                    <label class="form-label mb-0 text-muted small">Filter Semester:</label>
                    <select name="semester" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        <option value="all" <?= $filter_semester === 'all' || $filter_semester === '' ? 'selected' : '' ?>>Semua</option>
                        <?php mysqli_data_seek($semesters, 0); while ($s = mysqli_fetch_assoc($semesters)) : ?>
                            <option value="<?= (int)$s['semester'] ?>" <?= (string)$filter_semester === (string)$s['semester'] ? 'selected' : '' ?>>
                                Semester <?= (int)$s['semester'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </form>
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
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($row['mata_kuliah']) ?></td>
                                <td><?= e($row['dosen']) ?></td>
                                <td><span class="badge bg-light text-dark"><?= e($row['hari']) ?></span></td>
                                <td class="fw-semibold"><?= format_jam($row['jam_mulai']) ?> - <?= format_jam($row['jam_selesai']) ?></td>
                                <td><?= e($row['ruangan']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= (int)$row['semester'] ?></span></td>
                                <td><?= labelStatus($row['status']) ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Pending'): ?>
                                        <a href="?set_status=Disetujui&id=<?= (int)$row['id_jadwal'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Setujui?')" title="Setujui">
                                            <i class="bi bi-check"></i>
                                        </a>
                                        <a href="?set_status=Ditolak&id=<?= (int)$row['id_jadwal'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak?')" title="Tolak">
                                            <i class="bi bi-x"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="?edit=<?= (int)$row['id_jadwal'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?hapus=<?= (int)$row['id_jadwal'] ?>" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus jadwal ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($data) === 0): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2 mb-0">Belum ada jadwal.</p>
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

<?php include '../includes/footer.php'; ?>
