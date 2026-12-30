<?php

class MenuRepository
{
    private PDO $pdo;

    // Constructor
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Menampilkan seluruh data menu
    public function semua(): array
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM menu ORDER BY id ASC"
        );

        return $stmt->fetchAll();
    }

    // Mencari menu berdasarkan nama
    public function cariNama(string $kata): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM menu
             WHERE LOCATE(:kata, nama_menu) > 0
             ORDER BY id ASC"
        );

        $stmt->execute([
            'kata' => $kata
        ]);

        return $stmt->fetchAll();
    }

    // Mencari menu berdasarkan ID
    public function cari(int $id): ?array
    {
        return $this->cariById($id);
    }

    // Mengambil detail menu berdasarkan ID
    public function cariById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM menu WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id
        ]);

        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    // Menambahkan data menu
    public function tambah(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO menu
                (kode_menu, nama_menu, kategori, harga, tersedia)
             VALUES
                (:kode, :nama, :kategori, :harga, :tersedia)"
        );

        return $stmt->execute([
            'kode'     => $data['kode_menu'],
            'nama'     => $data['nama_menu'],
            'kategori' => $data['kategori'],
            'harga'    => (int) $data['harga'],
            'tersedia' => isset($data['tersedia']) ? 1 : 0
        ]);
    }

    // Mengubah data menu
    public function ubah(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE menu
             SET kode_menu = :kode,
                 nama_menu = :nama,
                 kategori = :kategori,
                 harga = :harga,
                 tersedia = :tersedia
             WHERE id = :id"
        );

        return $stmt->execute([
            'id'       => $id,
            'kode'     => $data['kode_menu'],
            'nama'     => $data['nama_menu'],
            'kategori' => $data['kategori'],
            'harga'    => (int) $data['harga'],
            'tersedia' => isset($data['tersedia']) ? 1 : 0
        ]);
    }

    // Mengubah status ketersediaan menu
    public function toggleTersedia(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE menu
             SET tersedia = IF(tersedia = 1, 0, 1)
             WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }

    // Menghapus data menu
    public function hapus(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM menu WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }
}