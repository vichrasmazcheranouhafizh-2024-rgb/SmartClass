-- ==========================================
-- DATABASE: jadwal_kelas
-- SmartClass Scheduler (Versi Sederhana)
-- ==========================================

CREATE DATABASE IF NOT EXISTS jadwal_kelas
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jadwal_kelas;

-- Tabel user (login)
CREATE TABLE IF NOT EXISTS users (
    id_user   INT AUTO_INCREMENT PRIMARY KEY,
    nama      VARCHAR(100) NOT NULL,
    username  VARCHAR(50)  NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    role      VARCHAR(20)  DEFAULT 'admin'
) ENGINE=InnoDB;

-- Tabel jadwal (semua data dalam satu tabel)
CREATE TABLE IF NOT EXISTS jadwal (
    id_jadwal    INT AUTO_INCREMENT PRIMARY KEY,
    mata_kuliah  VARCHAR(150) NOT NULL,
    dosen        VARCHAR(100) NOT NULL,
    hari         ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
    jam_mulai    TIME NOT NULL,
    jam_selesai  TIME NOT NULL,
    ruangan      VARCHAR(100) NOT NULL,
    semester     INT NOT NULL DEFAULT 1,
    status       ENUM('Pending','Disetujui','Ditolak') DEFAULT 'Disetujui',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- AKUN ADMIN DEFAULT
-- Username: admin  |  Password: admin123
-- ==========================================
INSERT INTO users (nama, username, password) VALUES
('Administrator', 'admin', '$2b$10$Gv4Px3wknZQmqeASbdCxpuyGrk5pHLso4R0AQm6gqiOboGmbsuHCi');

-- ==========================================
-- DATA JADWAL — SEMESTER 5 (10 jadwal)
-- ==========================================
INSERT INTO jadwal (mata_kuliah, dosen, hari, jam_mulai, jam_selesai, ruangan, semester) VALUES
('Bahasa Inggris',                                   'Sofi Yunianti',           'Selasa', '07:10:00', '08:50:00', 'ATT-1003 - Ruang Kuliah', 5),
('Kewarganegaraan',                                  'Syahria Tara Dia Ulya',   'Kamis',  '07:10:00', '08:50:00', 'ATT-1003 - Ruang Kuliah', 5),
('Manajemen Proyek',                                 'Ashr Hafiizh Tantri',     'Senin',  '08:50:00', '11:20:00', 'FT-402 - Ruang Teori',    5),
('Desain dan Analisis Algoritma',                    'Ashr Hafiizh Tantri',     'Senin',  '12:30:00', '15:00:00', 'FT-402 - Ruang Teori',    5),
('Pembelajaran Mesin',                               'Muhamad Amirul Haq',      'Senin',  '08:50:00', '11:20:00', 'FT-404 - Lab RPL',        5),
('Pengolahan Citra Digital',                         'Muhamad Amirul Haq',      'Senin',  '12:30:00', '15:00:00', 'FT-404 - Lab RPL',        5),
('Kalkulus 2',                                       'Erie Kresna Andana',      'Rabu',   '09:40:00', '11:20:00', 'FT-402 - Ruang Teori',    5),
('Metodologi Penelitian',                            'Tining Haryanti',         'Rabu',   '12:30:00', '15:00:00', 'FT-402 - Ruang Teori',    5),
('Analisa Kebutuhan dan Perancangan Perangkat Lunak','Tining Haryanti',         'Rabu',   '09:40:00', '11:20:00', 'FT-404 - Lab RPL',        5),
('Pengembangan Berbasis Platform',                   'Ashr Hafiizh Tantri',     'Rabu',   '12:30:00', '15:00:00', 'FT-404 - Lab RPL',        5);

-- ==========================================
-- DATA JADWAL — SEMESTER 2 (9 jadwal)
-- ==========================================
INSERT INTO jadwal (mata_kuliah, dosen, hari, jam_mulai, jam_selesai, ruangan, semester) VALUES
('Kemanusiaan & Keimanan (AIK)',       'Gandhung Fajar Panjalu',  'Senin',  '07:10:00', '08:50:00', 'ATT-1001 - Ruang Kuliah', 2),
('Bahasa Inggris',                     'Sofi Yunianti',           'Selasa', '07:10:00', '08:50:00', 'ATT-1003 - Ruang Kuliah', 2),
('Sistem Basis Data',                  'Tining Haryanti',         'Rabu',   '07:10:00', '09:40:00', 'FT-404 - Lab RPL',        2),
('Kewarganegaraan',                    'Al Qodar Purwo Sulistyo', 'Kamis',  '07:10:00', '08:50:00', 'ATT-1002 - Ruang Kuliah', 2),
('Lab. Pemrograman I',                 'Muhamad Amirul Haq',      'Jumat',  '08:00:00', '09:40:00', 'FT-404 - Lab RPL',        2),
('Kalkulus 2',                         'Erie Kresna Andana',      'Rabu',   '09:40:00', '11:20:00', 'FT-402 - Ruang Teori',    2),
('Fisika Informatika',                 'Lukman',                  'Jumat',  '09:40:00', '11:20:00', 'FT-403 - Ruang Teori',    2),
('Arsitektur dan Organisasi Komputer', 'Aswin',                   'Selasa', '10:30:00', '14:10:00', 'FT-405 - Lab Komputer',   2),
('Desain Analisis Algoritma (DAA)',    'Ashr Hafiizh Tantri',     'Senin',  '12:30:00', '15:00:00', 'FT-402 - Ruang Teori',    2);
