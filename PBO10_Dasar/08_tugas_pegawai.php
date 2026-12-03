<?php

// Parent class
class Pegawai
{
    private $nip;
    private $nama;

    public function __construct($nip, $nama)
    {
        $this->nip  = $nip;
        $this->nama = $nama;
    }

    // NIP tidak boleh di-override oleh child class
    final public function getNip()
    {
        return $this->nip;
    }

    public function setNip($nip)
    {
        $this->nip = $nip;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getJenis()
    {
        return "-";
    }

    public function hitungGaji()
    {
        return 0;
    }
}

class PegawaiTetap extends Pegawai
{
    private $gajiPokok;
    private $tunjangan;

    public function __construct($nip, $nama, $gajiPokok, $tunjangan)
    {
        parent::__construct($nip, $nama);
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    public function getJenis()
    {
        return "Tetap";
    }

    // override
    public function hitungGaji()
    {
        return $this->gajiPokok + $this->tunjangan;
    }
}

class PegawaiKontrak extends Pegawai
{
    private $upahHarian;
    private $jumlahHari;

    public function __construct($nip, $nama, $upahHarian, $jumlahHari)
    {
        parent::__construct($nip, $nama);
        $this->upahHarian = $upahHarian;
        $this->jumlahHari = $jumlahHari;
    }

    public function getJenis()
    {
        return "Kontrak";
    }

    // override
    public function hitungGaji()
    {
        return $this->upahHarian * $this->jumlahHari;
    }
}

final class LaporanPegawai
{
    private function rupiah($angka)
    {
        return "Rp" . number_format($angka, 0, ",", ".");
    }

    public function cetak(array $daftar)
    {
        echo "<h3>Laporan Data Pegawai</h3>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>NIP</th><th>Nama</th><th>Jenis</th><th>Gaji</th></tr>";

        $total = 0;
        foreach ($daftar as $p) {
            // polymorphism: method yang dipanggil menyesuaikan class objeknya
            $gaji = $p->hitungGaji();
            $total += $gaji;

            echo "<tr>";
            echo "<td>" . $p->getNip() . "</td>";
            echo "<td>" . $p->getNama() . "</td>";
            echo "<td>" . $p->getJenis() . "</td>";
            echo "<td align='right'>" . $this->rupiah($gaji) . "</td>";
            echo "</tr>";
        }

        echo "<tr><td colspan='3'><b>Total</b></td>";
        echo "<td align='right'><b>" . $this->rupiah($total) . "</b></td></tr>";
        echo "</table>";
    }
}

// Simpan objek ke dalam array
$daftarPegawai = [
    new PegawaiTetap("P001", "Andi", 5000000, 1000000),
    new PegawaiKontrak("P002", "Siti", 200000, 20),
    new PegawaiTetap("P003", "Budi", 5000000, 1000000),
];

$laporan = new LaporanPegawai();
$laporan->cetak($daftarPegawai);