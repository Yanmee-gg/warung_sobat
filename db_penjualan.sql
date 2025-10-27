-- db_penjualan.sql
CREATE DATABASE IF NOT EXISTS db_penjualan;
USE db_penjualan;

CREATE TABLE IF NOT EXISTS pelanggan (
  id_pelanggan INT(11) AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  no_hp VARCHAR(20),
  alamat TEXT
);

CREATE TABLE IF NOT EXISTS produk (
  id_produk INT(11) AUTO_INCREMENT PRIMARY KEY,
  kode_produk VARCHAR(20) UNIQUE NOT NULL,
  nama_produk VARCHAR(100) NOT NULL,
  kategori VARCHAR(50),
  harga DECIMAL(10,2) NOT NULL,
  stok INT(11) DEFAULT 0
);

CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi INT(11) AUTO_INCREMENT PRIMARY KEY,
  tanggal_transaksi DATE NOT NULL,
  id_pelanggan INT(11),
  total_harga DECIMAL(12,2),
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS detail_transaksi (
  id_detail INT(11) AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT(11),
  id_produk INT(11),
  jumlah INT(11),
  subtotal DECIMAL(12,2),
  FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
  FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE SET NULL
);

INSERT INTO pelanggan (nama_pelanggan, email, no_hp, alamat) VALUES
('Wayan Juliana','wayan@example.com','081234567890','Bandar Lampung'),
('Budi Santoso','budi@example.com','081122334455','Bandar Lampung');

INSERT INTO produk (kode_produk,nama_produk,kategori,harga,stok) VALUES
('P001','Cabe Merah','Bumbu',12000.00,100),
('P002','Gula Pasir','Bahan Kue',15000.00,50);
