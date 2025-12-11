-- Portal Alumni Farmasi Database Schema
-- Created: December 10, 2025

-- Create database
CREATE DATABASE IF NOT EXISTS portal_alumni_farmasi 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE portal_alumni_farmasi;

-- Table: alumni
CREATE TABLE IF NOT EXISTS alumni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    no_hp VARCHAR(20),
    program ENUM('UKOM', 'CPNS', 'P3K') NOT NULL,
    tahun_lulus YEAR NOT NULL,
    nilai_akhir DECIMAL(5,2),
    tempat_kerja VARCHAR(255),
    jabatan VARCHAR(255),
    kota VARCHAR(100),
    foto_profil VARCHAR(255),
    sertifikat VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_program (program),
    INDEX idx_tahun (tahun_lulus),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumni_id INT NOT NULL,
    testimoni TEXT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    foto VARCHAR(255),
    video_url VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (alumni_id) REFERENCES alumni(id) ON DELETE CASCADE,
    INDEX idx_featured (is_featured),
    INDEX idx_approved (is_approved),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: statistics
CREATE TABLE IF NOT EXISTS statistics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    program ENUM('UKOM', 'CPNS', 'P3K') NOT NULL,
    tahun YEAR NOT NULL,
    total_peserta INT NOT NULL DEFAULT 0,
    total_lulus INT NOT NULL DEFAULT 0,
    persentase_lulus DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    rata_rata_nilai DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_program_tahun (program, tahun),
    INDEX idx_program (program),
    INDEX idx_tahun (tahun)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: jobs
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumni_id INT NOT NULL,
    nama_perusahaan VARCHAR(255) NOT NULL,
    posisi VARCHAR(255) NOT NULL,
    lokasi VARCHAR(255),
    tanggal_mulai DATE,
    tanggal_selesai DATE NULL,
    masih_bekerja BOOLEAN DEFAULT TRUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (alumni_id) REFERENCES alumni(id) ON DELETE CASCADE,
    INDEX idx_perusahaan (nama_perusahaan),
    INDEX idx_lokasi (lokasi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: users (untuk admin/authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'alumni') DEFAULT 'alumni',
    alumni_id INT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (alumni_id) REFERENCES alumni(id) ON DELETE SET NULL,
    INDEX idx_role (role),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO alumni (nama, email, no_hp, program, tahun_lulus, nilai_akhir, tempat_kerja, jabatan, kota) VALUES
('Dr. Ahmad Fauzi, S.Farm', 'ahmad.fauzi@email.com', '081234567890', 'UKOM', 2024, 85.50, 'RS Cipto Mangunkusumo', 'Apoteker', 'Jakarta'),
('apt. Siti Nurhaliza, S.Farm', 'siti.nurhaliza@email.com', '081234567891', 'CPNS', 2023, 88.75, 'Dinas Kesehatan Provinsi Jawa Barat', 'PNS Apoteker', 'Bandung'),
('apt. Budi Santoso, S.Farm', 'budi.santoso@email.com', '081234567892', 'P3K', 2024, 82.30, 'Puskesmas Kecamatan', 'Tenaga Kesehatan P3K', 'Surabaya'),
('apt. Ratna Dewi, S.Farm', 'ratna.dewi@email.com', '081234567893', 'UKOM', 2023, 90.00, 'Apotek Kimia Farma', 'Apoteker Penanggung Jawab', 'Yogyakarta'),
('apt. Eko Prasetyo, S.Farm', 'eko.prasetyo@email.com', '081234567894', 'CPNS', 2024, 86.20, 'BPOM RI', 'PNS', 'Jakarta');

INSERT INTO testimonials (alumni_id, testimoni, rating, is_approved, is_featured) VALUES
(1, 'Bimbel Farmasi sangat membantu saya lulus UKOM. Materinya lengkap dan pengajarnya profesional. Terima kasih!', 5, TRUE, TRUE),
(2, 'Alhamdulillah bisa lolos CPNS berkat bimbingan intensif dari Bimbel Farmasi. Highly recommended!', 5, TRUE, TRUE),
(3, 'Program P3K-nya terstruktur dengan baik. Soal-soal latihan mirip dengan ujian sesungguhnya.', 4, TRUE, FALSE),
(4, 'Instruktur yang berpengalaman dan metode belajar yang efektif. Sukses terus Bimbel Farmasi!', 5, TRUE, TRUE),
(5, 'Investasi terbaik untuk masa depan karir. Worth it banget!', 5, TRUE, FALSE);

INSERT INTO statistics (program, tahun, total_peserta, total_lulus, persentase_lulus, rata_rata_nilai) VALUES
('UKOM', 2024, 150, 135, 90.00, 85.50),
('UKOM', 2023, 120, 105, 87.50, 84.20),
('CPNS', 2024, 80, 65, 81.25, 82.30),
('CPNS', 2023, 70, 58, 82.86, 83.10),
('P3K', 2024, 100, 85, 85.00, 80.50),
('P3K', 2023, 90, 75, 83.33, 81.20);

INSERT INTO jobs (alumni_id, nama_perusahaan, posisi, lokasi, tanggal_mulai, masih_bekerja) VALUES
(1, 'RS Cipto Mangunkusumo', 'Apoteker', 'Jakarta Pusat', '2024-02-01', TRUE),
(2, 'Dinas Kesehatan Provinsi Jawa Barat', 'PNS Apoteker', 'Bandung', '2023-09-01', TRUE),
(3, 'Puskesmas Kecamatan Tambaksari', 'Tenaga Kesehatan P3K', 'Surabaya', '2024-03-15', TRUE),
(4, 'Apotek Kimia Farma', 'Apoteker Penanggung Jawab', 'Yogyakarta', '2023-08-01', TRUE),
(5, 'BPOM RI', 'PNS', 'Jakarta Selatan', '2024-04-01', TRUE);

-- Create default admin user (password: admin123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@bimbelfarmasi.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
