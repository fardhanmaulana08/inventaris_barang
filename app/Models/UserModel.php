<?php
// ============================================================
// FILE: app/Models/UserModel.php
// ============================================================

namespace Models;

use Core\Model;

class UserModel extends Model
{
    protected string $table = 'users';

    // Cari user berdasarkan username (untuk login)
    public function findByUsername(string $username): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE username = ?",
            [$username]
        );
    }

    // Buat user baru dengan password hash
    public function create(array $data): string
    {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->insert("
            INSERT INTO users (username, password, nama_lengkap, role)
            VALUES (?, ?, ?, ?)
        ", [
            $data['username'],
            $hashedPassword,
            $data['nama_lengkap'],
            $data['role'],
        ]);
    }

    // Update user (tanpa ubah password)
    public function update(int $id, array $data): int
    {
        return $this->db->execute("
            UPDATE users SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?
        ", [$data['username'], $data['nama_lengkap'], $data['role'], $id]);
    }

    // Update password saja
    public function updatePassword(int $id, string $newPassword): int
    {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->db->execute(
            "UPDATE users SET password = ? WHERE id = ?",
            [$hashed, $id]
        );
    }

    // Cek apakah username sudah dipakai
    public function isUsernameTaken(string $username, int $excludeId = 0): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM users WHERE username = ? AND id != ?",
            [$username, $excludeId]
        );
        return (bool)$row;
    }

    // Hitung jumlah admin (untuk mencegah hapus admin terakhir)
    public function countAdmin(): int
    {
        $row = $this->db->fetchOne("SELECT COUNT(*) as total FROM users WHERE role = 'admin'");
        return (int)($row['total'] ?? 0);
    }
}
