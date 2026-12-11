# Tufon.com — CV. Green Gold
Website jasa pemasangan & renovasi plafon (PHP native + MySQL, tanpa framework).

## Instalasi (XAMPP / Laragon)
1. Salin folder `tufon` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka phpMyAdmin → tab **Impor** → pilih `database/tufon.sql` → **Kirim**
   (otomatis membuat database `tufon`, 10 tabel, dan data contoh).
3. Bila user/password MySQL Anda bukan `root` / kosong, ubah di `config.php` (`DB_USER`, `DB_PASS`).
4. Buka `http://localhost/tufon/`. Butuh PHP 8.1+ dengan ekstensi `pdo_mysql`.

## Akun demo (password semua: `password123`)
| Peran | Email |
|---|---|
| Owner | raykhantubang@gmail.com |
| Admin | aryatubang@gmail.com |
| Tukang | ahmad87@gmail.com (juga wahyu1977@, pratama123@, rian1987@gmail.com) |
| Pelanggan | nafari@gmail.com (juga wijaya127@, budisantoso99@, rudihartono77@, bagasputra@gmail.com) |
**Ganti semua password demo sebelum dipakai di server publik.**

## Tabel database
users, tukang_profiles, layanan, jenis_plafon, pesanan, pembayaran, ulasan, notifikasi, konsultasi, laporan.

## Alur pesanan
Pelanggan memesan (menunggu) → tukang menerima (diterima) → mulai kerja (diproses) → selesai.
Pembatalan: pelanggan hanya saat "menunggu"; tukang/admin selama belum selesai.
Saat selesai: pembayaran otomatis lunas dan saldo tukang bertambah. Total = harga per m² × luas.

## Foto
Foto bawaan ada di `assets/img/` (diambil dari desain PDF). Ganti file dengan nama yang sama untuk memakai foto sendiri.

## Pembaruan terbaru
- **Akses**: beranda & halaman publik hanya untuk pelanggan/tamu. Admin, tukang, dan owner otomatis diarahkan ke dashboard masing-masing; setelah login pelanggan ke beranda, staf ke dashboard.
- **Alur pesanan**: pelanggan memesan (Menunggu) → admin **ACC** (Disetujui Admin) → tukang **Terima** → Mulai Kerjakan → Selesai. Tukang hanya melihat pesanan yang sudah di-ACC admin.
- **QRIS**: admin mengunggah gambar QRIS di *Kelola Layanan → QRIS Pembayaran*. Pelanggan memindai QR lalu mengunggah **foto bukti pembayaran**; bukti otomatis masuk ke Kelola Pesanan admin, lalu admin menekan "Verifikasi & Tandai Lunas". Bukti disimpan di `uploads/bukti/` (folder harus bisa ditulis).
- **Data dashboard**: semua angka dihitung langsung dari database (tidak ada angka bawaan). Bila database Anda masih berisi data contoh, jalankan `database/kosongkan_data_dashboard.sql`.
- **Create Report**: `report.php` (dapat dicetak / disimpan PDF).

## Gaji tukang & estimasi kedatangan
- **Gaji**: saat pesanan ditandai Selesai, upah tukang (`UPAH_PERSEN` = 70% dari nilai pesanan, ubah di `config.php`) tercatat per pesanan dan masuk saldo. Tukang membuka menu **Gaji** untuk melihat saldo, riwayat penghasilan, dan mengajukan penarikan (minimal `MIN_TARIK` = Rp 50.000; Transfer Bank / E-Wallet / Tunai). Saldo ditahan saat pengajuan; admin memprosesnya di menu **Kelola Gaji** (Tandai Dibayar atau Tolak + saldo dikembalikan).
- **Estimasi kedatangan**: saat menerima pesanan tukang mengisi "tiba dalam N hari" (bisa diubah sebelum pekerjaan dimulai). Pelanggan melihat "Tukang datang N hari lagi (tanggal)" di detail pesanan dan daftar pesanan, serta menerima notifikasi.
- Tabel baru (`penghasilan_tukang`, `penarikan_saldo`, `jadwal_kedatangan`) dibuat otomatis oleh aplikasi; skripnya juga ada di `database/tufon.sql` dan `database/tambah_gaji_estimasi.sql`. Tabel lama tidak diubah.
