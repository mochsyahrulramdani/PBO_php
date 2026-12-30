<?php

require_once __DIR__ . '/config/Csrf.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/MenuRepository.php';

// Memulai session keamanan
Csrf::mulai();

// Membuat kode transaksi otomatis
$kode = 'TRX' . strtoupper(
    bin2hex(random_bytes(8))
);

try {

    // Membuat objek database
    $db = new Database();

    // Membuat objek repository
    $repo = new MenuRepository(
        $db->getKoneksi()
    );

    // Mengambil menu yang tersedia
    $menu = array_filter(
        $repo->semua(),
        fn($m) => $m['tersedia']
    );

} catch (PDOException $e) {

    Csrf::gagal(
        500,
        'Daftar menu gagal dimuat.'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Input Penjualan - AH Cafe</title>

    <link rel="stylesheet" href="assets/style.css">

    <style>

        /* Merapikan posisi subtotal */
        .detail-grid > output {
            text-align: right;
        }

        /* Merapikan total penjualan */
        #total {
            margin: 16px 0;
            font-size: 20px;
        }

        .main-content {
            min-width: 0;
        }

        /* Penyesuaian layar kecil */
        @media (max-width: 700px) {

            .layout {
                flex-direction: column;
            }

            .sidebar,
            .sidebar > div,
            .nav-links {
                display: flex;
                flex-direction: row;
                align-items: center;
                gap: 6px;
                flex-wrap: wrap;
            }

            .sidebar {
                width: 100%;
                padding: 10px;
                border-radius: 20px;
            }

            .nav-links,
            .logout-link {
                margin: 0;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 6px;
            }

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

                    <a class="nav-icon"
                       href="index.php"
                       title="Daftar Menu"
                       aria-label="Daftar Menu">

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

                    <!-- ICON INPUT PENJUALAN -->

                    <a class="nav-icon active"
                       href="input_pesanan.php"
                       title="Input Penjualan"
                       aria-label="Input Penjualan"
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

                <h1>Input Penjualan</h1>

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

            <!-- ================================
                 FORM INPUT PENJUALAN
            ================================= -->

            <section class="card">

                <form action="proses_pesanan.php"
                      method="post">

                    <!-- TOKEN CSRF -->

                    <?= Csrf::input('jual:' . $kode) ?>

                    <!-- KODE TRANSAKSI -->

                    <input type="hidden"
                           name="kode"
                           value="<?= $kode ?>">

                    <!-- NOMOR MEJA -->

                    <div class="form-row">

                        <label for="meja">
                            Nomor Meja
                        </label>

                        <input type="text"
                               id="meja"
                               name="meja"
                               class="pill-input"
                               placeholder="030"
                               inputmode="numeric"
                               pattern="[0-9]{1,10}"
                               maxlength="10"
                               required>

                    </div>

                    <!-- METODE PEMBAYARAN -->

                    <div class="form-row">

                        <label for="metode">
                            Metode Pembayaran
                        </label>

                        <select id="metode"
                                name="metode"
                                class="pill-select"
                                required>

                            <option value="">
                                Pilih metode
                            </option>

                            <option value="Tunai">
                                Tunai
                            </option>

                            <option value="QRIS">
                                QRIS
                            </option>

                        </select>

                    </div>

                    <!-- INFORMASI MENU KOSONG -->

                    <?php if (!$menu): ?>

                        <p>
                            Belum ada menu tersedia.
                        </p>

                    <?php endif; ?>

                    <!-- HEADER TABEL -->

                    <div class="table-header detail-grid">

                        <div>Menu</div>

                        <div>Jumlah</div>

                        <div>Harga</div>

                        <div>Subtotal</div>

                    </div>

                    <!-- DAFTAR MENU -->

                    <?php foreach ($menu as $m): ?>

                        <div class="table-row detail-grid">

                            <!-- NAMA MENU -->

                            <label for="m<?= (int) $m['id'] ?>">

                                <?= htmlspecialchars(
                                    $m['nama_menu'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </label>

                            <!-- JUMLAH MENU -->

                            <input type="number"
                                   class="pill-input"
                                   id="m<?= (int) $m['id'] ?>"
                                   name="jumlah[<?= (int) $m['id'] ?>]"
                                   min="0"
                                   max="999"
                                   step="1"
                                   value="0"
                                   data-harga="<?= (int) $m['harga'] ?>">

                            <!-- HARGA SATUAN -->

                            <div>

                                Rp <?= number_format(
                                    $m['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>

                            </div>

                            <!-- SUBTOTAL -->

                            <output>
                                Rp 0
                            </output>

                        </div>

                    <?php endforeach; ?>

                    <!-- TOTAL PENJUALAN -->

                    <h2 id="total" aria-live="polite">
                        Total Rp 0
                    </h2>

                    <!-- TOMBOL SIMPAN -->

                    <button type="submit"
                            class="btn btn-save"
                            <?= !$menu ? 'disabled' : '' ?>>

                        Simpan Penjualan

                    </button>

                    <!-- TOMBOL KEMBALI -->

                    <a href="pesanan.php"
                       class="btn btn-secondary">

                        Kembali

                    </a>

                </form>

            </section>

            <!-- ================================
                 PERHITUNGAN OTOMATIS
            ================================= -->

            <script>

                function hitung() {

                    let total = 0;

                    document.querySelectorAll('[data-harga]')
                        .forEach(input => {

                            const harga = Number(
                                input.dataset.harga
                            );

                            const jumlah = Number(
                                input.value
                            );

                            const subtotal = harga * jumlah;

                            input.parentElement
                                .querySelector('output')
                                .textContent =
                                    'Rp ' +
                                    subtotal.toLocaleString('id-ID');

                            total += subtotal;

                        });

                    document.getElementById('total')
                        .textContent =
                            'Total Rp ' +
                            total.toLocaleString('id-ID');

                }

                // Menghitung ketika jumlah menu berubah
                document.addEventListener(
                    'input',
                    hitung
                );

                // Menghitung saat halaman ditampilkan
                window.addEventListener(
                    'pageshow',
                    hitung
                );

            </script>

        </main>

    </div>

    <!-- ================================
         FOOTER
    ================================= -->

    <footer class="footer">

        © 2026 AH Master Wash Cafe. All rights reserved.

    </footer>

</body>

</html>