CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

-- Skema users (Praktikum 10 + kolom autentikasi Praktikum 11)
-- Instalasi BARU: file ini sudah cukup.
-- Database LAMA (tabel users sudah ada): jalankan migrasi_praktikum11.sql.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori_id INT NULL,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    tag VARCHAR(255) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO kategori (nama) VALUES ('Teknologi'), ('Pendidikan'), ('Berita');
