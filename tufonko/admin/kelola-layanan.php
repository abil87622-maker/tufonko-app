<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('admin'); csrf_check();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = post('aksi'); $id = (int)post('id'); $err = null; $msg = null;
    if ($a === 'layanan') {
        $nama = post('nama'); $kat = post('kategori'); $harga = (int)preg_replace('/\D/', '', post('harga')); $sat = post('satuan') ?: 'paket'; $st = post('status') === 'inactive' ? 'inactive' : 'active';
        if ($nama === '' || $kat === '' || $harga <= 0) $err = 'Nama, kategori, dan harga (lebih dari 0) wajib diisi.';
        elseif ($id) { q('UPDATE layanan SET nama=?,kategori=?,harga=?,satuan=?,status=? WHERE id=?', [$nama, $kat, $harga, $sat, $st, $id]); $msg = 'Layanan diperbarui.'; }
        else { q('INSERT INTO layanan(kode,nama,kategori,harga,satuan,status) VALUES(?,?,?,?,?,?)', ['TMP' . bin2hex(random_bytes(6)), $nama, $kat, $harga, $sat, $st]); $nid = (int)db()->lastInsertId(); q('UPDATE layanan SET kode=? WHERE id=?', [sprintf('TBG-LYN-%05d', $nid), $nid]); $msg = 'Layanan ditambahkan.'; }
    } elseif ($a === 'hapus') { q('DELETE FROM layanan WHERE id=?', [$id]); $msg = 'Layanan dihapus.'; }
    elseif ($a === 'plafon') {
        $ps = (int)preg_replace('/\D/', '', post('pasang')); $rn = (int)preg_replace('/\D/', '', post('renovasi'));
        if ($ps <= 0 || $rn <= 0) $err = 'Harga harus lebih dari 0.'; else { q('UPDATE jenis_plafon SET harga_pasang=?, harga_renovasi=?, aktif=? WHERE id=?', [$ps, $rn, isset($_POST['aktif']) ? 1 : 0, $id]); $msg = 'Harga plafon diperbarui.'; }
    }
    elseif ($a === 'qris') {
        $f = $_FILES['qris'] ?? null; $info = ($f && $f['error'] === UPLOAD_ERR_OK && $f['size'] <= 2097152) ? @getimagesize($f['tmp_name']) : false;
        $ext = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
        if (!$ext) $err = 'Unggah gambar QRIS berformat PNG/JPG/WEBP maksimal 2 MB.';
        else { foreach (['png', 'jpg', 'jpeg', 'webp'] as $x) @unlink(__DIR__ . '/../assets/img/qris.' . $x);
            if (move_uploaded_file($f['tmp_name'], __DIR__ . '/../assets/img/qris.' . $ext)) $msg = 'QRIS pembayaran diperbarui.'; else $err = 'Gagal menyimpan gambar QRIS (periksa izin folder assets/img).'; }
    }
    flash($err ?? $msg, $err ? 'err' : 'ok'); redirect('admin/kelola-layanan.php');
}
$edit = get('edit') ? one('SELECT * FROM layanan WHERE id=?', [(int)get('edit')]) : null; $show = $edit || get('add');
$f = $edit ?: ['id' => '', 'nama' => '', 'kategori' => 'Renovasi', 'harga' => '', 'satuan' => 'paket', 'status' => 'active'];
$total = (int)val('SELECT COUNT(*) FROM layanan'); $pg = min(page_no(), max(1, (int)ceil($total / 10)));
$rows = all('SELECT * FROM layanan ORDER BY id LIMIT 10 OFFSET ' . (($pg - 1) * 10));
panel_top($u, 'Kelola Layanan', 'kelola-layanan');
page_head('Service Management', 'Kelola katalog layanan dan harga plafon per meter.', 'Service', '<a class="btn sm ghost" href="' . url('export.php?type=layanan') . '">⤓ Export</a> <a class="btn sm blue" href="?add=1">+ Add Service</a>');
if ($show): ?><form class="panel" method="post" style="margin-bottom:20px"><?= csrf_field() ?><input type="hidden" name="aksi" value="layanan"><input type="hidden" name="id" value="<?= e($f['id']) ?>"><h3><?= $edit ? 'Ubah Layanan' : 'Tambah Layanan' ?> <a href="?">Tutup</a></h3>
  <div class="row"><div><label for="n">Nama layanan</label><input id="n" name="nama" value="<?= e($f['nama']) ?>" required></div><div><label for="k">Kategori</label><input id="k" name="kategori" value="<?= e($f['kategori']) ?>" required list="kat"><datalist id="kat"><option>Renovasi</option><option>Pemasangan</option><option>Bangunan</option><option>Finishing</option></datalist></div></div>
  <div class="row"><div><label for="h">Harga (Rp)</label><input id="h" name="harga" value="<?= e($f['harga']) ?>" required inputmode="numeric"></div><div><label for="sa">Satuan</label><input id="sa" name="satuan" value="<?= e($f['satuan']) ?>"></div></div>
  <label for="s">Status</label><select id="s" name="status"><option value="active" <?= $f['status'] === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $f['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option></select><p><button class="btn sm blue">Simpan</button></p></form><?php endif ?>
<div class="panel" style="margin-bottom:20px"><div class="tw"><table><tr><th>No</th><th>ID Layanan</th><th>Layanan</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $i => $r): ?><tr><td><?= ($pg - 1) * 10 + $i + 1 ?></td><td><?= e($r['kode']) ?></td><td><b><?= e($r['nama']) ?></b></td><td><?= e($r['kategori']) ?></td><td><?= rupiah($r['harga']) ?> <small class="muted">/ <?= e($r['satuan']) ?></small></td>
  <td><span class="badge <?= $r['status'] === 'active' ? 'ok' : 'bad' ?>"><?= ucfirst($r['status']) ?></span></td>
  <td style="white-space:nowrap"><a class="btn sm ghost" href="?edit=<?= $r['id'] ?>">✎</a> <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn sm red" data-confirm="Hapus layanan <?= e($r['nama']) ?>?">🗑</button></form></td></tr>
<?php endforeach ?></table></div><?= pager($total, 10, $pg) ?></div>
<div class="panel"><h3>Harga Plafon per Meter (halaman Pemesanan)</h3>
<?php foreach (all('SELECT * FROM jenis_plafon ORDER BY id') as $p): ?><form method="post" class="filters" style="align-items:flex-end"><?= csrf_field() ?><input type="hidden" name="aksi" value="plafon"><input type="hidden" name="id" value="<?= $p['id'] ?>">
  <div style="flex:1;min-width:150px"><b><?= e($p['nama']) ?></b></div>
  <div><label>Pemasangan (Rp/m)</label><input name="pasang" value="<?= $p['harga_pasang'] ?>" inputmode="numeric"></div>
  <div><label>Renovasi (Rp/m)</label><input name="renovasi" value="<?= $p['harga_renovasi'] ?>" inputmode="numeric"></div>
  <label style="display:flex;gap:6px;align-items:center;margin:0 8px 10px"><input type="checkbox" name="aktif" style="width:auto" <?= $p['aktif'] ? 'checked' : '' ?>> Tampil</label><button class="btn sm blue">Simpan</button></form><?php endforeach ?></div>
<div class="panel" style="margin-top:20px"><h3>QRIS Pembayaran</h3>
  <p class="muted sm">Gambar QRIS ini ditampilkan kepada pelanggan yang memilih metode QRIS. Foto bukti pembayaran yang diunggah pelanggan otomatis masuk ke Kelola Pesanan untuk Anda verifikasi (Tandai Lunas).</p>
  <?php if ($q = qris_file()): ?><p><img src="<?= e(url($q)) ?>" alt="QRIS saat ini" style="max-width:220px;border:1px solid var(--line);border-radius:10px;padding:6px;background:#fff"></p><?php else: ?><p class="muted">Belum ada QRIS yang diunggah.</p><?php endif ?>
  <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="aksi" value="qris"><input type="file" name="qris" accept="image/png,image/jpeg,image/webp" required><p><button class="btn sm blue">Unggah QRIS</button></p></form></div>
<?php panel_bottom();
