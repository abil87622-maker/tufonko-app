<?php
$title = 'Layanan'; $nav = 'layanan';
require __DIR__ . '/includes/header.php';
$tokoRenovasi = daftar_toko_terverifikasi('Renovasi');
$tokoPemasangan = daftar_toko_terverifikasi('Pemasangan');
?>
<section class="sec"><div class="wrap">
  <div class="eyebrow">LAYANAN KAMI</div>
  <h1 style="font-size:34px;max-width:560px">Solusi Pembangunan Profesional untuk Hunian Anda</h1>
  <p style="max-width:640px">Setiap mitra toko memiliki tarif per m², promo/diskon produk & jasa tersendiri, serta foto toko dan foto tukang lapangan.</p>
  <div class="cards2">
    <div>
      <a class="svc" href="<?= url('pemesanan.php?tipe=renovasi') ?>"><?= img('renovasi.jpg', 'Pekerja merenovasi plafon') ?><div>RENOVASI PLAFON</div></a>
      <div class="card" style="margin-top:14px;padding:16px">
        <b style="display:block;margin-bottom:10px">Mitra Toko Layanan Renovasi (<?= count($tokoRenovasi) ?> Toko)</b>
        <?php foreach ($tokoRenovasi as $tk): ?>
          <div style="padding:12px 0;border-top:1px solid var(--line)">
            <div style="display:flex;gap:10px;align-items:center;margin-bottom:8px">
              <img src="<?= e($tk['foto_toko_url']) ?>" alt="Foto <?= e($tk['nama_toko']) ?>" style="width:72px;height:54px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
              <img src="<?= e($tk['foto_tukang_url']) ?>" alt="Foto Tukang <?= e($tk['nama_toko']) ?>" style="width:72px;height:54px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
              <div>
                <b>🏪 <?= e($tk['nama_toko']) ?></b> <span class="badge ok">Di-ACC</span><br>
                <small class="muted">📍 <?= e($tk['lokasi']) ?> • 🛠 <?= e($tk['nama_tukang_lapangan'] ?: $tk['pemilik']) ?></small>
              </div>
            </div>
            <?php if ((int)$tk['promo_jasa_persen'] > 0): ?>
              <div style="margin-bottom:6px"><span class="badge info"><?= e($tk['promo_jasa_judul'] ?: ('Promo Jasa ' . (int)$tk['promo_jasa_persen'] . '%')) ?> (-<?= (int)$tk['promo_jasa_persen'] ?>%)</span></div>
            <?php endif ?>
            <?php foreach ($tk['daftar_harga'] as $dh): ?>
              <div class="muted sm">• <?= e($dh['nama']) ?> (Renovasi): <b><?= rupiah($dh['harga_renovasi_net']) ?>/m²</b><?php if ($dh['diskon_renovasi_persen'] > 0): ?> <small style="text-decoration:line-through"><?= rupiah($dh['harga_renovasi_asli']) ?></small> <span class="badge warn">Diskon <?= (int)$dh['diskon_renovasi_persen'] ?>%</span><?php endif ?><?php if ($dh['label_promo'] !== ''): ?> <em>(<?= e($dh['label_promo']) ?>)</em><?php endif ?></div>
            <?php endforeach ?>
          </div>
        <?php endforeach ?>
      </div>
    </div>
    <div>
      <a class="svc" href="<?= url('pemesanan.php?tipe=pemasangan') ?>"><?= img('pemasangan.jpg', 'Pekerja memasang plafon baru') ?><div>PEMASANGAN PLAFON</div></a>
      <div class="card" style="margin-top:14px;padding:16px">
        <b style="display:block;margin-bottom:10px">Mitra Toko Layanan Pemasangan (<?= count($tokoPemasangan) ?> Toko)</b>
        <?php foreach ($tokoPemasangan as $tk): ?>
          <div style="padding:12px 0;border-top:1px solid var(--line)">
            <div style="display:flex;gap:10px;align-items:center;margin-bottom:8px">
              <img src="<?= e($tk['foto_toko_url']) ?>" alt="Foto <?= e($tk['nama_toko']) ?>" style="width:72px;height:54px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
              <img src="<?= e($tk['foto_tukang_url']) ?>" alt="Foto Tukang <?= e($tk['nama_toko']) ?>" style="width:72px;height:54px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
              <div>
                <b>🏪 <?= e($tk['nama_toko']) ?></b> <span class="badge ok">Di-ACC</span><br>
                <small class="muted">📍 <?= e($tk['lokasi']) ?> • 🛠 <?= e($tk['nama_tukang_lapangan'] ?: $tk['pemilik']) ?></small>
              </div>
            </div>
            <?php if ((int)$tk['promo_jasa_persen'] > 0): ?>
              <div style="margin-bottom:6px"><span class="badge info"><?= e($tk['promo_jasa_judul'] ?: ('Promo Jasa ' . (int)$tk['promo_jasa_persen'] . '%')) ?> (-<?= (int)$tk['promo_jasa_persen'] ?>%)</span></div>
            <?php endif ?>
            <?php foreach ($tk['daftar_harga'] as $dh): ?>
              <div class="muted sm">• <?= e($dh['nama']) ?> (Pasang): <b><?= rupiah($dh['harga_pasang_net']) ?>/m²</b><?php if ($dh['diskon_pasang_persen'] > 0): ?> <small style="text-decoration:line-through"><?= rupiah($dh['harga_pasang_asli']) ?></small> <span class="badge warn">Diskon <?= (int)$dh['diskon_pasang_persen'] ?>%</span><?php endif ?><?php if ($dh['label_promo'] !== ''): ?> <em>(<?= e($dh['label_promo']) ?>)</em><?php endif ?></div>
            <?php endforeach ?>
          </div>
        <?php endforeach ?>
      </div>
    </div>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
