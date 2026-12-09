<?php
class Database {
    private string $host = 'localhost';
    private string $db_name = 'sweetcrumb_bakery';
    private string $username = 'root';
    private string $password = '';
    public ?PDO $conn = null;

    public function connect(): PDO {
        if ($this->conn === null) {
            try {
                $this->conn = new PDO(
                    "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                    $this->username,
                    $this->password,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
                );
            } catch (PDOException $e) {
                throw new RuntimeException('Koneksi database gagal. Pastikan MySQL aktif dan database sweetcrumb_bakery sudah di-import. Detail: ' . $e->getMessage());
            }
        }
        return $this->conn;
    }
}
