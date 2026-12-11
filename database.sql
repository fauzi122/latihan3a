-- 1. Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS latihan3a;
USE latihan3a;

-- 2. Buat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    kode VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Petugas merupakan user yang ditugaskan mengelola buku.
CREATE TABLE IF NOT EXISTS petugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL UNIQUE,
    CONSTRAINT fk_petugas_user FOREIGN KEY (id_user) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Setiap buku dikelola oleh seorang petugas.
CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    jenis_buku VARCHAR(100) NOT NULL DEFAULT '',
    penulis VARCHAR(255) NOT NULL,
    penerbit VARCHAR(255) NOT NULL DEFAULT '',
    cover_buku VARCHAR(255) DEFAULT NULL,
    id_petugas INT NOT NULL,
    CONSTRAINT fk_buku_petugas FOREIGN KEY (id_petugas) REFERENCES petugas(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 3. Tambahkan contoh data
INSERT INTO users (nama, username, email, kode, password) VALUES
('Budi Santoso', 'budis', 'budi@example.com', 'USR001', '$2y$12$kJcjTMZC3.Pl43bztWxpt.7bsBGDr9xyz0SED3Q1TNeSjmTgV5pMu'),
('Siti Aminah', 'sitiaminah', 'siti@example.com', 'USR002', '$2y$12$kJcjTMZC3.Pl43bztWxpt.7bsBGDr9xyz0SED3Q1TNeSjmTgV5pMu'),
('Ahmad Fauzi', 'ahmadf', 'ahmad@example.com', 'USR003', '$2y$12$kJcjTMZC3.Pl43bztWxpt.7bsBGDr9xyz0SED3Q1TNeSjmTgV5pMu'),
('Dewi Lestari', 'dewil', 'dewi@example.com', 'USR004', '$2y$12$kJcjTMZC3.Pl43bztWxpt.7bsBGDr9xyz0SED3Q1TNeSjmTgV5pMu')
ON DUPLICATE KEY UPDATE
nama = VALUES(nama),
username = VALUES(username),
kode = VALUES(kode),
password = VALUES(password);

-- Petugas contoh untuk mengelola koleksi buku.
INSERT INTO petugas (id_user)
SELECT id FROM users WHERE email = 'budi@example.com'
ON DUPLICATE KEY UPDATE id_user = VALUES(id_user);

-- Contoh koleksi dengan cover ilustrasi lokal.
INSERT INTO buku (judul, jenis_buku, penulis, penerbit, cover_buku, id_petugas)
SELECT 'Atlas Langit Nusantara', 'Sains & Geografi', 'Raka Pradipta', 'Cakrawala Ilmu',
       'frontend/assets/covers/atlas-langit-nusantara.svg', petugas.id
FROM petugas INNER JOIN users ON users.id = petugas.id_user
WHERE users.email = 'budi@example.com'
  AND NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Atlas Langit Nusantara')
LIMIT 1;

INSERT INTO buku (judul, jenis_buku, penulis, penerbit, cover_buku, id_petugas)
SELECT 'Rahasia Kebun Bintang', 'Fiksi Remaja', 'Nara Putri', 'Pustaka Pelita',
       'frontend/assets/covers/rahasia-kebun-bintang.svg', petugas.id
FROM petugas INNER JOIN users ON users.id = petugas.id_user
WHERE users.email = 'budi@example.com'
  AND NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Rahasia Kebun Bintang')
LIMIT 1;

INSERT INTO buku (judul, jenis_buku, penulis, penerbit, cover_buku, id_petugas)
SELECT 'Eksperimen Sains di Rumah', 'Sains', 'Dimas Wicaksono', 'Lentera Edukasi',
       'frontend/assets/covers/eksperimen-sains.svg', petugas.id
FROM petugas INNER JOIN users ON users.id = petugas.id_user
WHERE users.email = 'budi@example.com'
  AND NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Eksperimen Sains di Rumah')
LIMIT 1;

INSERT INTO buku (judul, jenis_buku, penulis, penerbit, cover_buku, id_petugas)
SELECT 'Jejak Sejarah Nusantara', 'Sejarah', 'Maya Lestari', 'Aksara Muda',
       'frontend/assets/covers/jejak-sejarah-nusantara.svg', petugas.id
FROM petugas INNER JOIN users ON users.id = petugas.id_user
WHERE users.email = 'budi@example.com'
  AND NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Jejak Sejarah Nusantara')
LIMIT 1;

INSERT INTO buku (judul, jenis_buku, penulis, penerbit, cover_buku, id_petugas)
SELECT 'Matematika yang Menyenangkan', 'Pendidikan', 'Aruna Wijaya', 'Cerdas Pustaka',
       'frontend/assets/covers/matematika-menyenangkan.svg', petugas.id
FROM petugas INNER JOIN users ON users.id = petugas.id_user
WHERE users.email = 'budi@example.com'
  AND NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Matematika yang Menyenangkan')
LIMIT 1;

INSERT INTO buku (judul, jenis_buku, penulis, penerbit, cover_buku, id_petugas)
SELECT 'Cerita dari Pesisir', 'Cerita Rakyat', 'Sekar Ayu', 'Pustaka Bahari',
       'frontend/assets/covers/cerita-pesisir.svg', petugas.id
FROM petugas INNER JOIN users ON users.id = petugas.id_user
WHERE users.email = 'budi@example.com'
  AND NOT EXISTS (SELECT 1 FROM buku WHERE judul = 'Cerita dari Pesisir')
LIMIT 1;

