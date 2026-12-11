<?php
/* Create Report: ringkasan pesanan sesuai peran, siap dicetak / disimpan sebagai PDF lewat browser. */
require __DIR__ . '/config.php';
$u = require_role();
$w = ' WHERE 1=1'; $pr = []; $role = $u['role'] === 'pengguna' ? 'pelanggan' : $u['role'];
if ($role === 'pelanggan') { $w .= ' AND p.pelanggan_id=?'; $pr[] = $u['id']; }
elseif ($role === 'tukang') { $w .= ' AND p.tukang_id=?'; $pr[] = $u['id']; }
foreach (['dari' => 'DATE(p.created_at) >= ?', 'sampai' => 'DATE(p.created_at) <= ?'] as $k => $sql) if (preg_match('/^\d{4}-\d{2}-\d{2}$/', get($k))) { $w .= " AND $sql"; $pr[] = get($k); }
$rows = all(ORDER_SELECT . $w . ' ORDER BY p.created_at DESC', $pr);
$sum = ['n' => count($rows), 'rev' => 0, 'lunas' => 0]; $by = array_fill_keys(array_keys(STATUS), 0);
foreach ($rows as $r) { $by[$r['status']]++; if ($r['status'] === 'selesai') $sum['rev'] += $r['total']; if (($r['pay_status'] ?? '') === 'lunas') $sum['lunas']++; }
$label = ['pelanggan' => 'Pelanggan', 'tukang' => 'Tukang', 'admin' => 'Admin', 'owner' => 'Owner'][$role];
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Laporan Pesanan — Tufon.com</title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>"><style>body{background:#fff;padding:28px;max-width:1000px;margin:auto}table{width:100%;border-collapse:collapse;font-size:13px}th,td{border-bottom:1px solid #ddd;padding:7px;text-align:left}</style></head>
<body><p class="no-print"><button class="btn blue" onclick="window.print()">Cetak / Simpan sebagai PDF</button> <a class="btn ghost" href="javascript:history.back()">Kembali</a></p>
<h1 style="font:800 26px Poppins;margin:0">TUFON.COM — Laporan Pesanan</h1>
<p class="muted">CV. Green Gold • Dibuat <?= tgl(date('Y-m-d')) ?> <?= date('H:i') ?> WIB oleh <?= e($u['nama']) ?> (<?= $label ?>)</p>
<p><b>Total pesanan:</b> <?= $sum['n'] ?> &nbsp; <b>Pendapatan (selesai):</b> <?= rupiah($sum['rev']) ?> &nbsp; <b>Pembayaran lunas:</b> <?= $sum['lunas'] ?></p>
<p class="muted"><?php foreach ($by as $k => $n) echo e(STATUS[$k][0]) . ': ' . $n . ' &nbsp; '; ?></p>
<table><tr><th>No</th><th>ID Order</th><th>Pelanggan</th><th>Layanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr>
<?php foreach ($rows as $i => $r): ?><tr><td><?= $i + 1 ?></td><td><?= e($r['kode']) ?></td><td><?= e($r['nama_pemesan']) ?></td><td><?= e($r['tipe_pekerjaan'] . ' ' . $r['plafon']) ?></td><td><?= tgl($r['created_at']) ?></td><td><?= rupiah($r['total']) ?></td><td><?= e(STATUS[$r['status']][0]) ?></td><td><?= e(METODE[$r['metode']] ?? '-') ?> • <?= ($r['pay_status'] ?? '') === 'lunas' ? 'Lunas' : 'Belum' ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="8" class="muted">Belum ada data pesanan.</td></tr>'; ?></table></body></html>
