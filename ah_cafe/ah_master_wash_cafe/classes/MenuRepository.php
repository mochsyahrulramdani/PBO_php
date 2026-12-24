<?php
class MenuRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function semua(): array {
        $stmt = $this->pdo->query("SELECT * FROM menu ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function cariById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM menu WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function tambah(array $data): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO menu (kode_menu, nama_menu, kategori, harga, tersedia)
             VALUES (:kode, :nama, :kategori, :harga, :tersedia)"
        );
        return $stmt->execute([
            'kode' => $data['kode_menu'],
            'nama' => $data['nama_menu'],
            'kategori' => $data['kategori'],
            'harga' => (int) $data['harga'],
            'tersedia' => isset($data['tersedia']) ? 1 : 0
        ]);
    }

    public function ubah(int $id, array $data): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE menu
             SET kode_menu = :kode, nama_menu = :nama, kategori = :kategori, harga = :harga, tersedia = :tersedia
             WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'kode' => $data['kode_menu'],
            'nama' => $data['nama_menu'],
            'kategori' => $data['kategori'],
            'harga' => (int) $data['harga'],
            'tersedia' => isset($data['tersedia']) ? 1 : 0
        ]);
    }

    public function toggleTersedia(int $id): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE menu SET tersedia = IF(tersedia = 1, 0, 1) WHERE id = :id"
        );
        return $stmt->execute(['id' => $id]);
    }

    public function hapus(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM menu WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
