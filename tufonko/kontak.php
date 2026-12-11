<?php
$title = 'Kontak'; $nav = 'kontak';
require __DIR__ . '/includes/header.php';
$map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Jembatan Parit 6 Karang Anyar, Banyuasin'); ?>
<section class="sec"><div class="wrap kontak">
  <div class="map"><div><div style="font-size:42px">📍</div><b>Jembatan Parit 6 Karang Anyar</b><br><small>Jl. Tanjung Api Api</small><p><a class="btn sm" style="background:#fff;color:#003a6c" href="<?= e($map) ?>" target="_blank" rel="noopener">Buka di Google Maps</a></p><iframe class="mapemb" title="Peta lokasi Tufon.com" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= rawurlencode('Jembatan Parit 6 Karang Anyar, Banyuasin') ?>&output=embed"></iframe></div></div>
  <div>
    <div style="font-size:20px">Hubungi Kami</div><h1 style="font:800 32px Poppins">Tufon.com</h1>
    <div class="ci"><b>📍</b><span style="font-size:18px">Parit 6, Desa Karang Anyar, Jalan Tanjung Api Api, Kecamatan Sumber Marga Telang, Kabupaten Banyuasin, Provinsi Sumatera Selatan<br>Kode Pos: 111111 - Indonesia</span></div>
    <div class="ci"><b>✉</b><a style="font-size:18px" href="mailto:tufon.cv_green_gold@gmail.com">tufon.cv_green_gold@gmail.com</a></div>
    <div class="ci"><b>☎</b><a style="font-size:18px" href="https://wa.me/<?= WA_NUMBER ?>" target="_blank" rel="noopener">0813-7302-9705</a></div>
    <div class="ci"><b>f</b><span style="font-size:18px">@tufon gg</span></div>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
