<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('pelanggan'); csrf_check();
$id = (int)get('id');
$p = one(ORDER_SELECT . 'WHERE p.id=? AND p.pelanggan_id=?', [$id, $u['id']]);
if (!$p) { flash('Pesanan tidak ditemukan.', 'err'); redirect('pelanggan/pesanan-saya.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('aksi') === 'batal') { $e = ubah_status($id, 'dibatalkan', $u, post('alasan')); flash($e ?? 'Pesanan dibatalkan.', $e ? 'err' : 'ok'); }
    elseif (post('aksi') === 'ulasan') {
        $rt = (int)post('rating');
        if ($p['status'] !== 'selesai' || !$p['tukang_id'] || $rt < 1 || $rt > 5) flash('Ulasan tidak dapat dikirim.', 'err');
        elseif (val('SELECT 1 FROM ulasan WHERE pesanan_id=?', [$id])) flash('Anda sudah memberi ulasan.', 'err');
        else { q('INSERT INTO ulasan(pesanan_id,pelanggan_id,tukang_id,rating,komentar) VALUES(?,?,?,?,?)', [$id, $u['id'], $p['tukang_id'], $rt, cut(post('komentar'), 500)]); flash('Terima kasih atas ulasan Anda!'); }
    }
    redirect('pelanggan/detail.php?id=' . $id);
}
$ul = one('SELECT * FROM ulasan WHERE pesanan_id=?', [$id]);
panel_top($u, 'Detail Pesanan', 'pesanan-saya');
page_head('Pesanan ' . $p['kode'], 'Dibuat ' . tgl($p['created_at']) . ' • ' . jam($p['created_at']), '', badge_o($p)); ?>
<div class="grid2e grid2"><div class="panel"><?= order_detail_html($p) ?></div>
<div><?= qris_html($p, 'pelanggan/detail.php?id=' . $id) ?>
<?php if ($p['status'] === 'dibatalkan'): ?><div class="panel" style="margin-bottom:20px"><h3>Pesanan dibatalkan</h3><p class="muted">Dibatalkan oleh <?= e($p['dibatalkan_oleh']) ?><?= $p['alasan_batal'] ? ': ' . e($p['alasan_batal']) : '' ?></p></div><?php endif ?>
<?php if ($p['status'] === 'menunggu'): ?><form class="panel" method="post" style="margin-bottom:20px"><?= csrf_field() ?><input type="hidden" name="aksi" value="batal"><h3>Batalkan pesanan</h3>
  <label for="al">Alasan (opsional)</label><input id="al" name="alasan" maxlength="200"><p><button class="btn sm red" data-confirm="Batalkan pesanan ini?">Batalkan Pesanan</button></p></form><?php endif ?>
<?php if ($bsPel = selesai_file((int)$p['id'])): ?><div class="panel" style="margin-bottom:20px"><h3>Bukti Hasil Pemasangan</h3><p class="muted sm" style="margin-top:0">Foto hasil pemasangan plafon yang diunggah oleh tukang:</p><a href="<?= e(url($bsPel)) ?>" target="_blank" rel="noopener"><img src="<?= e(url($bsPel)) ?>" alt="Bukti hasil pemasangan" style="max-width:260px;border:1px solid var(--line);border-radius:10px"></a></div><?php endif ?>
<?php if ($p['status'] === 'selesai' && $p['tukang_id']): ?><div class="panel"><h3>Ulasan untuk <?= e($p['tukang_nama']) ?></h3>
  <?php if ($ul): ?><p class="stars"><?= str_repeat('★', (int)$ul['rating']) . str_repeat('☆', 5 - (int)$ul['rating']) ?></p><p><?= e($ul['komentar']) ?></p>
  <?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="ulasan"><label for="rt">Rating</label><select id="rt" name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= str_repeat('★', $i) ?></option><?php endfor ?></select>
  <label for="km">Komentar</label><textarea id="km" name="komentar" maxlength="500"></textarea><p><button class="btn sm blue">Kirim Ulasan</button></p></form><?php endif ?></div><?php endif ?>
<?php if (!in_array($p['status'], ['menunggu', 'dibatalkan'], true) && !($p['status'] === 'selesai' && $p['tukang_id'])): ?><div class="panel"><h3>Progres</h3><p class="muted">Status saat ini: <?= badge_o($p) ?>. Anda akan mendapat notifikasi setiap ada pembaruan.</p></div><?php endif ?></div></div>
<p><a class="btn sm ghost" href="pesanan-saya.php">‹ Kembali</a></p>
<?php panel_bottom();
