<?php
/* Kerangka dashboard (sidebar + topbar) dan widget bersama. */
require_once __DIR__ . '/../config.php';

function menu_for(string $role): array {
    return match ($role) {
        'pelanggan' => [['dashboard', 'Dashboard', '◔'], ['pesanan-saya', 'Pesanan Saya', '🛒'], ['profile', 'Profile', '●']],
        'pengguna'  => [['dashboard', 'Dashboard', '◔'], ['pesanan-saya', 'Pesanan Saya', '🛒'], ['profile', 'Profile', '●']],
        'tukang'    => [['dashboard', 'Dashboard', '◔'], ['pesanan-masuk', 'Pesanan Masuk', '🛒'], ['produk-promo', 'Harga & Promo', '🏷'], ['gaji', 'Penghasilan Toko', '💰'], ['profile', 'Profile', '●']],
        'admin'     => [['dashboard', 'Dashboard', '◔'], ['kelola-pelanggan', 'Kelola Pelanggan', '👥'], ['kelola-tukang', 'Kelola Toko', '🏪'], ['kelola-pesanan', 'Riwayat Pesanan', '🛒'], ['upah-admin', 'Upah Admin', '💰'], ['profile', 'Profile', '●']],
        'owner'     => [['dashboard', 'Dashboard', '◔'], ['kelola-users', 'Kelola User', '👥'], ['laporan', 'Laporan', '▤'], ['profile', 'Profile', '●']],
    };
}
function search_target(string $role): string {
    return ['pelanggan' => 'pesanan-saya', 'pengguna' => 'pesanan-saya', 'tukang' => 'pesanan-masuk', 'admin' => 'kelola-pesanan', 'owner' => 'kelola-users'][$role];
}

function panel_top(array $u, string $title, string $active): void {
    $role = $u['role'] === 'pengguna' ? 'pelanggan' : $u['role']; $dir = url($role) . '/';
    $nt = notif_count((int)$u['id']);
    $roleLabel = ['pelanggan' => 'Pelanggan', 'tukang' => 'Mitra Toko', 'admin' => 'Admin', 'owner' => 'Owner'][$role];
    ?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — Tufon.com</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>"><script src="<?= url('assets/js/app.js') ?>" defer></script></head>
<body><div class="app">
<aside class="side" id="side">
  <div class="me"><div class="av"><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></div>
    <div><b><?= e($u['nama']) ?></b><small><?= $roleLabel ?></small><?php if ($role !== 'admin' && $role !== 'owner'): ?><span class="on-dot">Online</span><?php endif ?></div></div>
  <nav class="menu" aria-label="Menu dashboard">
    <?php foreach (menu_for($role) as [$f, $l, $ic]): ?>
      <a class="<?= $active === $f ? 'on' : '' ?>" href="<?= $dir . $f ?>.php"><span class="mi"><?= $ic ?></span><?= e($l) ?></a>
    <?php endforeach ?>
    <?php if ($role === 'pelanggan'): ?><a href="<?= url('index.php') ?>"><span class="mi">⌂</span>Beranda</a><?php endif ?>
    <a href="<?= url('logout.php') ?>"><span class="mi">⇥</span>Log Out</a>
  </nav>
</aside>
<div>
  <div class="top">
    <button class="ib scr" data-side aria-label="Buka menu">☰</button>
    <form method="get" action="<?= $dir . search_target($role) ?>.php"><input type="search" name="q" value="<?= e(get('q')) ?>" placeholder="Search Users, Orders, Reports" aria-label="Cari"></form>
    <a class="ib" href="<?= url('notifikasi.php') ?>" aria-label="Notifikasi">🔔<?php if ($nt): ?><span class="n"><?= $nt ?></span><?php endif ?></a>
    <button class="ib" data-theme-toggle aria-label="Ganti tema">☾</button>
    <a class="ib" style="width:auto;padding:0 12px;font-weight:700;text-decoration:underline" href="<?= $dir ?>profile.php"><?= e(explode(' ', $u['nama'])[count(explode(' ', $u['nama'])) - 1]) ?></a>
    <details class="usermenu"><summary class="ib" aria-label="Menu akun">▾</summary><div class="umenu" role="menu">
      <div class="uhead"><b><?= e($u['nama']) ?></b><small><?= $roleLabel ?></small></div>
      <a role="menuitem" href="<?= $dir ?>dashboard.php">Dashboard</a><a role="menuitem" href="<?= $dir ?>profile.php">Profil Saya</a><a role="menuitem" href="<?= url('notifikasi.php') ?>">Notifikasi<?= $nt ? ' (' . $nt . ')' : '' ?></a>
      <?php if ($role === 'pelanggan'): ?><a role="menuitem" href="<?= url('index.php') ?>">Beranda</a><?php endif ?><a role="menuitem" class="out" href="<?= url('logout.php') ?>">Log Out</a></div></details>
  </div>
  <main class="main">
  <?php if ($f = flash()): ?><div class="flash <?= e($f[1]) ?>" role="status"><?= e($f[0]) ?></div><?php endif ?>
<?php }

function panel_bottom(): void { ?>
  <div class="foot-app">Copyright © <?= date('Y') ?> Tufon.com. All rights reserved</div>
  </main></div></div></body></html>
<?php }

function page_head(string $title, string $sub, string $eyebrow = '', string $actions = ''): void {
    echo '<div class="ph"><div>' . ($eyebrow ? '<div class="eb">' . e($eyebrow) . '</div>' : '') . '<h1>' . e($title) . '</h1><p>' . e($sub) . '</p></div><div>' . $actions . '</div></div>';
}
function stat_card(string $label, $value, string $sub = '', string $cls = ''): string {
    return '<div class="stat ' . $cls . '"><h4>' . e($label) . '</h4><b>' . e((string)$value) . '</b><small>' . e($sub) . '</small></div>';
}

/* Grafik batang CSS. $vals: 12 angka (Jan-Des). */
function bar_chart(array $vals, string $unit = ''): string {
    $max = max(1, max($vals)); $h = $l = '';
    foreach ($vals as $i => $v) {
        $h .= '<div style="height:' . round($v / $max * 100) . '%" data-v="' . e(BULAN[$i] . ': ' . ($unit === 'Rp' ? rupiah($v) : $v)) . '"></div>';
        $l .= '<span>' . substr(BULAN[$i], 0, 3) . '</span>';
    }
    return '<div class="bars" role="img" aria-label="Grafik per bulan">' . $h . '</div><div class="bl">' . $l . '</div>';
}
/* Grafik garis SVG. */
function line_chart(array $vals): string {
    $max = max(1, max($vals)); $w = 600; $h = 200; $pts = []; $dots = '';
    foreach ($vals as $i => $v) { $x = 20 + $i * (($w - 40) / 11); $y = $h - 20 - ($v / $max) * ($h - 40); $pts[] = round($x) . ',' . round($y); $dots .= '<circle cx="' . round($x) . '" cy="' . round($y) . '" r="3.5" fill="#45a4ff"><title>' . e(BULAN[$i] . ': ' . $v) . '</title></circle>'; }
    $g = ''; for ($k = 0; $k <= 4; $k++) { $y = 20 + $k * (($h - 40) / 4); $g .= '<line x1="20" x2="' . ($w - 20) . '" y1="' . round($y) . '" y2="' . round($y) . '" stroke="currentColor" opacity=".15"/>'; }
    $lab = ''; foreach ($vals as $i => $v) $lab .= '<span>' . substr(BULAN[$i], 0, 3) . '</span>';
    return '<div class="line"><svg viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="Grafik garis per bulan">' . $g . '<polyline fill="none" stroke="#45a4ff" stroke-width="3" stroke-linejoin="round" points="' . implode(' ', $pts) . '"/>' . $dots . '</svg></div><div class="bl">' . $lab . '</div>';
}
/* Donat status. $parts: [label, jumlah, warna] */
function donut(array $parts): string {
    $tot = array_sum(array_column($parts, 1)); $acc = 0; $stops = []; $leg = '';
    foreach ($parts as [$l, $n, $c]) {
        $pct = $tot ? $n / $tot * 100 : 0; $stops[] = "$c {$acc}% " . ($acc + $pct) . '%'; $acc += $pct;
        $leg .= '<div><i style="background:' . $c . '"></i>' . e($l) . ' <b>' . $n . '</b>' . ($tot ? ' (' . number_format($pct, 1, ',', '.') . '%)' : '') . '</div>';
    }
    $bg = $tot ? implode(',', $stops) : '#ccc 0% 100%';
    return '<div class="donutw"><div class="donut" style="background:conic-gradient(' . $bg . ')" data-c="' . $tot . "\nPesanan" . '"></div><div class="leg">' . $leg . '</div></div>';
}
function status_parts(array $rows): array {
    $c = array_fill_keys(array_keys(STATUS), 0); foreach ($rows as $r) $c[$r['status']] = (int)$r['n'];
    return [['Menunggu', $c['menunggu'], '#ff8a1f'], ['Diterima', $c['diterima'], '#8a63ff'], ['Dikerjakan', $c['diproses'], '#2b8cf0'], ['Selesai', $c['selesai'], '#16c157'], ['Dibatalkan', $c['dibatalkan'], '#ee2d2d']];
}
function pager(int $total, int $per, int $page, array $keep = []): string {
    $pages = max(1, (int)ceil($total / $per)); $from = $total ? ($page - 1) * $per + 1 : 0; $to = min($total, $page * $per);
    $lnk = fn($p, $t, $on = false) => '<a class="' . ($on ? 'on' : '') . '" href="?' . e(http_build_query($keep + ['page' => $p])) . '">' . $t . '</a>';
    $h = '<div class="pager"><span>Menampilkan ' . $from . ' - ' . $to . ' dari ' . $total . ' data</span><div>';
    if ($page > 1) $h .= $lnk($page - 1, '‹ Sebelumnya');
    for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++) $h .= $lnk($i, (string)$i, $i === $page);
    if ($page < $pages) $h .= $lnk($page + 1, 'Berikutnya ›');
    return $h . '</div></div>';
}
function order_dir(): string { return get('urut') === 'terlama' ? 'ASC' : 'DESC'; }
function thumb(string $tipe): string { return '<img class="th" src="' . e(url('assets/img/' . ($tipe === 'Renovasi' ? 'renovasi' : 'pemasangan') . '.jpg')) . '" alt="" loading="lazy">'; }
function report_btn(): string { return '<a class="btn sm blue" href="' . e(url('report.php')) . '" target="_blank" rel="noopener">Create Report</a>'; }
function page_no(): int { return max(1, (int)($_GET['page'] ?? 1)); }
function kuota_tahun(): int { return (int)(get('tahun') ?: date('Y')); }
function tahun_select(int $t): string {
    $ys = array_column(all('SELECT DISTINCT YEAR(created_at) y FROM pesanan ORDER BY y DESC'), 'y') ?: [date('Y')];
    $o = ''; foreach ($ys as $y) $o .= '<option ' . ($y == $t ? 'selected' : '') . '>' . $y . '</option>';
    return '<form method="get" style="display:inline"><select name="tahun" onchange="this.form.submit()" aria-label="Tahun" style="width:auto">' . $o . '</select></form>';
}
/* Statistik bisnis untuk dashboard admin/owner. */
function bisnis(int $tahun): array {
    $ord = array_fill(0, 12, 0); $rev = array_fill(0, 12, 0);
    foreach (all("SELECT MONTH(created_at) m, COUNT(*) c, SUM(CASE WHEN status='selesai' THEN total ELSE 0 END) r FROM pesanan WHERE YEAR(created_at)=? GROUP BY m", [$tahun]) as $r) { $ord[$r['m'] - 1] = (int)$r['c']; $rev[$r['m'] - 1] = (int)$r['r']; }
    return [
        'orders' => $ord, 'rev' => $rev,
        'revenue' => (int)val("SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='selesai'"),
        'n_orders' => (int)val('SELECT COUNT(*) FROM pesanan'),
        'pelanggan' => (int)val("SELECT COUNT(*) FROM tb_user WHERE role IN ('pelanggan','pengguna')"),
        'tukang' => (int)val("SELECT COUNT(*) FROM tb_user WHERE role='tukang'"),
        'status' => all('SELECT status, COUNT(*) n FROM pesanan GROUP BY status'),
    ];
}
function orders_table(array $rows, bool $withMetode = false): string {
    $h = '<div class="tw"><table><tr><th>No</th><th>ID Order</th><th>Pelanggan</th><th>Layanan</th><th>Tanggal Order</th><th>Total</th><th>Status</th>' . ($withMetode ? '<th>Metode Pembayaran</th>' : '') . '</tr>';
    foreach ($rows as $i => $r) {
        $h .= '<tr><td>' . ($i + 1) . '</td><td><b>' . e($r['kode']) . '</b></td><td>' . e($r['nama_pemesan']) . '<br><small class="muted">' . e($r['telp']) . '</small></td><td>' . e($r['tipe_pekerjaan'] . ' ' . ($r['plafon'] ?? 'Plafon')) . '<br><small class="muted">' . e($r['jenis_bangunan']) . '</small></td><td>' . tgl($r['created_at']) . '<br><small class="muted">' . jam($r['created_at']) . '</small></td><td>' . rupiah($r['total']) . '</td><td>' . badge_o($r) . '</td>' . ($withMetode ? '<td>' . e(METODE[$r['metode']] ?? '-') . '</td>' : '') . '</tr>';
    }
    if (!$rows) $h .= '<tr><td colspan="8" class="muted">Belum ada pesanan.</td></tr>';
    return $h . '</table></div>';
}

function date_where(string $col, string $f): string {
    return match ($f) {
        '7' => " AND $col >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)", '30' => " AND $col >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)",
        'tahun' => " AND YEAR($col)=YEAR(CURDATE())", 'bulan' => " AND DATE_FORMAT($col,'%Y-%m')=DATE_FORMAT(CURDATE(),'%Y-%m')", default => '',
    };
}
function filters_html(string $placeholder = 'Cari pesanan, layanan atau alamat'): string {
    $st = get('status'); $d = get('tanggal'); $o = '<option value="">Semua Status</option>';
    foreach (STATUS as $k => [$l]) $o .= '<option value="' . $k . '" ' . ($st === $k ? 'selected' : '') . '>' . e($l) . '</option>';
    $dt = ''; foreach (['' => 'Semua Tanggal', '7' => '7 hari terakhir', '30' => '30 hari terakhir', 'tahun' => 'Tahun ini'] as $k => $l) $dt .= '<option value="' . $k . '" ' . ($d === (string)$k ? 'selected' : '') . '>' . $l . '</option>';
    return '<form class="filters" method="get"><input type="search" name="q" value="' . e(get('q')) . '" placeholder="' . e($placeholder) . '" aria-label="Cari"><select name="status" aria-label="Status">' . $o . '</select><select name="tanggal" aria-label="Tanggal">' . $dt . '</select><select name="urut" aria-label="Urutkan"><option value="">Terbaru</option><option value="terlama" ' . (get('urut') === 'terlama' ? 'selected' : '') . '>Terlama</option></select><button class="btn sm">Filter</button></form>';
}
function like_params(string $q, int $n): array { return array_fill(0, $n, '%' . addcslashes($q, '%_') . '%'); }

/* Halaman profil untuk semua peran: menangani POST lalu menampilkan form. */
function profile_page(array $u): void {
    csrf_check(); $role = $u['role'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (post('aksi') === 'profil') {
            $nama = post('nama'); $email = strtolower(post('email')); $telp = post('telp');
            if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Nama dan email yang valid wajib diisi.', 'err');
            elseif (!nama_kapital_ok($nama)) flash('Nama hanya boleh huruf (tanpa angka/simbol) dengan huruf awal kapital di setiap kata.', 'err');
            elseif ($telp !== '' && !preg_match('/^[0-9+\-\s()]{8,20}$/', $telp)) flash('Format nomor telepon tidak valid.', 'err');
            elseif (val('SELECT 1 FROM tb_user WHERE email=? AND id<>?', [$email, $u['id']])) flash('Email sudah dipakai akun lain.', 'err');
            else {
                $jk = in_array(post('jenis_kelamin'), ['Laki-Laki', 'Perempuan'], true) ? post('jenis_kelamin') : null;
                $tl = preg_match('/^\d{4}-\d{2}-\d{2}$/', post('tanggal_lahir')) ? post('tanggal_lahir') : null;
                q('UPDATE tb_user SET nama=?,email=?,no_telepon=?,alamat=? WHERE id=?',
                    [$nama, $email, $telp, post('alamat') ?: $u['alamat'], $u['id']]);
                if ($role === 'tukang') {
                    $curTp = one('SELECT foto_toko, foto_tukang FROM tukang_profiles WHERE user_id=?', [$u['id']]);
                    $fotoTokoPath = (string)($curTp['foto_toko'] ?? 'uploads/toko/default_toko.jpg');
                    $fotoTukangPath = (string)($curTp['foto_tukang'] ?? 'uploads/toko/default_tukang.jpg');
                    if (!empty($_FILES['foto_toko']['name'])) {
                        $upToko = unggah_foto_toko('foto_toko', 'toko_' . (int)$u['id']);
                        if (isset($upToko['err'])) { flash($upToko['err'], 'err'); redirect($role . '/profile.php'); }
                        $fotoTokoPath = $upToko['path'];
                    }
                    if (!empty($_FILES['foto_tukang']['name'])) {
                        $upTukang = unggah_foto_toko('foto_tukang', 'tukang_' . (int)$u['id']);
                        if (isset($upTukang['err'])) { flash($upTukang['err'], 'err'); redirect($role . '/profile.php'); }
                        $fotoTukangPath = $upTukang['path'];
                    }
                    q('UPDATE tukang_profiles SET nama_toko=?, deskripsi_toko=?, nama_tukang_lapangan=?, spesialisasi=?, pengalaman=?, lokasi=?, nik_pemilik=?, alamat_pemilik=?, foto_toko=?, foto_tukang=? WHERE user_id=?', [
                        post('nama_toko') ?: $nama, post('deskripsi_toko'), post('nama_tukang_lapangan'),
                        post('spesialisasi') ?: 'Pemasangan & Renovasi Plafon', min(60, max(0, (int)post('pengalaman'))),
                        post('lokasi') ?: 'Palembang', post('nik_pemilik'), post('alamat_pemilik') ?: $u['alamat'],
                        $fotoTokoPath, $fotoTukangPath, $u['id']
                    ]);
                }
                flash('Profil berhasil disimpan.');
            }
        } elseif (post('aksi') === 'password') {
            $x = one('SELECT password FROM tb_user WHERE id=?', [$u['id']]);
            if (!check_pw((string)$_POST['lama'], $x['password'])) flash('Password lama salah.', 'err');
            elseif (!password_ok((string)$_POST['baru'])) flash('Password baru minimal 8 karakter, mengandung huruf dan angka.', 'err');
            elseif ($_POST['baru'] !== $_POST['ulang']) flash('Konfirmasi password baru tidak sama.', 'err');
            else { q('UPDATE tb_user SET password=? WHERE id=?', [password_hash((string)$_POST['baru'], PASSWORD_DEFAULT), $u['id']]); flash('Password berhasil diubah.'); }
        }
        redirect($role . '/profile.php');
    }
    $tp = $role === 'tukang' ? one('SELECT * FROM tukang_profiles WHERE user_id=?', [$u['id']]) : null;
    panel_top($u, 'Profile', 'profile');
    page_head('Profil Saya', 'Kelola informasi profil dan keamanan akun Anda'); ?>
    <?php if (in_array($role, ['admin', 'owner'], true)): $nm = (int)val('SELECT COUNT(*) FROM tb_user'); ?>
    <div class="panel" style="margin-bottom:20px"><div style="display:flex;gap:22px;align-items:center;flex-wrap:wrap">
      <div class="av" style="width:96px;height:96px;font-size:38px"><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></div>
      <div style="flex:1;min-width:200px"><h2 style="margin:0;font:800 28px Poppins"><?= e($u['nama']) ?></h2>
        <p style="margin:6px 0"><span class="badge info"><?= $role === 'owner' ? 'Owner' : 'Admin' ?></span> <span class="badge ok">Verified</span></p>
        <small class="muted"><?= $role === 'owner' ? 'Owner utama website Tufon.com' : 'Product Administrator' ?></small></div>
      <div><small class="muted">Media sosial</small><br><a href="https://wa.me/<?= WA_NUMBER ?>" target="_blank" rel="noopener" aria-label="WhatsApp">💬 WhatsApp</a> &nbsp; <span>📷 Instagram</span> &nbsp; <span>f Facebook (@tufon gg)</span></div></div>
      <div class="grid2e grid2" style="margin:20px 0 0"><div><h3>Tentang Saya</h3><p class="muted"><?= e($u['bio'] ?: ($role === 'owner' ? 'Saya merupakan Owner sekaligus pengelola utama website Tufon.com. Saya bertanggung jawab dalam mengawasi operasional website, mengelola data pengguna, memantau pesanan, serta memastikan setiap layanan berjalan dengan baik.' : 'Fokus pada alur kerja admin yang bersih, sistem UI yang dapat digunakan ulang, dan operasional yang andal.')) ?></p></div>
      <div><h3>Informasi Kontak</h3><div class="lbl"><span>Nama</span><b><?= e($u['nama']) ?></b></div><div class="lbl"><span>Jabatan</span><b><?= $role === 'owner' ? 'Owner' : 'Product Administrator' ?></b></div><div class="lbl"><span>Email</span><b><?= e($u['email']) ?></b></div><div class="lbl"><span>No. WhatsApp</span><b><?= e($u['telp']) ?></b></div><div class="lbl"><span>Alamat</span><b><?= e($u['alamat']) ?></b></div>
        <?php if ($role === 'admin'): ?><div class="lbl"><span>Department</span><b>Product Ops</b></div><div class="lbl"><span>Time Zone</span><b>WIB GMT+7</b></div><?php endif ?><div class="lbl"><span>Status</span><b>Aktif</b></div></div></div>
      <div class="strip" style="margin-top:16px"><div><span class="muted">Total User</span><b><?= $nm ?></b></div><div><span class="muted"><?= $role === 'owner' ? 'Laporan dibuat' : 'Pesanan ditangani' ?></span><b><?= $role === 'owner' ? (int)val('SELECT COUNT(*) FROM laporan WHERE owner_id=?', [$u['id']]) : (int)val('SELECT COUNT(*) FROM pesanan WHERE status<>?', ['menunggu']) ?></b></div><div><span class="muted">Login terakhir</span><b><?= ($u['last_login'] ?? null) ? tgl($u['last_login']) . ' ' . jam($u['last_login']) : 'Hari ini' ?></b></div></div></div>
    <?php endif ?>
    <?php if ($role === 'tukang' && $tp && (!$tp['verified'] || (int)$tp['pengalaman'] === 0)): ?><div class="flash err" style="margin:0 0 20px">Lengkapi profil toko Anda dan tunggu verifikasi admin agar toko Anda tampil di daftar pilihan pembeli.</div><?php endif ?>
    <div class="grid2e grid2">
      <form class="panel" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="aksi" value="profil"><h3>Informasi Profil</h3><div class="av" style="width:72px;height:72px;font-size:28px;margin:0 0 6px"><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></div>
        <label for="nama">Nama Lengkap</label><input id="nama" name="nama" value="<?= e($u['nama']) ?>" required>
        <label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($u['email']) ?>" required>
        <label for="telp">No. Telepon</label><input id="telp" name="telp" value="<?= e($u['telp']) ?>">
        <label for="alamat">Alamat Lengkap</label><textarea id="alamat" name="alamat" style="min-height:70px"><?= e($u['alamat']) ?></textarea>
        <?php if ($role === 'pelanggan'): ?><div class="row"><div><label for="jk">Jenis Kelamin</label><select id="jk" name="jenis_kelamin"><?php foreach (['Laki-Laki', 'Perempuan'] as $j): ?><option <?= $u['jenis_kelamin'] === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach ?></select></div>
          <div><label for="tl">Tanggal Lahir</label><input id="tl" type="date" name="tanggal_lahir" value="<?= e($u['tanggal_lahir']) ?>"></div></div><?php endif ?>
        <?php if ($tp): ?>
          <label for="nik_pemilik">NIK / No. KTP Pemilik</label><input id="nik_pemilik" name="nik_pemilik" value="<?= e($tp['nik_pemilik'] ?? '') ?>" maxlength="25">
          <label for="alamat_pemilik">Alamat Domisili Pemilik</label><input id="alamat_pemilik" name="alamat_pemilik" value="<?= e($tp['alamat_pemilik'] ?? $u['alamat']) ?>">
          <label for="ntk">Nama Toko Plafon</label><input id="ntk" name="nama_toko" value="<?= e($tp['nama_toko'] ?: $u['nama']) ?>" required>
          <label for="ntl">Nama Tim / Tukang Lapangan Toko</label><input id="ntl" name="nama_tukang_lapangan" value="<?= e($tp['nama_tukang_lapangan'] ?? '') ?>" placeholder="mis. Pak Hendra & Tim">
          <div class="row"><div><label for="sp">Spesialisasi Toko</label><select id="sp" name="spesialisasi"><?php foreach (['Pemasangan Plafon', 'Renovasi Plafon', 'Pemasangan & Renovasi Plafon', 'Spesialis Plafon PVC', 'Spesialis Plafon Gypsum'] as $s): ?><option <?= $tp['spesialisasi'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></div>
          <div><label for="pg">Pengalaman Toko (tahun)</label><input id="pg" type="number" min="0" max="60" name="pengalaman" value="<?= (int)$tp['pengalaman'] ?>"></div></div>
          <label for="lk">Area / Lokasi Layanan Toko</label><input id="lk" name="lokasi" value="<?= e($tp['lokasi']) ?>">
          <label for="dtk">Deskripsi Toko</label><textarea id="dtk" name="deskripsi_toko" style="min-height:70px"><?= e($tp['deskripsi_toko'] ?? '') ?></textarea>
          <div class="row">
            <div>
              <label for="foto_toko">Foto Toko (JPG/PNG/WEBP)</label>
              <input id="foto_toko" type="file" name="foto_toko" accept="image/jpeg,image/png,image/webp">
              <?php if (!empty($tp['foto_toko'])): ?><img src="<?= e(url($tp['foto_toko'])) ?>" alt="Foto Toko" style="width:100%;max-height:110px;object-fit:cover;border-radius:8px;margin-top:6px;border:1px solid var(--line)"><?php endif ?>
            </div>
            <div>
              <label for="foto_tukang">Foto Tukang (JPG/PNG/WEBP)</label>
              <input id="foto_tukang" type="file" name="foto_tukang" accept="image/jpeg,image/png,image/webp">
              <?php if (!empty($tp['foto_tukang'])): ?><img src="<?= e(url($tp['foto_tukang'])) ?>" alt="Foto Tukang" style="width:100%;max-height:110px;object-fit:cover;border-radius:8px;margin-top:6px;border:1px solid var(--line)"><?php endif ?>
            </div>
          </div>
        <?php endif ?>
        <?php if (in_array($role, ['admin', 'owner'], true)): ?><label for="bio">Bio</label><textarea id="bio" name="bio"><?= e($u['bio']) ?></textarea><?php endif ?>
        <p><button class="btn sm blue">Simpan Perubahan</button></p></form>
      <form class="panel" method="post" autocomplete="off"><?= csrf_field() ?><input type="hidden" name="aksi" value="password"><h3>Keamanan Akun</h3>
        <p class="muted sm">Untuk menjaga keamanan akun, ubah password secara berkala (minimal 8 karakter, huruf dan angka).</p>
        <label for="lama">Password lama</label><input id="lama" type="password" name="lama" required autocomplete="current-password">
        <label for="baru">Password baru</label><input id="baru" type="password" name="baru" required autocomplete="new-password">
        <label for="ulang">Ulangi password baru</label><input id="ulang" type="password" name="ulang" required autocomplete="new-password">
        <p><button class="btn sm blue">Ubah Password</button></p>
        <?php $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? ''); $br = preg_match('/(Edg|Chrome|Firefox|Safari|OPR)/', $ua, $m) ? ['Edg' => 'Edge', 'OPR' => 'Opera'][$m[1]] ?? $m[1] : 'Browser'; $os = preg_match('/(Windows|Android|iPhone|iPad|Mac OS|Linux)/', $ua, $m2) ? $m2[1] : 'Perangkat'; ?>
        <div class="lbl"><span><b>Verifikasi Dua Langkah</b><br><small>Tambahan lapisan keamanan ekstra pada akun Anda</small></span><span class="badge bad">Nonaktif</span></div>
        <div class="lbl"><span><b>Perangkat Terdaftar</b><br><small>Perangkat yang sedang mengakses akun Anda</small></span><span><?= e($br . ' • ' . $os) ?><br><small>IP <?= e($_SERVER['REMOTE_ADDR'] ?? '-') ?></small></span></div>
        <?php if ($role === 'tukang'): ?>
        <div class="lbl"><span><b>Verifikasi Akun</b><br><small><?= !empty($tp['verified']) ? 'Akun Anda sudah terverifikasi. Terima kasih telah melengkapi data yang diperlukan.' : 'Menunggu verifikasi admin.' ?></small></span><span class="badge <?= !empty($tp['verified']) ? 'ok' : 'warn' ?>"><?= !empty($tp['verified']) ? 'Terverifikasi' : 'Menunggu' ?></span></div>
        <div class="lbl"><span><b>Notifikasi</b><br><small>Atur preferensi notifikasi pesanan dan informasi penting lainnya.</small></span><a href="<?= url('notifikasi.php') ?>">Buka ›</a></div>
        <div class="lbl"><span><b>Keluar akun</b><br><small>Keluar dari akun Anda saat ini.</small></span><a href="<?= url('logout.php') ?>" style="color:var(--bad)">Keluar ›</a></div>
        <?php endif ?>
      </form>
    </div>
    <div class="panel"><h3>Informasi Akun</h3><div class="strip">
      <div><span class="muted">ID <?= $role === 'tukang' ? 'Toko' : ucfirst($role) ?></span><b><?= e($u['kode']) ?></b></div>
      <div><span class="muted">Bergabung Sejak</span><b><?= tgl($u['created_at']) ?></b></div>
      <div><span class="muted">Status Akun</span><b><?= $u['status'] === 'active' ? 'Aktif' : e($u['status']) ?></b></div>
      <div><span class="muted">Terakhir Login</span><b><?= ($u['last_login'] ?? null) ? tgl($u['last_login']) . ' ' . jam($u['last_login']) : '-' ?></b></div>
      <?php if ($role === 'pelanggan'): ?>
        <div><span class="muted">Total Pesanan</span><b><?= (int)val('SELECT COUNT(*) FROM pesanan WHERE pelanggan_id=?', [$u['id']]) ?> Pesanan</b></div>
        <div><span class="muted">Total Pengeluaran</span><b><?= rupiah(val("SELECT COALESCE(SUM(total),0) FROM pesanan WHERE pelanggan_id=? AND status='selesai'", [$u['id']])) ?></b></div>
      <?php elseif ($tp): $r = rating_tukang((int)$u['id']); ?>
        <div><span class="muted">Verifikasi</span><b><?= $tp['verified'] ? 'Terverifikasi' : 'Menunggu verifikasi admin' ?></b></div>
        <div><span class="muted">Rating</span><b><?= $r['avg'] ?: '-' ?> / 5 (<?= $r['n'] ?> ulasan)</b><a href="#ulasan">Lihat ulasan</a></div>
        <div><span class="muted">Total Pekerjaan</span><b><?= (int)val("SELECT COUNT(*) FROM pesanan WHERE tukang_id=? AND status='selesai'", [$u['id']]) ?> pekerjaan</b><a href="<?= url('tukang/pesanan-masuk.php?status=selesai') ?>">Lihat Riwayat</a></div>
      <?php elseif ($role === 'owner'): ?>
        <div><span class="muted">Total User</span><b><?= (int)val('SELECT COUNT(*) FROM tb_user') ?></b></div>
        <div><span class="muted">Laporan dibuat</span><b><?= (int)val('SELECT COUNT(*) FROM laporan WHERE owner_id=?', [$u['id']]) ?></b></div>
      <?php endif ?></div></div>
    <?php if ($tp): $rv = all('SELECT ul.*, c.nama FROM ulasan ul JOIN tb_user c ON c.id=ul.pelanggan_id WHERE tukang_id=? ORDER BY ul.created_at DESC LIMIT 5', [$u['id']]); ?>
      <div class="panel" id="ulasan" style="margin-top:20px"><h3>Ulasan Terbaru</h3><?php foreach ($rv as $x): ?><div class="item"><div class="t"><b><?= e($x['nama']) ?> <span class="stars"><?= str_repeat('★', (int)$x['rating']) ?></span></b><span class="muted"><?= e($x['komentar']) ?></span></div><small class="muted"><?= tgl($x['created_at']) ?></small></div><?php endforeach; if (!$rv) echo '<p class="muted">Belum ada ulasan.</p>'; ?></div>
    <?php endif;
    panel_bottom();
}

function growth_txt($cur, $prev, string $label = 'dari bulan lalu'): string {
    if (!$prev) return $cur ? 'Baru bulan ini' : 'Belum ada data';
    $g = ($cur - $prev) / $prev * 100; return ($g >= 0 ? '+' : '') . number_format($g, 1, ',', '.') . '% ' . $label;
}
function bulan_banding(): array {
    $f = fn($off) => one("SELECT COUNT(*) c, COALESCE(SUM(CASE WHEN status='selesai' THEN total END),0) r FROM pesanan WHERE DATE_FORMAT(created_at,'%Y-%m')=DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL $off MONTH),'%Y-%m')");
    return [$f(0), $f(1)];
}

/* Manajemen pengguna (admin: pelanggan & tukang; owner: semua peran). */
function users_manage(array $u, array $roles, string $title, string $nav): void {
    csrf_check();
    $isTokoPage = ($roles === ['tukang']);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $aksi = post('aksi');
        if ($aksi === 'acc_toko') {
            $tid = (int)post('id');
            $toko = one("SELECT u.id, u.nama, COALESCE(NULLIF(tp.nama_toko,''), u.nama) AS nama_toko FROM tb_user u JOIN tukang_profiles tp ON tp.user_id=u.id WHERE u.id=? AND u.role='tukang'", [$tid]);
            if ($toko) {
                q('UPDATE tukang_profiles SET verified=1 WHERE user_id=?', [$tid]);
                notify($tid, 'Pendaftaran toko di-ACC admin', 'Selamat! Toko "' . $toko['nama_toko'] . '" telah di-ACC admin dan kini tampil di daftar toko pembeli.');
                flash('Toko "' . $toko['nama_toko'] . '" berhasil di-ACC dan aktif di marketplace.');
            } else {
                flash('Akun toko tidak ditemukan.', 'err');
            }
            redirect('admin/kelola-tukang.php');
        } elseif ($aksi === 'tolak_toko') {
            $tid = (int)post('id');
            $alasan = cut(post('alasan_tolak'), 200) ?: 'Data toko/pemilik belum sesuai ketentuan verifikasi.';
            $toko = one("SELECT u.id, u.nama, COALESCE(NULLIF(tp.nama_toko,''), u.nama) AS nama_toko FROM tb_user u JOIN tukang_profiles tp ON tp.user_id=u.id WHERE u.id=? AND u.role='tukang'", [$tid]);
            if ($toko) {
                q('UPDATE tukang_profiles SET verified=0 WHERE user_id=?', [$tid]);
                notify($tid, 'Status verifikasi toko ditolak / ditangguhkan', 'Pengajuan toko "' . $toko['nama_toko'] . '" ditolak admin. Catatan: ' . $alasan);
                flash('Toko "' . $toko['nama_toko'] . '" ditolak / status verifikasinya dinonaktifkan.');
            } else {
                flash('Akun toko tidak ditemukan.', 'err');
            }
            redirect('admin/kelola-tukang.php');
        } elseif ($aksi === 'tambah') {
            $nama = post('nama'); $email = strtolower(post('email')); $pw = (string)($_POST['password'] ?? ''); $role = in_array(post('role'), $roles, true) ? post('role') : $roles[0];
            if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !password_ok($pw)) flash('Nama, email valid, dan password (>=8 karakter, huruf+angka) wajib diisi.', 'err');
            elseif (!nama_kapital_ok($nama)) flash('Nama hanya boleh huruf (tanpa angka/simbol) dengan huruf awal kapital di setiap kata.', 'err');
            elseif (val('SELECT 1 FROM tb_user WHERE email=?', [$email])) flash('Email sudah terdaftar.', 'err');
            else {
                $newId = create_user([
                    'nama' => $nama,
                    'email' => $email,
                    'telp' => post('telp'),
                    'alamat' => post('alamat') ?: 'Palembang, Sumatera Selatan',
                    'password' => $pw,
                    'role' => $role,
                    'nama_toko' => post('nama_toko') ?: $nama,
                    'nik_pemilik' => post('nik_pemilik'),
                    'alamat_pemilik' => post('alamat_pemilik') ?: (post('alamat') ?: 'Palembang'),
                    'nama_tukang_lapangan' => post('nama_tukang_lapangan'),
                    'spesialisasi' => post('spesialisasi') ?: 'Pemasangan & Renovasi Plafon',
                    'lokasi' => post('lokasi') ?: 'Palembang',
                    'verified' => ($role === 'tukang') ? 1 : 0,
                ]);
                if ($role === 'tukang' && $newId > 0) notify($newId, 'Akun toko aktif', 'Akun toko Anda telah dibuat dan di-ACC oleh admin.');
                flash('Akun baru berhasil ditambahkan.');
            }
        } elseif ($aksi === 'hapus') {
            $id = (int)post('id');
            if ($id === (int)$u['id']) flash('Tidak bisa menghapus akun sendiri.', 'err');
            else {
                try { q('DELETE FROM tb_user WHERE id=?', [$id]); flash('Pengguna berhasil dihapus.'); }
                catch (Throwable $e) { flash('Pengguna tidak bisa dihapus karena memiliki riwayat transaksi.', 'err'); }
            }
        }
        redirect($isTokoPage ? 'admin/kelola-tukang.php' : 'owner/kelola-users.php');
    }

    $verFilter = get('verifikasi');
    $qStr = get('q');
    $in = implode(',', array_fill(0, count($roles), '?'));
    $where = "WHERE u.role IN ($in)";
    $params = $roles;
    if ($isTokoPage) {
        if ($verFilter === 'menunggu') $where .= " AND COALESCE(tp.verified,0) = 0";
        elseif ($verFilter === 'acc') $where .= " AND COALESCE(tp.verified,0) = 1";
    }
    if ($qStr !== '') {
        $where .= " AND (u.nama LIKE ? OR u.email LIKE ? OR u.no_telepon LIKE ? OR COALESCE(tp.nama_toko,'') LIKE ? OR COALESCE(tp.nik_pemilik,'') LIKE ? OR COALESCE(tp.lokasi,'') LIKE ?)";
        $params = array_merge($params, like_params($qStr, 6));
    }
    $rows = all("SELECT u.*, tp.nama_toko, tp.deskripsi_toko, tp.nama_tukang_lapangan, tp.spesialisasi, tp.pengalaman, tp.verified, tp.saldo, tp.lokasi, tp.nik_pemilik, tp.alamat_pemilik, tp.foto_toko, tp.foto_tukang, tp.promo_jasa_persen, tp.promo_jasa_judul
                 FROM tb_user u
                 LEFT JOIN tukang_profiles tp ON tp.user_id=u.id
                 $where ORDER BY COALESCE(tp.verified,1) ASC, u.id DESC", $params);

    panel_top($u, $title, $nav);
    page_head($title, $isTokoPage ? 'Periksa data diri pemilik, data toko, foto toko & foto tukang, lalu klik ACC untuk mengaktifkan toko baru.' : 'Kelola data pengguna sistem Tufon.com.');

    if ($isTokoPage):
        $menungguCount = (int)val("SELECT COUNT(*) FROM tb_user u JOIN tukang_profiles tp ON tp.user_id=u.id WHERE u.role='tukang' AND tp.verified=0");
        $accCount = (int)val("SELECT COUNT(*) FROM tb_user u JOIN tukang_profiles tp ON tp.user_id=u.id WHERE u.role='tukang' AND tp.verified=1");
    ?>
      <div class="stat4" style="margin-bottom:18px">
        <?= stat_card('Total Toko Terdaftar', $menungguCount + $accCount, 'Semua mitra toko') ?>
        <?= stat_card('Menunggu ACC Admin', $menungguCount, 'Perlu persetujuan', 'o') ?>
        <?= stat_card('Sudah Di-ACC', $accCount, 'Aktif di marketplace', 'g') ?>
        <?= stat_card('Status Filter', $verFilter === 'menunggu' ? 'Menunggu ACC' : ($verFilter === 'acc' ? 'Terverifikasi' : 'Semua'), 'Tampilan saat ini') ?>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
        <a class="btn sm <?= $verFilter === '' ? 'blue' : 'ghost' ?>" href="?<?= e(http_build_query(['q' => $qStr])) ?>">Semua Toko (<?= $menungguCount + $accCount ?>)</a>
        <a class="btn sm <?= $verFilter === 'menunggu' ? 'blue' : 'ghost' ?>" href="?<?= e(http_build_query(['verifikasi' => 'menunggu', 'q' => $qStr])) ?>">Menunggu ACC (<?= $menungguCount ?>)</a>
        <a class="btn sm <?= $verFilter === 'acc' ? 'blue' : 'ghost' ?>" href="?<?= e(http_build_query(['verifikasi' => 'acc', 'q' => $qStr])) ?>">Sudah Di-ACC (<?= $accCount ?>)</a>
      </div>
    <?php endif ?>

    <form class="filters" method="get" style="margin-bottom:16px">
      <?php if ($isTokoPage && $verFilter !== ''): ?><input type="hidden" name="verifikasi" value="<?= e($verFilter) ?>"><?php endif ?>
      <input type="search" name="q" value="<?= e($qStr) ?>" placeholder="Cari nama pemilik, nama toko, NIK, email, atau lokasi">
      <button class="btn sm">Cari</button>
    </form>

    <div class="panel" style="margin-bottom:20px">
      <h3>Daftar <?= e($title) ?></h3>
      <div class="tw">
        <table>
          <tr>
            <th>No</th>
            <?php if ($isTokoPage): ?>
              <th>Data Diri Pemilik</th>
              <th>Data Toko & Promo</th>
              <th>Foto Toko & Tukang</th>
              <th>Status ACC</th>
              <th>Aksi ACC / Tolak</th>
            <?php else: ?>
              <th>Nama</th>
              <th>Email</th>
              <th>Telepon</th>
              <th>Role</th>
              <th>Alamat</th>
              <th>Aksi</th>
            <?php endif ?>
          </tr>
          <?php foreach ($rows as $i => $r):
            $ftToko = url(!empty($r['foto_toko']) && is_file(__DIR__ . '/../' . $r['foto_toko']) ? $r['foto_toko'] : 'uploads/toko/default_toko.jpg');
            $ftTukang = url(!empty($r['foto_tukang']) && is_file(__DIR__ . '/../' . $r['foto_tukang']) ? $r['foto_tukang'] : 'uploads/toko/default_tukang.jpg');
            $isAcc = (int)($r['verified'] ?? 0) === 1;
          ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <?php if ($isTokoPage): ?>
              <td style="min-width:190px">
                <b><?= e($r['nama']) ?></b><br>
                <small class="muted">NIK: <?= e($r['nik_pemilik'] ?: '-') ?></small><br>
                <small class="muted">📧 <?= e($r['email']) ?></small><br>
                <small class="muted">☎ <?= e($r['no_telepon']) ?></small><br>
                <small class="muted">🏠 <?= e($r['alamat_pemilik'] ?: $r['alamat']) ?></small>
              </td>
              <td style="min-width:210px">
                <b>🏪 <?= e($r['nama_toko'] ?: $r['nama']) ?></b><br>
                <small class="muted">Layanan: <?= e($r['spesialisasi'] ?: 'Pemasangan & Renovasi Plafon') ?></small><br>
                <small class="muted">🛠 Tukang: <?= e($r['nama_tukang_lapangan'] ?: '-') ?> (<?= (int)($r['pengalaman'] ?? 0) ?> thn)</small><br>
                <small class="muted">📍 <?= e($r['lokasi'] ?: $r['alamat']) ?></small>
                <?php if (!empty($r['deskripsi_toko'])): ?><br><small class="muted"><?= e(cut($r['deskripsi_toko'], 90)) ?></small><?php endif ?>
                <?php if ((int)($r['promo_jasa_persen'] ?? 0) > 0): ?><br><span class="badge info">Promo Jasa <?= (int)$r['promo_jasa_persen'] ?>%</span><?php endif ?>
              </td>
              <td style="min-width:170px">
                <div style="display:flex;gap:8px;align-items:center">
                  <div style="text-align:center">
                    <img src="<?= e($ftToko) ?>" alt="Foto Toko" style="width:68px;height:52px;object-fit:cover;border-radius:6px;border:1px solid var(--line);display:block">
                    <small class="muted">Toko</small>
                  </div>
                  <div style="text-align:center">
                    <img src="<?= e($ftTukang) ?>" alt="Foto Tukang" style="width:68px;height:52px;object-fit:cover;border-radius:6px;border:1px solid var(--line);display:block">
                    <small class="muted">Tukang</small>
                  </div>
                </div>
              </td>
              <td>
                <?php if ($isAcc): ?>
                  <span class="badge ok">Sudah Di-ACC</span>
                <?php else: ?>
                  <span class="badge warn">Menunggu ACC</span>
                <?php endif ?>
              </td>
              <td style="min-width:190px">
                <div style="display:flex;flex-direction:column;gap:6px">
                  <?php if (!$isAcc): ?>
                    <form method="post" style="margin:0"><?= csrf_field() ?>
                      <input type="hidden" name="aksi" value="acc_toko">
                      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                      <button class="btn sm blue" style="width:100%">✓ ACC Toko</button>
                    </form>
                  <?php endif ?>
                  <form method="post" style="margin:0;display:flex;gap:4px"><?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="tolak_toko">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <input type="text" name="alasan_tolak" placeholder="Alasan tolak (opsional)" style="padding:5px 8px;font-size:12px;width:120px">
                    <button class="btn sm ghost" style="color:var(--bad);border-color:var(--bad)"><?= $isAcc ? 'Batalkan ACC' : 'Tolak' ?></button>
                  </form>
                  <?php if ((int)$r['id'] !== (int)$u['id']): ?>
                    <form method="post" style="margin:0" onsubmit="return confirm('Hapus akun toko ini?')"><?= csrf_field() ?>
                      <input type="hidden" name="aksi" value="hapus">
                      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                      <button class="btn sm ghost" style="width:100%">Hapus Akun</button>
                    </form>
                  <?php endif ?>
                </div>
              </td>
            <?php else: ?>
              <td><b><?= e($r['nama']) ?></b></td>
              <td><?= e($r['email']) ?></td>
              <td><?= e($r['no_telepon']) ?></td>
              <td><span class="badge info"><?= e($r['role']) ?></span></td>
              <td><?= e($r['alamat']) ?></td>
              <td>
                <?php if ((int)$r['id'] !== (int)$u['id']): ?>
                  <form method="post" style="display:inline" onsubmit="return confirm('Hapus pengguna ini?')"><?= csrf_field() ?>
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="btn sm ghost" style="color:var(--bad);border-color:var(--bad)">Hapus</button>
                  </form>
                <?php else: ?>
                  <span class="muted sm">Akun aktif</span>
                <?php endif ?>
              </td>
            <?php endif ?>
          </tr>
          <?php endforeach ?>
          <?php if (!$rows): ?>
            <tr><td colspan="6" class="muted">Tidak ada data yang cocok.</td></tr>
          <?php endif ?>
        </table>
      </div>
    </div>

    <form class="panel" method="post"><?= csrf_field() ?>
      <input type="hidden" name="aksi" value="tambah">
      <h3>Tambah <?= $isTokoPage ? 'Mitra Toko (Langsung Di-ACC)' : 'Pengguna Baru' ?></h3>
      <div class="row">
        <div><label for="um_nama">Nama Lengkap Pemilik</label><input id="um_nama" name="nama" pattern="^[A-Z][a-z]+( [A-Z][a-z]+)*$" required></div>
        <div><label for="um_email">Email</label><input id="um_email" type="email" name="email" required></div>
      </div>
      <div class="row">
        <div><label for="um_pw">Password (min. 8 char, huruf & angka)</label><input id="um_pw" type="password" name="password" required></div>
        <div><label for="um_telp">No. Telepon</label><input id="um_telp" name="telp" required></div>
      </div>
      <?php if ($isTokoPage): ?>
        <input type="hidden" name="role" value="tukang">
        <div class="row">
          <div><label for="um_nt">Nama Toko</label><input id="um_nt" name="nama_toko" pattern="^[A-Z][a-z]+( [A-Z][a-z]+)*$" required></div>
          <div><label for="um_nik">NIK Pemilik</label><input id="um_nik" name="nik_pemilik" maxlength="25"></div>
        </div>
        <div class="row">
          <div><label for="um_sp">Spesialisasi</label><select id="um_sp" name="spesialisasi"><option>Pemasangan Plafon</option><option>Renovasi Plafon</option><option>Pemasangan & Renovasi Plafon</option></select></div>
          <div><label for="um_lok">Area Layanan</label><input id="um_lok" name="lokasi" value="Palembang"></div>
        </div>
        <label for="um_ap">Alamat Domisili Pemilik</label><input id="um_ap" name="alamat_pemilik">
      <?php else: ?>
        <div><label for="um_role">Role</label><select id="um_role" name="role"><?php foreach ($roles as $rl): ?><option value="<?= e($rl) ?>"><?= e($rl) ?></option><?php endforeach ?></select></div>
      <?php endif ?>
      <label for="um_alm">Alamat</label><input id="um_alm" name="alamat" value="Palembang, Sumatera Selatan">
      <p><button class="btn sm blue">Simpan</button></p>
    </form>
    <?php panel_bottom();
}
