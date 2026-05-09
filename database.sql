-- ============================================================
-- DATABASE: Sistem Manajemen Inventaris Warehouse
-- ============================================================

CREATE DATABASE IF NOT EXISTS `inventaris_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `inventaris_db`;

-- ----------------------------
-- Tabel: users
-- ----------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`           INT(11)      NOT NULL AUTO_INCREMENT,
  `username`     VARCHAR(50)  NOT NULL UNIQUE,
  `password`     VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `role`         ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Tabel: kategori
-- ----------------------------
CREATE TABLE IF NOT EXISTS `kategori` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100) NOT NULL,
  `deskripsi`  TEXT,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Tabel: supplier
-- ----------------------------
CREATE TABLE IF NOT EXISTS `supplier` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100) NOT NULL,
  `kontak`     VARCHAR(15),
  `alamat`     TEXT,
  `email`      VARCHAR(100),
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Tabel: barang
-- ----------------------------
CREATE TABLE IF NOT EXISTS `barang` (
  `id`          INT(11)        NOT NULL AUTO_INCREMENT,
  `nama`        VARCHAR(150)   NOT NULL,
  `kode_barang` VARCHAR(50)    NOT NULL UNIQUE,
  `stok`        INT(11)        NOT NULL DEFAULT 0,
  `harga`       DECIMAL(15,2)  NOT NULL DEFAULT 0.00,
  `id_kategori` INT(11),
  `id_supplier` INT(11),
  `created_at`  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_kategori`) REFERENCES `kategori`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`id_supplier`) REFERENCES `supplier`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Tabel: riwayat_stok
-- ----------------------------
CREATE TABLE IF NOT EXISTS `riwayat_stok` (
  `id`         INT(11)       NOT NULL AUTO_INCREMENT,
  `id_barang`  INT(11)       NOT NULL,
  `id_user`    INT(11)       NOT NULL,
  `tipe`       ENUM('masuk','keluar') NOT NULL,
  `jumlah`     INT(11)       NOT NULL,
  `keterangan` TEXT,
  `tanggal`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_barang`) REFERENCES `barang`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_user`)   REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Seed Data: Default Admin
-- Password: admin123 (hashed with password_hash)
-- ----------------------------
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
('staff1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff Gudang 1', 'staff');
-- Note: Password default adalah "password" dari Laravel's bcrypt seeder
-- Ganti dengan hash yang benar menggunakan: password_hash('admin123', PASSWORD_DEFAULT)

INSERT INTO `kategori` (`nama`, `deskripsi`) VALUES
('Elektronik', 'Produk elektronik dan gadget'),
('Furniture', 'Perabot dan furnitur kantor'),
('Alat Tulis', 'Peralatan tulis dan kantor');

INSERT INTO `supplier` (`nama`, `kontak`, `alamat`, `email`) VALUES
('PT Maju Jaya', '021-1234567', 'Jl. Sudirman No.1, Jakarta', 'info@majujaya.co.id'),
('CV Berkah Abadi', '031-9876543', 'Jl. Raya Darmo No.5, Surabaya', 'cv.berkah@gmail.com');

INSERT INTO `barang` (`nama`, `kode_barang`, `stok`, `harga`, `id_kategori`, `id_supplier`) VALUES
('Laptop Dell Inspiron', 'ELK-001', 25, 8500000.00, 1, 1),
('Monitor LG 24"', 'ELK-002', 8, 2300000.00, 1, 1),
('Kursi Ergonomis', 'FRN-001', 5, 1500000.00, 2, 2),
('Meja Kerja L-Shape', 'FRN-002', 3, 2800000.00, 2, 2),
('Pulpen Pilot G2', 'ATK-001', 150, 15000.00, 3, 2),
('Buku Tulis A4', 'ATK-002', 200, 25000.00, 3, 2),
('Printer HP LaserJet', 'ELK-003', 7, 3200000.00, 1, 1),
('Spidol Whiteboard', 'ATK-003', 6, 35000.00, 3, 2);
