<?php
class TransaksiPesanan {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function semuaPesanan(): array {
        $stmt = $this->pdo->query("SELECT * FROM pesanan ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function cariPesananById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM pesanan WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function getDetailPesanan(int $pesananId): array {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM detail_pesanan WHERE pesanan_id = :pesanan_id ORDER BY id ASC"
        );
        $stmt->execute(['pesanan_id' => $pesananId]);
        return $stmt->fetchAll();
    }

    // Menyimpan transaksi penjualan
public function simpanPenjualan(
    string $kode,
    string $meja,
    string $metode,
    array $jumlah
): int {

    // Validasi nomor meja dan metode pembayaran
    if (
        !preg_match('/^[0-9]{1,10}$/D', $meja) ||
        !in_array($metode, ['Tunai', 'QRIS'], true)
    ) {
        throw new DomainException(
            'Periksa nomor meja dan metode pembayaran.'
        );
    }

    $db = $this->pdo;

    // Memulai transaksi database
    $db->beginTransaction();

    try {

        // Mengambil data menu dari database
        $cari = $db->prepare(
            "SELECT nama_menu, harga, tersedia
             FROM menu
             WHERE id = ?
             FOR UPDATE"
        );

        $total = 0;
        $detail = [];

        ksort($jumlah);

        foreach ($jumlah as $id => $nilai) {

            // Mengabaikan menu yang tidak dipilih
            if ($nilai === '0' || $nilai === '') {
                continue;
            }

            // Validasi jumlah pesanan
            $qty = filter_var(
                $nilai,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 1,
                        'max_range' => 999
                    ]
                ]
            );

            if (
                !is_int($id) ||
                $id < 1 ||
                !$qty
            ) {
                throw new DomainException(
                    'Menu atau jumlah tidak valid.'
                );
            }

            // Mencari menu berdasarkan ID
            $cari->execute([$id]);

            $menu = $cari->fetch();

            // Memastikan menu tersedia
            if (!$menu || !$menu['tersedia']) {

                throw new DomainException(
                    'Menu tidak tersedia. Muat ulang daftar menu.'
                );
            }

            // Menghitung subtotal
            $subtotal = $qty * $menu['harga'];

            // Menghitung total penjualan
            $total += $subtotal;

            if ($total > 4294967295) {

                throw new DomainException(
                    'Total melebihi kapasitas database.'
                );
            }

            // Menampung rincian pesanan
            $detail[] = [
                $id,
                $menu['nama_menu'],
                $qty,
                $menu['harga'],
                $subtotal
            ];
        }

        // Memastikan minimal satu menu dipilih
        if (!$detail) {

            throw new DomainException(
                'Pilih minimal satu menu.'
            );
        }

        // Mengatur waktu Indonesia Barat
        $waktu = new DateTimeImmutable(
            'now',
            new DateTimeZone('Asia/Jakarta')
        );

        // Menyimpan data pesanan
        $stmt = $db->prepare(
            "INSERT INTO pesanan (
                id_transaksi,
                no_meja,
                waktu_pemesanan,
                metode_pembayaran,
                total_harga,
                status,
                status_bayar
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $kode,
            $meja,
            $waktu->format('d-m-Y H.i'),
            $metode,
            $total,
            'Menunggu',
            'Tercatat'
        ]);

        // Mengambil ID pesanan terakhir
        $idPesanan = (int) $db->lastInsertId();

        // Menyiapkan penyimpanan rincian pesanan
        $simpan = $db->prepare(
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

        // Menyimpan seluruh rincian pesanan
        foreach ($detail as $baris) {

            $simpan->execute([
                $idPesanan,
                ...$baris
            ]);
        }

        // Menyelesaikan transaksi
        $db->commit();

        return $idPesanan;

    } catch (Throwable $e) {

        // Membatalkan seluruh penyimpanan jika gagal
        $db->rollBack();

        throw $e;
    }
}

}
