<?php
$nav = 'pemesanan';
require __DIR__ . '/config.php';
$tipe = get('tipe') === 'renovasi' ? 'renovasi' : 'pemasangan';
$title = ($tipe === 'renovasi' ? 'Renovasi' : 'Pemasangan') . ' Plafon';
$plafon = all('SELECT * FROM jenis_plafon WHERE aktif=1 ORDER BY id');
require __DIR__ . '/includes/header.php'; ?>
<section class="sec"><div class="wrap">
  <h1 class="title-c <?= $tipe === 'renovasi' ? 'b' : '' ?>"><?= $tipe === 'renovasi' ? 'RENOVASI PLAFON' : 'PEMASANGAN PLAFON' ?></h1>
  <div class="tabs">
    <a class="navbtn <?= $tipe === 'pemasangan' ? 'on' : '' ?>" href="?tipe=pemasangan">Pemasangan</a>
    <a class="navbtn <?= $tipe === 'renovasi' ? 'on' : '' ?>" href="?tipe=renovasi">Renovasi</a>
    <?php if (user()): ?><a class="navbtn" href="<?= url('riwayat.php') ?>">Riwayat Pesanan</a><?php endif ?>
  </div>
  <div class="cards4">
    <?php foreach ($plafon as $p): $h = $tipe === 'renovasi' ? $p['harga_renovasi'] : $p['harga_pasang']; ?>
      <a class="plan" href="<?= url('data-pemesanan.php?tipe=' . $tipe . '&plafon=' . $p['id']) ?>">
        <?= img('tentang.jpg', e($p['nama'])) ?>
        <div><?= e(strtoupper($p['nama'])) ?><small>Mulai dari <?= rupiah($h) ?> / meter</small></div>
      </a>
    <?php endforeach ?>
  </div>
  <p class="muted" style="text-align:center">Harga final dihitung dari luas pekerjaan (m²) saat Anda mengisi data pemesanan.</p>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
