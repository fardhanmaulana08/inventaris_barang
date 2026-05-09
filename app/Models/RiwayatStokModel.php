<?php
// ============================================================
// FILE: app/Models/RiwayatStokModel.php
// ============================================================

namespace Models;

use Core\Model;

class RiwayatStokModel extends Model
{
    protected string $table = 'riwayat_stok';

    // Ambil semua riwayat dengan relasi barang dan user
    public function getAllWithRelations(int $limit = 100): array
    {
        return $this->db->fetchAll("
            SELECT
                r.*,
                b.nama AS nama_barang,
                b.kode_barang,
                u.nama_lengkap AS nama_user,
                u.role AS role_user
            FROM riwayat_stok r
            JOIN barang b ON r.id_barang = b.id
            JOIN users u  ON r.id_user  = u.id
            ORDER BY r.tanggal DESC
            LIMIT ?
        ", [$limit]);
    }

    // Catat transaksi stok baru
    public function create(array $data): string
    {
        return $this->db->insert("
            INSERT INTO riwayat_stok (id_barang, id_user, tipe, jumlah, keterangan)
            VALUES (?, ?, ?, ?, ?)
        ", [
            $data['id_barang'],
            $data['id_user'],
            $data['tipe'],
            $data['jumlah'],
            $data['keterangan'] ?? null,
        ]);
    }

    // Riwayat per barang tertentu
    public function getByBarang(int $id_barang): array
    {
        return $this->db->fetchAll("
            SELECT r.*, u.nama_lengkap AS nama_user
            FROM riwayat_stok r
            JOIN users u ON r.id_user = u.id
            WHERE r.id_barang = ?
            ORDER BY r.tanggal DESC
        ", [$id_barang]);
    }

    // Statistik transaksi hari ini
    public function getStatHariIni(): array
    {
        $row = $this->db->fetchOne("
            SELECT
                SUM(CASE WHEN tipe = 'masuk'  THEN jumlah ELSE 0 END) AS total_masuk,
                SUM(CASE WHEN tipe = 'keluar' THEN jumlah ELSE 0 END) AS total_keluar,
                COUNT(*) AS total_transaksi
            FROM riwayat_stok
            WHERE DATE(tanggal) = CURDATE()
        ");
        return $row ?: ['total_masuk' => 0, 'total_keluar' => 0, 'total_transaksi' => 0];
    }
}
