<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('pelanggan');
$by = array_column(all('SELECT status, COUNT(*) n FROM pesanan WHERE pelanggan_id=? GROUP BY status', [$u['id']]), 'n', 'status');
$tot = array_sum($by); $n = fn($k) => (int)($by[$k] ?? 0);
$recent = all(ORDER_SELECT . 'WHERE p.pelanggan_id=? ORDER BY p.created_at DESC LIMIT 4', [$u['id']]);
$parts = status_parts(array_map(fn($k, $v) => ['status' => $k, 'n' => $v], array_keys($by), $by));
panel_top($u, 'Dashboard', 'dashboard');
page_head('Selamat datang, ' . $u['nama'] . '! 👋', 'Kelola pesanan dan informasi akun Anda dengan mudah.', '', '<a class="btn sm ghost" href="' . url('export.php') . '">⤓ Export</a> <a class="btn sm blue" href="' . url('pemesanan.php') . '">Buat Pesanan Baru</a> ' . report_btn()); ?>
<div class="stat4"><?= stat_card('Total Pesanan', $tot, 'Semua pesanan Anda') . stat_card('Pesanan Selesai', $n('selesai'), 'Selesai dikerjakan', 'g') . stat_card('Sedang Dikerjakan', $n('diterima') + $n('diproses'), 'Dalam proses pengerjaan', 'o') . stat_card('Dibatalkan', $n('dibatalkan'), 'Pesanan dibatalkan', 'r') ?></div>
<div class="grid2">
  <div class="panel"><h3>Pesanan Terbaru <a href="pesanan-saya.php">Lihat Semua</a></h3>
    <?php foreach ($recent as $r): ?><a class="item" style="text-decoration:none" href="detail.php?id=<?= $r['id'] ?>"><?= thumb($r['tipe_pekerjaan']) ?><div class="t"><b><?= e($r['tipe_pekerjaan'] . ' ' . $r['plafon']) ?></b><span class="muted sm">📍 <?= e($r['alamat']) ?> &nbsp; 📅 <?= tgl($r['tanggal_pengerjaan']) ?></span></div><div style="text-align:right"><?= badge_o($r) ?><?php if ($es = estimasi_short($r)): ?><br><small class="muted"><?= e($es) ?></small><?php endif ?><br><b class="sm"><?= rupiah($r['total']) ?></b></div></a><?php endforeach;
    if (!$recent) echo '<p class="muted">Belum ada pesanan. <a href="' . url('pemesanan.php') . '">Pesan sekarang</a>.</p>'; ?></div>
  <div class="panel"><h3>Status Pesanan <a href="pesanan-saya.php">Lihat Detail</a></h3><?= donut($parts) ?></div>
</div>
<div class="panel" style="margin-bottom:20px"><h3>Kenapa Memilih Tufon.com?</h3><div class="why">
  <div><span>🏠</span><p><b>Tukang Tepercaya</b>Berpengalaman dan terverifikasi</p></div><div><span>🏷</span><p><b>Harga Transparan</b>Tidak ada biaya tersembunyi</p></div>
  <div><span>🎧</span><p><b>Layanan Responsif</b>Tim kami siap membantu</p></div><div><span>👍</span><p><b>Garansi Pekerjaan</b>Untuk setiap pekerjaan</p></div></div></div>
<?php panel_bottom();
