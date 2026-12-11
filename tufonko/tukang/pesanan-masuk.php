<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('tukang'); $id = (int)$u['id']; csrf_check();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)post('id');
    $tukangLap = cut(trim(post('nama_tukang_ditugaskan')), 100);
    $e = ubah_status($pid, 'diterima', $u);
    if (!$e) {
        if ($tukangLap !== '') {
            q('UPDATE pesanan SET nama_tukang_ditugaskan=? WHERE id=? AND tukang_id=?', [$tukangLap, $pid, $id]);
        }
        set_estimasi($pid, $id, (int)post('hari'));
    }
    flash($e ?? 'Pesanan diterima oleh toko. Estimasi kedatangan tukang sudah diteruskan ke pelanggan.', $e ? 'err' : 'ok');
    redirect('tukang/pesanan-masuk.php');
}
$by = array_column(all('SELECT status, COUNT(*) n FROM pesanan WHERE tukang_id=? GROUP BY status', [$id]), 'n', 'status');
$n = fn($k) => (int)($by[$k] ?? 0);
$w = ' WHERE p.tukang_id=?'; $pr = [$id];
if (get('q') !== '') { $w .= ' AND (p.kode LIKE ? OR p.alamat LIKE ? OR p.nama_pemesan LIKE ? OR jp.nama LIKE ?)'; $pr = array_merge($pr, like_params(get('q'), 4)); }
if (isset(STATUS[get('status')])) { $w .= ' AND p.status=?'; $pr[] = get('status'); }
$w .= date_where('p.created_at', get('tanggal'));
$total = (int)val('SELECT COUNT(*) FROM pesanan p LEFT JOIN jenis_plafon jp ON jp.id=p.jenis_plafon_id' . $w, $pr);
$pg = min(page_no(), max(1, (int)ceil($total / 10)));
$rows = all(ORDER_SELECT . $w . ' ORDER BY p.created_at ' . order_dir() . ' LIMIT 10 OFFSET ' . (($pg - 1) * 10), $pr);
panel_top($u, 'Pesanan Masuk Toko', 'pesanan-masuk');
page_head('Pesanan Masuk Toko', 'Daftar seluruh pesanan pelanggan yang masuk ke toko Anda.'); ?>
<div class="stat4"><?= stat_card('Total Pesanan', array_sum($by), 'Semua pesanan toko') . stat_card('Menunggu Konfirmasi', $n('menunggu'), 'Perlu diterima toko', 'o') . stat_card('Diterima Toko', $n('diterima'), 'Siap dikerjakan') . stat_card('Sedang Dikerjakan', $n('diproses'), 'Dalam proses') . stat_card('Selesai', $n('selesai'), 'Telah selesai', 'g') ?></div>
<div class="panel"><?= filters_html('Cari pesanan, nama pelanggan, atau alamat') ?><div class="tw"><table><tr><th>Pesanan</th><th>Pelanggan</th><th>Lokasi</th><th>Pekerjaan</th><th>Tanggal</th><th>Hak Toko (<?= UPAH_PERSEN ?>%)</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r):
  $sub = (int)($r['subtotal'] > 0 ? $r['subtotal'] : $r['total']);
  $hakToko = (int)($r['nominal_pendapatan_toko'] > 0 ? $r['nominal_pendapatan_toko'] : floor($sub * UPAH_PERSEN / 100));
?><tr>
  <td><b><?= e($r['kode']) ?></b><br><small class="muted"><?= tgl($r['created_at']) ?> <?= jam($r['created_at']) ?></small></td>
  <td><b><?= e($r['nama_pemesan']) ?></b><br><small class="muted"><?= e($r['telp']) ?></small></td>
  <td class="sm"><?= e($r['alamat']) ?></td><td><b><?= e($r['tipe_pekerjaan'] . ' ' . $r['plafon']) ?></b><br><small class="muted">luas: <?= rtrim(rtrim((string)$r['luas'], '0'), '.') ?> m²</small></td>
  <td><?= tgl($r['tanggal_pengerjaan']) ?></td><td><b><?= rupiah($hakToko) ?></b><br><small class="muted">dari <?= rupiah($sub) ?></small></td><td><?= badge_o($r) ?></td>
  <td style="white-space:nowrap"><a class="btn sm ghost" href="detail.php?id=<?= $r['id'] ?>">Kelola</a>
    <?php if ($r['status'] === 'menunggu'): ?><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="number" name="hari" min="0" max="30" value="<?= default_hari($r) ?>" style="width:60px" title="Estimasi tiba (hari lagi)"> hr <button class="btn sm green">Terima</button></form><?php endif ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="8" class="muted">Tidak ada pesanan masuk untuk toko Anda.</td></tr>'; ?></table></div>
<?= pager($total, 10, $pg, array_filter(['q' => get('q'), 'status' => get('status'), 'tanggal' => get('tanggal'), 'urut' => get('urut')])) ?></div>
<?php panel_bottom();
