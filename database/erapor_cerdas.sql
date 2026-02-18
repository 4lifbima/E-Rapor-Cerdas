-- ============================================
-- E-Rapor Cerdas - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS `erapor_cerdas` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `erapor_cerdas`;

-- ============================================
-- 1. Tabel Tahun Ajaran
-- ============================================
CREATE TABLE `tahun_ajaran` (
    `id_tahun` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_tahun` VARCHAR(50) NOT NULL,
    `status` ENUM('Aktif', 'Tidak Aktif') DEFAULT 'Tidak Aktif',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. Tabel Siswa
-- ============================================
CREATE TABLE `siswa` (
    `id_siswa` INT AUTO_INCREMENT PRIMARY KEY,
    `nis` VARCHAR(20) NOT NULL,
    `nama` VARCHAR(100) NOT NULL,
    `kelas` VARCHAR(10) NOT NULL,
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
    `id_tahun` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_tahun`) REFERENCES `tahun_ajaran`(`id_tahun`) ON DELETE CASCADE,
    UNIQUE KEY `unique_nis_tahun` (`nis`, `id_tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. Tabel KKM (Kriteria Ketuntasan Minimal)
-- ============================================
CREATE TABLE `kkm` (
    `id_kkm` INT AUTO_INCREMENT PRIMARY KEY,
    `id_tahun` INT NOT NULL,
    `ipa` DECIMAL(5,2) DEFAULT 70,
    `ips` DECIMAL(5,2) DEFAULT 70,
    `bahasa_indonesia` DECIMAL(5,2) DEFAULT 70,
    `matematika` DECIMAL(5,2) DEFAULT 70,
    `bahasa_inggris` DECIMAL(5,2) DEFAULT 70,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_tahun`) REFERENCES `tahun_ajaran`(`id_tahun`) ON DELETE CASCADE,
    UNIQUE KEY `unique_tahun_kkm` (`id_tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. Tabel Nilai
-- ============================================
CREATE TABLE `nilai` (
    `id_nilai` INT AUTO_INCREMENT PRIMARY KEY,
    `id_siswa` INT NOT NULL,
    `ipa` DECIMAL(5,2) DEFAULT 0,
    `ips` DECIMAL(5,2) DEFAULT 0,
    `bahasa_indonesia` DECIMAL(5,2) DEFAULT 0,
    `matematika` DECIMAL(5,2) DEFAULT 0,
    `bahasa_inggris` DECIMAL(5,2) DEFAULT 0,
    `rata_rata` DECIMAL(5,2) GENERATED ALWAYS AS (
        (`ipa` + `ips` + `bahasa_indonesia` + `matematika` + `bahasa_inggris`) / 5
    ) STORED,
    `predikat` VARCHAR(2) GENERATED ALWAYS AS (
        CASE 
            WHEN (`ipa` + `ips` + `bahasa_indonesia` + `matematika` + `bahasa_inggris`) / 5 >= 86 THEN 'A'
            WHEN (`ipa` + `ips` + `bahasa_indonesia` + `matematika` + `bahasa_inggris`) / 5 >= 71 THEN 'B'
            WHEN (`ipa` + `ips` + `bahasa_indonesia` + `matematika` + `bahasa_inggris`) / 5 >= 56 THEN 'C'
            ELSE 'D'
        END
    ) STORED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_siswa`) REFERENCES `siswa`(`id_siswa`) ON DELETE CASCADE,
    UNIQUE KEY `unique_siswa_nilai` (`id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. Tabel Catatan Siswa
-- ============================================
CREATE TABLE `catatan_siswa` (
    `id_catatan` INT AUTO_INCREMENT PRIMARY KEY,
    `id_siswa` INT NOT NULL,
    `isi_catatan` TEXT,
    `tanggal_diperbarui` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_siswa`) REFERENCES `siswa`(`id_siswa`) ON DELETE CASCADE,
    UNIQUE KEY `unique_siswa_catatan` (`id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Sample Data
-- ============================================

-- Insert sample tahun ajaran
INSERT INTO `tahun_ajaran` (`nama_tahun`, `status`) VALUES
('2023/2024 Ganjil', 'Tidak Aktif'),
('2023/2024 Genap', 'Tidak Aktif'),
('2024/2025 Ganjil', 'Aktif'),
('2024/2025 Genap', 'Tidak Aktif');

-- Insert sample KKM for active year (id_tahun = 3)
INSERT INTO `kkm` (`id_tahun`, `ipa`, `ips`, `bahasa_indonesia`, `matematika`, `bahasa_inggris`) VALUES
(3, 70, 70, 70, 70, 70);

-- Insert sample siswa
INSERT INTO `siswa` (`nis`, `nama`, `kelas`, `jenis_kelamin`, `id_tahun`) VALUES
('001', 'Ahmad Rizki', '7A', 'Laki-laki', 3),
('002', 'Budi Santoso', '7A', 'Laki-laki', 3),
('003', 'Citra Lestari', '7A', 'Perempuan', 3),
('004', 'Dewi Putri', '7A', 'Perempuan', 3),
('005', 'Eko Prasetyo', '7A', 'Laki-laki', 3),
('006', 'Fani Rahmawati', '7B', 'Perempuan', 3),
('007', 'Gilang Ramadhan', '7B', 'Laki-laki', 3),
('008', 'Hana Pertiwi', '7B', 'Perempuan', 3),
('009', 'Indra Wijaya', '8A', 'Laki-laki', 3),
('010', 'Jasmine Ayu', '8A', 'Perempuan', 3);

-- Insert sample nilai for some students
INSERT INTO `nilai` (`id_siswa`, `ipa`, `ips`, `bahasa_indonesia`, `matematika`, `bahasa_inggris`) VALUES
(1, 85, 78, 82, 75, 80),
(2, 72, 68, 75, 65, 70),
(3, 90, 88, 92, 95, 89),
(4, 65, 60, 70, 55, 62),
(5, 78, 75, 80, 72, 76),
(6, 88, 85, 90, 82, 87),
(7, 55, 58, 65, 50, 60),
(8, 82, 80, 85, 78, 83);

-- Insert sample catatan
INSERT INTO `catatan_siswa` (`id_siswa`, `isi_catatan`) VALUES
(1, 'Siswa aktif di kelas, tingkatkan lagi pemahaman matematika.'),
(4, 'Perlu bimbingan khusus pada mata pelajaran Matematika dan IPA.'),
(7, 'Disarankan mengikuti program remedial untuk semua mata pelajaran.');
