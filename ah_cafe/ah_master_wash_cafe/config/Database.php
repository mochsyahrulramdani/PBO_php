<?php

final class Database
{
    private PDO $koneksi;

    public function __construct(
        string $host = "localhost",
        string $dbname = "db_ah_cafe",
        string $user = "root",
        string $password = "",
        int $port = 3306
    ) {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        $this->koneksi = new PDO(
            $dsn,
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }

    public function getKoneksi(): PDO
    {
        return $this->koneksi;
    }
}