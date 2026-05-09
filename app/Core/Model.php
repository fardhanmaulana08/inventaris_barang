<?php
// ============================================================
// FILE: app/Core/Model.php
// Base Model — semua model mewarisi kelas ini
// ============================================================

namespace Core;

class Model
{
    protected Database $db;
    protected string $table = '';   // Nama tabel (didefinisikan di child class)

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // Ambil semua data dari tabel
    public function getAll(): array
    {
        return $this->db->fetchAll("SELECT * FROM `{$this->table}` ORDER BY id DESC");
    }

    // Ambil satu baris berdasarkan ID
    public function getById(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE id = ?",
            [$id]
        );
    }

    // Hapus berdasarkan ID
    public function delete(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM `{$this->table}` WHERE id = ?",
            [$id]
        );
    }

    // Hitung total baris
    public function count(): int
    {
        $row = $this->db->fetchOne("SELECT COUNT(*) as total FROM `{$this->table}`");
        return (int)($row['total'] ?? 0);
    }
}
