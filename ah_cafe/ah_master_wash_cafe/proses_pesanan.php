<?php

require_once __DIR__ . '/config/Csrf.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/TransaksiPesanan.php';


// ==========================================
// VALIDASI METODE POST
// ==========================================

Csrf::wajibPost();


// ==========================================
// VALIDASI KODE TRANSAKSI
// ==========================================

$kode = $_POST['kode'] ?? '';

if (
    !is_string($kode) ||
    !preg_match('/^TRX[A-F0-9]{16}$/D', $kode)
) {

    Csrf::gagal(
        400,
        'Kode transaksi tidak valid.'
    );
}


// ==========================================
// VALIDASI TOKEN CSRF
// ==========================================

Csrf::periksa('jual:' . $kode);


// ==========================================
// VALIDASI DATA PENJUALAN
// ==========================================

if (
    !is_string($_POST['meja'] ?? null) ||
    !is_string($_POST['metode'] ?? null) ||
    !is_array($_POST['jumlah'] ?? null)
) {

    Csrf::gagal(
        422,
        'Data penjualan belum lengkap.'
    );
}


// ==========================================
// MENGAMBIL DATA FORMULIR
// ==========================================

$meja = trim($_POST['meja']);

$metode = $_POST['metode'];

$jumlah = $_POST['jumlah'];


// ==========================================
// PROSES PENYIMPANAN PENJUALAN
// ==========================================

try {

    // Membuat objek Database
    $db = new Database();

    // Membuat objek TransaksiPesanan
    $trx = new TransaksiPesanan(
        $db->getKoneksi()
    );

    // Menyimpan data penjualan
    $id = $trx->simpanPenjualan(
        $kode,
        $meja,
        $metode,
        $jumlah
    );

    // Mengarahkan ke detail transaksi
    header(
        'Location: detail_pesanan.php?id=' . $id,
        true,
        303
    );

    exit;


// ==========================================
// PENANGANAN KESALAHAN INPUT
// ==========================================

} catch (DomainException $e) {

    Csrf::gagal(
        422,
        $e->getMessage()
    );


// ==========================================
// PENANGANAN KESALAHAN DATABASE
// ==========================================

} catch (PDOException $e) {

    // Mencegah transaksi ganda
    if (($e->errorInfo[1] ?? 0) == 1062) {

        Csrf::gagal(
            409,
            'Transaksi sudah tercatat. Periksa daftar pesanan.'
        );
    }

    Csrf::gagal(
        500,
        'Gagal menyimpan penjualan. Periksa koneksi dan kolom menu_id.'
    );
}