<?php

require_once __DIR__ . '/config/Csrf.php';

Csrf::mulai();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';

// Mengamankan keluaran HTML
function aman($nilai): string
{
    return htmlspecialchars(
        (string) $nilai,
        ENT_QUOTES,
        "UTF-8"
    );
}

// Mengambil kata kunci pencarian
$kata = is_string($_GET['q'] ?? null)
    ? trim($_GET['q'])
    : '';

$data = [];
$pesan = "";

try {

    // Membuat objek database
    $db = new Database();

    // Membuat objek repository
    $repo = new MenuRepository(
        $db->getKoneksi()
    );

    // Mengubah status ketersediaan menu
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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

        // Validasi token CSRF
        Csrf::periksa('toggle:' . $id);

        // Memastikan menu tersedia di database
        if (!$repo->cariById($id)) {

            Csrf::gagal(
                404,
                'Menu tidak ditemukan.'
            );

        }

        // Mengubah status ketersediaan
        $repo->toggleTersedia($id);

        header('Location: index.php', true, 303);
        exit;
    }

    // Menampilkan seluruh menu atau hasil pencarian
    $data = $kata === ''
        ? $repo->semua()
        : $repo->cariNama($kata);

} catch (PDOException $e) {

    $pesan = "Data gagal dibaca. Periksa konfigurasi database db_ah_cafe.";

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Daftar Menu - AH Cafe</title>

    <link rel="stylesheet" href="assets/style.css">

    <style>

        /* Bagian pencarian menu */

        .search-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .search-form .pill-input {
            flex: 1;
            min-width: 160px;
        }

        .search-form .pill-input::placeholder {
            color: #eeeeee;
            opacity: 1;
        }

        /* Informasi menu kosong */

        .empty-message {
            text-align: center;
            padding: 20px;
            font-weight: 600;
        }

    </style>

</head>

<body>

    <div class="layout">

        <!-- ================================
             SIDEBAR
        ================================= -->

        <aside class="sidebar">

            <div>

                <!-- LOGO AH CAFE -->

                <div class="brand-logo">
                    AH<br>Cafe
                </div>

                <nav class="nav-links">

                    <!-- ICON BERANDA -->

                    <a class="nav-icon"
                       href="index.php"
                       title="Beranda"
                       aria-label="Beranda">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M3 10L12 3L21 10V19
                                     A2 2 0 0 1 19 21H15V14
                                     H9V21H5A2 2 0 0 1 3 19Z"/>

                        </svg>

                    </a>

                    <!-- ICON DAFTAR MENU -->

                    <a class="nav-icon active"
                       href="index.php"
                       title="Daftar Menu"
                       aria-label="Daftar Menu"
                       aria-current="page">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M4 3V8A3 3 0 0 0 10 8V3"/>

                            <path d="M7 3V21"/>

                            <path d="M19 21V3Q14 6 14 14H19"/>

                        </svg>

                    </a>

                    <!-- ICON DAFTAR PESANAN -->

                    <a class="nav-icon"
                       href="pesanan.php"
                       title="Daftar Pesanan"
                       aria-label="Daftar Pesanan">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M9 5H6Q4 5 4 7V19
                                     Q4 21 6 21H18
                                     Q20 21 20 19V7
                                     Q20 5 18 5H15"/>

                            <rect x="9"
                                  y="3"
                                  width="6"
                                  height="4"
                                  rx="1"/>

                            <path d="M8 12H16"/>

                            <path d="M8 16H13"/>

                        </svg>

                    </a>

                    <!-- ICON DETAIL TRANSAKSI -->

                    <a class="nav-icon"
                       href="detail_pesanan.php?id=1"
                       title="Detail Transaksi"
                       aria-label="Detail Transaksi">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M5 3L7.3 4.6L9.7 3
                                     L12 4.6L14.3 3L16.7 4.6
                                     L19 3V21L16.7 19.4
                                     L14.3 21L12 19.4L9.7 21
                                     L7.3 19.4L5 21Z"/>

                            <path d="M9 9H15"/>

                            <path d="M9 13H15"/>

                        </svg>

                    </a>

                </nav>

            </div>

            <!-- UJI PBO -->

            <a class="logout-link"
               href="uji_pbo.php">

                Uji PBO

            </a>

        </aside>

        <!-- ================================
             KONTEN UTAMA
        ================================= -->

        <main class="main-content">

            <!-- HEADER -->

            <header class="topbar">

                <div>

                    <h1>Daftar Menu</h1>

                    <p>Kelola menu cafe dengan mudah</p>

                </div>

                <div class="admin-badge">

                    <!-- ICON ADMIN -->

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12"
                                cy="7"
                                r="4"/>

                        <path d="M4 21A8 6 0 0 1 20 21"/>

                    </svg>

                    <span>Admin</span>

                </div>

            </header>

            <!-- TOMBOL TAMBAH MENU -->

            <div class="action-bar">

                <a href="form.php"
                   class="btn btn-primary">

                    + Tambah menu

                </a>

            </div>

            <!-- ================================
                 DAFTAR MENU
            ================================= -->

            <section class="card">

                <?php if ($pesan !== ""): ?>

                    <p><?= aman($pesan) ?></p>

                <?php else: ?>

                    <!-- FORM PENCARIAN MENU -->

                    <form method="get"
                          action="index.php"
                          class="search-form"
                          role="search">

                        <!-- Kolom pencarian -->

                        <input type="search"
                               name="q"
                               class="pill-input"
                               placeholder="Cari nama menu"
                               aria-label="Cari nama menu"
                               value="<?= aman($kata) ?>">

                        <!-- Tombol cari -->

                        <button type="submit"
                                class="btn btn-save">

                            Cari

                        </button>

                        <!-- Tombol semua -->

                        <a href="index.php"
                           class="btn btn-secondary">

                            Semua

                        </a>

                    </form>

                    <!-- HEADER TABEL MENU -->

                    <div class="table-header menu-grid">

                        <div>Menu</div>

                        <div>Kategori</div>

                        <div>Harga</div>

                        <div>Tersedia</div>

                        <div>Aksi</div>

                    </div>

                    <!-- MENAMPILKAN DATA MENU -->

                    <?php foreach ($data as $row): ?>

                        <div class="table-row menu-grid">

                            <!-- NAMA MENU -->

                            <div>

                                <?= aman($row['nama_menu']) ?>

                            </div>

                            <!-- KATEGORI -->

                            <div>

                                <?= aman($row['kategori']) ?>

                            </div>

                            <!-- HARGA -->

                            <div>

                                Rp <?= number_format(
                                    (int) $row['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>

                            </div>

                            <!-- STATUS KETERSEDIAAN -->

                            <div>

                                <form action="index.php"
                                      method="post"
                                      style="display:contents">

                                    <?= Csrf::input(
                                        'toggle:' . $row['id']
                                    ) ?>

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $row['id'] ?>">

                                    <button type="submit"
                                            style="border:0; cursor:pointer;"
                                            class="toggle-btn <?=
                                                ((int) $row['tersedia'] === 1)
                                                    ? 'toggle-on'
                                                    : 'toggle-off'
                                            ?>"
                                            title="Ubah ketersediaan"
                                            aria-label="Ubah ketersediaan"
                                            aria-pressed="<?=
                                                ((int) $row['tersedia'] === 1)
                                                    ? 'true'
                                                    : 'false'
                                            ?>">

                                        <span class="toggle-knob"></span>

                                    </button>

                                </form>

                            </div>

                            <!-- TOMBOL AKSI -->

                            <div class="row-actions">

                                <!-- TOMBOL EDIT -->

                                <a href="form.php?id=<?= (int) $row['id'] ?>"
                                   class="btn btn-edit">

                                    Edit

                                </a>

                                <!-- TOMBOL HAPUS -->

                                <form action="hapus.php"
                                      method="post"
                                      style="display:contents">

                                    <?= Csrf::input(
                                        'hapus:' . $row['id']
                                    ) ?>

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $row['id'] ?>">

                                    <button type="submit"
                                            class="btn btn-delete"
                                            style="border:0; cursor:pointer;"
                                            onclick="return confirm('Hapus menu ini?')">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    <?php endforeach; ?>

                    <!-- INFORMASI DATA KOSONG -->

                    <?php if (count($data) === 0): ?>

                        <p class="empty-message">

                            <?= $kata === ''
                                ? 'Belum ada data menu.'
                                : 'Menu tidak ditemukan.' ?>

                        </p>

                    <?php endif; ?>

                <?php endif; ?>

            </section>

        </main>

    </div>

    <!-- FOOTER -->

    <footer class="footer">

        © 2026 AH Master Wash Cafe. All rights reserved.

    </footer>

</body>

</html>