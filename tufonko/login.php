<?php
require __DIR__ . '/config.php';
csrf_check();
if (user()) redirect(in_array(user()['role'], ['pelanggan', 'pengguna'], true) ? 'index.php' : home_for(user()['role']));
$mode = get('mode') === 'daftar' ? 'daftar' : 'login';
$err = null;
$old = ['nama' => '', 'email' => '', 'telp' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = post('mode') === 'daftar' ? 'daftar' : 'login';
    $email = strtolower(post('email')); $pw = (string)($_POST['password'] ?? '');
    $old = [
        'nama' => post('nama'),
        'email' => $email,
        'telp' => post('telp'),
    ];
    if ($mode === 'login') {
        $_SESSION['try'] = $_SESSION['try'] ?? [0, time()];
        if ($_SESSION['try'][0] >= 5 && time() - $_SESSION['try'][1] < 60) $err = 'Terlalu banyak percobaan. Tunggu 1 menit.';
        else {
            if (time() - $_SESSION['try'][1] >= 60) $_SESSION['try'] = [0, time()];
            $x = one('SELECT * FROM tb_user WHERE email=?', [$email]);
            if (!$x || !check_pw($pw, $x['password'])) { $_SESSION['try'][0]++; $_SESSION['try'][1] = time(); $err = 'Email atau password salah.'; }
            elseif ($x['role'] === 'tukang') {
                $err = 'Akun toko silakan masuk melalui halaman Login Toko.';
            } else {
                session_regenerate_id(true); $_SESSION['uid'] = (int)$x['id']; unset($_SESSION['try']);
                $next = $_SESSION['next'] ?? ''; unset($_SESSION['next']);
                if (!in_array($x['role'], ['pelanggan', 'pengguna'], true)) redirect(home_for($x['role']));
                if ($next && str_starts_with($next, BASE_URL . '/') && !str_contains($next, '//') && !str_contains($next, 'login')) redirect($next);
                redirect('index.php');
            }
        }
    } else {
        if ($old['nama'] === '') $err = 'Nama wajib diisi.';
        elseif (!nama_kapital_ok($old['nama'])) $err = 'Nama hanya boleh berisi huruf (tanpa angka atau simbol) dengan huruf awal kapital di setiap kata (contoh: Budi Santoso).';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Format email tidak valid.';
        elseif ($old['telp'] !== '' && !preg_match('/^[0-9+\-\s()]{8,20}$/', $old['telp'])) $err = 'Format nomor telepon tidak valid.';
        elseif (!password_ok($pw)) $err = 'Password minimal 8 karakter dan mengandung huruf serta angka.';
        elseif ($pw !== (string)($_POST['password2'] ?? '')) $err = 'Konfirmasi password tidak sama.';
        elseif (val('SELECT 1 FROM tb_user WHERE email=?', [$email])) $err = 'Email sudah terdaftar. Silakan login.';
        else {
            $id = create_user(['nama' => $old['nama'], 'email' => $email, 'telp' => $old['telp'], 'password' => $pw, 'role' => 'pengguna']);
            session_regenerate_id(true); $_SESSION['uid'] = $id; flash('Selamat datang di Tufon.com!');
            redirect('index.php');
        }
    }
}
$title = $mode === 'daftar' ? 'Daftar Pelanggan' : 'Login';
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $title ?> — Tufon.com</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Open+Sans:wght@700&family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>"><script src="<?= url('assets/js/app.js') ?>" defer></script></head>
<body><main class="auth">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <a href="<?= url('index.php') ?>" style="font:500 15px Montserrat;letter-spacing:.15em;color:var(--muted)">Home</a>
    <button type="button" class="ib" data-theme-toggle aria-label="Ganti tema" title="Mode Gelap / Terang">☾</button>
  </div>
  <h1>Selamat Datang</h1><p class="sub">TUFON.COM</p>
  <div class="tabs" style="display:flex">
    <a class="<?= $mode === 'login' ? 'on' : '' ?>" href="?mode=login">LOGIN</a>
    <a class="<?= $mode === 'daftar' ? 'on' : '' ?>" href="?mode=daftar">DAFTAR</a>
  </div>
  <?php if ($f = flash()): ?><div class="flash <?= e($f[1]) ?>" style="margin:0 0 10px"><?= e($f[0]) ?></div><?php endif ?>
  <?php if ($err): ?><div class="flash err" style="margin:0 0 10px" role="alert"><?= e($err) ?></div><?php endif ?>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="mode" value="<?= $mode ?>">
    <?php if ($mode === 'daftar'): ?>
      <label for="nama">NAMA LENGKAP</label><input id="nama" name="nama" value="<?= e($old['nama']) ?>" placeholder="Contoh: Budi Santoso" pattern="^[A-Z][a-z]+( [A-Z][a-z]+)*$" title="Hanya huruf tanpa angka/simbol, diawali huruf kapital di setiap kata" required maxlength="100">
      <label for="telp">NO. TELEPON</label><input id="telp" name="telp" value="<?= e($old['telp']) ?>" maxlength="20" inputmode="tel">
    <?php endif ?>
    <label for="email">EMAIL</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" placeholder="nama@contoh.com" required autocomplete="email">
    <label for="pw">PASSWORD</label><div class="pw"><input id="pw" type="password" name="password" required autocomplete="<?= $mode === 'daftar' ? 'new-password' : 'current-password' ?>"><button type="button" data-pw aria-label="Tampilkan password">👁</button></div>
    <?php if ($mode === 'daftar'): ?><label for="pw2">ULANGI PASSWORD</label><input id="pw2" type="password" name="password2" required autocomplete="new-password">
    <?php else: ?><div style="text-align:right"><a class="sm muted" href="https://wa.me/<?= WA_NUMBER ?>?text=<?= rawurlencode('Halo admin, saya lupa password akun Tufon.com saya.') ?>" target="_blank" rel="noopener">Lupa password?</a></div><?php endif ?>
    <button class="btn" style="width:100%;margin-top:18px;background:#555;border-color:#555"><?= $mode === 'daftar' ? 'DAFTAR' : 'LOGIN' ?></button>
  </form>
  <div class="or"><span>ATAU</span></div>
  <a class="btn ghost" style="width:100%;text-align:center;display:block" href="?mode=<?= $mode === 'login' ? 'daftar' : 'login' ?>"><?= $mode === 'login' ? 'DAFTAR AKUN BARU' : 'LOGIN' ?></a>
</main></body></html>
