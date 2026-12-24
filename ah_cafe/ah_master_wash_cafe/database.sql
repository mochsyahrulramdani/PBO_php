CREATE DATABASE IF NOT EXISTS db_ah_cafe
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_ah_cafe;

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_menu VARCHAR(20) NOT NULL UNIQUE,
    nama_menu VARCHAR(100) NOT NULL,
    kategori ENUM('Kopi', 'Non-Kopi', 'Makanan', 'Minuman') NOT NULL DEFAULT 'Kopi',
    harga INT UNSIGNED NOT NULL DEFAULT 0,
    tersedia TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi VARCHAR(20) NOT NULL UNIQUE,
    no_meja VARCHAR(10) NOT NULL,
    waktu_pemesanan VARCHAR(30) NOT NULL,
    metode_pembayaran VARCHAR(30) NOT NULL DEFAULT 'QRIS',
    total_harga INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('Menunggu', 'Di Proses', 'Selesai') NOT NULL DEFAULT 'Menunggu',
    status_bayar VARCHAR(30) NOT NULL DEFAULT 'Berhasil'
);

CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    nama_menu VARCHAR(100) NOT NULL,
    jumlah INT UNSIGNED NOT NULL DEFAULT 1,
    harga_satuan INT UNSIGNED NOT NULL DEFAULT 0,
    subtotal INT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
);

INSERT INTO menu (kode_menu, nama_menu, kategori, harga, tersedia) VALUES
('MN001', 'Kopi Susu Gula Aren', 'Kopi', 13000, 1),
('MN002', 'Chicken Katsu', 'Makanan', 20000, 1),
('MN003', 'Matcha Latte', 'Non-Kopi', 16000, 0),
('MN004', 'Chicken Teriyaki', 'Makanan', 20000, 1),
('MN005', 'French Fries', 'Makanan', 10000, 1);

INSERT INTO pesanan (id_transaksi, no_meja, waktu_pemesanan, metode_pembayaran, total_harga, status, status_bayar) VALUES
('TRX001', '030', '15-12-2026 14.00', 'QRIS', 33000, 'Menunggu', 'Berhasil'),
('TRX002', '029', '15-12-2026 14.30', 'Tunai', 35000, 'Di Proses', 'Berhasil'),
('TRX003', '028', '15-12-2026 14.55', 'QRIS', 65000, 'Selesai', 'Berhasil');

INSERT INTO detail_pesanan (pesanan_id, nama_menu, jumlah, harga_satuan, subtotal) VALUES
(1, 'Kopi Susu Gula Aren', 1, 18000, 18000),
(1, 'Matcha Latte', 1, 15000, 15000),
(2, 'Chicken Katsu', 1, 20000, 20000),
(2, 'Matcha Latte', 1, 15000, 15000),
(3, 'Chicken Teriyaki', 2, 20000, 40000),
(3, 'French Fries', 1, 10000, 10000),
(3, 'Matcha Latte', 1, 15000, 15000);
