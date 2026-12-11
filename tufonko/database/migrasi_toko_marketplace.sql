-- Jalankan file ini di phpMyAdmin jika database `tufon` lama sudah terpasang
-- Menambahkan kolom marketplace toko, PPN 12%, Fee Website 5%, dan Penghasilan Toko 83%

ALTER TABLE `tukang_profiles`
  ADD COLUMN IF NOT EXISTS `nama_toko` varchar(120) NOT NULL DEFAULT '' AFTER `user_id`,
  ADD COLUMN IF NOT EXISTS `deskripsi_toko` text NULL AFTER `nama_toko`,
  ADD COLUMN IF NOT EXISTS `nama_tukang_lapangan` varchar(100) NOT NULL DEFAULT '' AFTER `deskripsi_toko`;

UPDATE `tukang_profiles` tp
JOIN `tb_user` u ON u.id = tp.user_id
SET tp.nama_toko = u.nama
WHERE tp.nama_toko = '';

ALTER TABLE `pesanan`
  ADD COLUMN IF NOT EXISTS `subtotal` bigint(20) NOT NULL DEFAULT 0 AFTER `harga_per_m`,
  ADD COLUMN IF NOT EXISTS `ppn_persen` tinyint(3) unsigned NOT NULL DEFAULT 12 AFTER `subtotal`,
  ADD COLUMN IF NOT EXISTS `nominal_ppn` bigint(20) NOT NULL DEFAULT 0 AFTER `ppn_persen`,
  ADD COLUMN IF NOT EXISTS `fee_web_persen` tinyint(3) unsigned NOT NULL DEFAULT 5 AFTER `nominal_ppn`,
  ADD COLUMN IF NOT EXISTS `nominal_fee_web` bigint(20) NOT NULL DEFAULT 0 AFTER `fee_web_persen`,
  ADD COLUMN IF NOT EXISTS `pendapatan_toko_persen` tinyint(3) unsigned NOT NULL DEFAULT 83 AFTER `nominal_fee_web`,
  ADD COLUMN IF NOT EXISTS `nominal_pendapatan_toko` bigint(20) NOT NULL DEFAULT 0 AFTER `pendapatan_toko_persen`,
  ADD COLUMN IF NOT EXISTS `nama_tukang_ditugaskan` varchar(100) NULL AFTER `total`;

UPDATE `pesanan`
SET subtotal = total
WHERE subtotal = 0 AND total > 0;


INSERT IGNORE INTO `tb_user` (`id`, `nama`, `email`, `password`, `alamat`, `no_telepon`, `role`) VALUES
(7, 'Hendra Wijaya', 'tokojaya@gmail.com', 'toko12345', 'Jl. Sudirman No. 12, Palembang', '081234567807', 'tukang'),
(8, 'Budi Santoso', 'tokoberkah@gmail.com', 'toko12345', 'Jl. Demang Lebar Daun, Palembang', '081234567808', 'tukang'),
(9, 'Rizky Pratama', 'tokomulia@gmail.com', 'toko12345', 'Jl. MP Mangkunegara, Kenten, Palembang', '081234567809', 'tukang'),
(10, 'Dedi Kurniawan', 'tokokarya@gmail.com', 'toko12345', 'Jl. KH Azhari, Seberang Ulu, Palembang', '081234567810', 'tukang');

INSERT INTO `tukang_profiles` (`user_id`, `nama_toko`, `deskripsi_toko`, `nama_tukang_lapangan`, `spesialisasi`, `pengalaman`, `verified`, `saldo`, `lokasi`) VALUES
(7, 'Toko Plafon Jaya', 'Spesialis pemasangan plafon baru (PVC, gypsum, triplek) presisi tinggi dan bergaransi.', 'Pak Hendra & Tim', 'Pemasangan Plafon', 6, 1, 0, 'Ilir Timur, Palembang'),
(8, 'Toko Plafon Sriwijaya', 'Ahli pemasangan rangka hollow galvanis dan plafon PVC modern untuk hunian maupun ruko.', 'Pak Budi & Tim', 'Pemasangan Plafon', 5, 1, 0, 'Ilir Barat, Palembang'),
(9, 'Toko Berkah Renovasi Plafon', 'Spesialis renovasi plafon bocor, kendur, ganti rangka lama, dan peremajaan plafon cepat.', 'Pak Rizky & Tim', 'Renovasi Plafon', 7, 1, 0, 'Kalidoni, Palembang'),
(10, 'Toko Karya Mandiri Plafon', 'Layanan renovasi plafon total, perbaikan gypsum retak, dan upgrade model drop ceiling.', 'Pak Dedi & Tim', 'Renovasi Plafon', 4, 1, 0, 'Seberang Ulu, Palembang')
ON DUPLICATE KEY UPDATE
  `nama_toko` = VALUES(`nama_toko`),
  `deskripsi_toko` = VALUES(`deskripsi_toko`),
  `nama_tukang_lapangan` = VALUES(`nama_tukang_lapangan`),
  `spesialisasi` = VALUES(`spesialisasi`),
  `verified` = 1,
  `lokasi` = VALUES(`lokasi`);
