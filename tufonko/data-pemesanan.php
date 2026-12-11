<?php
require __DIR__ . '/config.php';
$u = require_role('pelanggan');
csrf_check();
$plafon = all('SELECT * FROM jenis_plafon WHERE aktif=1 ORDER BY id');
$tipe = strtolower(get('tipe') ?: post('tipe')) === 'renovasi' ? 'Renovasi' : 'Pemasangan';
$tokoList = daftar_toko_terverifikasi($tipe);
$pid = (int)(get('plafon') ?: post('plafon') ?: ($plafon[0]['id'] ?? 0));
$defaultToko = (int)(get('toko') ?: post('toko_id') ?: ($tokoList[0]['id'] ?? 0));
$v = [
    'toko_id' => (string)$defaultToko,
    'nama' => $u['nama'],
    'telp' => (string)$u['telp'],
    'alamat' => (string)$u['alamat'],
    'tanggal' => date('Y-m-d', strtotime('+3 days')),
    'luas' => '',
    'deskripsi' => '',
    'bangunan' => 'Rumah Tinggal',
    'metode' => 'qris',
    'dp_persen' => '100'
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($v) as $k) $v[$k] = post($k);
    $r = buat_pesanan($u, $v + ['tipe' => $tipe, 'plafon' => $pid]);
    if (isset($r['kode'])) redirect('pesanan-berhasil.php?kode=' . urlencode($r['kode']));
    flash($r['err'], 'err');
}
$title = 'Data Pemesanan';
require __DIR__ . '/includes/header.php'; ?>
<section class="formpage"><div class="wrap" style="max-width:860px">
  <h1>Lengkapi Data Pemesanan</h1>
  <p style="text-align:center;margin-top:-8px">Jasa yang dipilih: <b style="color:#0a62c4"><?= e($tipe) ?> Plafon</b></p>
  <?php if (!$tokoList): ?>
    <div class="card" style="padding:28px;text-align:center">
      <h3>Belum Ada Toko Terverifikasi</h3>
      <p class="muted">Saat ini belum ada mitra toko plafon yang terverifikasi. Silakan hubungi admin atau coba lagi nanti.</p>
      <a class="btn ghost" href="<?= url('pemesanan.php?tipe=' . strtolower($tipe)) ?>">Kembali</a>
    </div>
  <?php else: ?>
  <form method="post" class="card" id="order-form" style="padding:32px"><?= csrf_field() ?>
    <div style="margin-bottom:18px">
      <label style="margin-top:0">Pilih Toko Plafon Mitra (Terverifikasi)</label>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:12px;margin-top:8px">
        <?php
        $tokoPriceMap = [];
        foreach ($tokoList as $tkItem) {
            $tokoPriceMap[(int)$tkItem['id']] = [];
            foreach ($tkItem['daftar_harga'] as $pidKey => $pv) {
                $tokoPriceMap[(int)$tkItem['id']][(int)$pidKey] = [
                    'pasang' => (int)$pv['harga_pasang_net'],
                    'renovasi' => (int)$pv['harga_renovasi_net'],
                ];
            }
        }
        ?>
        <script>window.TOKO_HARGA = <?= json_encode($tokoPriceMap, JSON_UNESCAPED_UNICODE) ?>;</script>
        <?php foreach ($tokoList as $tk):
          $checked = (string)$tk['id'] === (string)$v['toko_id'];
          $curHarga = $tk['daftar_harga'][(int)$pid] ?? reset($tk['daftar_harga']);
          $netPerM = $tipe === 'Renovasi' ? (int)($curHarga['harga_renovasi_net'] ?? 0) : (int)($curHarga['harga_pasang_net'] ?? 0);
          $asliPerM = $tipe === 'Renovasi' ? (int)($curHarga['harga_renovasi_asli'] ?? 0) : (int)($curHarga['harga_pasang_asli'] ?? 0);
          $discProd = $tipe === 'Renovasi' ? (int)($curHarga['diskon_renovasi_persen'] ?? 0) : (int)($curHarga['diskon_pasang_persen'] ?? 0);
        ?>
          <label style="display:block;border:2px solid <?= $checked ? '#0a62c4' : 'var(--line)' ?>;border-radius:12px;padding:14px;cursor:pointer;background:var(--card)">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
              <span style="display:flex;align-items:center;gap:8px">
                <input type="radio" name="toko_id" value="<?= (int)$tk['id'] ?>" <?= $checked ? 'checked' : '' ?> required style="width:auto;margin:0">
                <b>🏪 <?= e($tk['nama_toko']) ?></b>
              </span>
              <span class="badge ok">Di-ACC</span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:10px">
              <div>
                <img src="<?= e($tk['foto_toko_url']) ?>" alt="Foto Toko <?= e($tk['nama_toko']) ?>" style="width:100%;height:76px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
                <small class="muted" style="display:block;text-align:center">Foto Toko</small>
              </div>
              <div>
                <img src="<?= e($tk['foto_tukang_url']) ?>" alt="Foto Tukang <?= e($tk['nama_toko']) ?>" style="width:100%;height:76px;object-fit:cover;border-radius:8px;border:1px solid var(--line)">
                <small class="muted" style="display:block;text-align:center">Foto Tukang</small>
              </div>
            </div>
            <div style="margin-top:8px">
              <b><?= rupiah($netPerM) ?> / m²</b>
              <?php if ($netPerM < $asliPerM): ?><small class="muted" style="text-decoration:line-through"><?= rupiah($asliPerM) ?></small><?php endif ?>
              <?php if ($discProd > 0): ?><span class="badge warn">Diskon <?= $discProd ?>%</span><?php endif ?>
              <?php if ((int)$tk['promo_jasa_persen'] > 0): ?><span class="badge info">Promo Jasa <?= (int)$tk['promo_jasa_persen'] ?>%</span><?php endif ?>
              <?php if (!empty($curHarga['label_promo'])): ?><div class="muted sm" style="margin-top:2px">🏷 <?= e($curHarga['label_promo']) ?></div><?php endif ?>
              <?php if ((int)$tk['promo_jasa_persen'] > 0 && !empty($tk['promo_jasa_judul'])): ?><div class="muted sm">🎁 <?= e($tk['promo_jasa_judul']) ?></div><?php endif ?>
            </div>
            <div class="muted sm" style="margin-top:6px">
              📍 <?= e($tk['lokasi'] ?: $tk['alamat']) ?> • ⭐ <?= $tk['rating_avg'] ?: 'Baru' ?> (<?= (int)$tk['jumlah_ulasan'] ?> ulasan)
            </div>
            <?php if (!empty($tk['nama_tukang_lapangan'])): ?>
              <div class="muted sm" style="margin-top:4px">🛠 Tukang: <?= e($tk['nama_tukang_lapangan']) ?></div>
            <?php endif ?>
          </label>
        <?php endforeach ?>
      </div>
    </div>

    <div class="row">
      <div><label for="tipe">Jenis pekerjaan</label><select id="tipe" name="tipe" onchange="location.href='?tipe='+this.value.toLowerCase()+'&plafon='+document.getElementById('plafon').value"><option <?= $tipe === 'Pemasangan' ? 'selected' : '' ?>>Pemasangan</option><option <?= $tipe === 'Renovasi' ? 'selected' : '' ?>>Renovasi</option></select></div>
      <div><label for="plafon">Jenis plafon</label><select id="plafon" name="plafon"><?php foreach ($plafon as $p): ?><option value="<?= $p['id'] ?>" data-pasang="<?= $p['harga_pasang'] ?>" data-renovasi="<?= $p['harga_renovasi'] ?>" <?= $p['id'] == $pid ? 'selected' : '' ?>><?= e($p['nama']) ?></option><?php endforeach ?></select></div>
    </div>
    <label for="nama">Nama Lengkap Pemesan</label><input id="nama" name="nama" value="<?= e($v['nama']) ?>" pattern="^[A-Z][a-z]+( [A-Z][a-z]+)*$" title="Hanya huruf tanpa angka/simbol, diawali huruf kapital di setiap kata (contoh: Budi Santoso)" required maxlength="100">
    <div class="row"><div><label for="telp">No Telp</label><input id="telp" name="telp" value="<?= e($v['telp']) ?>" required maxlength="20" inputmode="tel"></div>
      <div><label for="bangunan">Jenis bangunan</label><select id="bangunan" name="bangunan"><?php foreach (BANGUNAN as $b): ?><option <?= $b === $v['bangunan'] ? 'selected' : '' ?>><?= $b ?></option><?php endforeach ?></select></div></div>
    <label for="alamat">Alamat Pemasangan Lengkap</label><input id="alamat" name="alamat" value="<?= e($v['alamat']) ?>" required>
    <div class="row"><div><label for="tanggal">Tanggal Pengerjaan</label><input id="tanggal" type="date" name="tanggal" min="<?= date('Y-m-d') ?>" value="<?= e($v['tanggal']) ?>" required></div>
      <div><label for="luas">Luas pekerjaan (m²)</label><input id="luas" name="luas" value="<?= e($v['luas']) ?>" required inputmode="decimal" placeholder="mis. 24"></div></div>
    <label for="deskripsi">Deskripsi Pekerjaan</label><textarea id="deskripsi" name="deskripsi" maxlength="1000"><?= e($v['deskripsi']) ?></textarea>
    <label>Metode Pembayaran</label>
    <div class="paygrid">
      <label class="pay"><input type="radio" name="metode" value="qris" <?= $v['metode'] !== 'cash' ? 'checked' : '' ?>><b>QRIS</b><small>Bisa bayar penuh (100%) atau DP</small></label>
      <label class="pay"><input type="radio" name="metode" value="cash" <?= $v['metode'] === 'cash' ? 'checked' : '' ?>><b>Cash</b><small>Bayar langsung di tempat (100%)</small></label>
    </div>
    <div id="dp-box" style="margin-top:14px;padding:14px 16px;border:1px solid var(--line);border-radius:12px;background:var(--bg2, #f8fafc)">
      <label for="dp_persen" style="margin-top:0">Opsi Pembayaran QRIS (DP atau Lunas)</label>
      <select id="dp_persen" name="dp_persen">
        <option value="100" <?= ($v['dp_persen'] ?? '100') === '100' ? 'selected' : '' ?>>Bayar Penuh 100% (Lunas)</option>
        <option value="30" <?= ($v['dp_persen'] ?? '') === '30' ? 'selected' : '' ?>>DP 30% (Sisa 70% dibayar saat selesai)</option>
        <option value="50" <?= ($v['dp_persen'] ?? '') === '50' ? 'selected' : '' ?>>DP 50% (Sisa 50% dibayar saat selesai)</option>
        <option value="70" <?= ($v['dp_persen'] ?? '') === '70' ? 'selected' : '' ?>>DP 70% (Sisa 30% dibayar saat selesai)</option>
      </select>
      <small class="muted" id="dp-info" style="display:block;margin-top:6px"></small>
    </div>
    <div style="margin-top:20px;padding:14px 16px;border:1px solid var(--line);border-radius:12px">
      <div style="display:flex;justify-content:space-between;margin-bottom:6px"><span>Harga satuan:</span><b id="hpm">-</b></div>
      <div style="display:flex;justify-content:space-between;margin-bottom:6px"><span>Subtotal pekerjaan:</span><b id="est-sub">Rp 0</b></div>
      <div style="display:flex;justify-content:space-between;margin-bottom:6px"><span>PPN (12% ditanggung pembeli):</span><b id="est-ppn">Rp 0</b></div>
      <div style="display:flex;justify-content:space-between;margin-bottom:6px;border-top:1px dashed var(--line);padding-top:6px"><span>Total pesanan (termasuk PPN 12%):</span><b id="est">Rp 0</b></div>
      <div style="display:flex;justify-content:space-between;align-items:center"><span>Tagihan dibayar sekarang:</span><span class="total" id="est-pay">Rp 0</span></div>
    </div>
    <div class="paygrid" style="margin-top:18px"><a class="btn ghost" style="text-align:center" href="<?= url('pemesanan.php?tipe=' . strtolower($tipe)) ?>">Kembali</a><button class="btn blue">Buat Pesanan</button></div>
  </form>
  <?php endif ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php';
