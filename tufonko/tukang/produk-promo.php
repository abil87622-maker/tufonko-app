<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('tukang');
$id = (int)$u['id'];
csrf_check();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = post('aksi');
    if ($aksi === 'promo_jasa') {
        $pj = max(0, min(80, (int)post('promo_jasa_persen')));
        $pjudul = cut(post('promo_jasa_judul'), 120);
        q('UPDATE tukang_profiles SET promo_jasa_persen=?, promo_jasa_judul=? WHERE user_id=?', [$pj, $pjudul, $id]);
        flash('Promo jasa toko berhasil disimpan.');
    } elseif ($aksi === 'harga_plafon') {
        $plafonId = (int)post('jenis_plafon_id');
        $hp = max(1000, (int)preg_replace('/[^0-9]/', '', post('harga_pasang')));
        $hr = max(1000, (int)preg_replace('/[^0-9]/', '', post('harga_renovasi')));
        $dp = max(0, min(80, (int)post('diskon_pasang_persen')));
        $dr = max(0, min(80, (int)post('diskon_renovasi_persen')));
        $label = cut(post('label_promo'), 100);
        if (!val('SELECT 1 FROM jenis_plafon WHERE id=?', [$plafonId])) {
            flash('Jenis plafon tidak ditemukan.', 'err');
        } else {
            q('INSERT INTO harga_toko_plafon(tukang_id,jenis_plafon_id,harga_pasang,harga_renovasi,diskon_pasang_persen,diskon_renovasi_persen,label_promo,aktif)
               VALUES(?,?,?,?,?,?,?,1)
               ON DUPLICATE KEY UPDATE harga_pasang=VALUES(harga_pasang), harga_renovasi=VALUES(harga_renovasi),
               diskon_pasang_persen=VALUES(diskon_pasang_persen), diskon_renovasi_persen=VALUES(diskon_renovasi_persen),
               label_promo=VALUES(label_promo), aktif=1', [$id, $plafonId, $hp, $hr, $dp, $dr, $label]);
            flash('Harga & diskon produk plafon untuk toko Anda berhasil disimpan.');
        }
    }
    redirect('tukang/produk-promo.php');
}

$tp = one('SELECT * FROM tukang_profiles WHERE user_id=?', [$id]);
$plafonList = all('SELECT * FROM jenis_plafon WHERE aktif=1 ORDER BY id');
panel_top($u, 'Harga & Promo Toko', 'produk-promo');
page_head('Harga Produk & Promo Toko', 'Atur tarif pemasangan/renovasi per m² serta diskon produk & jasa khusus toko Anda.');
?>

<form class="panel" method="post" style="margin-bottom:20px"><?= csrf_field() ?>
  <input type="hidden" name="aksi" value="promo_jasa">
  <h3>Promo Jasa Toko (Berlaku untuk Jasa Pemasangan & Renovasi)</h3>
  <div class="row">
    <div>
      <label for="promo_jasa_persen">Diskon Jasa (%)</label>
      <input id="promo_jasa_persen" type="number" min="0" max="80" name="promo_jasa_persen" value="<?= (int)($tp['promo_jasa_persen'] ?? 0) ?>">
    </div>
    <div>
      <label for="promo_jasa_judul">Judul / Label Promo Jasa</label>
      <input id="promo_jasa_judul" name="promo_jasa_judul" value="<?= e($tp['promo_jasa_judul'] ?? '') ?>" placeholder="mis. Diskon Jasa Pasang 10%" maxlength="120">
    </div>
  </div>
  <p><button class="btn sm blue">Simpan Promo Jasa</button></p>
</form>

<div class="panel">
  <h3>Daftar Harga & Diskon Produk Plafon Toko Anda</h3>
  <div class="tw">
    <table>
      <tr>
        <th>Jenis Plafon</th>
        <th>Harga Pasang / m²</th>
        <th>Diskon Pasang (%)</th>
        <th>Harga Renovasi / m²</th>
        <th>Diskon Renovasi (%)</th>
        <th>Label Promo</th>
        <th>Aksi</th>
      </tr>
      <?php foreach ($plafonList as $jp):
        $ht = one('SELECT * FROM harga_toko_plafon WHERE tukang_id=? AND jenis_plafon_id=?', [$id, (int)$jp['id']]);
        $hpVal = (int)($ht['harga_pasang'] ?? 0) > 0 ? (int)$ht['harga_pasang'] : (int)$jp['harga_pasang'];
        $hrVal = (int)($ht['harga_renovasi'] ?? 0) > 0 ? (int)$ht['harga_renovasi'] : (int)$jp['harga_renovasi'];
        $dpVal = (int)($ht['diskon_pasang_persen'] ?? 0);
        $drVal = (int)($ht['diskon_renovasi_persen'] ?? 0);
        $lblVal = (string)($ht['label_promo'] ?? '');
      ?>
      <tr>
        <td>
          <form method="post" id="f_hp_<?= (int)$jp['id'] ?>"><?= csrf_field() ?>
            <input type="hidden" name="aksi" value="harga_plafon">
            <input type="hidden" name="jenis_plafon_id" value="<?= (int)$jp['id'] ?>">
          </form>
          <b><?= e($jp['nama']) ?></b>
        </td>
        <td><input form="f_hp_<?= (int)$jp['id'] ?>" type="number" min="1000" step="500" name="harga_pasang" value="<?= $hpVal ?>" style="width:120px" required></td>
        <td><input form="f_hp_<?= (int)$jp['id'] ?>" type="number" min="0" max="80" name="diskon_pasang_persen" value="<?= $dpVal ?>" style="width:76px"></td>
        <td><input form="f_hp_<?= (int)$jp['id'] ?>" type="number" min="1000" step="500" name="harga_renovasi" value="<?= $hrVal ?>" style="width:120px" required></td>
        <td><input form="f_hp_<?= (int)$jp['id'] ?>" type="number" min="0" max="80" name="diskon_renovasi_persen" value="<?= $drVal ?>" style="width:76px"></td>
        <td><input form="f_hp_<?= (int)$jp['id'] ?>" name="label_promo" value="<?= e($lblVal) ?>" placeholder="mis. Promo PVC" style="width:150px" maxlength="100"></td>
        <td><button form="f_hp_<?= (int)$jp['id'] ?>" class="btn sm blue">Simpan</button></td>
      </tr>
      <?php endforeach ?>
    </table>
  </div>
</div>
<?php panel_bottom();
