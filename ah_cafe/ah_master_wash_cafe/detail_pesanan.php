<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/TransaksiPesanan.php';

function aman($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {

    header('Location: pesanan.php');

    exit;
}
$pesanan = null;
$details = [];

try {
    $db = new Database();
    $trx = new TransaksiPesanan($db->getKoneksi());
    $pesanan = $trx->cariPesananById($id);
    if ($pesanan !== null) {
        $details = $trx->getDetailPesanan($id);
    }
} catch (PDOException $e) {
    die("Gagal membaca detail transaksi.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
      content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - AH Cafe</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <div class="brand-logo">AH<br>Cafe</div>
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
            <a class="logout-link" href="uji_pbo.php">Uji PBO</a>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <h1>Detail Transaksi dan Rincian Pesanan</h1>
                <div class="admin-badge">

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

            <?php if ($pesanan === null): ?>
                <section class="card">
                    <p>Data transaksi tidak ditemukan.</p>
                </section>
            <?php else: ?>
                <section class="card">
                    <h2>Detail Transaksi</h2>
                    <div class="form-row">
                        <label>ID Transaksi</label>
                        <div class="pill-input"><?= aman($pesanan['id_transaksi']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>No. Meja</label>
                        <div class="pill-input">#<?= aman($pesanan['no_meja']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>Waktu Pesan</label>
                        <div class="pill-input"><?= aman($pesanan['waktu_pemesanan']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>Metode Pembayaran</label>
                        <div class="pill-input"><?= aman($pesanan['metode_pembayaran']) ?></div>
                    </div>
                    <div class="form-row">
                        <label>Total Penjualan</label>
                        <div class="pill-input">Rp <?= number_format((int)$pesanan['total_harga'], 0, ',', '.') ?></div>
                    </div>
                    <div class="form-row">
                        <label>Status Pembayaran</label>
                        <div class="pill-input"><?= aman($pesanan['status_bayar']) ?></div>
                    </div>
                </section>

                <section class="card">
                    <h2>Rincian Pesanan</h2>
                    <div class="table-header detail-grid">
                        <div>Menu</div>
                        <div>Jumlah</div>
                        <div>Harga Satuan</div>
                        <div>Subtotal</div>
                    </div>
                    <?php foreach ($details as $d): ?>
                        <div class="table-row detail-grid">
                            <div><?= aman($d['nama_menu']) ?></div>
                            <div><?= (int)$d['jumlah'] ?></div>
                            <div>Rp <?= number_format((int)$d['harga_satuan'], 0, ',', '.') ?></div>
                            <div>Rp <?= number_format((int)$d['subtotal'], 0, ',', '.') ?></div>
                        </div>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <div class="action-bar">
                <a href="pesanan.php" class="btn btn-save">Kembali</a>
            </div>
        </main>
    </div>
    <footer class="footer">© 2026 AH Master Wash Cafe. All rights reserved.</footer>
</body>
</html>
