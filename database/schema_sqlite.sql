-- SQLite Schema for Portal Alumni Farmasi
-- Created: December 11, 2025

-- Table: alumni
CREATE TABLE IF NOT EXISTS alumni (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    no_hp VARCHAR(20),
    program TEXT CHECK(program IN ('UKOM', 'CPNS', 'P3K')) NOT NULL,
    tahun_lulus INTEGER NOT NULL,
    nilai_akhir DECIMAL(5,2),
    tempat_kerja VARCHAR(255),
    jabatan VARCHAR(255),
    status ENUM('aktif', 'non-aktif') DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table: testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    alumni_id INTEGER,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    pesan TEXT NOT NULL,
    is_approved BOOLEAN DEFAULT 0,
    is_featured BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (alumni_id) REFERENCES alumni(id)
);

-- Table: statistics
CREATE TABLE IF NOT EXISTS statistics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    program TEXT CHECK(program IN ('UKOM', 'CPNS', 'P3K')) NOT NULL,
    tahun INTEGER NOT NULL,
    total_alumni INTEGER DEFAULT 0,
    lulus_tes INTEGER DEFAULT 0,
    rate_kelulusan DECIMAL(5,2) DEFAULT 0.00,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data for testing
INSERT OR IGNORE INTO alumni (nama, email, no_hp, program, tahun_lulus, nilai_akhir, tempat_kerja, jabatan, status) VALUES
('John Doe', 'john@example.com', '08123456789', 'UKOM', 2023, 85.50, 'RS Jakarta', 'Apoteker', 'aktif'),
('Jane Smith', 'jane@example.com', '08123456790', 'CPNS', 2023, 88.75, 'Kemkes', 'ASN', 'aktif'),
('Bob Wilson', 'bob@example.com', '08123456791', 'P3K', 2023, 82.25, 'Puskesmas', 'TTK', 'aktif');

INSERT OR IGNORE INTO testimonials (alumni_id, nama, email, pesan, is_approved, is_featured) VALUES
(1, 'John Doe', 'john@example.com', 'Portal ini sangat membantu dalam persiapan UKOM. Materinya lengkap dan mudah dipahami.', 1, 1),
(2, 'Jane Smith', 'jane@example.com', 'Terima kasih atas bimbingannya. Berhasil lulus CPNS berkat portal ini.', 1, 1);

INSERT OR IGNORE INTO statistics (program, tahun, total_alumni, lulus_tes, rate_kelulusan) VALUES
('UKOM', 2023, 150, 142, 94.67),
('CPNS', 2023, 89, 76, 85.39),
('P3K', 2023, 67, 58, 86.57);