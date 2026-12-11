<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('pelanggan');
$by = array_column(all('SELECT status, COUNT(*) n FROM pesanan WHERE pelanggan_id=? GROUP BY status', [$u['id']]), 'n', 'status');
$n = fn($k) => (int)($by[$k] ?? 0);
$w = ' WHERE p.pelanggan_id=?'; $pr = [$u['id']];
if (get('q') !== '') { $w .= ' AND (p.kode LIKE ? OR p.alamat LIKE ? OR jp.nama LIKE ? OR p.tipe_pekerjaan LIKE ?)'; $pr = array_merge($pr, like_params(get('q'), 4)); }
if (isset(STATUS[get('status')])) { $w .= ' AND p.status=?'; $pr[] = get('status'); }
$w .= date_where('p.created_at', get('tanggal'));
$total = (int)val('SELECT COUNT(*) FROM pesanan p LEFT JOIN jenis_plafon jp ON jp.id=p.jenis_plafon_id' . $w, $pr);
$pg = min(page_no(), max(1, (int)ceil($total / 10)));
$rows = all(ORDER_SELECT . $w . ' ORDER BY p.created_at ' . order_dir() . ' LIMIT 10 OFFSET ' . (($pg - 1) * 10), $pr);
panel_top($u, 'Pesanan Saya', 'pesanan-saya');
page_head('Pesanan Saya', 'Daftar semua pesanan yang telah Anda buat', '', '<a class="btn sm blue" href="' . url('pemesanan.php') . '">🛒 Buat Pesanan Baru</a>'); ?>
<div class="stat4"><?= stat_card('Semua Pesanan', array_sum($by), 'Total pesanan') . stat_card('Sedang Dikerjakan', $n('diterima') + $n('diproses'), 'Dalam proses', 'o') . stat_card('Selesai', $n('selesai'), 'Telah selesai', 'g') . stat_card('Dibatalkan', $n('dibatalkan'), 'Dibatalkan', 'r') ?></div>
<div class="panel"><?= filters_html() ?><div class="tw"><table><tr><th>Pesanan</th><th>Layanan</th><th>Tanggal Pesan</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr>
  <td><a style="color:#2a14b8" href="detail.php?id=<?= $r['id'] ?>"><b><?= e($r['kode']) ?></b></a><br><small class="muted">ID Pesanan</small></td>
  <td><div style="display:flex;gap:10px;align-items:center"><?= thumb($r['tipe_pekerjaan']) ?><div><b><?= e($r['tipe_pekerjaan'] . ' ' . $r['plafon']) ?></b><br><small class="muted">📍 <?= e($r['alamat']) ?></small></div></div></td>
  <td><?= tgl($r['created_at']) ?><br><small class="muted"><?= jam($r['created_at']) ?></small></td><td><b><?= rupiah($r['total']) ?></b><br><a class="sm" style="color:#0a62c4" href="detail.php?id=<?= $r['id'] ?>">Lihat Rincian</a></td>
  <td><?= badge_o($r) ?><?php if ($es = estimasi_short($r)): ?><br><small class="muted"><?= e($es) ?></small><?php endif ?><?php if ($r['tukang_nama'] && in_array($r['status'], ['diterima', 'diproses'], true)): ?><br><small style="color:var(--proc)">Oleh: <?= e($r['tukang_nama']) ?></small><?php elseif ($r['status'] === 'selesai'): ?><br><small class="muted">Selesai <?= tgl($r['selesai_at']) ?></small><?php elseif ($r['status'] === 'dibatalkan'): ?><br><small style="color:var(--bad)">Dibatalkan oleh <?= e($r['dibatalkan_oleh']) ?></small><?php endif ?></td>
  <td><a class="btn sm ghost" href="detail.php?id=<?= $r['id'] ?>">Lihat Detail</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="6" class="muted">Tidak ada pesanan yang cocok.</td></tr>'; ?></table></div>
<?= pager($total, 10, $pg, array_filter(['q' => get('q'), 'status' => get('status'), 'tanggal' => get('tanggal'), 'urut' => get('urut')])) ?></div>
<?php panel_bottom();
