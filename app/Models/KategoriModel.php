<?php
// ============================================================
// FILE: app/Models/KategoriModel.php
// ============================================================

namespace Models;

use Core\Model;

class KategoriModel extends Model
{
    protected string $table = 'kategori';

    public function create(array $data): string
    {
        return $this->db->insert(
            "INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)",
            [$data['nama'], $data['deskripsi'] ?? null]
        );
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE kategori SET nama = ?, deskripsi = ? WHERE id = ?",
            [$data['nama'], $data['deskripsi'] ?? null, $id]
        );
    }

    // Hitung barang dalam kategori ini (sebelum hapus)
    public function countBarang(int $id): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) as total FROM barang WHERE id_kategori = ?",
            [$id]
        );
        return (int)($row['total'] ?? 0);
    }
}
