<?php
require __DIR__ . '/config.php';
$u = require_role();
$safe = fn($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
$type = in_array(get('type'), ['users', 'layanan'], true) ? get('type') : 'pesanan';
if (in_array($type, ['users', 'layanan'], true) && !in_array($u['role'], ['admin', 'owner'], true)) { flash('Tidak ada akses.', 'err'); redirect(home_for($u['role'])); }
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="tufon-' . $type . '-' . date('Ymd-His') . '.csv"');
$o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
if ($type === 'layanan') {
    fputcsv($o, ['ID Layanan', 'Layanan', 'Kategori', 'Harga', 'Satuan', 'Status']);
    foreach (all('SELECT * FROM layanan ORDER BY id') as $r) fputcsv($o, array_map($safe, [$r['kode'], $r['nama'], $r['kategori'], $r['harga'], $r['satuan'], $r['status']]));
} elseif ($type === 'users') {
    $roles = $u['role'] === 'owner' ? ['pelanggan', 'pengguna', 'tukang', 'admin', 'owner'] : ['pelanggan', 'pengguna', 'tukang'];
    fputcsv($o, ['ID', 'Nama', 'Username', 'Email', 'Telepon', 'Peran', 'Status', 'Bergabung']);
    foreach (array_map('norm_user', all('SELECT * FROM tb_user WHERE role IN (' . implode(',', array_fill(0, count($roles), '?')) . ') ORDER BY id', $roles)) as $r)
        fputcsv($o, array_map($safe, [$r['kode'], $r['nama'], $r['username'], $r['email'], $r['telp'], $r['role'], $r['status'], $r['created_at']]));
} else {
    $w = ' WHERE 1=1'; $pr = [];
    if (in_array($u['role'], ['pelanggan', 'pengguna'], true)) { $w .= ' AND p.pelanggan_id=?'; $pr[] = $u['id']; }
    elseif ($u['role'] === 'tukang') { $w .= ' AND p.tukang_id=?'; $pr[] = $u['id']; }
    foreach (['dari' => 'DATE(p.created_at) >= ?', 'sampai' => 'DATE(p.created_at) <= ?'] as $k => $sql) if (preg_match('/^\d{4}-\d{2}-\d{2}$/', get($k))) { $w .= " AND $sql"; $pr[] = get($k); }
    if (isset(STATUS[get('status')])) { $w .= ' AND p.status=?'; $pr[] = get('status'); }
    if (isset(METODE[get('metode')])) { $w .= ' AND pb.metode=?'; $pr[] = get('metode'); }
    fputcsv($o, ['ID Order', 'Tanggal Order', 'Pelanggan', 'Telepon', 'Tukang', 'Layanan', 'Jenis Plafon', 'Jenis Bangunan', 'Luas (m2)', 'Total', 'Status', 'Metode Pembayaran', 'Status Bayar']);
    foreach (all(ORDER_SELECT . $w . ' ORDER BY p.created_at DESC', $pr) as $r)
        fputcsv($o, array_map($safe, [$r['kode'], $r['created_at'], $r['nama_pemesan'], $r['telp'], $r['tukang_nama'], $r['tipe_pekerjaan'], $r['plafon'], $r['jenis_bangunan'], $r['luas'], $r['total'], STATUS[$r['status']][0], METODE[$r['metode']] ?? '', $r['pay_status']]));
}
fclose($o);
