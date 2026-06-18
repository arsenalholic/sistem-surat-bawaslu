-- Membuat database untuk sistem surat Bawaslu
CREATE DATABASE IF NOT EXISTS db_surat_bawaslu;
USE db_surat_bawaslu;

-- Membuat tabel untuk surat
CREATE TABLE IF NOT EXISTS surats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_surat INT NOT NULL,
    jenis_surat ENUM('Masuk', 'Keluar') NOT NULL,
    kode_surat ENUM('PL', 'KP', 'PP', 'HK', 'KA', 'PR', 'OT', 'TI', 'RW', 'RT', 'KU', 'PM', 'HM', 'PW') NOT NULL,
    nomer_surat VARCHAR(100) NOT NULL,
    tanggal_surat DATE NOT NULL,
    perihal TEXT NOT NULL,
    file_surat VARCHAR(255), -- URL ke Google Drive atau path file
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Membuat tabel untuk nomor urut otomatis
CREATE TABLE IF NOT EXISTS nomor_uruts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_surat ENUM('Masuk', 'Keluar') NOT NULL,
    tahun INT NOT NULL,
    nomor_terakhir INT DEFAULT 0,
    UNIQUE KEY unique_jenis_tahun (jenis_surat, tahun)
);

-- Insert nomor urut awal untuk tahun 2025
INSERT IGNORE INTO nomor_uruts (jenis_surat, tahun, nomor_terakhir) VALUES
('Masuk', 2025, 0),
('Keluar', 2025, 0);

-- Membuat user untuk akses database (opsional)
CREATE USER IF NOT EXISTS 'bawaslu_user'@'localhost' IDENTIFIED BY 'bawaslu_password';
GRANT ALL PRIVILEGES ON db_surat_bawaslu.* TO 'bawaslu_user'@'localhost';
FLUSH PRIVILEGES;