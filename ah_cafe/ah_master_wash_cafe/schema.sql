-- =====================================================
-- DATABASE AH MASTER WASH CAFE
-- MINI PROJECT PEMROGRAMAN BERORIENTASI OBJEK
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_ah_cafe
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_ah_cafe;


-- =====================================================
-- 1. TABEL MENU
-- =====================================================

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_menu VARCHAR(20) NOT NULL UNIQUE,
    nama_menu VARCHAR(100) NOT NULL,

    kategori ENUM(
        'Kopi',
        'Non-Kopi',
        'Makanan',
        'Minuman'
    ) NOT NULL DEFAULT 'Kopi',

    harga INT UNSIGNED NOT NULL DEFAULT 0,
    tersedia TINYINT(1) NOT NULL DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_menu_tersedia
        CHECK (tersedia IN (0, 1))

) ENGINE=InnoDB;


-- =====================================================
-- 2. TABEL PESANAN
-- =====================================================

CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi VARCHAR(20) NOT NULL UNIQUE,
    no_meja VARCHAR(10) NOT NULL,
    waktu_pemesanan VARCHAR(30) NOT NULL,

    metode_pembayaran VARCHAR(30)
        NOT NULL DEFAULT 'QRIS',

    total_harga INT UNSIGNED
        NOT NULL DEFAULT 0,

    status ENUM(
        'Menunggu',
        'Di Proses',
        'Selesai'
    ) NOT NULL DEFAULT 'Menunggu',

    status_bayar VARCHAR(30)
        NOT NULL DEFAULT 'Berhasil'

) ENGINE=InnoDB;


-- =====================================================
-- 3. TABEL DETAIL PESANAN
-- =====================================================

CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,

    pesanan_id INT NOT NULL,
    menu_id INT NULL,

    nama_menu VARCHAR(100) NOT NULL,

    jumlah INT UNSIGNED NOT NULL DEFAULT 1,

    harga_satuan INT UNSIGNED NOT NULL DEFAULT 0,

    subtotal INT UNSIGNED NOT NULL DEFAULT 0,

    CONSTRAINT chk_detail_jumlah
        CHECK (jumlah > 0),

    CONSTRAINT fk_detail_pesanan
        FOREIGN KEY (pesanan_id)
        REFERENCES pesanan(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_detail_menu
        FOREIGN KEY (menu_id)
        REFERENCES menu(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL

) ENGINE=InnoDB;


-- =====================================================
-- 4. DATA AWAL MENU
-- =====================================================

INSERT INTO menu
    (kode_menu, nama_menu, kategori, harga, tersedia)
VALUES
    ('MN001', 'Kopi Susu Gula Aren', 'Kopi', 13000, 1),
    ('MN002', 'Chicken Katsu', 'Makanan', 20000, 1),
    ('MN003', 'Matcha Latte', 'Non-Kopi', 16000, 0),
    ('MN004', 'Chicken Teriyaki', 'Makanan', 20000, 1),
    ('MN005', 'French Fries', 'Makanan', 10000, 1)

ON DUPLICATE KEY UPDATE
    kode_menu = VALUES(kode_menu);


-- =====================================================
-- 5. DATA AWAL PESANAN
-- =====================================================

INSERT INTO pesanan (
    id_transaksi,
    no_meja,
    waktu_pemesanan,
    metode_pembayaran,
    total_harga,
    status,
    status_bayar
)
VALUES
    (
        'TRX001',
        '030',
        '15-12-2026 14.00',
        'QRIS',
        33000,
        'Menunggu',
        'Berhasil'
    ),
    (
        'TRX002',
        '029',
        '15-12-2026 14.30',
        'Tunai',
        35000,
        'Di Proses',
        'Berhasil'
    ),
    (
        'TRX003',
        '028',
        '15-12-2026 14.55',
        'QRIS',
        65000,
        'Selesai',
        'Berhasil'
    )

ON DUPLICATE KEY UPDATE
    id_transaksi = VALUES(id_transaksi);


-- =====================================================
-- 6. DATA AWAL DETAIL PESANAN
-- =====================================================

INSERT INTO detail_pesanan (
    pesanan_id,
    menu_id,
    nama_menu,
    jumlah,
    harga_satuan,
    subtotal
)
SELECT
    p.id,
    m.id,
    m.nama_menu,
    d.jumlah,
    d.harga_satuan,
    d.jumlah * d.harga_satuan
FROM (
    SELECT 'TRX001' AS transaksi,
           'MN001' AS kode,
           1 AS jumlah,
           18000 AS harga_satuan

    UNION ALL
    SELECT 'TRX001', 'MN003', 1, 15000

    UNION ALL
    SELECT 'TRX002', 'MN002', 1, 20000

    UNION ALL
    SELECT 'TRX002', 'MN003', 1, 15000

    UNION ALL
    SELECT 'TRX003', 'MN004', 2, 20000

    UNION ALL
    SELECT 'TRX003', 'MN005', 1, 10000

    UNION ALL
    SELECT 'TRX003', 'MN003', 1, 15000

) AS d

INNER JOIN pesanan p
    ON p.id_transaksi = d.transaksi

INNER JOIN menu m
    ON m.kode_menu = d.kode

WHERE NOT EXISTS (
    SELECT 1
    FROM detail_pesanan dp
    WHERE dp.pesanan_id = p.id
      AND dp.menu_id = m.id
);