-- Database Praktikum 10 : PHP OOP dan Framework Modular
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,                 -- Praktikum 11
    role  VARCHAR(20) NOT NULL DEFAULT 'user'            -- Praktikum 11
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE artikel (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    judul       VARCHAR(150) NOT NULL,
    kategori_id INT NULL,
    status      ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    tag         VARCHAR(100) NOT NULL DEFAULT '',
    isi         TEXT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- password_hash '!' = akun data awal TIDAK bisa dipakai login (bukan hash valid).
-- Buat akun baru lewat /auth/register.
INSERT INTO users (nama, email, password_hash) VALUES
 ('Budi Santoso', 'budi@example.com', '!'),
 ('Siti Aminah',  'siti@example.com', '!');

INSERT INTO kategori (nama) VALUES ('Teknologi'), ('Pendidikan'), ('Berita');

INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
 ('Mengenal OOP pada PHP', 1, 'publish', 'PHP,OOP', 'OOP menyusun program berdasarkan object yang memiliki property dan method.'),
 ('Routing dengan Front Controller', 1, 'draft', 'PHP,Web', 'Semua request masuk melalui index.php lalu diarahkan ke modul yang sesuai.'),
 ('Tips Belajar Pemrograman Web', 2, 'publish', 'Web', 'Kerjakan latihan secara berurutan dan catat setiap kendala beserta solusinya.');
