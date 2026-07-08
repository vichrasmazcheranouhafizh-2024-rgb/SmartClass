-- ==========================================
-- DATABASE: jadwal_kelas
-- SmartClass Scheduler (Versi Sederhana)
-- ==========================================

CREATE DATABASE IF NOT EXISTS jadwal_kelas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE jadwal_kelas;

-- ==========================================
-- USERS (login admin)
-- ==========================================
CREATE TABLE IF NOT EXISTS users (
    id_user   INT AUTO_INCREMENT PRIMARY KEY,
    nama      VARCHAR(100) NOT NULL,
    username  VARCHAR(50)  NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    role      VARCHAR(20)  NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- JADWAL
-- Sekaligus simpan mata_kuliah, dosen, ruangan
-- sebagai text bebas agar aplikasi sederhana.
-- ==========================================
CREATE TABLE IF NOT EXISTS jadwal (
    id_jadwal    INT AUTO_INCREMENT PRIMARY KEY,
    mata_kuliah  VARCHAR(150) NOT NULL,
    dosen        VARCHAR(100) NOT NULL,
    hari         ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
    jam_mulai    TIME NOT NULL,
    jam_selesai  TIME NOT NULL,
    ruangan      VARCHAR(100) NOT NULL,
    semester     INT NOT NULL DEFAULT 1,
    status       ENUM('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Disetujui',
    catatan      VARCHAR(255) DEFAULT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_hari (hari),
    INDEX idx_semester (semester),
    INDEX idx_status (status),
    INDEX idx_ruangan (ruangan)
) ENGINE=InnoDB;

-- ==========================================
-- DATA AWAL: ADMIN
-- Username : admin
-- Password : admin123
-- ==========================================
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2b$10$Gv4Px3wknZQmqeASbdCxpuyGrk5pHLso4R0AQm6gqiOboGmbsuHCi', 'admin');

-- ==========================================
-- DATA JADWAL — SEMESTER X (misal semester 5)
-- 10 jadwal
-- ==========================================
INSERT INTO jadwal (mata_kuliah, dosen, hari, jam_mulai, jam_selesai, ruangan, semester, status) VALUES
('Bahasa Inggris',                                  'Sofi Yunianti',              'Selasa', '07:10:00', '08:50:00', 'ATT-1003 - Ruang Kuliah',        5, 'Disetujui'),
('Kewarganegaraan',                                 'Syahria Tara Dia Ulya',      'Kamis',  '07:10:00', '08:50:00', 'ATT-1003 - Ruang Kuliah',        5, 'Disetujui'),
('Manajemen Proyek',                                'Ashr Hafiizh Tantri',        'Senin',  '08:50:00', '11:20:00', 'FT-402 - Ruang Teori',           5, 'Disetujui'),
('Desain dan Analisis Algoritma',                   'Ashr Hafiizh Tantri',        'Senin',  '12:30:00', '15:00:00', 'FT-402 - Ruang Teori',           5, 'Disetujui'),
('Pembelajaran Mesin',                              'Muhamad Amirul Haq',         'Senin',  '08:50:00', '11:20:00', 'FT-404 - Lab RPL',               5, 'Disetujui'),
('Pengolahan Citra Digital',                        'Muhamad Amirul Haq',         'Senin',  '12:30:00', '15:00:00', 'FT-404 - Lab RPL',               5, 'Disetujui'),
('Kalkulus 2',                                      'Erie Kresna Andana',         'Rabu',   '09:40:00', '11:20:00', 'FT-402 - Ruang Teori',           5, 'Disetujui'),
('Metodologi Penelitian',                           'Tining Haryanti',            'Rabu',   '12:30:00', '15:00:00', 'FT-402 - Ruang Teori',           5, 'Disetujui'),
('Analisa Kebutuhan dan Perancangan Perangkat Lunak','Tining Haryanti',           'Rabu',   '09:40:00', '11:20:00', 'FT-404 - Lab RPL',               5, 'Disetujui'),
('Pengembangan Berbasis Platform',                  'Ashr Hafiizh Tantri',        'Rabu',   '12:30:00', '15:00:00', 'FT-404 - Lab RPL',               5, 'Disetujui');

-- ==========================================
-- DATA JADWAL — SEMESTER 2
-- 9 jadwal
-- ==========================================
INSERT INTO jadwal (mata_kuliah, dosen, hari, jam_mulai, jam_selesai, ruangan, semester, status) VALUES
('Kemanusiaan & Keimanan (AIK)',                    'Gandhung Fajar Panjalu',     'Senin',  '07:10:00', '08:50:00', 'ATT-1001 - Ruang Kuliah',        2, 'Disetujui'),
('Bahasa Inggris',                                  'Sofi Yunianti',              'Selasa', '07:10:00', '08:50:00', 'ATT-1003 - Ruang Kuliah',        2, 'Disetujui'),
('Sistem Basis Data',                               'Tining Haryanti',            'Rabu',   '07:10:00', '09:40:00', 'FT-404 - Lab RPL',               2, 'Disetujui'),
('Kewarganegaraan',                                 'Al Qodar Purwo Sulistyo',    'Kamis',  '07:10:00', '08:50:00', 'ATT-1002 - Ruang Kuliah',        2, 'Disetujui'),
('Lab. Pemrograman I',                              'Muhamad Amirul Haq',         'Jumat',  '08:00:00', '09:40:00', 'FT-404 - Lab RPL',               2, 'Disetujui'),
('Kalkulus 2',                                      'Erie Kresna Andana',         'Rabu',   '09:40:00', '11:20:00', 'FT-402 - Ruang Teori',           2, 'Disetujui'),
('Fisika Informatika',                              'Lukman',                     'Jumat',  '09:40:00', '11:20:00', 'FT-403 - Ruang Teori',           2, 'Disetujui'),
('Arsitektur dan Organisasi Komputer',              'Aswin',                      'Selasa', '10:30:00', '14:10:00', 'FT-405 - Lab Komputer',          2, 'Disetujui'),
('Desain Analisis Algoritma (DAA)',                 'Ashr Hafiizh Tantri',        'Senin',  '12:30:00', '15:00:00', 'FT-402 - Ruang Teori',           2, 'Disetujui');
