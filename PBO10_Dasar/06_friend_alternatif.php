<?php
class Mahasiswa {
    private $nama;
    private $nilai;
    public function __construct($nama, $nilai) {
        $this->nama = $nama;
        $this->nilai = $nilai;
    }
    public function getNama() { return $this->nama; }
    public function getNilai() { return $this->nilai; }
}
class Dosen {
    public function tampilkanNilai(Mahasiswa $mhs) {
        echo "Nama : " . $mhs->getNama();
        echo "<br>";
        echo "Nilai : " . $mhs->getNilai();
    }
}
$mahasiswa = new Mahasiswa("Andi", 90);
$dosen = new Dosen();
$dosen->tampilkanNilai($mahasiswa);
