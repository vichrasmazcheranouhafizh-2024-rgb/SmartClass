<?php
/**
 * Helper functions umum
 * SmartClass Scheduler (Versi Sederhana)
 */

/**
 * Sanitize output untuk mencegah XSS.
 */
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Generate & verifikasi CSRF token.
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(): bool {
    if (empty($_POST['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token']);
}

/**
 * Label badge Bootstrap untuk status jadwal.
 */
function labelStatus(string $status): string {
    switch ($status) {
        case 'Disetujui':
            return '<span class="badge bg-success">Disetujui</span>';
        case 'Pending':
            return '<span class="badge bg-warning text-dark">Pending</span>';
        case 'Ditolak':
            return '<span class="badge bg-danger">Ditolak</span>';
        default:
            return '<span class="badge bg-secondary">' . e($status) . '</span>';
    }
}

/**
 * Translate English day name (date('l')) ke Bahasa Indonesia.
 */
function hari_indonesia(string $englishDay): string {
    $map = [
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
        'Sunday'    => 'Minggu',
    ];
    return $map[$englishDay] ?? '';
}

/**
 * Format jam dari format DB (HH:MM:SS) ke format lebih bersih (HH:MM).
 */
function format_jam(?string $jam): string {
    if (!$jam) return '-';
    return substr($jam, 0, 5);
}

/**
 * Flash message (sekali tampil setelah redirect).
 */
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Cek bentrok jadwal.
 * Bentrok = hari sama + jam tumpang tindih + (ruangan sama ATAU dosen sama).
 * Status 'Ditolak' tidak dihitung sebagai bentrok.
 *
 * @return array|false  Info jadwal bentrok, atau false jika tidak bentrok.
 */
function cekBentrok($conn, string $hari, string $jam_mulai, string $jam_selesai,
                    string $dosen, string $ruangan, int $id_jadwal_abaikan = 0) {

    $sql = "SELECT id_jadwal, mata_kuliah, dosen, ruangan, jam_mulai, jam_selesai, status, semester
            FROM jadwal
            WHERE hari = ?
              AND id_jadwal != ?
              AND status != 'Ditolak'
              AND (jam_mulai < ? AND jam_selesai > ?)
              AND (dosen = ? OR ruangan = ?)
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sissss',
        $hari, $id_jadwal_abaikan,
        $jam_selesai, $jam_mulai,
        $dosen, $ruangan
    );
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $row ?: false;
}

/**
 * Cari slot kosong sebagai rekomendasi saat jadwal bentrok.
 *
 * Algoritma:
 * 1. Hitung durasi (menit) dari jadwal yang diajukan.
 * 2. Iterasi setiap hari (Senin-Jumat) dan setiap ruangan unik di DB.
 * 3. Cari "gap" kosong di antara jadwal yang sudah ada, minimal sepanjang durasi.
 * 4. Prioritaskan hari yang sama dengan permintaan awal.
 *
 * @return array  List rekomendasi: [['hari'=>..,'ruangan'=>..,'jam_mulai'=>..,'jam_selesai'=>..], ...]
 */
function rekomendasi_slot_kosong($conn, string $jam_mulai, string $jam_selesai,
                                  string $hari_diharapkan = '', int $limit = 10): array {

    $durasi_menit = (int)((strtotime($jam_selesai) - strtotime($jam_mulai)) / 60);
    if ($durasi_menit <= 0) return [];

    // Jam operasional kampus
    $jam_buka   = '07:00:00';
    $jam_tutup  = '17:00:00';

    // Urutan hari — hari_diharapkan dulu, lalu sisanya
    $semua_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    if (in_array($hari_diharapkan, $semua_hari, true)) {
        $urutan = array_unique(array_merge([$hari_diharapkan], $semua_hari));
    } else {
        $urutan = $semua_hari;
    }

    // Daftar ruangan unik dari DB
    $ruangan_result = mysqli_query($conn, "SELECT DISTINCT ruangan FROM jadwal ORDER BY ruangan ASC");
    $daftar_ruangan = [];
    while ($r = mysqli_fetch_assoc($ruangan_result)) {
        $daftar_ruangan[] = $r['ruangan'];
    }
    // Tambahkan ruangan default bila DB kosong
    if (empty($daftar_ruangan)) {
        $daftar_ruangan = ['FT-402 - Ruang Teori', 'FT-404 - Lab RPL'];
    }

    $rekomendasi = [];

    foreach ($urutan as $hari) {
        // Ambil semua jadwal di hari ini (status != Ditolak), urut jam_mulai
        $stmt = mysqli_prepare($conn, "
            SELECT jam_mulai, jam_selesai, ruangan
            FROM jadwal
            WHERE hari = ? AND status != 'Ditolak'
            ORDER BY jam_mulai ASC
        ");
        mysqli_stmt_bind_param($stmt, 's', $hari);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Kelompokkan per ruangan
        $jadwal_per_ruangan = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $jadwal_per_ruangan[$row['ruangan']][] = $row;
        }
        mysqli_stmt_close($stmt);

        foreach ($daftar_ruangan as $ruangan) {
            $jadwal_ruangan = $jadwal_per_ruangan[$ruangan] ?? [];

            $cursor = $jam_buka;
            $bisa_tambah = true;

            foreach ($jadwal_ruangan as $j) {
                // Cek gap antara cursor dan jadwal berikutnya
                $gap_menit = (int)((strtotime($j['jam_mulai']) - strtotime($cursor)) / 60);
                if ($gap_menit >= $durasi_menit) {
                    $slot_mulai  = $cursor;
                    $slot_selesai = date('H:i:s', strtotime("+$durasi_menit minutes", strtotime($cursor)));
                    $rekomendasi[] = [
                        'hari'        => $hari,
                        'ruangan'     => $ruangan,
                        'jam_mulai'   => substr($slot_mulai, 0, 5),
                        'jam_selesai' => substr($slot_selesai, 0, 5),
                    ];
                    if (count($rekomendasi) >= $limit) return $rekomendasi;
                }
                // Pindahkan cursor ke akhir jadwal ini
                if ($j['jam_selesai'] > $cursor) {
                    $cursor = $j['jam_selesai'];
                }
            }

            // Setelah jadwal terakhir, cek sisa hari sampai jam_tutup
            $gap_menit = (int)((strtotime($jam_tutup) - strtotime($cursor)) / 60);
            if ($gap_menit >= $durasi_menit) {
                $slot_selesai = date('H:i:s', strtotime("+$durasi_menit minutes", strtotime($cursor)));
                $rekomendasi[] = [
                    'hari'        => $hari,
                    'ruangan'     => $ruangan,
                    'jam_mulai'   => substr($cursor, 0, 5),
                    'jam_selesai' => substr($slot_selesai, 0, 5),
                ];
                if (count($rekomendasi) >= $limit) return $rekomendasi;
            }
        }
    }

    return $rekomendasi;
}
