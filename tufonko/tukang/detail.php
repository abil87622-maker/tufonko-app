<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('tukang'); csrf_check();
$id = (int)get('id');
$p = one(ORDER_SELECT . 'WHERE p.id=? AND p.tukang_id=?', [$id, $u['id']]);
if (!$p) { flash('Pesanan tidak ditemukan.', 'err'); redirect('tukang/pesanan-masuk.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = post('aksi');
    if ($aksi === 'tim_tukang') {
        $nm = cut(trim(post('nama_tukang_ditugaskan')), 100);
        q('UPDATE pesanan SET nama_tukang_ditugaskan=? WHERE id=? AND tukang_id=?', [$nm ?: null, $id, $u['id']]);
        flash('Data tukang lapangan yang ditugaskan toko diperbarui.');
        redirect('tukang/detail.php?id=' . $id);
    } elseif ($aksi === 'estimasi') {
        if ($p['status'] === 'diterima') {
            set_estimasi($id, (int)$u['id'], (int)post('hari'), cut(trim(post('catatan')), 150));
            flash('Estimasi kedatangan tukang diperbarui. Pelanggan sudah diberi tahu.');
        } else {
            flash('Estimasi hanya bisa diatur sebelum pekerjaan dimulai.', 'err');
        }
        redirect('tukang/detail.php?id=' . $id);
    } elseif ($aksi === 'upload_selesai') {
        if ($p['status'] !== 'diproses') {
            flash('Bukti pemasangan hanya bisa diunggah saat pesanan sedang dikerjakan.', 'err');
            redirect('tukang/detail.php?id=' . $id);
        }
        $f = $_FILES['bukti_selesai'] ?? null;
        $info = ($f && $f['error'] === UPLOAD_ERR_OK && $f['size'] <= 5242880) ? @getimagesize($f['tmp_name']) : false;
        $ext = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
        if (!$ext) {
            flash('Unggah foto hasil pemasangan berformat PNG/JPG/WEBP maksimal 5 MB.', 'err');
            redirect('tukang/detail.php?id=' . $id);
        }
        $dir = __DIR__ . '/../uploads/selesai';
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        foreach (glob($dir . '/selesai_' . $id . '_*.*') ?: [] as $old) @unlink($old);
        if (!move_uploaded_file($f['tmp_name'], $dir . '/selesai_' . $id . '_' . bin2hex(random_bytes(6)) . '.' . $ext)) {
            flash('Gagal menyimpan foto bukti pemasangan.', 'err');
            redirect('tukang/detail.php?id=' . $id);
        }
        foreach (all("SELECT id FROM tb_user WHERE role='admin'") as $a) {
            notify((int)$a['id'], 'Bukti pemasangan diunggah toko', "Toko {$p['tukang_nama']} mengunggah bukti penyelesaian pemasangan untuk pesanan {$p['kode']}.");
        }
        notify((int)$p['pelanggan_id'], 'Bukti pemasangan diunggah', "Toko telah mengunggah foto hasil pemasangan plafon untuk pesanan {$p['kode']}.");
        flash('Foto bukti pemasangan berhasil diunggah. Sekarang Anda dapat menandai pesanan selesai.');
        redirect('tukang/detail.php?id=' . $id);
    }
    $to = post('ke');
    if ($to === 'selesai' && !selesai_file($id)) {
        flash('Wajib unggah foto bukti hasil pemasangan plafon terlebih dahulu sebelum menekan Tandai Selesai.', 'err');
        redirect('tukang/detail.php?id=' . $id);
    }
    $msg = ['diterima' => 'Pesanan diterima oleh toko.', 'diproses' => 'Pekerjaan dimulai.', 'selesai' => 'Pekerjaan selesai. Penghasilan bersih 83% masuk ke saldo toko.', 'dibatalkan' => 'Pesanan dibatalkan.'][$to] ?? '';
    $e = $msg ? ubah_status($id, $to, $u, post('alasan')) : 'Aksi tidak dikenal.';
    if (!$e && $to === 'diterima') {
        $nm = cut(trim(post('nama_tukang_ditugaskan')), 100);
        if ($nm !== '') q('UPDATE pesanan SET nama_tukang_ditugaskan=? WHERE id=?', [$nm, $id]);
        set_estimasi($id, (int)$u['id'], (int)post('hari'));
    }
    flash($e ?? $msg, $e ? 'err' : 'ok'); redirect('tukang/detail.php?id=' . $id);
}
$buktiSelesai = selesai_file($id);
$sub = (int)($p['subtotal'] > 0 ? $p['subtotal'] : $p['total']);
$feeWeb = (int)($p['nominal_fee_web'] > 0 ? $p['nominal_fee_web'] : round($sub * FEE_WEB_PERSEN / 100));
$hakToko = (int)($p['nominal_pendapatan_toko'] > 0 ? $p['nominal_pendapatan_toko'] : max(0, $sub - $feeWeb));
$btn = fn($ke, $l, $cls, $c = '') => '<form method="post" style="margin:0">' . csrf_field() . '<input type="hidden" name="ke" value="' . $ke . '"><button type="submit" class="btn sm ' . $cls . '" ' . ($c ? 'data-confirm="' . e($c) . '"' : '') . '>' . $l . '</button></form>';
panel_top($u, 'Detail Pesanan Toko', 'pesanan-masuk');
page_head('Pesanan ' . $p['kode'], 'Dibuat ' . tgl($p['created_at']) . ' • ' . jam($p['created_at']), '', badge_o($p)); ?>
<div class="grid2e grid2">
  <div>
    <div class="panel" style="margin-bottom:20px"><?= order_detail_html($p) ?></div>
    <div class="panel">
      <h3>Rincian Pendapatan Toko</h3>
      <div class="lbl"><span>Subtotal Pekerjaan</span><b><?= rupiah($sub) ?></b></div>
      <div class="lbl"><span>Biaya Layanan Website (<?= (int)($p['fee_web_persen'] ?? FEE_WEB_PERSEN) ?>%)</span><b style="color:var(--bad)">- <?= rupiah($feeWeb) ?></b></div>
      <div class="lbl"><span>Penghasilan Bersih Toko (<?= (int)($p['pendapatan_toko_persen'] ?? UPAH_PERSEN) ?>%)</span><b style="color:var(--ok)"><?= rupiah($hakToko) ?></b></div>
      <small class="muted">Catatan: PPN <?= (int)($p['ppn_persen'] ?? PPN_PERSEN) ?>% (<?= rupiah($p['nominal_ppn'] ?? 0) ?>) ditanggung pembeli dan disetorkan ke platform.</small>
    </div>
  </div>
  <div class="panel"><h3>Tindakan Toko</h3>
    <?php if ($p['status'] === 'menunggu'): ?>
      <form method="post" style="margin-bottom:12px"><?= csrf_field() ?><input type="hidden" name="ke" value="diterima">
        <label for="ntuk">Nama Tukang Lapangan yang Ditugaskan</label>
        <input id="ntuk" name="nama_tukang_ditugaskan" value="<?= e($p['nama_tukang_ditugaskan'] ?: ($p['nama_tukang_lapangan'] ?? '')) ?>" placeholder="mis. Pak Hendra & Tim" maxlength="100">
        <label for="hari">Estimasi tiba di lokasi (hari lagi)</label>
        <input id="hari" type="number" name="hari" min="0" max="30" value="<?= default_hari($p) ?>" required>
        <small class="muted">0 = hari ini. Pelanggan akan melihat perkiraan kedatangan tukang dari toko Anda.</small>
        <p style="display:flex;gap:8px;flex-wrap:wrap"><button class="btn sm green">Terima Pesanan</button></p>
      </form>
      <?= $btn('dibatalkan', 'Tolak / Batalkan Pesanan', 'red', 'Tolak dan batalkan pesanan ini?') ?>
    <?php elseif ($p['status'] === 'diterima'): ?>
      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap"><?= $btn('diproses', 'Mulai Kerjakan', 'blue') . $btn('dibatalkan', 'Batalkan', 'red', 'Batalkan pesanan ini?') ?></div>
      <form method="post" style="margin-top:16px"><?= csrf_field() ?><input type="hidden" name="aksi" value="tim_tukang">
        <label for="ntuk2">Tukang Lapangan dari Toko</label>
        <input id="ntuk2" name="nama_tukang_ditugaskan" value="<?= e($p['nama_tukang_ditugaskan'] ?: ($p['nama_tukang_lapangan'] ?? '')) ?>" placeholder="mis. Pak Hendra & Tim" maxlength="100">
        <p><button class="btn sm ghost">Simpan Nama Tukang</button></p>
      </form>
    <?php elseif ($p['status'] === 'diproses'): ?>
      <div style="border:1px solid var(--line);border-radius:10px;padding:12px;margin-bottom:14px">
        <b style="display:block;margin-bottom:4px">Bukti Penyelesaian Pemasangan (Wajib)</b>
        <p class="muted sm" style="margin:0 0 10px">Unggah foto hasil pemasangan plafon yang telah selesai sebagai syarat menyelesaikan pesanan.</p>
        <?php if ($buktiSelesai): ?>
          <div style="margin-bottom:10px">
            <span class="badge ok">✔ Bukti pemasangan sudah diunggah</span><br>
            <a href="<?= e(url($buktiSelesai)) ?>" target="_blank" rel="noopener"><img src="<?= e(url($buktiSelesai)) ?>" alt="Bukti pemasangan selesai" style="max-width:220px;border:1px solid var(--line);border-radius:10px;margin:8px 0;display:block"></a>
          </div>
        <?php else: ?>
          <p style="margin:0 0 10px"><span class="badge warn">Belum ada foto bukti pemasangan</span></p>
        <?php endif ?>
        <form method="post" enctype="multipart/form-data" style="margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="aksi" value="upload_selesai">
          <label for="bs_file"><?= $buktiSelesai ? 'Ganti foto bukti pemasangan' : 'Pilih foto hasil pemasangan' ?> (PNG/JPG/WEBP, maks. 5 MB)</label>
          <input id="bs_file" type="file" name="bukti_selesai" accept="image/png,image/jpeg,image/webp" required>
          <p style="margin:10px 0 0"><button type="submit" class="btn sm blue"><?= $buktiSelesai ? 'Unggah Ulang Bukti' : 'Kirim Bukti Pemasangan' ?></button></p>
        </form>
      </div>
      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
        <?php if ($buktiSelesai): ?>
          <?= $btn('selesai', 'Tandai Selesai', 'green', 'Tandai pekerjaan selesai? Penghasilan bersih 83% akan masuk ke saldo toko.') ?>
        <?php else: ?>
          <button type="button" class="btn sm green" disabled style="opacity:.55;cursor:not-allowed" title="Unggah bukti pemasangan terlebih dahulu">Tandai Selesai</button>
        <?php endif ?>
        <?= $btn('dibatalkan', 'Batalkan', 'red', 'Batalkan pesanan ini?') ?>
      </div>
      <?php if (!$buktiSelesai): ?><small class="muted" style="display:block;margin-top:6px">* Tombol <b>Tandai Selesai</b> aktif setelah bukti pemasangan diunggah.</small><?php endif ?>
    <?php else: ?>
      <p class="muted">Tidak ada tindakan untuk pesanan <?= e(STATUS[$p['status']][0]) ?>.</p>
      <?php if ($buktiSelesai): ?>
        <div style="margin-top:12px">
          <b>Bukti Hasil Pemasangan</b><br>
          <a href="<?= e(url($buktiSelesai)) ?>" target="_blank" rel="noopener"><img src="<?= e(url($buktiSelesai)) ?>" alt="Bukti pemasangan selesai" style="max-width:220px;border:1px solid var(--line);border-radius:10px;margin:8px 0"></a>
        </div>
      <?php endif ?>
    <?php endif ?>
    <?php if ($p['status'] === 'diterima'): $ej = estimasi_info($p); ?><form method="post" style="margin-top:18px"><?= csrf_field() ?><input type="hidden" name="aksi" value="estimasi"><h4 style="margin:0 0 6px">Estimasi kedatangan tukang</h4><p class="muted sm" style="margin:0 0 8px"><?= e(estimasi_text($p)) ?></p>
      <label for="hari2">Datang dalam (hari lagi)</label><input id="hari2" type="number" name="hari" min="0" max="30" value="<?= $ej ? max(0, (int)$ej['hari']) : default_hari($p) ?>" required>
      <label for="cat">Catatan untuk pelanggan (opsional)</label><input id="cat" name="catatan" maxlength="150" value="<?= e($ej['catatan'] ?? '') ?>"><p><button class="btn sm blue">Simpan Estimasi</button></p></form><?php endif ?>
    <p class="sm muted" style="margin-top:18px">Pelanggan: <?= e($p['pelanggan_nama']) ?> • <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/\D/', '', $p['telp'])) ?>" target="_blank" rel="noopener">Hubungi via WhatsApp</a></p>
  </div>
</div>
<p><a class="btn sm ghost" href="pesanan-masuk.php">‹ Kembali</a></p>
<?php panel_bottom();
