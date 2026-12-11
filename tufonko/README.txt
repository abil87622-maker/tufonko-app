Struktur Folder Revisi: tufom/
========================================
1. tufom/bayar.php        -> Halaman tampilan pembayaran QRIS (Sistem Lunas 100%, gambar QRIS presisi di tengah).
2. tufom/proses_bayar.php -> Script pemroses upload bukti pembayaran lunas (validasi ekstensi & ukuran maks 3 MB).
3. tufom/assets/img/      -> Letakkan file gambar QRIS Anda di sini dengan nama 'qris.png'.

Catatan:
- Sesuaikan bagian koneksi database ($pesanan & query UPDATE) dengan konfigurasi database di proyek Anda.
