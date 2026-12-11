<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('owner'); $t = kuota_tahun(); $b = bisnis($t); [$cur, $prev] = bulan_banding();
$recent = all(ORDER_SELECT . 'ORDER BY p.created_at DESC LIMIT 4');
panel_top($u, 'Dashboard', 'dashboard');
page_head('Selamat Datang ' . $u['nama'] . '!', 'Berikut ringkasan bisnis Anda hari ini.', 'OVERVIEW', tahun_select($t) . ' <a class="btn sm ghost" href="' . url('export.php') . '">⤓ Export</a> <a class="btn sm blue" href="laporan.php">Create Report</a>'); ?>
<div class="stat4"><?= stat_card('Total Pendapatan', rupiah($b['revenue']), growth_txt($cur['r'], $prev['r'], 'dari periode lalu')) . stat_card('Total Pesanan', $b['n_orders'], growth_txt($cur['c'], $prev['c'], 'dari periode lalu'), 'g') . stat_card('Total Pelanggan', $b['pelanggan'], 'pelanggan terdaftar') . stat_card('Total Tukang Aktif', $b['tukang'], 'tukang aktif', 'r') ?></div>
<div class="grid2e grid2"><div class="panel"><h3>Grafik Pendapatan (<?= $t ?>)</h3><?= line_chart($b['rev']) ?></div><div class="panel"><h3>Grafik Pesanan (<?= $t ?>)</h3><?= line_chart($b['orders']) ?></div></div>
<div class="grid2e grid2"><div class="panel"><h3>Pesanan Terbaru <a href="laporan.php">Lihat laporan</a></h3>
  <?php foreach ($recent as $r): ?><div class="item"><div class="t"><b><?= e($r['nama_pemesan']) ?></b><span class="muted sm"><?= e($r['tipe_pekerjaan'] . ' ' . $r['plafon']) ?> • <?= tgl($r['created_at']) ?></span></div><div style="text-align:right"><?= badge_o($r) ?><br><b class="sm"><?= rupiah($r['total']) ?></b></div></div><?php endforeach ?></div>
  <div class="panel"><h3>Pesanan Berdasarkan Status</h3><?= donut(status_parts($b['status'])) ?></div></div>
<?php panel_bottom();
