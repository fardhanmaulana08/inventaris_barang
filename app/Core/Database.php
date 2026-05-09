<?php
// ============================================================
// FILE: app/Core/Database.php
// Singleton PDO wrapper — semua query wajib lewat sini
// Menggunakan Prepared Statements untuk keamanan SQL Injection
// ============================================================

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // Gunakan prepared statement native
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Jangan tampilkan detail error di production
            die('<div style="font-family:monospace;padding:20px;background:#fee;border:1px solid red">
                <strong>Koneksi Database Gagal:</strong> ' . htmlspecialchars($e->getMessage()) . '
                </div>');
        }
    }

    // Singleton: pastikan hanya ada 1 koneksi
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Akses PDO langsung jika diperlukan
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    // Helper: jalankan query dengan binding parameter
    public function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Helper: ambil satu baris
    public function fetchOne(string $sql, array $params = []): array|false
    {
        return $this->query($sql, $params)->fetch();
    }

    // Helper: ambil semua baris
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    // Helper: insert dan kembalikan ID terakhir
    public function insert(string $sql, array $params = []): string
    {
        $this->query($sql, $params);
        return $this->pdo->lastInsertId();
    }

    // Helper: update/delete kembalikan jumlah baris terpengaruh
    public function execute(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    // Transaksi
    public function beginTransaction(): void  { $this->pdo->beginTransaction(); }
    public function commit(): void            { $this->pdo->commit(); }
    public function rollback(): void          { $this->pdo->rollBack(); }

    // Cegah clone dan unserialize
    private function __clone() {}
    public function __wakeup() { throw new \Exception("Cannot unserialize singleton"); }
}
