SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `tufon` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `tufon`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `jadwal_kedatangan`, `penarikan_saldo`, `penghasilan_tukang`, `penghasilan_admin`, `laporan`, `konsultasi`, `notifikasi`, `ulasan`, `pembayaran`, `pesanan`, `jenis_plafon`, `layanan`, `tukang_profiles`, `tb_user`, `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `tb_user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `role` enum('admin','tukang','pengguna','owner') NOT NULL DEFAULT 'pengguna'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tb_user` (`id`, `nama`, `email`, `password`, `alamat`, `no_telepon`, `role`) VALUES
(1, 'Amat', 'amat@gmail.com', 'amat123', 'Palembang, Sumatera Selatan', '081234567801', 'admin'),
(2, 'Roihan', 'roihan@gmail.com', 'roihan123', 'Palembang, Sumatera Selatan', '081234567802', 'pengguna'),
(3, 'Anggar Sukma', 'anggar@gmail.com', 'anggar123', 'Palembang, Sumatera Selatan', '081234567803', 'pengguna'),
(4, 'Reniya', 'reniya@gmail.com', 'reniya123', 'Palembang, Sumatera Selatan', '081234567804', 'pengguna'),
(5, 'Ivan', 'ivan@gmail.com', 'ivan123', 'Palembang, Sumatera Selatan', '081234567805', 'pengguna'),
(6, 'Reno', 'reno@gmail.com', 'reno123', 'Palembang, Sumatera Selatan', '081234567806', 'pengguna'),
(7, 'Hendra Wijaya', 'tokojaya@gmail.com', 'toko12345', 'Jl. Sudirman No. 12, Palembang', '081234567807', 'tukang'),
(8, 'Budi Santoso', 'tokoberkah@gmail.com', 'toko12345', 'Jl. Demang Lebar Daun, Palembang', '081234567808', 'tukang'),
(9, 'Rizky Pratama', 'tokomulia@gmail.com', 'toko12345', 'Jl. MP Mangkunegara, Kenten, Palembang', '081234567809', 'tukang'),
(10, 'Dedi Kurniawan', 'tokokarya@gmail.com', 'toko12345', 'Jl. KH Azhari, Seberang Ulu, Palembang', '081234567810', 'tukang');

ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

CREATE TABLE `tukang_profiles` (
  `user_id` int(11) PRIMARY KEY,
  `nama_toko` varchar(120) NOT NULL DEFAULT '',
  `deskripsi_toko` text NULL,
  `nama_tukang_lapangan` varchar(100) NOT NULL DEFAULT '',
  `spesialisasi` varchar(60) NOT NULL DEFAULT 'Pemasangan & Renovasi Plafon',
  `pengalaman` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `saldo` bigint(20) NOT NULL DEFAULT 0,
  `lokasi` varchar(60) NOT NULL DEFAULT 'Palembang',
  `nik_pemilik` varchar(25) NOT NULL DEFAULT '',
  `alamat_pemilik` text NULL,
  `foto_toko` varchar(255) NOT NULL DEFAULT 'uploads/toko/default_toko.jpg',
  `foto_tukang` varchar(255) NOT NULL DEFAULT 'uploads/toko/default_tukang.jpg',
  `promo_jasa_persen` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `promo_jasa_judul` varchar(120) NOT NULL DEFAULT '',
  FOREIGN KEY (`user_id`) REFERENCES `tb_user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tukang_profiles` (`user_id`, `nama_toko`, `deskripsi_toko`, `nama_tukang_lapangan`, `spesialisasi`, `pengalaman`, `verified`, `saldo`, `lokasi`, `nik_pemilik`, `alamat_pemilik`, `foto_toko`, `foto_tukang`, `promo_jasa_persen`, `promo_jasa_judul`) VALUES
(7, 'Toko Plafon Jaya', 'Spesialis pemasangan plafon baru (PVC, gypsum, triplek) presisi tinggi dan bergaransi.', 'Pak Hendra & Tim', 'Pemasangan Plafon', 6, 1, 0, 'Ilir Timur, Palembang', '1671011205850001', 'Jl. Sudirman No. 12, Ilir Timur, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 10, 'Diskon Jasa Pasang 10%'),
(8, 'Toko Plafon Sriwijaya', 'Ahli pemasangan rangka hollow galvanis dan plafon PVC modern untuk hunian maupun ruko.', 'Pak Budi & Tim', 'Pemasangan Plafon', 5, 1, 0, 'Ilir Barat, Palembang', '1671022408880002', 'Jl. Demang Lebar Daun No. 45, Ilir Barat, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 5, 'Promo Rangka Hollow 5%'),
(9, 'Toko Berkah Renovasi Plafon', 'Spesialis renovasi plafon bocor, kendur, ganti rangka lama, dan peremajaan plafon cepat.', 'Pak Rizky & Tim', 'Renovasi Plafon', 7, 1, 0, 'Kalidoni, Palembang', '1671031501820003', 'Jl. MP Mangkunegara No. 8, Kalidoni, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 15, 'Promo Renovasi Bocor 15%'),
(10, 'Toko Karya Mandiri Plafon', 'Layanan renovasi plafon total, perbaikan gypsum retak, dan upgrade model drop ceiling.', 'Pak Dedi & Tim', 'Renovasi Plafon', 4, 1, 0, 'Seberang Ulu, Palembang', '1671040911900004', 'Jl. KH Azhari No. 19, Seberang Ulu, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 8, 'Diskon Perbaikan Gypsum 8%');

CREATE TABLE `harga_toko_plafon` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `tukang_id` int(11) NOT NULL,
  `jenis_plafon_id` int(11) NOT NULL,
  `harga_pasang` bigint(20) NOT NULL DEFAULT 0,
  `harga_renovasi` bigint(20) NOT NULL DEFAULT 0,
  `diskon_pasang_persen` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `diskon_renovasi_persen` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `label_promo` varchar(100) NOT NULL DEFAULT '',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  UNIQUE KEY `uniq_toko_plafon` (`tukang_id`, `jenis_plafon_id`),
  FOREIGN KEY (`tukang_id`) REFERENCES `tb_user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`jenis_plafon_id`) REFERENCES `jenis_plafon`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `harga_toko_plafon` (`tukang_id`, `jenis_plafon_id`, `harga_pasang`, `harga_renovasi`, `diskon_pasang_persen`, `diskon_renovasi_persen`, `label_promo`, `aktif`) VALUES
(7, 1, 145000, 115000, 10, 5, 'Promo PVC Jaya', 1),
(7, 2, 130000, 100000, 5, 0, 'Harga Spesial Gypsum', 1),
(7, 3, 95000, 75000, 0, 0, '', 1),
(8, 1, 155000, 120000, 12, 5, 'Diskon PVC Sriwijaya 12%', 1),
(8, 2, 138000, 105000, 8, 5, 'Promo Gypsum Sriwijaya', 1),
(8, 3, 102000, 80000, 5, 0, 'Promo Triplek Rapi', 1),
(9, 1, 150000, 110000, 5, 15, 'Diskon Renovasi PVC 15%', 1),
(9, 2, 135000, 95000, 5, 10, 'Promo Renovasi Gypsum 10%', 1),
(9, 3, 98000, 72000, 0, 12, 'Hemat Renovasi Triplek', 1),
(10, 1, 160000, 125000, 8, 10, 'Promo Drop Ceiling 10%', 1),
(10, 2, 142000, 108000, 10, 8, 'Diskon Gypsum Mandiri', 1),
(10, 3, 105000, 82000, 5, 5, 'Promo Hemat Mandiri', 1);

CREATE TABLE `layanan` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `kode` varchar(20) NOT NULL UNIQUE,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(40) NOT NULL,
  `harga` bigint(20) NOT NULL DEFAULT 0,
  `satuan` varchar(10) NOT NULL DEFAULT 'paket',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `jenis_plafon` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `nama` varchar(60) NOT NULL,
  `harga_pasang` int(10) unsigned NOT NULL,
  `harga_renovasi` int(10) unsigned NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pesanan` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `kode` varchar(20) NULL UNIQUE,
  `pelanggan_id` int(11) NOT NULL,
  `tukang_id` int(11) NULL,
  `layanan_id` int(11) NULL,
  `jenis_plafon_id` int(11) NULL,
  `tipe_pekerjaan` enum('Pemasangan','Renovasi') NOT NULL,
  `jenis_bangunan` varchar(30) NOT NULL DEFAULT 'Rumah Tinggal',
  `nama_pemesan` varchar(100) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_pengerjaan` date NOT NULL,
  `deskripsi` text NULL,
  `luas` decimal(8,2) NOT NULL,
  `harga_per_m` int(10) unsigned NOT NULL,
  `subtotal` bigint(20) NOT NULL DEFAULT 0,
  `ppn_persen` tinyint(3) unsigned NOT NULL DEFAULT 12,
  `nominal_ppn` bigint(20) NOT NULL DEFAULT 0,
  `fee_web_persen` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `nominal_fee_web` bigint(20) NOT NULL DEFAULT 0,
  `pendapatan_toko_persen` tinyint(3) unsigned NOT NULL DEFAULT 83,
  `nominal_pendapatan_toko` bigint(20) NOT NULL DEFAULT 0,
  `total` bigint(20) NOT NULL,
  `nama_tukang_ditugaskan` varchar(100) NULL,
  `status` enum('menunggu','diterima','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `alasan_batal` varchar(255) NULL,
  `dibatalkan_oleh` enum('pelanggan','pengguna','tukang','admin') NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `selesai_at` datetime NULL,
  FOREIGN KEY (`pelanggan_id`) REFERENCES `tb_user`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`tukang_id`) REFERENCES `tb_user`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`layanan_id`) REFERENCES `layanan`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`jenis_plafon_id`) REFERENCES `jenis_plafon`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pembayaran` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` int(11) NOT NULL UNIQUE,
  `metode` enum('qris','cash','transfer_mandiri','transfer_sumselbabel') NOT NULL DEFAULT 'cash',
  `dp_persen` tinyint(3) unsigned NOT NULL DEFAULT 100,
  `jumlah` bigint(20) NOT NULL,
  `status` enum('belum_bayar','dp_lunas','lunas') NOT NULL DEFAULT 'belum_bayar',
  `dibayar_at` datetime NULL,
  FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `ulasan` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` int(11) NOT NULL UNIQUE,
  `pelanggan_id` int(11) NOT NULL,
  `tukang_id` int(11) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `komentar` varchar(500) NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`pelanggan_id`) REFERENCES `tb_user`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tukang_id`) REFERENCES `tb_user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `notifikasi` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `judul` varchar(120) NOT NULL,
  `isi` varchar(255) NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `tb_user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `konsultasi` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `nama` varchar(100) NOT NULL,
  `telp` varchar(20) NOT NULL,
  `pesan` text NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `laporan` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `owner_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `periode` varchar(60) NOT NULL,
  `total_pesanan` int(11) NOT NULL DEFAULT 0,
  `total_pendapatan` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`owner_id`) REFERENCES `tb_user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `layanan` (`id`, `kode`, `nama`, `kategori`, `harga`, `satuan`, `status`) VALUES
(1, 'TBG-LYN-00001', 'Pemasangan Plafon', 'Pemasangan', 120000, 'm²', 'active'),
(2, 'TBG-LYN-00002', 'Renovasi Plafon', 'Renovasi', 220000, 'm²', 'active'),
(3, 'TBG-LYN-00003', 'Perbaikan Plafon', 'Renovasi', 5000000, 'paket', 'active'),
(4, 'TBG-LYN-00004', 'Pembangunan Rumah', 'Bangunan', 1750000000, 'paket', 'active'),
(5, 'TBG-LYN-00005', 'Perbaikan Bangunan', 'Bangunan', 850000000, 'paket', 'active'),
(6, 'TBG-LYN-00006', 'Pemasangan Keramik', 'Finishing', 50000000, 'paket', 'active'),
(7, 'TBG-LYN-00007', 'Pengecatan Dinding', 'Finishing', 950000, 'paket', 'active'),
(8, 'TBG-LYN-00008', 'Pemasangan Dinding Bata', 'Bangunan', 2500000, 'paket', 'inactive'),
(9, 'TBG-LYN-00009', 'Rangka Atap Baja Ringan', 'Bangunan', 4200000, 'paket', 'inactive'),
(10, 'TBG-LYN-00010', 'Cat Dinding Exterior', 'Finishing', 950000, 'paket', 'active');

INSERT INTO `jenis_plafon` (`id`, `nama`, `harga_pasang`, `harga_renovasi`, `aktif`) VALUES
(1, 'Plafon Gypsum', 150000, 250000, 1),
(2, 'Plafon Triplek', 120000, 220000, 1),
(3, 'Plafon PVC Standar', 190000, 290000, 1),
(4, 'Plafon PVC Premium', 250000, 350000, 1);

COMMIT;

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

CREATE TABLE `penghasilan_admin` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` int(11) NOT NULL UNIQUE,
  `admin_id` int(11) NULL,
  `total_pesanan` bigint(20) NOT NULL DEFAULT 0,
  `persen` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `upah_admin` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `admin_id` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
