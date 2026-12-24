<?php

require_once __DIR__ . '/config/Csrf.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';


// ==========================================
// MEMASTIKAN PERMINTAAN MENGGUNAKAN POST
// ==========================================

Csrf::wajibPost();


// ==========================================
// VALIDASI ID MENU
// ==========================================

$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 2147483647
        ]
    ]
);

if (!$id) {

    Csrf::gagal(
        400,
        'ID menu tidak valid.'
    );
}


// ==========================================
// VALIDASI TOKEN CSRF
// ==========================================

Csrf::periksa('hapus:' . $id);


// ==========================================
// PROSES PENGHAPUSAN MENU
// ==========================================

try {

    // Membuat objek database
    $db = new Database();

    // Membuat objek MenuRepository
    $repo = new MenuRepository(
        $db->getKoneksi()
    );

    // Memeriksa keberadaan menu
    $menu = $repo->cariById($id);

    if (!$menu) {

        Csrf::gagal(
            404,
            'Menu tidak ditemukan.'
        );
    }

    // Menghapus menu berdasarkan ID
    $repo->hapus($id);

    // Kembali ke halaman daftar menu
    header('Location: index.php', true, 303);

    exit;

} catch (PDOException $e) {

    Csrf::gagal(
        500,
        'Menu gagal dihapus. Periksa koneksi dan relasi database.'
    );
}