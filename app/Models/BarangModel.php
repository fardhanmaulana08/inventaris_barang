<?php
// ============================================================
// FILE: app/Models/BarangModel.php
// Model untuk manajemen data barang dan update stok otomatis
// ============================================================

namespace Models;

use Core\Model;

class BarangModel extends Model
{
    protected string $table = 'barang';

    // Ambil semua barang beserta nama kategori dan supplier (JOIN)
    public function getAllWithRelations(): array
    {
        return $this->db->fetchAll("
            SELECT
                b.*,
                k.nama AS nama_kategori,
                s.nama AS nama_supplier
            FROM barang b
            LEFT JOIN kategori k ON b.id_kategori = k.id
            LEFT JOIN supplier s ON b.id_supplier = s.id
            ORDER BY b.id DESC
        ");
    }

    // Ambil satu barang dengan relasi
    public function getByIdWithRelations(int $id): array|false
    {
        return $this->db->fetchOne("
            SELECT
                b.*,
                k.nama AS nama_kategori,
                s.nama AS nama_supplier
            FROM barang b
            LEFT JOIN kategori k ON b.id_kategori = k.id
            LEFT JOIN supplier s ON b.id_supplier = s.id
            WHERE b.id = ?
        ", [$id]);
    }

    // Ambil barang yang stoknya di bawah threshold (untuk notifikasi stok rendah)
    public function getStokRendah(int $threshold = STOK_MINIMUM): array
    {
        return $this->db->fetchAll("
            SELECT b.*, k.nama AS nama_kategori
            FROM barang b
            LEFT JOIN kategori k ON b.id_kategori = k.id
            WHERE b.stok < ?
            ORDER BY b.stok ASC
        ", [$threshold]);
    }

    // Hitung total barang dengan stok rendah
    public function countStokRendah(int $threshold = STOK_MINIMUM): int
    {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) as total FROM barang WHERE stok < ?",
            [$threshold]
        );
        return (int)($row['total'] ?? 0);
    }

    // Tambah barang baru
    public function create(array $data): string
    {
        return $this->db->insert("
            INSERT INTO barang (nama, kode_barang, stok, harga, id_kategori, id_supplier)
            VALUES (?, ?, ?, ?, ?, ?)
        ", [
            $data['nama'],
            $data['kode_barang'],
            $data['stok'],
            $data['harga'],
            $data['id_kategori'] ?: null,
            $data['id_supplier'] ?: null,
        ]);
    }

    // Update data barang
    public function update(int $id, array $data): int
    {
        return $this->db->execute("
            UPDATE barang
            SET nama = ?, kode_barang = ?, harga = ?, id_kategori = ?, id_supplier = ?
            WHERE id = ?
        ", [
            $data['nama'],
            $data['kode_barang'],
            $data['harga'],
            $data['id_kategori'] ?: null,
            $data['id_supplier'] ?: null,
            $id,
        ]);
    }

    // -----------------------------------------------------------
    // UPDATE STOK OTOMATIS
    // Dipanggil oleh StokController saat transaksi masuk/keluar
    // Menggunakan transaksi DB untuk menjaga konsistensi data
    // -----------------------------------------------------------
    public function updateStok(int $id_barang, string $tipe, int $jumlah): bool
    {
        try {
            $this->db->beginTransaction();

            // Kunci baris dengan SELECT FOR UPDATE untuk mencegah race condition
            $barang = $this->db->fetchOne(
                "SELECT id, stok FROM barang WHERE id = ? FOR UPDATE",
                [$id_barang]
            );

            if (!$barang) {
                $this->db->rollback();
                return false;
            }

            if ($tipe === 'masuk') {
                // Stok masuk: tambah stok
                $this->db->execute(
                    "UPDATE barang SET stok = stok + ? WHERE id = ?",
                    [$jumlah, $id_barang]
                );
            } elseif ($tipe === 'keluar') {
                // Stok keluar: kurangi stok (validasi sudah dilakukan di Controller)
                $this->db->execute(
                    "UPDATE barang SET stok = stok - ? WHERE id = ?",
                    [$jumlah, $id_barang]
                );
            }

            $this->db->commit();
            return true;

        } catch (\Exception $e) {
            $this->db->rollback();
            error_log("[BarangModel::updateStok] Error: " . $e->getMessage());
            return false;
        }
    }

    // Cek apakah kode barang sudah digunakan (untuk validasi unique)
    public function isKodeTaken(string $kode, int $excludeId = 0): bool
    {
        $row = $this->db->fetchOne(
            "SELECT id FROM barang WHERE kode_barang = ? AND id != ?",
            [$kode, $excludeId]
        );
        return (bool)$row;
    }

    // Statistik untuk dashboard
    public function getStats(): array
    {
        $row = $this->db->fetchOne("
            SELECT
                COUNT(*) as total_barang,
                SUM(stok) as total_stok,
                SUM(stok * harga) as total_nilai
            FROM barang
        ");
        return $row ?: ['total_barang' => 0, 'total_stok' => 0, 'total_nilai' => 0];
    }
}
