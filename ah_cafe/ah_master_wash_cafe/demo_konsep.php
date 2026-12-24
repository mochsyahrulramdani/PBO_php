<?php

require_once __DIR__ . '/classes/Menu.php';
require_once __DIR__ . '/config/Database.php';


// ==========================================
// INHERITANCE DAN OVERRIDING
// ==========================================

class MenuPromoDemo extends Menu
{
    public function getDeskripsi(): string
    {
        return 'Promo hari ini - '
            . parent::getDeskripsi();
    }
}


// ==========================================
// FINAL CLASS DAN ENCAPSULATION
// ==========================================

final class BarisPenjualanDemo
{
    private int $jumlah;

    private Menu $menu;

    public static array $log = [];


    // ======================================
    // CONSTRUCTOR DAN ASSOCIATION
    // ======================================

    public function __construct(
        Menu $menu,
        int $jumlah
    ) {

        $this->menu = $menu;

        $this->setJumlah($jumlah);

        self::$log[] = 'Objek dibuat';
    }


    // ======================================
    // SETTER
    // ======================================

    public function setJumlah(int $jumlah): void
    {
        if ($jumlah < 1 || $jumlah > 999) {

            throw new InvalidArgumentException(
                'Jumlah harus 1 sampai 999.'
            );
        }

        $this->jumlah = $jumlah;
    }


    // ======================================
    // GETTER
    // ======================================

    public function getJumlah(): int
    {
        return $this->jumlah;
    }


    // ======================================
    // ASSOCIATION
    // ======================================

    public function memakai(Menu $menu): bool
    {
        return $this->menu === $menu;
    }


    // ======================================
    // ANALOGI FRIEND
    // ======================================

    public function subtotal(): int
    {
        return $this->menu->getHarga()
            * $this->jumlah;
    }


    // ======================================
    // OVERLOADING DINAMIS
    // ======================================

    public function __call(
        string $nama,
        array $args
    ): int {

        if (
            $nama !== 'hargaUntuk' ||
            count($args) !== 1 ||
            !is_int($args[0] ?? null) ||
            $args[0] < 1 ||
            $args[0] > 999
        ) {

            throw new BadMethodCallException(
                'Gunakan hargaUntuk dengan satu argumen integer 1 sampai 999.'
            );
        }

        return $this->menu->getHarga()
            * $args[0];
    }


    // ======================================
    // DESTRUCTOR
    // ======================================

    public function __destruct()
    {
        self::$log[] = 'Objek dilepas';
    }
}


// ==========================================
// POLYMORPHISM
// ==========================================

function deskripsiDemo(ItemCafe $item): string
{
    return $item->getDeskripsi();
}


// ==========================================
// KEAMANAN OUTPUT HTML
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
// PENYIMPANAN HASIL DEMONSTRASI
// ==========================================

$hasil = [];

function bukti(
    string $konsep,
    string $lokasi,
    string $alasan,
    bool $ok,
    string $hasilUji
): void {

    global $hasil;

    $hasil[] = [
        $konsep,
        $lokasi,
        $alasan,
        $ok,
        $hasilUji
    ];
}


// ==========================================
// PEMBUATAN OBJEK
// ==========================================

$kopi = new Menu(
    'MN001',
    'Kopi Susu',
    'Kopi',
    13000,
    true
);

$promo = new MenuPromoDemo(
    'MN002',
    'Teh',
    'Minuman',
    5000,
    true
);

$baris = new BarisPenjualanDemo(
    $kopi,
    2
);


// ==========================================
// 1. CLASS DAN OBJECT
// ==========================================

bukti(
    'Class dan Object',
    'Menu.php - Menu',
    'Merepresentasikan objek menu cafe.',
    $kopi instanceof Menu,
    $kopi->getNama()
);


// ==========================================
// 2. CONSTRUCTOR
// ==========================================

bukti(
    'Constructor',
    'BarisPenjualanDemo::__construct()',
    'Memberikan nilai awal pada objek.',
    $baris->getJumlah() === 2,
    BarisPenjualanDemo::$log[0]
        . ' untuk 2 gelas'
);


// ==========================================
// 3. ENCAPSULATION
// ==========================================

$prop = new ReflectionProperty(
    BarisPenjualanDemo::class,
    'jumlah'
);

bukti(
    'Encapsulation',
    'BarisPenjualanDemo::$jumlah',
    'Membatasi akses langsung terhadap atribut.',
    $prop->isPrivate(),
    $prop->isPrivate()
        ? 'Atribut private'
        : 'Atribut terbuka'
);


// ==========================================
// 4. GETTER DAN SETTER
// ==========================================

$baris->setJumlah(3);

bukti(
    'Getter dan Setter',
    'setJumlah() dan getJumlah()',
    'Mengubah dan membaca nilai melalui method.',
    $baris->getJumlah() === 3,
    'Jumlah sekarang '
        . $baris->getJumlah()
);


// ==========================================
// 5. INHERITANCE
// ==========================================

bukti(
    'Inheritance',
    'Menu.php - Menu extends ItemCafe',
    'Mewarisi atribut dan method kelas induk.',
    $kopi instanceof ItemCafe,
    'Induk Menu adalah '
        . get_parent_class($kopi)
);


// ==========================================
// 6. ABSTRACTION
// ==========================================

$induk = new ReflectionClass(
    ItemCafe::class
);

bukti(
    'Abstraction',
    'ItemCafe.php - getDeskripsi()',
    'Menentukan kontrak method kelas turunan.',
    $induk->isAbstract()
    && $induk->getMethod(
        'getDeskripsi'
    )->isAbstract(),
    'Abstract class dan abstract method diperiksa'
);


// ==========================================
// 7. OVERRIDING
// ==========================================

$a = deskripsiDemo($kopi);

$b = deskripsiDemo($promo);

bukti(
    'Overriding',
    'MenuPromoDemo::getDeskripsi()',
    'Memberikan implementasi deskripsi berbeda.',
    str_starts_with(
        $b,
        'Promo hari ini'
    ),
    $b
);


// ==========================================
// 8. POLYMORPHISM
// ==========================================

bukti(
    'Polymorphism',
    'deskripsiDemo(ItemCafe $item)',
    'Satu fungsi menerima dua tipe objek.',
    !str_starts_with($a, 'Promo')
    && str_starts_with($b, 'Promo'),
    $a . ' / ' . $b
);


// ==========================================
// 9. OVERLOADING DINAMIS
// ==========================================

$nilai = $baris->hargaUntuk(4);

$ditolak = 0;

foreach (
    [
        fn() => $baris->salah(1),

        fn() => $baris->hargaUntuk(1, 2),

        fn() => $baris->hargaUntuk('4')

    ] as $coba
) {

    try {

        $coba();

    } catch (BadMethodCallException $e) {

        $ditolak++;
    }
}

// Melepaskan referensi closure
unset($coba);

bukti(
    'Overloading Dinamis',
    'BarisPenjualanDemo::__call()',
    'Memvalidasi nama, jumlah dan tipe argumen.',
    $nilai === 52000
    && $ditolak === 3,
    '4 gelas = Rp'
        . number_format($nilai, 0, ',', '.')
        . '. '
        . $ditolak
        . ' dari 3 pemanggilan salah ditolak.'
);


// ==========================================
// 10. FINAL CLASS
// ==========================================

$final = (
    new ReflectionClass(
        BarisPenjualanDemo::class
    )
)->isFinal();

$dbFinal = (
    new ReflectionClass(
        Database::class
    )
)->isFinal();

bukti(
    'Final Class',
    'final class BarisPenjualanDemo',
    'Mencegah pewarisan lebih lanjut.',
    $final,
    'Kelas demo final. Database '
        . (
            $dbFinal
                ? 'juga final'
                : 'belum final'
        )
);


// ==========================================
// 11. ANALOGI FRIEND
// ==========================================

bukti(
    'Analogi Friend',
    'subtotal() dan Menu::getHarga()',
    'Mengakses harga melalui method publik terbatas.',
    $baris->subtotal() === 39000,
    '3 x Rp13.000 = Rp'
        . number_format(
            $baris->subtotal(),
            0,
            ',',
            '.'
        )
);


// ==========================================
// 12. ASSOCIATION
// ==========================================

bukti(
    'Association',
    'BarisPenjualanDemo::__construct()',
    'Menghubungkan objek penjualan dengan Menu.',
    $baris->memakai($kopi),
    'Baris penjualan menggunakan objek Kopi Susu yang sama.'
);


// ==========================================
// 13. EXCEPTION HANDLING
// ==========================================

$pesan = '';

try {

    $baris->setJumlah(0);

} catch (InvalidArgumentException $e) {

    $pesan = $e->getMessage();
}

bukti(
    'Exception Handling',
    'setJumlah() dan try-catch',
    'Menangani jumlah pesanan tidak valid.',
    $pesan !== ''
    && $baris->getJumlah() === 3,
    $pesan
        . ' Jumlah tetap '
        . $baris->getJumlah()
);


// ==========================================
// 14. DESTRUCTOR
// ==========================================

// Menghapus referensi objek
unset($baris);

bukti(
    'Destructor',
    'BarisPenjualanDemo::__destruct()',
    'Mencatat akhir siklus hidup objek.',
    in_array(
        'Objek dilepas',
        BarisPenjualanDemo::$log,
        true
    ),
    implode(
        ' → ',
        BarisPenjualanDemo::$log
    )
);


// ==========================================
// MENGHITUNG JUMLAH PENGUJIAN BERHASIL
// ==========================================

$lulus = count(
    array_filter(
        $hasil,
        fn($r) => $r[3]
    )
);

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Demonstrasi PBO - AH Cafe</title>

    <link rel="stylesheet" href="assets/style.css">

    <style>

        main {
            max-width: 1160px;
            margin: auto;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-top: 18px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5dccb;
        }

        th {
            background-color: #e5dccb;
            color: #3a2310;
        }

        p,
        nav {
            margin: 12px 0;
        }

        .pass {
            color: #356334;
            font-weight: bold;
        }

        .fail {
            color: #a32b21;
            font-weight: bold;
        }

        nav a {
            color: #5b3113;
            font-weight: 600;
        }

        @media print {

            nav {
                display: none;
            }

            tr {
                break-inside: avoid;
            }

            td,
            th {
                padding: 4px;
                font-size: 10pt;
            }
        }

    </style>

</head>

<body>

    <main class="card">

        <small>

            AH MASTER WASH CAFE · TUGAS 3

        </small>

        <h1>

            Matriks Demonstrasi PBO

        </h1>

        <p>

            <strong>

                <?= $lulus ?>

                dari

                <?= count($hasil) ?>

                demonstrasi lulus.

            </strong>

        </p>

        <p>

            Menu dan ItemCafe berasal dari folder classes.
            MenuPromoDemo dan BarisPenjualanDemo
            digunakan khusus untuk demonstrasi PBO.

        </p>

        <table>

            <thead>

                <tr>

                    <th>Konsep PBO</th>

                    <th>Kelas atau Method</th>

                    <th>Tujuan Penggunaan</th>

                    <th>Hasil Demonstrasi</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach (
                    $hasil as [
                        $nama,
                        $lokasi,
                        $alasan,
                        $ok,
                        $detail
                    ]
                ): ?>

                    <tr>

                        <td>

                            <?= aman($nama) ?>

                        </td>

                        <td>

                            <?= aman($lokasi) ?>

                        </td>

                        <td>

                            <?= aman($alasan) ?>

                        </td>

                        <td>

                            <strong class="<?= $ok
                                ? 'pass'
                                : 'fail' ?>">

                                <?= $ok
                                    ? 'Lulus'
                                    : 'Gagal' ?>

                            </strong>

                            <br>

                            <?= aman($detail) ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <!-- Navigasi -->

        <nav>

            <a href="index.php">

                Daftar Menu

            </a>

            |

            <a href="demo_crud.php">

                Uji CRUD

            </a>

        </nav>

    </main>

</body>

</html>