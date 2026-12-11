<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('tukang'); $id = (int)$u['id'];
$tp = one('SELECT * FROM tukang_profiles WHERE user_id=?', [$id]);
$namaToko = !empty($tp['nama_toko']) ? $tp['nama_toko'] : $u['nama'];
$by = array_column(all('SELECT status, COUNT(*) n FROM pesanan WHERE tukang_id=? GROUP BY status', [$id]), 'n', 'status');
$n = fn($k) => (int)($by[$k] ?? 0);
$recent = all(ORDER_SELECT . "WHERE p.tukang_id=? ORDER BY p.created_at DESC LIMIT 5", [$id]);
$per = in_array(get('periode'), ['bulan', '7', '30', 'tahun'], true) ? get('periode') : '';
$by2 = array_column(all('SELECT status, COUNT(*) n FROM pesanan WHERE tukang_id=?' . date_where('created_at', $per) . ' GROUP BY status', [$id]), 'n', 'status');
$parts = status_parts(array_map(fn($k, $v) => ['status' => $k, 'n' => $v], array_keys($by2), $by2));
$hari = (int)val("SELECT COUNT(*) FROM pesanan WHERE tukang_id=? AND tanggal_pengerjaan=CURDATE() AND status IN ('diterima','diproses')", [$id]);
$rt = rating_tukang($id);
$income = (int)val('SELECT COALESCE(SUM(upah),0) FROM penghasilan_tukang WHERE tukang_id=?', [$id]);
panel_top($u, 'Dashboard Toko', 'dashboard');
page_head('Dashboard ' . $namaToko . ' 🏪', 'Kelola pesanan masuk ke toko, penugasan tukang lapangan, dan penghasilan toko.', '', '<a class="btn sm ghost" href="' . url('export.php') . '">⤓ Export</a>'); ?>
<?php if (empty($tp['verified'])): ?>
  <div class="flash err" style="margin:0 0 18px">Akun toko Anda belum terverifikasi admin. Setelah diverifikasi admin, toko Anda akan muncul di daftar pilihan pembeli.</div>
<?php endif ?>
<div class="stat4"><?= stat_card('Total Pesanan Toko', array_sum($by), 'Semua pesanan masuk') . stat_card('Menunggu Konfirmasi', $n('menunggu'), 'Perlu di-ACC toko', 'o') . stat_card('Sedang Berjalan', $n('diterima') + $n('diproses'), 'Diterima & dikerjakan', 'o') . stat_card('Selesai', $n('selesai'), 'Telah selesai', 'g') ?></div>
<div class="grid2">
  <div class="panel"><h3>Pesanan Terbaru Toko <a href="pesanan-masuk.php">Lihat semua pesanan</a></h3>
    <?php foreach ($recent as $r): ?><a class="item" style="text-decoration:none" href="detail.php?id=<?= $r['id'] ?>"><?= thumb($r['tipe_pekerjaan']) ?><div class="t"><b><?= e($r['tipe_pekerjaan'] . ' ' . $r['plafon']) ?></b><span class="muted sm">👤 <?= e($r['nama_pemesan']) ?> • 📍 <?= e($r['alamat']) ?> • 📅 <?= tgl($r['tanggal_pengerjaan']) ?></span></div><div style="text-align:right"><?= badge_o($r) ?><br><b class="sm"><?= rupiah($r['nominal_pendapatan_toko'] > 0 ? $r['nominal_pendapatan_toko'] : floor(($r['subtotal'] ?: $r['total']) * UPAH_PERSEN / 100)) ?></b></div></a><?php endforeach;
    if (!$recent) echo '<p class="muted">Belum ada pesanan masuk ke toko Anda.</p>'; ?></div>
  <div><div class="panel" style="margin-bottom:20px"><h3>Ringkasan Pekerjaan Toko <form method="get" style="display:inline"><select name="periode" onchange="this.form.submit()" aria-label="Periode" style="width:auto"><?php foreach (['' => 'Semua', 'bulan' => 'Bulan ini', '7' => '7 hari', '30' => '30 hari', 'tahun' => 'Tahun ini'] as $k => $l): ?><option value="<?= $k ?>" <?= $per === (string)$k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></form></h3><?= donut($parts) ?></div>
    <div class="panel"><h3>Informasi Toko</h3>
      <div class="lbl"><span>Nama Toko</span><b><?= e($namaToko) ?></b></div>
      <div class="lbl"><span>Status Verifikasi</span><b style="color:<?= !empty($tp['verified']) ? 'var(--ok)' : 'var(--bad)' ?>"><?= !empty($tp['verified']) ? 'Terverifikasi Admin' : 'Menunggu Verifikasi' ?></b></div>
      <div class="lbl"><span>Rating Toko</span><b><span class="stars">★</span> <?= $rt['avg'] ?: '-' ?> / 5 (<?= $rt['n'] ?> ulasan)</b></div>
      <div class="lbl"><span>Total Penghasilan Bersih (<?= UPAH_PERSEN ?>%)</span><b><?= rupiah($income) ?></b></div></div></div>
</div>
<div class="panel"><div class="strip">
  <div>📅 <b>Jadwal Hari Ini</b><?= $hari ?> Pekerjaan<br><a href="pesanan-masuk.php?status=diterima">Lihat Jadwal</a></div>
  <div>📍 <b>Lokasi Toko</b><?= e($tp['lokasi'] ?? 'Palembang') ?><br><a href="profile.php">Ubah Profil Toko</a></div>
  <div>👛 <b>Saldo Toko</b><?= rupiah($tp['saldo'] ?? 0) ?><br><a href="gaji.php#tarik">Tarik saldo</a></div>
  <div>💬 <b>Notifikasi</b><?= notif_count($id) ?> belum dibaca<br><a href="<?= url('notifikasi.php') ?>">Lihat pesan</a></div></div></div>
<?php panel_bottom();
