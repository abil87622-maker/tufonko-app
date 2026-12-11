<?php
$isHome = true; $title = 'Tukang Plafon Profesional';
require __DIR__ . '/includes/header.php';
$st = [
    'Pesanan selesai' => (int)val("SELECT COUNT(*) FROM pesanan WHERE status='selesai'"),
    'Pelanggan' => (int)val("SELECT COUNT(*) FROM tb_user WHERE role IN ('pelanggan','pengguna')"),
    'Tukang terverifikasi' => (int)val('SELECT COUNT(*) FROM tukang_profiles WHERE verified=1'),
    'Rating rata-rata' => (val('SELECT ROUND(AVG(rating),1) FROM ulasan') ?: '-'),
];
?>
<section class="hero"><div class="wrap">
  <div>
    <span class="tag">Keahlian Profesional</span>
    <h1>Tukang Plafon Profesional Untuk Rumah Impian</h1>
    <p>Layanan tukang plafon yang berfokus pada integritas struktural dan detail yang teliti. Kami menangani setiap pemasangan sehingga Anda tidak perlu repot.</p>
    <div class="acts">
      <a class="btn" href="<?= url('konsultasi.php') ?>">Konsultasi</a>
      <a class="btn ghost" href="<?= url('tentang-kami.php') ?>">Tentang Kami</a>
      <a class="btn" href="<?= url('pemesanan.php') ?>">Pesan Sekarang</a>
    </div>
  </div>
  <?= img('hero.jpg', 'Plafon dengan lampu LED tersembunyi') ?>
</div></section>
<section class="feat"><div class="wrap">
  <div><h3>Dibangun atas Kepercayaan &amp; Ketelitian.</h3><p>Baca apa kata klien jangka panjang kami tentang standar layanan kami.</p></div>
  <div><h3>Tim Berpengalaman.</h3><p>Tenaga kerja terlatih dengan pengalaman bertahun-tahun di berbagai jenis proyek bangunan.</p></div>
  <div><h3>Material Berkualitas.</h3><p>Kami hanya menggunakan bahan bangunan terbaik yang tahan lama dan terjamin mutunya.</p></div>
</div></section>
<section class="sec"><div class="wrap">
  <div class="ba">
    <figure><?= img('before.jpg', 'Sebelum: rangka plafon dipasang') ?><figcaption>Before</figcaption></figure>
    <figure><?= img('after.jpg', 'Sesudah: plafon PVC terpasang') ?><figcaption>After</figcaption></figure>
  </div>
  <div class="stats"><?php foreach ($st as $l => $v): ?><div><b><?= e($v) ?></b><span><?= e($l) ?></span></div><?php endforeach ?></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
