<?php
require __DIR__ . '/config.php';
$u = require_role('pelanggan');
$p = one(ORDER_SELECT . 'WHERE p.kode=? AND p.pelanggan_id=?', [get('kode'), $u['id']]);
if (!$p) { flash('Pesanan tidak ditemukan.', 'err'); redirect('riwayat.php'); }
$title = 'Pesanan Berhasil';
require __DIR__ . '/includes/header.php'; ?>
<section class="formpage"><div class="wrap" style="max-width:760px">
  <h1>Pesanan Berhasil Dibuat!</h1>
  <div class="card" style="margin-top:24px"><h3>Detail Pesanan</h3>
    <p class="muted" style="margin-top:-6px">ID Pesanan: <b style="color:#2a14b8"><?= e($p['kode']) ?></b></p><hr style="border:0;border-top:1px solid var(--line)">
    <?= order_detail_html($p) ?></div>
  <?= qris_html($p, 'pesanan-berhasil.php?kode=' . urlencode($p['kode'])) ?>
  <div class="card" style="margin-top:24px"><h3 class="muted">Langkah Selanjutnya :</h3>
    <ul class="muted"><li>Tim kami akan menghubungi Anda dalam 1x24 jam untuk konfirmasi</li><li>Pesanan Anda ditinjau (ACC) oleh admin, lalu diteruskan ke tukang untuk diterima</li><li>Anda akan menerima notifikasi via WhatsApp atau telepon</li><li>Simpan ID pesanan Anda untuk referensi: <?= e($p['kode']) ?></li></ul></div>
  <p style="display:flex;gap:16px;justify-content:center;margin-top:28px"><a class="btn blue" href="<?= url('index.php') ?>">KEMBALI KE BERANDA</a><a class="btn ghost" href="<?= url('riwayat.php') ?>">LIHAT RIWAYAT</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
