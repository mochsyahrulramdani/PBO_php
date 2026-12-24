<?php

final class Csrf
{
    // Memulai session untuk keamanan formulir
    public static function mulai(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {

            session_name('AHCAFECRUD');

            if (!session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'use_strict_mode' => true
            ])) {
                self::gagal(500, 'Sesi tidak dapat dimulai.');
            }
        }

        $_SESSION['kunci_crud'] ??= bin2hex(random_bytes(32));
    }

    // Membuat token keamanan berdasarkan tindakan
    private static function token(string $aksi): string
    {
        self::mulai();

        return hash_hmac(
            'sha256',
            $aksi,
            $_SESSION['kunci_crud']
        );
    }

    // Membuat input token tersembunyi
    public static function input(string $aksi): string
    {
        return '<input type="hidden" name="csrf" value="'
            . self::token($aksi)
            . '">';
    }

    // Memastikan permintaan menggunakan POST
    public static function wajibPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header('Allow: POST');

            self::gagal(
                405,
                'Gunakan formulir pada halaman menu.'
            );
        }
    }

    // Memeriksa token keamanan
    public static function periksa(string $aksi): void
    {
        self::wajibPost();

        $token = $_POST['csrf'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals(self::token($aksi), $token)
        ) {
            self::gagal(
                403,
                'Formulir tidak valid atau sesi berakhir. Buka kembali halaman menu.'
            );
        }
    }

    // Menampilkan pesan kesalahan
    public static function gagal(
        int $status,
        string $pesan
    ): void {

        http_response_code($status);

        header('Content-Type: text/html; charset=UTF-8');

        echo '<link rel="stylesheet" href="assets/style.css">';

        echo '<section class="card">';

        echo '<p>';

        echo htmlspecialchars(
            $pesan,
            ENT_QUOTES,
            'UTF-8'
        );

        echo '</p><br>';

        echo '<a class="btn btn-secondary" href="index.php">
                Kembali ke menu
              </a>';

        echo '</section>';

        exit;
    }
}