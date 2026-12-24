<?php

require_once __DIR__ . '/config/Csrf.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Menu.php';
require_once __DIR__ . '/classes/MenuRepository.php';

// Memastikan permintaan menggunakan POST
Csrf::wajibPost();


// ==========================================
// VALIDASI ID MENU
// ==========================================

$inputId = $_POST['id'] ?? null;

if (!is_string($inputId)) {

    Csrf::gagal(
        400,
        'ID formulir tidak valid.'
    );
}

$id = $inputId === ''
    ? null
    : filter_var(
        $inputId,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
                'max_range' => 2147483647
            ]
        ]
    );

if ($id === false) {

    Csrf::gagal(
        400,
        'ID menu tidak valid.'
    );
}


// ==========================================
// VALIDASI TOKEN CSRF
// ==========================================

Csrf::periksa('simpan:' . $inputId);


// ==========================================
// MENGAMBIL DATA FORMULIR
// ==========================================

$nama = is_string($_POST['nama_menu'] ?? null)
    ? trim($_POST['nama_menu'])
    : '';

$kategori = $_POST['kategori'] ?? '';

$harga = filter_input(
    INPUT_POST,
    'harga',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 0,
            'max_range' => 4294967295
        ]
    ]
);

$tersedia = isset($_POST['tersedia']);


// ==========================================
// VALIDASI NAMA MENU
// ==========================================

if (
    !preg_match('/^[^[:cntrl:]]{1,100}$/uD', $nama) ||
    !preg_match('/\S/u', $nama)
) {

    Csrf::gagal(
        422,
        'Nama menu wajib diisi dengan 1 sampai 100 karakter.'
    );
}


// ==========================================
// VALIDASI KATEGORI
// ==========================================

$kategoriValid = [
    'Kopi',
    'Non-Kopi',
    'Makanan',
    'Minuman'
];

if (!in_array($kategori, $kategoriValid, true)) {

    Csrf::gagal(
        422,
        'Kategori tidak valid.'
    );
}


// ==========================================
// VALIDASI HARGA
// ==========================================

if ($harga === false || $harga === null) {

    Csrf::gagal(
        422,
        'Harga harus berupa bilangan bulat dari 0 sampai 4294967295.'
    );
}


// ==========================================
// VALIDASI STATUS KETERSEDIAAN
// ==========================================

if (
    isset($_POST['tersedia']) &&
    $_POST['tersedia'] !== '1'
) {

    Csrf::gagal(
        422,
        'Status menu tidak valid.'
    );
}


// ==========================================
// PROSES PENYIMPANAN DATA
// ==========================================

try {

    // Membuat objek database
    $db = new Database();

    // Membuat objek repository
    $repo = new MenuRepository(
        $db->getKoneksi()
    );

    // Memeriksa apakah proses edit atau tambah
    if ($id !== null) {

        // Mengambil data menu lama
        $lama = $repo->cariById($id);

        if (!$lama) {

            Csrf::gagal(
                404,
                'Menu tidak ditemukan.'
            );
        }

        // Mempertahankan kode menu lama
        $kode = $lama['kode_menu'];

    } else {

        // Mengambil seluruh kode menu yang sudah digunakan
        $terpakai = array_fill_keys(
            array_map(
                'strtoupper',
                array_column(
                    $repo->semua(),
                    'kode_menu'
                )
            ),
            true
        );

        // Membuat kode menu otomatis
        $nomor = 1;

        do {

            $kode = sprintf(
                'MN%03d',
                $nomor++
            );

        } while (isset($terpakai[$kode]));
    }


    // ==========================================
    // IMPLEMENTASI OBJEK MENU
    // ==========================================

    $menu = new Menu(
        $kode,
        $nama,
        $kategori,
        $harga,
        $tersedia
    );

    // Mengambil data melalui getter
    $data = [
        'kode_menu' => $menu->getKode(),
        'nama_menu' => $menu->getNama(),
        'kategori'  => $menu->getKategori(),
        'harga'     => $menu->getHarga()
    ];

    // Menyesuaikan dengan MenuRepository sebelumnya
    if ($menu->isTersedia()) {

        $data['tersedia'] = 1;
    }


    // ==========================================
    // PROSES TAMBAH DAN UBAH
    // ==========================================

    if ($id === null) {

        // Menambahkan menu baru
        $repo->tambah($data);

    } else {

        // Mengubah menu lama
        $repo->ubah($id, $data);
    }

    // Kembali ke halaman daftar menu
    header('Location: index.php', true, 303);

    exit;


} catch (PDOException $e) {

    // Menangani kode menu duplikat
    if (($e->errorInfo[1] ?? 0) == 1062) {

        Csrf::gagal(
            409,
            'Kode menu sudah digunakan. Silakan ulangi penambahan.'
        );
    }

    Csrf::gagal(
        500,
        'Gagal menyimpan menu. Periksa koneksi database.'
    );

} catch (InvalidArgumentException | DomainException $e) {

    Csrf::gagal(
        422,
        'Data menu tidak memenuhi aturan kelas Menu.'
    );
}