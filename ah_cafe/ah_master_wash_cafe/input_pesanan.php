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
<main lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
      content="width=device-width, initial-scale=1.0">
    <title>Input Penjualan - AH Cafe</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<section class="card">

    <form action="proses_pesanan.php"
          method="post">

        <!-- Token CSRF -->
        <?= Csrf::input('jual:' . $kode) ?>

        <!-- Kode Transaksi -->
        <input type="hidden"
               name="kode"
               value="<?= $kode ?>">

        <!-- Nomor Meja -->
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

        <!-- Metode Pembayaran -->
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

        <!-- Informasi menu kosong -->
        <?php if (!$menu): ?>

            <p>
                Belum ada menu tersedia.
            </p>

        <?php endif; ?>

        <!-- Header Tabel -->
        <div class="table-header detail-grid">

            <div>Menu</div>

            <div>Jumlah</div>

            <div>Harga</div>

            <div>Subtotal</div>

        </div>

        <!-- Daftar Menu -->
        <?php foreach ($menu as $m): ?>

            <div class="table-row detail-grid">

                <!-- Nama Menu -->
                <label for="m<?= (int)$m['id'] ?>">

                    <?= htmlspecialchars(
                        $m['nama_menu'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </label>

                <!-- Jumlah Menu -->
                <input type="number"
                       class="pill-input"
                       id="m<?= (int)$m['id'] ?>"
                       name="jumlah[<?= (int)$m['id'] ?>]"
                       min="0"
                       max="999"
                       step="1"
                       value="0"
                       data-harga="<?= (int)$m['harga'] ?>">

                <!-- Harga Satuan -->
                <div>

                    Rp <?= number_format(
                        $m['harga'],
                        0,
                        ',',
                        '.'
                    ) ?>

                </div>

                <!-- Subtotal -->
                <output>
                    Rp 0
                </output>

            </div>

        <?php endforeach; ?>

        <!-- Total Penjualan -->
        <h2 id="total">
            Total Rp 0
        </h2>

        <!-- Tombol Simpan -->
        <button type="submit"
                class="btn btn-save"
                <?= !$menu ? 'disabled' : '' ?>>

            Simpan penjualan

        </button>

        <!-- Tombol Kembali -->
        <a href="pesanan.php"
           class="btn btn-secondary">

            Kembali

        </a>

    </form>

</section>


<!-- Perhitungan Otomatis -->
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

    document.addEventListener(
        'input',
        hitung
    );

    window.addEventListener(
        'pageshow',
        hitung
    );

</script>
        </main>
    </div>
    <footer class="footer">© 2026 AH Master Wash Cafe. All rights reserved.</footer>
</body>
</html>
