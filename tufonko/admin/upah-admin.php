<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('admin');

$selesaiList = all("SELECT id, tukang_id, subtotal, total, fee_web_persen, nominal_fee_web FROM pesanan WHERE status='selesai'");
$admId = (int)(val("SELECT id FROM tb_user WHERE role='admin' ORDER BY id ASC LIMIT 1") ?? $u['id']);
foreach ($selesaiList as $ps) {
    $sub = (int)($ps['subtotal'] > 0 ? $ps['subtotal'] : $ps['total']);
    $pct = (int)($ps['fee_web_persen'] > 0 ? $ps['fee_web_persen'] : FEE_WEB_PERSEN);
    $nom = upah_admin_pesanan($ps);
    if ($nom > 0) {
        q('INSERT IGNORE INTO penghasilan_admin(pesanan_id,admin_id,total_pesanan,persen,upah_admin) VALUES(?,?,?,?,?)', [
            (int)$ps['id'], $admId ?: null, $sub, $pct, $nom
        ]);
    }
}

$qStr = get('q');
$where = " WHERE 1=1";
$params = [];
if ($qStr !== '') {
    $where .= " AND (p.kode LIKE ? OR p.nama_pemesan LIKE ? OR COALESCE(NULLIF(tp.nama_toko,''), t.nama) LIKE ?)";
    $params = like_params($qStr, 3);
}

$totalUpah = (int)val("SELECT COALESCE(SUM(pa.upah_admin),0) FROM penghasilan_admin pa JOIN pesanan p ON p.id=pa.pesanan_id LEFT JOIN tb_user t ON t.id=p.tukang_id LEFT JOIN tukang_profiles tp ON tp.user_id=t.id" . $where, $params);
$totalSubtotal = (int)val("SELECT COALESCE(SUM(pa.total_pesanan),0) FROM penghasilan_admin pa JOIN pesanan p ON p.id=pa.pesanan_id LEFT JOIN tb_user t ON t.id=p.tukang_id LEFT JOIN tukang_profiles tp ON tp.user_id=t.id" . $where, $params);
$jumlahOrderSelesai = (int)val("SELECT COUNT(*) FROM penghasilan_admin pa JOIN pesanan p ON p.id=pa.pesanan_id LEFT JOIN tb_user t ON t.id=p.tukang_id LEFT JOIN tukang_profiles tp ON tp.user_id=t.id" . $where, $params);
$bulanIni = (int)val("SELECT COALESCE(SUM(pa.upah_admin),0) FROM penghasilan_admin pa WHERE YEAR(pa.created_at)=YEAR(CURDATE()) AND MONTH(pa.created_at)=MONTH(CURDATE())");

$totalRows = (int)val("SELECT COUNT(*) FROM penghasilan_admin pa JOIN pesanan p ON p.id=pa.pesanan_id LEFT JOIN tb_user t ON t.id=p.tukang_id LEFT JOIN tukang_profiles tp ON tp.user_id=t.id" . $where, $params);
$pg = min(page_no(), max(1, (int)ceil($totalRows / 10)));
$rows = all("SELECT pa.*, p.kode, p.nama_pemesan, p.tipe_pekerjaan, p.selesai_at,
             COALESCE(NULLIF(tp.nama_toko,''), t.nama) AS nama_toko
             FROM penghasilan_admin pa
             JOIN pesanan p ON p.id=pa.pesanan_id
             LEFT JOIN tb_user t ON t.id=p.tukang_id
             LEFT JOIN tukang_profiles tp ON tp.user_id=t.id" . $where . "
             ORDER BY pa.created_at DESC, pa.id DESC LIMIT 10 OFFSET " . (($pg - 1) * 10), $params);

panel_top($u, 'Upah Admin', 'upah-admin');
page_head('Upah Admin (Otomatis)', 'Penghasilan otomatis admin (' . FEE_WEB_PERSEN . '% dari subtotal pekerjaan) setiap pesanan selesai tanpa sistem gaji atau penarikan.');
?>
<div class="stat4">
  <?= stat_card('Total Upah Admin', rupiah($totalUpah), 'Masuk otomatis saat selesai', 'g') ?>
  <?= stat_card('Upah Bulan Ini', rupiah($bulanIni), BULAN[(int)date('n') - 1] . ' ' . date('Y'), 'o') ?>
  <?= stat_card('Pesanan Selesai Tercatat', $jumlahOrderSelesai, 'Otomatis lunas & terhitung') ?>
  <?= stat_card('Subtotal Pekerjaan', rupiah($totalSubtotal), 'Tarif upah admin ' . FEE_WEB_PERSEN . '%') ?>
</div>

<div class="panel" style="margin-top:20px">
  <h3>Skema Upah Otomatis Admin</h3>
  <p class="muted sm" style="margin:0">Setiap kali pesanan ditandai <b>Selesai</b>, pembayaran otomatis berstatus <b>Lunas</b> dan upah admin sebesar <b><?= FEE_WEB_PERSEN ?>%</b> dari subtotal pekerjaan otomatis tercatat ke penghasilan admin tanpa melalui pengajuan gaji maupun penarikan saldo.</p>
</div>

<div class="panel" style="margin-top:20px">
  <form class="filters" method="get">
    <input type="search" name="q" value="<?= e($qStr) ?>" placeholder="Cari kode pesanan, pelanggan, atau toko" aria-label="Cari">
    <button class="btn sm">Filter</button>
  </form>
  <div class="tw">
    <table>
      <tr>
        <th>Pesanan</th>
        <th>Toko & Pelanggan</th>
        <th>Layanan</th>
        <th>Waktu Selesai</th>
        <th>Subtotal Pekerjaan</th>
        <th>Persen Upah</th>
        <th>Upah Admin</th>
      </tr>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><b><?= e($r['kode']) ?></b></td>
        <td><b><?= e($r['nama_toko'] ?: '-') ?></b><br><small class="muted"><?= e($r['nama_pemesan']) ?></small></td>
        <td><?= e($r['tipe_pekerjaan']) ?></td>
        <td><?= tgl($r['selesai_at'] ?: $r['created_at']) ?> <?= jam($r['selesai_at'] ?: $r['created_at']) ?></td>
        <td><?= rupiah($r['total_pesanan']) ?></td>
        <td><span class="badge info"><?= (int)$r['persen'] ?>%</span></td>
        <td><b style="color:var(--ok)"><?= rupiah($r['upah_admin']) ?></b></td>
      </tr>
      <?php endforeach; if (!$rows): ?>
      <tr><td colspan="7" class="muted">Belum ada upah admin tercatat. Upah masuk otomatis saat pesanan berstatus Selesai.</td></tr>
      <?php endif; ?>
    </table>
  </div>
  <?= pager($totalRows, 10, $pg, array_filter(['q' => $qStr])) ?>
</div>
<?php panel_bottom();
