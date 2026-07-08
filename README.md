# SmartClass Scheduler (Versi Sederhana)

Sistem manajemen jadwal kelas. Saat ada bentrok, sistem beri **rekomendasi slot kosong**.

## Struktur File (Hanya 9 file!)

```
jadwal-kelas/
├── config.php         # Koneksi DB + session + semua fungsi helper
├── header.php         # HTML head + sidebar + navbar
├── footer.php         # Tutup HTML
├── index.php          # Landing page
├── login.php          # Form + proses login
├── logout.php         # Logout
├── dashboard.php      # Statistik + jadwal hari ini
├── jadwal.php         # CRUD + booking + rekomendasi slot kosong
├── assets/css/style.css
└── database.sql       # Skema + 19 data jadwal contoh
```

## Cara Pakai

1. Copy folder `jadwal-kelas/` ke `htdocs/` (XAMPP).
2. Import `database.sql` via phpMyAdmin (akan buat database `jadwal_kelas` + 19 jadwal contoh).
3. Buka `http://localhost/jadwal-kelas/`.
4. Login: **admin / admin123**.

## Fitur

- **Dashboard**: statistik total jadwal + jadwal hari ini.
- **Jadwal**: tambah, edit, hapus, set status (Disetujui/Pending/Ditolak).
- **Deteksi Bentrok**: saat input jadwal, sistem cek apakah dosen atau ruangan sama di jam yang sama.
- **Rekomendasi Slot Kosong**: kalau bentrok, sistem kasih 8 slot alternatif kosong, tinggal klik "Pakai" → form terisi otomatis.

## Status

| Status     | Arti                                |
|------------|-------------------------------------|
| Disetujui  | Aktif, tampil di dashboard          |
| Pending    | Menunggu approval                   |
| Ditolak    | Tidak aktif, tidak dihitung bentrok |

## Akun Default

- Username: `admin`
- Password: `admin123`

Ganti password setelah login pertama.
