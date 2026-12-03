<?php
final class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
    
    
}

$objek = new Kendaraan();
$objek->berjalan();
