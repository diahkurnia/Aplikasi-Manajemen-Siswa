-- =====================================================
-- FILE SQL : manajemen_siswa.sql
-- Environment : Laragon | PHP 8.2 | MySQL 8.x
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- =====================================================
-- DATABASE
-- =====================================================
CREATE DATABASE IF NOT EXISTS manajemen_siswa
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE manajemen_siswa;

-- =====================================================
-- USERS
-- =====================================================
CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','guru') NOT NULL,
    status BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- KELAS
-- =====================================================
CREATE TABLE kelas (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    wali_guru_id BIGINT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_kelas_wali
        FOREIGN KEY (wali_guru_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- SISWA
-- =====================================================
CREATE TABLE siswa (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    alamat TEXT,
    kelas_id BIGINT NULL,
    status BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_siswa_kelas
        FOREIGN KEY (kelas_id) REFERENCES kelas(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- MATA PELAJARAN
-- =====================================================
CREATE TABLE mata_pelajaran (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- JAM PELAJARAN
-- =====================================================
CREATE TABLE jam_pelajaran (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- JADWAL KELAS
-- =====================================================
CREATE TABLE jadwal_kelas (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    kelas_id BIGINT NOT NULL,
    mata_pelajaran_id BIGINT NOT NULL,
    guru_id BIGINT NOT NULL,
    jam_pelajaran_id BIGINT NOT NULL,
    hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_jadwal_kelas
        FOREIGN KEY (kelas_id) REFERENCES kelas(id),
    CONSTRAINT fk_jadwal_mapel
        FOREIGN KEY (mata_pelajaran_id) REFERENCES mata_pelajaran(id),
    CONSTRAINT fk_jadwal_guru
        FOREIGN KEY (guru_id) REFERENCES users(id),
    CONSTRAINT fk_jadwal_jam
        FOREIGN KEY (jam_pelajaran_id) REFERENCES jam_pelajaran(id)
) ENGINE=InnoDB;

-- =====================================================
-- ABSENSI
-- =====================================================
CREATE TABLE absensi (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Hadir','Izin','Sakit','Alpha') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_absensi_siswa
        FOREIGN KEY (siswa_id) REFERENCES siswa(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- POIN KATEGORI
-- =====================================================
CREATE TABLE poin_kategori (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    tipe ENUM('prestasi','pelanggaran') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- POIN PRESTASI
-- =====================================================
CREATE TABLE poin_prestasi (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT NOT NULL,
    kategori_id BIGINT NOT NULL,
    poin INT NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prestasi_siswa
        FOREIGN KEY (siswa_id) REFERENCES siswa(id),
    CONSTRAINT fk_prestasi_kategori
        FOREIGN KEY (kategori_id) REFERENCES poin_kategori(id)
) ENGINE=InnoDB;

-- =====================================================
-- POIN PELANGGARAN
-- =====================================================
CREATE TABLE poin_pelanggaran (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT NOT NULL,
    kategori_id BIGINT NOT NULL,
    poin INT NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pelanggaran_siswa
        FOREIGN KEY (siswa_id) REFERENCES siswa(id),
    CONSTRAINT fk_pelanggaran_kategori
        FOREIGN KEY (kategori_id) REFERENCES poin_kategori(id)
) ENGINE=InnoDB;

-- =====================================================
-- SEMESTER
-- =====================================================
CREATE TABLE semester (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(20) NOT NULL,
    aktif BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TAHUN AJARAN
-- =====================================================
CREATE TABLE tahun_ajaran (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(20) NOT NULL,
    aktif BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- AKTIVITAS SISWA
-- =====================================================
CREATE TABLE aktivitas_siswa (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT NOT NULL,
    aktivitas TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_aktivitas_siswa
        FOREIGN KEY (siswa_id) REFERENCES siswa(id)
) ENGINE=InnoDB;

-- =====================================================
-- SETTINGS
-- =====================================================
CREATE TABLE settings (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- ACTIVITY LOGS
-- =====================================================
CREATE TABLE activity_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NULL,
    aktivitas TEXT NOT NULL,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- NOTIFICATIONS
-- =====================================================
CREATE TABLE notifications (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    title VARCHAR(150),
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    link VARCHAR(255),
    data JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    CONSTRAINT fk_notifications_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- SEEDER DEFAULT ADMIN
-- =====================================================
INSERT INTO users (name, email, password, role) VALUES ('Admin Utama', 'admin@sekolah.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password default: password

COMMIT;
