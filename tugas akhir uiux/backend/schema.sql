CREATE DATABASE IF NOT EXISTS simas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simas;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    nip VARCHAR(30) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin','pimpinan') NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS surat_masuk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_surat VARCHAR(80) NOT NULL,
    pengirim VARCHAR(150) NOT NULL,
    unit_tujuan VARCHAR(100) NOT NULL,
    perihal VARCHAR(200) NOT NULL,
    isi_ringkas TEXT NULL,
    dokumen VARCHAR(255) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Baru',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS surat_keluar (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_surat VARCHAR(80) NOT NULL,
    tujuan VARCHAR(150) NOT NULL,
    perihal VARCHAR(200) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS disposisi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_surat VARCHAR(80) NOT NULL,
    ditujukan_kepada VARCHAR(150) NOT NULL,
    instruksi TEXT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Diterima',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Password default semua akun: password
INSERT INTO users (username,email,nip,password_hash,role,nama) VALUES
('admin','admin@simas.local','ADMIN-001','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','Administrator'),
('staff','staff@simas.local','STAFF-001','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','user','Staff Administrasi'),
('pimpinan','pimpinan@simas.local','PIMP-001','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pimpinan','Pimpinan')
ON DUPLICATE KEY UPDATE username=VALUES(username);
