-- Tabel baru: gaji tukang (penghasilan & penarikan) dan estimasi kedatangan tukang.
-- Aman dijalankan berulang kali; tidak mengubah tabel yang sudah ada.
-- (Aplikasi juga membuat tabel ini otomatis bila belum ada.)

CREATE TABLE IF NOT EXISTS `penghasilan_tukang` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` int(11) NOT NULL UNIQUE,
  `tukang_id` int(11) NOT NULL,
  `total_pesanan` bigint(20) NOT NULL,
  `persen` tinyint(3) unsigned NOT NULL,
  `upah` bigint(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `tukang_id` (`tukang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `penarikan_saldo` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `kode` varchar(20) NULL UNIQUE,
  `tukang_id` int(11) NOT NULL,
  `jumlah` bigint(20) NOT NULL,
  `metode` varchar(30) NOT NULL,
  `rekening` varchar(60) NOT NULL DEFAULT '',
  `atas_nama` varchar(100) NOT NULL DEFAULT '',
  `status` enum('diajukan','dibayar','ditolak') NOT NULL DEFAULT 'diajukan',
  `catatan` varchar(255) NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diproses_at` datetime NULL,
  KEY `tukang_id` (`tukang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `jadwal_kedatangan` (
  `pesanan_id` int(11) PRIMARY KEY,
  `tukang_id` int(11) NOT NULL,
  `tanggal_datang` date NOT NULL,
  `catatan` varchar(150) NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
