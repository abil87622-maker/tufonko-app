<?php
$title = 'Portofolio'; $nav = 'portofolio';
require __DIR__ . '/includes/header.php'; ?>
<section class="sec"><div class="wrap split">
  <div>
    <h1 style="font:800 32px Montserrat;letter-spacing:.25em">PORTOFOLIO</h1>
    <div style="color:var(--navy);font-size:18px">TUKANG PLAFON</div>
    <p>Portofolio ini merupakan dokumentasi pekerjaan konstruksi yang telah kami kerjakan dengan penuh tanggung jawab, ketelitian, dan dedikasi tinggi. Setiap proyek mengutamakan kualitas, kekuatan, serta kepuasan klien.</p>
    <div class="steps" style="margin-top:36px">
      <div><span>⛑</span>Berpengalaman</div><div><span>🛡</span>Kualitas terjamin</div><div><span>▦</span>Hasil rapi</div><div><span>✋</span>Amanah &amp; terpercaya</div>
    </div>
  </div>
  <div style="display:grid;gap:16px"><?= img('hero.jpg', 'Plafon dengan lampu LED tersembunyi') ?><?= img('after.jpg', 'Plafon PVC motif geometris') ?></div>
</div></section>
<section class="sec" style="padding-top:0"><div class="wrap">
  <h2 style="font:800 24px Montserrat;letter-spacing:.25em">PENGALAMAN</h2>
  <div class="infocards">
    <div class="infocard"><b>PEMASANGAN PLAFON</b>Memasang plafon baru dari rangka hingga finishing, rapi dan presisi.</div>
    <div class="infocard"><b>RENOVASI &amp; PERBAIKAN</b>Melayani renovasi plafon, perbaikan struktur, dan perawatan.</div>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
