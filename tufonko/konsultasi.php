<?php
require __DIR__ . '/config.php';
$title = 'Konsultasi';
csrf_check();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = post('nama'); $t = post('telp'); $m = post('pesan');
    if ($n === '' || $m === '' || !preg_match('/^[0-9+\-\s()]{8,20}$/', $t)) flash('Lengkapi nama, nomor telepon yang valid, dan pesan.', 'err');
    else { q('INSERT INTO konsultasi(nama,telp,pesan) VALUES(?,?,?)', [$n, $t, $m]); flash('Permintaan konsultasi terkirim. Kami akan menghubungi Anda.'); }
    redirect('konsultasi.php');
}
require __DIR__ . '/includes/header.php';
$wa = 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode('Halo Tufon.com, saya ingin berkonsultasi tentang plafon.');
?>
<section class="sec"><div class="wrap split">
  <div>
    <h1 style="font:800 44px Poppins;color:var(--navy);margin:0">KONSULTASI</h1><div style="font-size:28px">TUKANG PLAFON</div>
    <p>Dapatkan solusi terbaik untuk rencana bangun atau renovasi rumah Anda.</p>
    <span class="ttl">LAYANAN KONSULTASI</span>
    <ul class="pts"><li><span class="ic">⌂</span><b style="font-weight:400">Rencana &amp; Desain</b></li><li><span class="ic">Rp</span><b style="font-weight:400">Perkiraan Biaya (RAB)</b></li><li><span class="ic">▦</span><b style="font-weight:400">Pemilihan Material</b></li><li><span class="ic">⚠</span><b style="font-weight:400">Solusi Masalah Teknis</b></li></ul>
  </div>
  <div>
    <?= img('konsultasi.jpg', 'Tukang memasang rangka plafon') ?>
    <div style="margin-top:28px"><span class="ttl">CARA KONSULTASI</span></div>
    <div class="steps"><div><span>☎</span>Hubungi Kami</div><div><span>☺</span>Sampaikan kebutuhan Anda</div><div><span>▤</span>Diskusi &amp; solusi</div><div><span>✋</span>Rencana siap dikerjakan</div></div>
    <form method="post" class="card" style="margin-top:24px"><?= csrf_field() ?>
      <h3>Kirim permintaan konsultasi</h3>
      <div class="row"><div><label for="n">Nama</label><input id="n" name="nama" required maxlength="100"></div><div><label for="t">No. telepon / WhatsApp</label><input id="t" name="telp" required maxlength="20"></div></div>
      <label for="p">Kebutuhan Anda</label><textarea id="p" name="pesan" required maxlength="1000"></textarea>
      <p style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap"><button class="btn">Kirim</button><a class="btn ghost" href="<?= e($wa) ?>" target="_blank" rel="noopener">Chat WhatsApp</a></p>
    </form>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
