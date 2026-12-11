<?php
$title = 'Inspirasi';
require __DIR__ . '/includes/header.php';
$items = [['♥', 'KERJA DENGAN NIAT BAIK', 'Niat yang baik akan menghasilkan pekerjaan yang berkah dan bermanfaat.'],
 ['▦', 'UTAMAKAN KUALITAS', 'Hasil yang kuat dan rapi adalah cerminan profesionalitas.'],
 ['🛡', 'JUNJUNG TINGGI KEJUJURAN', 'Jujur dalam bahan, waktu, dan biaya adalah kunci kepercayaan pelanggan.'],
 ['◷', 'DISIPLIN DAN TEPAT WAKTU', 'Datang tepat waktu dan selesaikan pekerjaan sesuai janji.'],
 ['↗', 'TERUS BELAJAR DAN BERKEMBANG', 'Belajar hal baru dan tingkatkan skill untuk hasil yang lebih baik.']]; ?>
<section class="sec"><div class="wrap split">
  <div>
    <h1 style="font:800 52px Poppins;color:var(--navy);margin:0">INSPIRASI</h1>
    <div style="font-size:26px">TUKANG PLAFON</div><div>Kerja keras hari ini, hasil terbaik untuk masa depan</div>
    <ul class="pts"><?php foreach ($items as [$i, $t, $d]): ?><li><span class="ic"><?= $i ?></span><div><b><?= $t ?></b><small><?= $d ?></small></div></li><?php endforeach ?></ul>
  </div>
  <?= img('inspirasi.jpg', 'Tukang tersenyum dengan topi proyek merah', '') ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
