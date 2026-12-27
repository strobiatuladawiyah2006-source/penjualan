CREATE DATABASE IF NOT EXISTS db_penjualan;
USE db_penjualan;

CREATE TABLE barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL
);

CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_barang VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  jumlah INT NOT NULL,
  total INT NOT NULL,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO barang (nama, harga, stok) VALUES
('Buku Tulis', 5000, 50),
('Pensil', 2500, 100),
('Penggaris', 4000, 30);
