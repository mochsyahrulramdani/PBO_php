<?php

require_once __DIR__ . '/config/Csrf.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';

Csrf::mulai();

$hasil = [];
$pesan = '';
$idKosong = null;


// ==========================================
// FUNGSI PENCATATAN HASIL PENGUJIAN
// ==========================================

function uji(
    string $nama,
    bool $benar,
    string $bukti
): void {

    global $hasil;

    $hasil[] = [
        $nama,
        $benar,
        $benar ? $bukti : 'Hasil tidak sesuai'
    ];

    if (!$benar) {
        throw new RuntimeException();
    }
}


// ==========================================
// FUNGSI KEAMANAN OUTPUT HTML
// ==========================================

function aman($nilai): string
{
    return htmlspecialchars(
        (string) $nilai,
        ENT_QUOTES,
        'UTF-8'
    );
}


// ==========================================
// PROSES PENGUJIAN CRUD
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    Csrf::periksa('demo-crud');

    try {

        // Membuat objek Database
        $database = new Database();

        $db = $database->getKoneksi();

        // Membuat objek MenuRepository
        $repo = new MenuRepository($db);


        // ==================================
        // 1. PENGUJIAN KONEKSI DATABASE
        // ==================================

        uji(
            'Koneksi PDO',
            $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql'
            && (int)$db->query('SELECT 1')->fetchColumn() === 1,
            'MySQL merespons SELECT 1'
        );


        // Memastikan tabel menggunakan InnoDB
        $cek = $db->query(
            "SELECT COUNT(*)
             FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE()
             AND TABLE_NAME IN (
                'menu',
                'detail_pesanan',
                'pesanan'
             )
             AND ENGINE = 'InnoDB'"
        )->fetchColumn();

        if ((int)$cek !== 3) {
            throw new RuntimeException();
        }


        // ==================================
        // MEMBUAT DATA PENGUJIAN
        // ==================================

        $kode = 'MN' . random_int(
            100000000,
            999999999
        );

        $data = [
            'kode_menu' => $kode,
            'nama_menu' => 'Teh Uji',
            'kategori'  => 'Minuman',
            'harga'     => 7000,
            'tersedia'  => 1
        ];


        // Memulai transaksi pengujian
        $db->beginTransaction();

        try {

            // ==============================
            // 2. PENGUJIAN TAMBAH MENU
            // ==============================

            $ok = $repo->tambah($data);

            $id = (int)$db->lastInsertId();

            uji(
                'Tambah Menu',
                $ok && $id > 0,
                "$kode - Teh Uji - Rp7.000"
            );


            // ==============================
            // 3. PENGUJIAN TAMPILKAN MENU
            // ==============================

            $daftar = $repo->semua();

            uji(
                'Tampilkan Seluruh Menu',
                in_array(
                    $kode,
                    array_column($daftar, 'kode_menu'),
                    true
                ),
                count($daftar) . ' menu termasuk Teh Uji'
            );


            // ==============================
            // 4. PENGUJIAN CARI MENU
            // ==============================

            $menu = $repo->cariById($id);

            uji(
                'Cari Menu Berdasarkan ID',
                ($menu['kode_menu'] ?? '') === $kode,
                "ID $id - $kode"
            );


            // ==============================
            // 5. PENGUJIAN UBAH MENU
            // ==============================

            $data['harga'] = 8500;

            uji(
                'Ubah Menu',
                $repo->ubah($id, $data)
                && (int)$repo->cariById($id)['harga'] === 8500,
                'Harga berhasil diubah menjadi Rp8.500'
            );


            // ==============================
            // 6. PENGUJIAN KODE DUPLIKAT
            // ==============================

            $ditolak = false;

            try {

                $repo->tambah($data);

            } catch (PDOException $e) {

                $ditolak = (int)(
                    $e->errorInfo[1] ?? 0
                ) === 1062;
            }

            uji(
                'Kode Menu Duplikat',
                $ditolak,
                'UNIQUE menolak kode menu yang sama'
            );


            // ==============================
            // 7. PENGUJIAN FOREIGN KEY
            // ==============================

            $ditolak = false;

            try {

                $query = $db->prepare(
                    "INSERT INTO detail_pesanan (
                        pesanan_id,
                        menu_id,
                        nama_menu,
                        jumlah,
                        harga_satuan,
                        subtotal
                    )
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $query->execute([
                    -1,
                    $id,
                    'Teh Uji',
                    1,
                    8500,
                    8500
                ]);

            } catch (PDOException $e) {

                $ditolak = (int)(
                    $e->errorInfo[1] ?? 0
                ) === 1452;
            }

            uji(
                'Referensi Tidak Tersedia',
                $ditolak,
                'Foreign key menolak ID pesanan yang tidak tersedia'
            );


            // ==============================
            // 8. PENGUJIAN HAPUS MENU
            // ==============================

            uji(
                'Hapus Menu',
                $repo->hapus($id)
                && $repo->cariById($id) === null,
                'Menu uji tidak ditemukan setelah dihapus'
            );

        } finally {

            // Membatalkan perubahan data pengujian
            if ($db->inTransaction()) {

                $db->rollBack();
            }
        }


        // ==================================
        // 9. PENGUJIAN ROLLBACK
        // ==================================

        uji(
            'Rollback Transaksi',
            !$db->inTransaction()
            && $repo->cariById($id) === null,
            'Transaksi berakhir tanpa menyimpan menu uji'
        );

        // ID yang sudah dibatalkan digunakan
        // untuk pengujian validasi formulir
        $idKosong = $id;

    } catch (Throwable $e) {

        $pesan = 'Pengujian terhenti. Periksa koneksi database,
                  tabel InnoDB, kolom menu_id, UNIQUE,
                  dan foreign key.';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pengujian CRUD - AH Cafe</title>

    <link rel="stylesheet" href="assets/style.css">

    <style>

        main {
            max-width: 960px;
            margin: auto;
            overflow-x: auto;
        }

        main p {
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5dccb;
        }

        th {
            background: #e5dccb;
            color: #3a2310;
        }

        .pass {
            color: #356334;
            font-weight: bold;
        }

        .fail {
            color: #a32b21;
            font-weight: bold;
        }

        nav {
            margin-top: 20px;
        }

        nav a {
            color: #5b3113;
            font-weight: 600;
        }

        @media print {

            form,
            nav {
                display: none;
            }

            tr {
                break-inside: avoid;
            }
        }

    </style>

</head>

<body>

    <main class="card">

        <small>
            AH MASTER WASH CAFE · TUGAS 2
        </small>

        <h1>Pengujian CRUD Menu</h1>

        <p>
            Pengujian database menggunakan PHP,
            PDO, dan MySQL.
        </p>

        <p>
            Gunakan database praktikum.
            ID otomatis dapat bertambah meskipun
            transaksi pengujian dibatalkan.
        </p>

        <!-- Tombol Pengujian -->

        <form method="post">

            <?= Csrf::input('demo-crud') ?>

            <button type="submit"
                    class="btn btn-primary">

                Jalankan Pengujian

            </button>

        </form>


        <!-- Pesan Kesalahan -->

        <?php if ($pesan !== ''): ?>

            <p class="fail">

                <?= aman($pesan) ?>

            </p>

        <?php endif; ?>


        <!-- Tabel Hasil Pengujian -->

        <?php if ($hasil): ?>

            <p id="ringkas"
               aria-live="polite">

                Hasil belum lengkap.
                Aktifkan JavaScript untuk uji formulir.

            </p>

            <table>

                <thead>

                    <tr>
                        <th>Pengujian</th>
                        <th>Hasil</th>
                        <th>Bukti Pengujian</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach (
                        $hasil as [$nama, $ok, $bukti]
                    ): ?>

                        <tr>

                            <td>
                                <?= aman($nama) ?>
                            </td>

                            <td class="<?= $ok
                                ? 'pass'
                                : 'fail' ?>">

                                <?= $ok
                                    ? 'Lulus'
                                    : 'Gagal' ?>

                            </td>

                            <td>
                                <?= aman($bukti) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>


        <!-- Pengujian Validasi Formulir -->

        <?php if ($idKosong !== null): ?>

            <form id="uji"
                  hidden
                  method="post"
                  action="simpan.php">

                <?= Csrf::input(
                    'simpan:' . $idKosong
                ) ?>

                <input name="id"
                       value="<?= $idKosong ?>">

                <input name="nama_menu"
                       value="Teh Uji">

                <input name="kategori"
                       value="Minuman">

                <input name="harga"
                       value="7000">

            </form>

            <script>

                (async () => {

                    const form =
                        document.querySelector('#uji');

                    // 10. Pengujian nama kosong
                    // 11. Pengujian harga negatif

                    const pengujian = [
                        [
                            'Nama Menu Kosong',
                            'nama_menu',
                            '   '
                        ],
                        [
                            'Harga Negatif',
                            'harga',
                            '-1'
                        ]
                    ];

                    for (const [
                        nama,
                        field,
                        nilai
                    ] of pengujian) {

                        const data = new FormData(form);

                        data.set(field, nilai);

                        let status = 0;

                        try {

                            const respons = await fetch(
                                form.action,
                                {
                                    method: 'POST',
                                    body: data,
                                    redirect: 'manual'
                                }
                            );

                            status = respons.status;

                        } catch (error) {

                            status = 0;
                        }

                        const row = document
                            .querySelector('tbody')
                            .insertRow();

                        row.insertCell().textContent = nama;

                        const hasil = row.insertCell();

                        hasil.className =
                            status === 422
                                ? 'pass'
                                : 'fail';

                        hasil.textContent =
                            status === 422
                                ? 'Lulus'
                                : 'Gagal';

                        row.insertCell().textContent =
                            status
                                ? 'Respons simpan.php - HTTP ' + status
                                : 'Respons tidak tersedia';
                    }

                    const jumlahLulus = document
                        .querySelectorAll('tbody .pass')
                        .length;

                    document
                        .querySelector('#ringkas')
                        .textContent =
                            jumlahLulus +
                            ' dari 11 pengujian lulus';

                })();

            </script>

        <?php endif; ?>


        <!-- Navigasi -->

        <nav>

            <a href="index.php">
                Daftar Menu
            </a>

            |

            <a href="demo_konsep.php">
                Demo PBO
            </a>

        </nav>

    </main>

</body>

</html>