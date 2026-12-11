-- Mengosongkan data transaksi yang tampil di dashboard (admin, pelanggan, tukang, owner).
-- TIDAK mengubah struktur tabel, akun pengguna, layanan, maupun harga plafon.
-- Jalankan di phpMyAdmin pada database `tufon` bila masih ada data contoh.
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `ulasan`;
TRUNCATE TABLE `pembayaran`;
TRUNCATE TABLE `pesanan`;
TRUNCATE TABLE `notifikasi`;
TRUNCATE TABLE `konsultasi`;
TRUNCATE TABLE `laporan`;
UPDATE `tukang_profiles` SET `saldo` = 0;
SET FOREIGN_KEY_CHECKS = 1;
