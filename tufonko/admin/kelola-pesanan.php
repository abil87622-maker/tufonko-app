<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('admin');

$st = get('status');
$qStr = get('q');
$tokoId = (int)get('toko_id');

$w = ' WHERE 1=1';
$pr = [];
if (array_key_exists($st, STATUS)) {
    $w .= ' AND p.status=?';
    $pr[] = $st;
}
if ($tokoId > 0) {
    $w .= ' AND p.tukang_id=?';
    $pr[] = $tokoId;
}
if ($qStr !== '') {
    $w .= ' AND (p.kode LIKE ? OR p.nama_pemesan LIKE ? OR COALESCE(NULLIF(tp.nama_toko,""), t.nama) LIKE ?)';
    $pr = array_merge($pr, like_params($qStr, 3));
}

$tokoList = all("SELECT u.id, COALESCE(NULLIF(tp.nama_toko,''), u.nama) AS nama_toko
                 FROM tb_user u
                 JOIN tukang_profiles tp ON tp.user_id=u.id
                 WHERE u.role='tukang'
                 ORDER BY nama_toko ASC");

$cSt = array_column(all('SELECT status, COUNT(*) c FROM pesanan GROUP BY status'), 'c', 'status');
$totOrder = (int)val('SELECT COUNT(*) FROM pesanan');
$totSelesai = (int)($cSt['selesai'] ?? 0);
$totAktif = (int)($cSt['menunggu'] ?? 0) + (int)($cSt['diterima'] ?? 0) + (int)($cSt['diproses'] ?? 0);
$totBatal = (int)($cSt['dibatalkan'] ?? 0);

$totalRows = (int)val("SELECT COUNT(*) FROM pesanan p
                      LEFT JOIN tb_user t ON t.id=p.tukang_id
                      LEFT JOIN tukang_profiles tp ON tp.user_id=t.id" . $w, $pr);
$pg = min(page_no(), max(1, (int)ceil($totalRows / 10)));
$rows = all("SELECT p.*, jp.nama AS plafon, pb.metode, COALESCE(pb.dp_persen,100) AS dp_persen,
             COALESCE(pb.jumlah,p.total) AS pay_jumlah, pb.status AS pay_status,
             COALESCE(NULLIF(tp.nama_toko,''), t.nama) AS nama_toko,
             tp.nama_tukang_lapangan, c.nama AS pelanggan_nama
             FROM pesanan p
             LEFT JOIN jenis_plafon jp ON jp.id=p.jenis_plafon_id
             LEFT JOIN pembayaran pb ON pb.pesanan_id=p.id
             LEFT JOIN tb_user t ON t.id=p.tukang_id
             LEFT JOIN tukang_profiles tp ON tp.user_id=t.id
             LEFT JOIN tb_user c ON c.id=p.pelanggan_id" . $w . "
             ORDER BY p.created_at DESC, p.id DESC LIMIT 10 OFFSET " . (($pg - 1) * 10), $pr);

panel_top($u, 'Riwayat Pesanan', 'kelola-pesanan');
page_head('Riwayat Pesanan Toko', 'Pantau riwayat dan status pesanan yang dikelola oleh masing-masing toko (mode pantau admin).');
?>
<div class="stat4">
  <?= stat_card('Total Pesanan', $totOrder, 'Seluruh pesanan toko') ?>
  <?= stat_card('Sedang Berjalan', $totAktif, 'Menunggu / diterima / diproses', 'o') ?>
  <?= stat_card('Selesai', $totSelesai, 'Pembayaran lunas', 'g') ?>
  <?= stat_card('Dibatalkan', $totBatal, 'Riwayat batal', 'r') ?>
</div>

<div class="panel" style="margin-top:20px">
  <form class="filters" method="get">
    <input type="search" name="q" value="<?= e($qStr) ?>" placeholder="Cari kode pesanan, pelanggan, atau toko" aria-label="Cari">
    <select name="toko_id" aria-label="Toko">
      <option value="">Semua Toko</option>
      <?php foreach ($tokoList as $tk): ?>
      <option value="<?= (int)$tk['id'] ?>" <?= $tokoId === (int)$tk['id'] ? 'selected' : '' ?>><?= e($tk['nama_toko']) ?></option>
      <?php endforeach ?>
    </select>
    <select name="status" aria-label="Status">
      <option value="">Semua Status</option>
      <?php foreach (STATUS as $k => [$l]): ?>
      <option value="<?= $k ?>" <?= $st === $k ? 'selected' : '' ?>><?= e($l) ?></option>
      <?php endforeach ?>
    </select>
    <button class="btn sm">Filter</button>
  </form>

  <div class="tw">
    <table>
      <tr>
        <th>Kode Order</th>
        <th>Toko Pengelola</th>
        <th>Pelanggan</th>
        <th>Layanan & Luas</th>
        <th>Jadwal</th>
        <th>Total</th>
        <th>Pembayaran</th>
        <th>Status</th>
      </tr>
      <?php foreach ($rows as $r):
        $luasStr = rtrim(rtrim(number_format((float)$r['luas'], 2, ',', '.'), '0'), ',');
        $tukangLap = trim((string)($r['nama_tukang_ditugaskan'] ?? ($r['nama_tukang_lapangan'] ?? '')));
        $paySt = $r['pay_status'] ?? 'belum_bayar';
        $payBadge = match ($paySt) {
            'lunas' => '<span class="badge ok">Lunas</span>',
            'dp_lunas' => '<span class="badge info">DP ' . (int)$r['dp_persen'] . '% Lunas</span>',
            default => '<span class="badge warn">Belum Bayar</span>',
        };
      ?>
      <tr>
        <td><b><?= e($r['kode']) ?></b><br><small class="muted"><?= tgl($r['created_at']) ?></small></td>
        <td><b><?= e($r['nama_toko'] ?: 'Belum ada toko') ?></b><?php if ($tukangLap !== ''): ?><br><small class="muted">Tim: <?= e($tukangLap) ?></small><?php endif ?></td>
        <td><b><?= e($r['nama_pemesan']) ?></b><br><small class="muted"><?= e($r['telp']) ?></small></td>
        <td><?= e($r['tipe_pekerjaan'] . ' ' . ($r['plafon'] ?? 'Plafon')) ?><br><small class="muted"><?= e($luasStr) ?> m² • <?= e($r['jenis_bangunan']) ?></small></td>
        <td><?= tgl($r['tanggal_pengerjaan']) ?></td>
        <td><b><?= rupiah($r['total']) ?></b></td>
        <td><?= $payBadge ?><br><small class="muted"><?= e(METODE[$r['metode'] ?? ''] ?? '-') ?></small></td>
        <td><?= badge_o($r) ?><?php if (($r['status'] ?? '') === 'dibatalkan' && !empty($r['alasan_batal'])): ?><br><small class="muted"><?= e($r['alasan_batal']) ?></small><?php endif ?></td>
      </tr>
      <?php endforeach; if (!$rows): ?>
      <tr><td colspan="8" class="muted">Belum ada riwayat pesanan yang sesuai filter.</td></tr>
      <?php endif ?>
    </table>
  </div>
  <?= pager($totalRows, 10, $pg, array_filter(['q' => $qStr, 'toko_id' => $tokoId ?: null, 'status' => $st])) ?>
</div>
<?php panel_bottom();
