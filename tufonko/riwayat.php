<?php
require __DIR__ . '/config.php';
$u = require_role('pelanggan');
csrf_check();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = q("DELETE FROM pesanan WHERE id=? AND pelanggan_id=? AND status IN ('menunggu','dibatalkan')", [(int)post('id'), $u['id']])->rowCount();
    flash($n ? 'Pesanan dihapus dari riwayat.' : 'Hanya pesanan berstatus menunggu atau dibatalkan yang bisa dihapus.', $n ? 'ok' : 'err');
    redirect('riwayat.php');
}
$rows = all(ORDER_SELECT . 'WHERE p.pelanggan_id=? ORDER BY p.created_at DESC', [$u['id']]);
$title = 'Riwayat Pemesanan'; $nav = 'pemesanan';
require __DIR__ . '/includes/header.php'; ?>
<section class="formpage"><div class="wrap" style="max-width:980px">
  <h1 style="text-align:left">Riwayat Pemesanan</h1><p><?= count($rows) ?> Pesanan Ditemukan</p>
  <?php foreach ($rows as $r): ?>
    <div class="card" style="margin-bottom:18px"><div class="item" style="border:0">
      <span style="font-size:40px">🔨</span>
      <div class="t"><b><?= e($r['tipe_pekerjaan'] . ' ' . $r['plafon']) ?></b><a style="color:#2a14b8" href="<?= url('pelanggan/detail.php?id=' . $r['id']) ?>"><?= e($r['kode']) ?></a>
        <div class="muted sm" style="margin-top:6px">👤 <?= e($r['nama_pemesan']) ?> &nbsp; 📅 <?= tgl($r['tanggal_pengerjaan'], true) ?> &nbsp; 📍 <?= e($r['alamat']) ?> &nbsp; <b><?= rupiah($r['total']) ?></b></div></div>
      <?= badge_o($r) ?></div>
      <?php if (in_array($r['status'], ['menunggu', 'dibatalkan'], true)): ?>
        <form method="post" style="text-align:center;border-top:1px solid var(--line);padding-top:10px"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn sm red" data-confirm="Hapus pesanan <?= e($r['kode']) ?>?">🗑 Hapus</button></form>
      <?php endif ?></div>
  <?php endforeach ?>
  <?php if (!$rows): ?><div class="card">Belum ada pesanan. <a href="<?= url('pemesanan.php') ?>">Buat pesanan pertama Anda</a>.</div><?php endif ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
