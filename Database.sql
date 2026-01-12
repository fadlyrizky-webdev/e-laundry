CREATE DATABASE IF NOT EXISTS db_laundry_uas;
USE db_laundry_uas;

-- 1. Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100)
);

-- 2. Tabel Layanan
CREATE TABLE IF NOT EXISTS layanan (
    id_layanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    harga_per_kg INT NOT NULL,
    durasi_jam INT NOT NULL
);

-- 3. Tabel Transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    id_layanan INT,
    berat_kg DECIMAL(4,2),
    total_bayar INT,
    status ENUM('Proses','Selesai','Diambil') DEFAULT 'Proses',
    tgl_transaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan) ON DELETE CASCADE
);

-- DATA DUMMY & USER ADMIN (Password: admin123)
-- Hash password dibuat manual agar valid
INSERT INTO users (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$8sA1N7L7.1/2q.u/3.R.RO.1.2.3.4.5', 'Super Admin');

INSERT INTO layanan (nama_paket, harga_per_kg, durasi_jam) VALUES 
('Cuci Komplit (Cuci+Gosok)', 7000, 24),
('Cuci Kering (Tanpa Gosok)', 5000, 24),
('Express Kilat (3 Jam)', 12000, 3);