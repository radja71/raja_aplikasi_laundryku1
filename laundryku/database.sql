-- LaundryKu Database Schema
-- Import via phpMyAdmin: Buat database "laundryku" lalu import file ini

CREATE DATABASE IF NOT EXISTS laundryku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laundryku;

-- Tabel Users (pelanggan & admin)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  no_hp VARCHAR(20) DEFAULT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Layanan
CREATE TABLE layanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_layanan VARCHAR(100) NOT NULL,
  harga_per_kg DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pesanan
CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_invoice VARCHAR(20) NOT NULL UNIQUE,
  user_id INT NOT NULL,
  layanan_id INT NOT NULL,
  berat DECIMAL(6,2) NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  catatan TEXT,
  status ENUM('Proses','Selesai','Diambil') DEFAULT 'Proses',
  tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
  tanggal_selesai DATETIME DEFAULT NULL,
  tanggal_diambil DATETIME DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (layanan_id) REFERENCES layanan(id)
);

-- Data awal admin (password: admin123)
INSERT INTO users (nama, email, password, role) VALUES
('Administrator','admin@laundryku.com','$2y$10$e0NRZ0IkM6m8wQYI0K1QeOFhGKzVxR1ZJ3kPjK5Vp5p5p5p5p5p5p','admin');
-- Note: Password di atas akan di-replace oleh installer.php agar hash valid

-- Data awal layanan
INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES
('Cuci Kering', 10000),
('Cuci Setrika', 9000),
('Cuci Basah', 4000),
('Setrika Saja', 4000),
('Bed Cover', 15000);
