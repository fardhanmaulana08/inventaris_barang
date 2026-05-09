<?php
// ============================================================
// FILE: app/Models/SupplierModel.php
// ============================================================

namespace Models;

use Core\Model;

class SupplierModel extends Model
{
    protected string $table = 'supplier';

    public function create(array $data): string
    {
        return $this->db->insert("
            INSERT INTO supplier (nama, kontak, alamat, email)
            VALUES (?, ?, ?, ?)
        ", [
            $data['nama'],
            $data['kontak'] ?? null,
            $data['alamat'] ?? null,
            $data['email']  ?? null,
        ]);
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute("
            UPDATE supplier SET nama = ?, kontak = ?, alamat = ?, email = ? WHERE id = ?
        ", [
            $data['nama'],
            $data['kontak'] ?? null,
            $data['alamat'] ?? null,
            $data['email']  ?? null,
            $id,
        ]);
    }
}
