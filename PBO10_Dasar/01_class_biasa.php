<?php
class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
}
class Mobil extends Kendaraan {
    public function berjalan() {
        echo "Mobil sedang berjalan";
    }
}
$objek = new Mobil();
$objek->berjalan();
