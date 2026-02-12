-- 1. Buat Database Baru (Pastikan bersih)
DROP DATABASE IF EXISTS pos_kasir;
CREATE DATABASE pos_kasir;
USE pos_kasir;

-- 2. Tabel Users (Manajemen Pengguna - FITUR BARU)
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama_lengkap VARCHAR(100) NOT NULL,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'kasir', 'manajer') DEFAULT 'kasir',
  status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Pengaturan Toko (Settings - FITUR BARU)
CREATE TABLE pengaturan (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama_toko VARCHAR(100) NOT NULL,
  alamat_toko TEXT NOT NULL,
  no_telp VARCHAR(20) NOT NULL,
  logo VARCHAR(255) DEFAULT NULL,
  footer_struk TEXT
);

-- 4. Tabel Kategori
CREATE TABLE kategori (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Tabel Produk
CREATE TABLE produk (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kategori_id INT,
  kode VARCHAR(50) UNIQUE NOT NULL,
  nama VARCHAR(255) NOT NULL,
  harga_jual DECIMAL(12,2) NOT NULL,
  harga_beli DECIMAL(12,2) NOT NULL,
  stok INT DEFAULT 0,
  gambar VARCHAR(255),
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- 6. Tabel Transaksi (Diperbarui dengan kolom user_id, bayar, kembalian)
CREATE TABLE transaksi (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT, -- Kolom Baru: Relasi ke User
  no_transaksi VARCHAR(50) UNIQUE NOT NULL,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  kasir_nama VARCHAR(100) NOT NULL, -- Snapshot nama kasir (jika user dihapus)
  subtotal DECIMAL(12,2) NOT NULL,
  diskon DECIMAL(12,2) DEFAULT 0,
  pajak DECIMAL(12,2) DEFAULT 0,
  total DECIMAL(12,2) NOT NULL,
  bayar DECIMAL(12,2) NOT NULL DEFAULT 0, -- Kolom Baru: Uang Bayar
  kembalian DECIMAL(12,2) NOT NULL DEFAULT 0, -- Kolom Baru: Uang Kembalian
  metode_bayar VARCHAR(50),
  status VARCHAR(20) DEFAULT 'selesai',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 7. Tabel Detail Transaksi
CREATE TABLE transaksi_detail (
  id INT PRIMARY KEY AUTO_INCREMENT,
  transaksi_id INT NOT NULL,
  produk_id INT NOT NULL,
  qty INT NOT NULL,
  harga_satuan DECIMAL(12,2) NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
  FOREIGN KEY (produk_id) REFERENCES produk(id)
);

-- ==========================================
-- INSERT DATA DUMMY (DATA AWAL)
-- ==========================================

-- A. Data Users (Password: admin123)
INSERT INTO users (nama_lengkap, username, password, role) VALUES 
('Administrator Utama', 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'admin'),
('Staff Kasir 1', 'kasir', '85437877e3c88015c92c8192070f305c4867562092c422c53a253818617887e5', 'kasir'),
('Budi Manajer', 'manajer', '3c9909afec25354d551dae21590bb26e38d53f2173b8d3dc3eee4c9096965858', 'manajer');

-- B. Data Pengaturan Awal
INSERT INTO pengaturan (nama_toko, alamat_toko, no_telp, footer_struk) VALUES 
('POS KASIR MAJU JAYA', 'Jl. Teknologi No. 12, Jakarta Selatan', '0812-3456-7890', 'Terima kasih sudah berbelanja. Barang yang dibeli tidak dapat ditukar.');

-- C. Data Kategori
INSERT INTO kategori (nama) VALUES 
('Sembako'),        -- ID 1
('Tissue & Serbet'),-- ID 2
('Minuman'),        -- ID 3
('Makanan Ringan'); -- ID 4

-- D. Data Produk
INSERT INTO produk (kategori_id, kode, nama, harga_jual, harga_beli, stok, gambar) VALUES
(1, 'MG-001', 'Minyak Goreng Filma Pouch 1lt', 17000, 15000, 50, 'filma.jpg'),
(1, 'MG-002', 'Minyak Goreng Fortuna 2lt', 38000, 33000, 40, 'fortuna.jpg'),
(1, 'MG-003', 'Minyak Goreng Sania 2lt', 33000, 29000, 35, 'sania.jpg'),
(3, 'MN-001', 'So Klin Bio Matic 1600ml', 41300, 36000, 30, 'soklin.jpg'),
(3, 'MN-002', 'So Klin Liquid 1600ml', 32000, 28000, 25, 'soklin_liquid.jpg'),
(2, 'TS-001', 'Tissue Basah Mitu Baby 4 Sheets', 950, 700, 100, 'tissuemitu.jpg'),
(2, 'TS-002', 'Tissue Jolly 250 Sheet 2 Ply', 6800, 5000, 80, 'tissue_jolly.jpg'),
(2, 'TS-003', 'Tissue Paseo 60 Sheets 3 Ply', 8900, 6500, 60, 'paseo.jpg'),
(3, 'MK-001', 'Susu Ultra Milk Rasa Cokelat 1000ml', 17500, 14000, 45, 'susu_ultra.jpg'),
(3, 'MK-002', 'Tolak Angin Cair 15ml', 3500, 2500, 120, 'tolak_angin.jpg');

-- Create Index untuk performa query
CREATE INDEX idx_produk_kategori ON produk(kategori_id);
CREATE INDEX idx_produk_kode ON produk(kode);
CREATE INDEX idx_transaksi_tanggal ON transaksi(tanggal);
CREATE INDEX idx_transaksi_user ON transaksi(user_id);