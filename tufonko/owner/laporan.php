<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('owner'); csrf_check();
function lap_filter(): array {
    $w = ' WHERE 1=1'; $pr = [];
    foreach (['dari' => 'DATE(p.created_at) >= ?', 'sampai' => 'DATE(p.created_at) <= ?'] as $k => $sql)
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', get($k))) { $w .= " AND $sql"; $pr[] = get($k); }
    if (isset(STATUS[get('status')])) { $w .= ' AND p.status=?'; $pr[] = get('status'); }
    if (isset(METODE[get('metode')])) { $w .= ' AND pb.metode=?'; $pr[] = get('metode'); }
    return [$w, $pr];
}
[$w, $pr] = lap_filter();
$keep = array_filter(['dari' => get('dari'), 'sampai' => get('sampai'), 'status' => get('status'), 'metode' => get('metode')]);
$sum = one("SELECT COUNT(*) n, COALESCE(SUM(CASE WHEN p.status='selesai' THEN p.total END),0) rev FROM pesanan p LEFT JOIN pembayaran pb ON pb.pesanan_id=p.id" . $w, $pr);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $per = (get('dari') || get('sampai')) ? (get('dari') ? tgl(get('dari')) : 'Awal') . ' - ' . (get('sampai') ? tgl(get('sampai')) : 'Sekarang') : 'Semua periode';
    q('INSERT INTO laporan(owner_id,judul,periode,total_pesanan,total_pendapatan) VALUES(?,?,?,?,?)', [$u['id'], 'Laporan Penjualan ' . date('d/m/Y H:i'), $per, $sum['n'], $sum['rev']]);
    flash('Laporan dibuat dan tersimpan di riwayat.'); redirect('owner/laporan.php' . ($keep ? '?' . http_build_query($keep) : ''));
}
$t = kuota_tahun(); $b = bisnis($t);
$total = (int)$sum['n']; $pg = min(page_no(), max(1, (int)ceil($total / 10)));
$rows = all(ORDER_SELECT . $w . ' ORDER BY p.created_at DESC LIMIT 10 OFFSET ' . (($pg - 1) * 10), $pr);
panel_top($u, 'Laporan Penjualan', 'laporan');
page_head('Laporan Penjualan', 'Berikut ringkasan bisnis Anda.', 'OVERVIEW', '<a class="btn sm ghost" href="' . url('export.php?' . http_build_query($keep)) . '">⤓ Export</a><form method="post" style="display:inline">' . csrf_field() . ' <button class="btn sm blue">Create Report</button></form>'); ?>
<div class="stat4"><?= stat_card('Total Pendapatan', rupiah($sum['rev']), 'pesanan selesai sesuai filter') . stat_card('Total Pesanan', $sum['n'], 'sesuai filter', 'g') . stat_card('Total Pelanggan', $b['pelanggan'], 'terdaftar') . stat_card('Total Tukang Aktif', $b['tukang'], 'aktif', 'r') ?></div>
<div class="grid2e grid2"><div class="panel"><h3>Grafik Pendapatan (<?= $t ?>) <?= tahun_select($t) ?></h3><?= line_chart($b['rev']) ?></div><div class="panel"><h3>Grafik Pesanan (<?= $t ?>)</h3><?= line_chart($b['orders']) ?></div></div>
<div class="panel"><h3>Daftar Laporan Pesanan</h3>
  <form class="filters" method="get"><input type="date" name="dari" value="<?= e(get('dari')) ?>" aria-label="Dari tanggal"><input type="date" name="sampai" value="<?= e(get('sampai')) ?>" aria-label="Sampai tanggal">
    <select name="status" aria-label="Status"><option value="">Semua Status</option><?php foreach (STATUS as $k => [$l]): ?><option value="<?= $k ?>" <?= get('status') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select>
    <select name="metode" aria-label="Metode"><option value="">Semua Metode</option><?php foreach (METODE as $k => $l): ?><option value="<?= $k ?>" <?= get('metode') === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select><button class="btn sm">Filter</button></form>
  <?= orders_table($rows, true) ?><?= pager($total, 10, $pg, $keep) ?></div>
<div class="panel" style="margin-top:20px"><h3>Riwayat Laporan Dibuat</h3><?php foreach (all('SELECT * FROM laporan ORDER BY created_at DESC LIMIT 8') as $l): ?><div class="lbl"><div><b><?= e($l['judul']) ?></b><br><small><?= e($l['periode']) ?></small></div><span><?= $l['total_pesanan'] ?> pesanan • <?= rupiah($l['total_pendapatan']) ?></span></div><?php endforeach ?></div>
<?php panel_bottom();
