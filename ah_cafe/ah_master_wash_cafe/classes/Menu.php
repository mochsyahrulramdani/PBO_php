<?php
require_once __DIR__ . '/ItemCafe.php';

class Menu extends ItemCafe {
    private string $kategori;
    private bool $tersedia;

    public function __construct(
        string $kode,
        string $nama,
        string $kategori,
        int $harga,
        bool $tersedia = true
    ) {
        parent::__construct($kode, $nama, $harga);
        $this->kategori = $kategori;
        $this->tersedia = $tersedia;
    }

    public function getKategori(): string {
        return $this->kategori;
    }

    public function isTersedia(): bool {
        return $this->tersedia;
    }

    public function getDeskripsi(): string {
        $status = $this->tersedia ? "Tersedia" : "Habis";
        return "{$this->nama} ({$this->kategori}) - {$this->formatHarga()} [{$status}]";
    }
}
