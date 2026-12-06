-- Jalankan di phpMyAdmin (tab SQL) atau import file ini
CREATE DATABASE IF NOT EXISTS db_batagor CHARACTER SET utf8mb4;
USE db_batagor;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  harga INT NOT NULL DEFAULT 5000,
  stok INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produk_id INT NOT NULL,
  jumlah INT NOT NULL,
  level_pedas VARCHAR(20) NOT NULL,
  total INT NOT NULL,
  uang_diterima INT NOT NULL,
  kembalian INT NOT NULL,
  tanggal DATETIME NOT NULL,
  FOREIGN KEY (produk_id) REFERENCES produk(id)
);

INSERT INTO produk (nama, harga, stok) VALUES ('Batagor', 5000, 50), ('Cimol', 5000, 50);
-- User login dibuat otomatis saat pertama kali membuka web:
-- username: mayzalin | password: admin123
