<?php
abstract class ItemCafe {
    protected string $kode;
    protected string $nama;
    protected int $harga;

    public function __construct(string $kode, string $nama, int $harga) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getKode(): string {
        return $this->kode;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getHarga(): int {
        return $this->harga;
    }

    public function formatHarga(): string {
        return "Rp " . number_format($this->harga, 0, ',', '.');
    }

    abstract public function getDeskripsi(): string;
}
