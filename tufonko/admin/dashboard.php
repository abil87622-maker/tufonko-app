<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('admin'); $t = kuota_tahun(); $b = bisnis($t); [$cur, $prev] = bulan_banding();
$todo = [['Pesanan menunggu konfirmasi toko', (int)val("SELECT COUNT(*) FROM pesanan WHERE status='menunggu'"), 'kelola-pesanan.php?status=menunggu'],
  ['Toko belum terverifikasi', (int)val("SELECT COUNT(*) FROM tukang_profiles WHERE verified=0"), 'kelola-tukang.php'],

  ['Permintaan konsultasi baru', (int)val('SELECT COUNT(*) FROM konsultasi WHERE dibaca=0'), 'konsultasi.php']];
panel_top($u, 'Dashboard', 'dashboard');
page_head('Dashboard', 'Pantau performa, penjualan, pengguna, dan dukungan dalam satu ruang kerja.', 'OVERVIEW', tahun_select($t) . ' <a class="btn sm ghost" href="' . url('export.php') . '">⤓ Export</a> ' . report_btn()); ?>
<div class="stat4"><?= stat_card('Upah Admin (Otomatis)', rupiah((int)val("SELECT COALESCE(SUM(upah_admin),0) FROM penghasilan_admin pa JOIN pesanan p ON p.id=pa.pesanan_id WHERE YEAR(p.selesai_at)=?", [$t])), FEE_WEB_PERSEN . '% per pesanan selesai', 'g') . stat_card('Revenue', rupiah($b['revenue']), growth_txt($cur['r'], $prev['r'])) . stat_card('Orders', $b['n_orders'], growth_txt($cur['c'], $prev['c']), 'o') . stat_card('Customers', $b['pelanggan'], $b['tukang'] . ' toko aktif', 'r') ?></div>
<div class="grid2e grid2"><div class="panel"><h3>Orders Performance (<?= $t ?>)</h3><?= bar_chart($b['orders']) ?></div><div class="panel"><h3>Monthly Income (<?= $t ?>)</h3><?= bar_chart($b['rev'], 'Rp') ?></div></div>
<div class="panel"><h3>Perlu tindakan</h3><?php foreach ($todo as [$l, $c, $h]): ?><a class="lbl" style="text-decoration:none" href="<?= $h ?>"><?= e($l) ?><b><?= $c ?></b></a><?php endforeach ?></div>
<?php panel_bottom();
