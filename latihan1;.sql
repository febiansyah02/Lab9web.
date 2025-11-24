CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
  id_barang INT(10) AUTO_INCREMENT PRIMARY KEY,
  kategori VARCHAR(50),
  nama VARCHAR(100),
  gambar VARCHAR(255),
  harga_beli DECIMAL(12,0),
  harga_jual DECIMAL(12,0),
  stok INT(6)
);

INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES
('Elektronik', 'HP Samsung Android', '', 2000000, 2400000, 5),
('Elektronik', 'HP Xiaomi Android', '', 1000000, 1400000, 5),
('Elektronik', 'HP OPPO Android', '', 1800000, 2300000, 5);
