CREATE DATABASE IF NOT EXISTS `db_rental_ps` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_rental_ps`;

CREATE TABLE `roles` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `role_name` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'Administrator', 'Mengelola seluruh konfigurasi sistem, RBAC, master data, transaksi, dan laporan.'),
(2, 'Kasir / Operator', 'Mengelola data pelanggan serta transaksi penyewaan dan pengembalian harian.'),
(3, 'Pemilik / Pimpinan', 'Memantau dashboard analitik performa UMKM dan laporan keuangan.');

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `role_id` INT(11) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_users_role` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `is_active`, `created_at`) VALUES
(1, 1, 'Budi Santoso (Admin)', 'admin@psrent.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, '2026-12-01 08:00:00'),
(2, 2, 'Rina Wijaya (Kasir)', 'kasir@psrent.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, '2026-12-01 08:05:00'),
(3, 3, 'Hendra Pratama (Owner)', 'owner@psrent.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, '2026-12-01 08:10:00');

CREATE TABLE `menus` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(100) NOT NULL,
  `url` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(100) NOT NULL DEFAULT 'ni ni-tv-2 text-primary',
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `menus` (`id`, `title`, `url`, `icon`, `sort_order`, `is_active`) VALUES
(1, 'Dashboard', 'dashboard', 'ni ni-tv-2 text-primary', 1, 1),
(2, 'Manajemen Role', 'roles', 'ni ni-key-25 text-warning', 2, 1),
(3, 'Manajemen User', 'users', 'ni ni-single-02 text-info', 3, 1),
(4, 'Master Unit PS', 'units', 'ni ni-controller text-success', 4, 1),
(5, 'Paket & Tarif', 'packages', 'ni ni-tag text-danger', 5, 1),
(6, 'Data Pelanggan', 'customers', 'ni ni-badge text-primary', 6, 1),
(7, 'Transaksi Sewa', 'rentals', 'ni ni-cart text-orange', 7, 1),
(8, 'Laporan Keuangan', 'reports', 'ni ni-chart-bar-32 text-purple', 8, 1),
(9, 'Profil Saya', 'profile', 'ni ni-circle-08 text-dark', 9, 1);

CREATE TABLE `role_access_menu` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `role_id` INT(11) NOT NULL,
  `menu_id` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ram_role` (`role_id`),
  KEY `fk_ram_menu` (`menu_id`),
  CONSTRAINT `fk_ram_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ram_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `role_access_menu` (`role_id`, `menu_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6), (1, 7), (1, 8), (1, 9),
(2, 1), (2, 6), (2, 7), (2, 9),
(3, 1), (3, 8), (3, 9);

CREATE TABLE `ps_units` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_unit` VARCHAR(20) NOT NULL UNIQUE,
  `nama_unit` VARCHAR(100) NOT NULL,
  `tipe_konsol` ENUM('PS3','PS4','PS5') NOT NULL,
  `nomor_tv` VARCHAR(20) NOT NULL,
  `status` ENUM('Tersedia','Disewa','Maintenance') NOT NULL DEFAULT 'Tersedia',
  `keterangan` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `ps_units` (`id`, `kode_unit`, `nama_unit`, `tipe_konsol`, `nomor_tv`, `status`, `keterangan`) VALUES
(1, 'PS3-01', 'PlayStation 3 Slim #1', 'PS3', 'TV-01 (32")', 'Tersedia', '2 Stik Wireless, PES 2025 & GTA V'),
(2, 'PS4-01', 'PlayStation 4 Pro #1', 'PS4', 'TV-02 (43")', 'Disewa', '2 Stik DualShock 4, EA FC 26 & Tekken 8'),
(3, 'PS4-02', 'PlayStation 4 Slim #2', 'PS4', 'TV-03 (43")', 'Tersedia', '2 Stik DualShock 4, FIFA & NBA 2K'),
(4, 'PS5-01', 'PlayStation 5 Disc #1', 'PS5', 'TV-04 (55" 4K)', 'Disewa', '2 DualSense, EA FC 26 & Spider-Man 2'),
(5, 'PS5-02', 'PlayStation 5 Digital #2', 'PS5', 'TV-05 (55" 4K)', 'Tersedia', '2 DualSense, Gran Turismo 7 & Mortal Kombat 1'),
(6, 'PS4-03', 'PlayStation 4 Pro #3', 'PS4', 'TV-06 (43")', 'Maintenance', 'Perbaikan port HDMI');

CREATE TABLE `rental_packages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_paket` VARCHAR(100) NOT NULL,
  `tipe_konsol` ENUM('PS3','PS4','PS5','Semua') NOT NULL DEFAULT 'Semua',
  `durasi_jam` INT(11) NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  `denda_per_jam` DECIMAL(12,2) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `rental_packages` (`id`, `nama_paket`, `tipe_konsol`, `durasi_jam`, `harga`, `denda_per_jam`, `is_active`) VALUES
(1, 'Reguler PS3 - 1 Jam', 'PS3', 1, 6000.00, 6000.00, 1),
(2, 'Paket Hemat PS3 - 3 Jam', 'PS3', 3, 15000.00, 6000.00, 1),
(3, 'Reguler PS4 - 1 Jam', 'PS4', 1, 10000.00, 10000.00, 1),
(4, 'Paket Puas PS4 - 3 Jam', 'PS4', 3, 27000.00, 10000.00, 1),
(5, 'Reguler PS5 - 1 Jam', 'PS5', 1, 18000.00, 18000.00, 1),
(6, 'Paket Malam PS5 - 5 Jam', 'PS5', 5, 75000.00, 18000.00, 1);

CREATE TABLE `customers` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `alamat` TEXT DEFAULT NULL,
  `nik_jaminan` VARCHAR(30) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `customers` (`id`, `nama_pelanggan`, `no_hp`, `alamat`, `nik_jaminan`) VALUES
(1, 'Made Arya Putra', '081234567890', 'Jl. Teuku Umar No. 45, Denpasar', '5171011203990001'),
(2, 'Bagus Mahendra', '085678901234', 'Jl. Gatot Subroto Barat No. 12, Denpasar', '5171020504010003'),
(3, 'Dimas Pratama', '087890123456', 'Jl. Tukad Yeh Aya No. 88, Denpasar', '5171031908020002'),
(4, 'Kadek Suryawan', '081999888777', 'Jl. Sesetan No. 102, Denpasar', '5171012211980004');

CREATE TABLE `rentals` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_transaksi` VARCHAR(30) NOT NULL UNIQUE,
  `user_id` INT(11) NOT NULL,
  `customer_id` INT(11) NOT NULL,
  `unit_id` INT(11) NOT NULL,
  `package_id` INT(11) NOT NULL,
  `waktu_mulai` DATETIME NOT NULL,
  `waktu_selesai_estimasi` DATETIME NOT NULL,
  `waktu_kembali_aktual` DATETIME DEFAULT NULL,
  `durasi_paket_jam` INT(11) NOT NULL,
  `extra_jam` INT(11) NOT NULL DEFAULT 0,
  `total_harga_paket` DECIMAL(12,2) NOT NULL,
  `total_denda` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_bayar` DECIMAL(12,2) NOT NULL,
  `metode_bayar` ENUM('Tunai','QRIS','Transfer') NOT NULL DEFAULT 'Tunai',
  `status_sewa` ENUM('Berjalan','Selesai','Dibatalkan') NOT NULL DEFAULT 'Berjalan',
  `catatan` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_rentals_user` (`user_id`),
  KEY `fk_rentals_customer` (`customer_id`),
  KEY `fk_rentals_unit` (`unit_id`),
  KEY `fk_rentals_package` (`package_id`),
  CONSTRAINT `fk_rentals_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_rentals_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `fk_rentals_unit` FOREIGN KEY (`unit_id`) REFERENCES `ps_units` (`id`),
  CONSTRAINT `fk_rentals_package` FOREIGN KEY (`package_id`) REFERENCES `rental_packages` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `rentals` (`kode_transaksi`, `user_id`, `customer_id`, `unit_id`, `package_id`, `waktu_mulai`, `waktu_selesai_estimasi`, `waktu_kembali_aktual`, `durasi_paket_jam`, `extra_jam`, `total_harga_paket`, `total_denda`, `total_bayar`, `metode_bayar`, `status_sewa`, `catatan`) VALUES
('TRX-20261205-001', 2, 1, 3, 4, '2026-12-05 14:00:00', '2026-12-05 17:00:00', '2026-12-05 17:00:00', 3, 0, 27000.00, 0.00, 27000.00, 'QRIS', 'Selesai', 'Tepat waktu'),
('TRX-20261205-002', 2, 2, 5, 6, '2026-12-05 19:00:00', '2026-12-06 00:00:00', '2026-12-06 01:00:00', 5, 1, 75000.00, 18000.00, 93000.00, 'Tunai', 'Selesai', 'Tambah 1 jam malam'),
('TRX-20261206-001', 2, 3, 1, 2, '2026-12-06 16:00:00', '2026-12-06 19:00:00', '2026-12-06 19:00:00', 3, 0, 15000.00, 0.00, 15000.00, 'Tunai', 'Selesai', NULL),
('TRX-20261207-001', 2, 4, 2, 4, '2026-12-07 09:00:00', '2026-12-07 12:00:00', NULL, 3, 0, 27000.00, 0.00, 27000.00, 'QRIS', 'Berjalan', 'Main berdua'),
('TRX-20261207-002', 1, 1, 4, 5, '2026-12-07 09:15:00', '2026-12-07 10:15:00', NULL, 1, 0, 18000.00, 0.00, 18000.00, 'Tunai', 'Berjalan', NULL);
