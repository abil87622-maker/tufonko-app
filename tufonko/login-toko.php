<?php
require __DIR__ . '/config.php';
csrf_check();
if (user()) redirect(in_array(user()['role'], ['pelanggan', 'pengguna'], true) ? 'index.php' : home_for(user()['role']));
$mode = get('mode') === 'daftar' ? 'daftar' : 'login';
$err = null;
$old = [
    'nama' => '', 'nik_pemilik' => '', 'alamat_pemilik' => '',
    'nama_toko' => '', 'deskripsi_toko' => '', 'nama_tukang_lapangan' => '',
    'spesialisasi' => 'Pemasangan Plafon', 'pengalaman' => '1',
    'lokasi' => '', 'alamat' => '', 'email' => '', 'telp' => ''
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = post('mode') === 'daftar' ? 'daftar' : 'login';
    $email = strtolower(post('email')); $pw = (string)($_POST['password'] ?? '');
    $old = [
        'nama' => post('nama'),
        'nik_pemilik' => post('nik_pemilik'),
        'alamat_pemilik' => post('alamat_pemilik'),
        'nama_toko' => post('nama_toko'),
        'deskripsi_toko' => post('deskripsi_toko'),
        'nama_tukang_lapangan' => post('nama_tukang_lapangan'),
        'spesialisasi' => post('spesialisasi') ?: 'Pemasangan Plafon',
        'pengalaman' => post('pengalaman') ?: '1',
        'lokasi' => post('lokasi'),
        'alamat' => post('alamat'),
        'email' => $email,
        'telp' => post('telp'),
    ];
    if ($mode === 'login') {
        $_SESSION['try'] = $_SESSION['try'] ?? [0, time()];
        if ($_SESSION['try'][0] >= 5 && time() - $_SESSION['try'][1] < 60) $err = 'Terlalu banyak percobaan. Tunggu 1 menit.';
        else {
            if (time() - $_SESSION['try'][1] >= 60) $_SESSION['try'] = [0, time()];
            $x = one('SELECT * FROM tb_user WHERE email=?', [$email]);
            if (!$x || !check_pw($pw, $x['password'])) { $_SESSION['try'][0]++; $_SESSION['try'][1] = time(); $err = 'Email atau password toko salah.'; }
            elseif ($x['role'] !== 'tukang') {
                $err = 'Akun ini bukan akun Mitra Toko. Silakan masuk melalui halaman Login biasa.';
            } else {
                session_regenerate_id(true); $_SESSION['uid'] = (int)$x['id']; unset($_SESSION['try']);
                redirect('tukang/dashboard.php');
            }
        }
    } else {
        $nikClean = preg_replace('/\D/', '', $old['nik_pemilik']);
        $upToko = unggah_foto_toko('foto_toko', 'toko');
        $upTukang = unggah_foto_toko('foto_tukang', 'tukang');
        if ($old['nama'] === '' || $nikClean === '' || $old['alamat_pemilik'] === '') $err = 'Data diri pemilik (nama lengkap, NIK/KTP, dan alamat domisili) wajib diisi lengkap.';
        elseif (!nama_kapital_ok($old['nama'])) $err = 'Nama pemilik hanya boleh berisi huruf (tanpa angka/simbol) dengan huruf awal kapital di setiap kata (contoh: Budi Santoso).';
        elseif (strlen($nikClean) < 8 || strlen($nikClean) > 20) $err = 'NIK / No. KTP pemilik wajib diisi (8-20 digit angka).';
        elseif ($old['nama_toko'] === '' || $old['nama_tukang_lapangan'] === '' || $old['lokasi'] === '' || $old['alamat'] === '') $err = 'Data toko (nama toko, nama tim/tukang lapangan, area layanan, dan alamat toko) wajib diisi lengkap.';
        elseif (!nama_kapital_ok($old['nama_toko'])) $err = 'Nama toko hanya boleh berisi huruf (tanpa angka/simbol) dengan huruf awal kapital di setiap kata (contoh: Toko Plafon Jaya).';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Format email tidak valid.';
        elseif ($old['telp'] === '' || !preg_match('/^[0-9+\-\s()]{8,20}$/', $old['telp'])) $err = 'Nomor telepon / WhatsApp wajib diisi dan valid.';
        elseif (isset($upToko['err'])) $err = 'Foto Toko: ' . $upToko['err'];
        elseif (isset($upTukang['err'])) $err = 'Foto Tukang: ' . $upTukang['err'];
        elseif (!password_ok($pw)) $err = 'Password minimal 8 karakter dan mengandung huruf serta angka.';
        elseif ($pw !== (string)($_POST['password2'] ?? '')) $err = 'Konfirmasi password tidak sama.';
        elseif (val('SELECT 1 FROM tb_user WHERE email=?', [$email])) $err = 'Email sudah terdaftar. Silakan login.';
        else {
            $id = create_user([
                'nama' => $old['nama'],
                'nik_pemilik' => $nikClean,
                'alamat_pemilik' => $old['alamat_pemilik'],
                'nama_toko' => $old['nama_toko'],
                'deskripsi_toko' => $old['deskripsi_toko'],
                'nama_tukang_lapangan' => $old['nama_tukang_lapangan'],
                'spesialisasi' => $old['spesialisasi'],
                'pengalaman' => (int)$old['pengalaman'],
                'lokasi' => $old['lokasi'],
                'alamat' => $old['alamat'],
                'email' => $email,
                'telp' => $old['telp'],
                'password' => $pw,
                'role' => 'tukang',
                'foto_toko' => $upToko['path'],
                'foto_tukang' => $upTukang['path'],
                'verified' => 0,
            ]);
            foreach (all("SELECT id FROM tb_user WHERE role='admin'") as $a) {
                notify((int)$a['id'], 'Pengajuan ACC toko baru', "Toko {$old['nama_toko']} (Pemilik: {$old['nama']}) telah mengirim data lengkap & foto, menunggu ACC admin.");
            }
            session_regenerate_id(true); $_SESSION['uid'] = $id;
            flash('Pendaftaran toko berhasil dikirim! Data diri, data toko, foto toko, dan foto tukang Anda menunggu ACC dari admin.');
            redirect('tukang/dashboard.php');
        }
    }
}
$title = $mode === 'daftar' ? 'Daftar Mitra Toko' : 'Login Mitra Toko';
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $title ?> — Tufon.com</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Open+Sans:wght@700&family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>"><script src="<?= url('assets/js/app.js') ?>" defer></script></head>
<body><main class="auth" style="<?= $mode === 'daftar' ? 'max-width:560px' : '' ?>">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <a href="<?= url('index.php') ?>" style="font:500 15px Montserrat;letter-spacing:.15em;color:var(--muted)">Home</a>
    <button type="button" class="ib" data-theme-toggle aria-label="Ganti tema" title="Mode Gelap / Terang">☾</button>
  </div>
  <h1>Portal Mitra Toko</h1><p class="sub">TUFON.COM — KHUSUS MITRA TOKO</p>
  <div class="tabs" style="display:flex">
    <a class="<?= $mode === 'login' ? 'on' : '' ?>" href="?mode=login">LOGIN TOKO</a>
    <a class="<?= $mode === 'daftar' ? 'on' : '' ?>" href="?mode=daftar">DAFTAR TOKO</a>
  </div>
  <?php if ($f = flash()): ?><div class="flash <?= e($f[1]) ?>" style="margin:0 0 10px"><?= e($f[0]) ?></div><?php endif ?>
  <?php if ($err): ?><div class="flash err" style="margin:0 0 10px" role="alert"><?= e($err) ?></div><?php endif ?>
  <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="mode" value="<?= $mode ?>">
    <?php if ($mode === 'daftar'): ?>
      <div style="margin-top:12px;padding:12px;border:1px solid var(--line);border-radius:10px">
        <b style="display:block;margin-bottom:6px">1. Data Diri Pemilik Toko</b>
        <label for="nama" style="margin-top:6px">NAMA LENGKAP PEMILIK</label>
        <input id="nama" name="nama" value="<?= e($old['nama']) ?>" placeholder="Contoh: Budi Santoso" pattern="^[A-Z][a-z]+( [A-Z][a-z]+)*$" title="Hanya huruf tanpa angka/simbol, diawali huruf kapital di setiap kata" required maxlength="100">
        <label for="nik_pemilik">NIK / NO. KTP PEMILIK</label>
        <input id="nik_pemilik" name="nik_pemilik" value="<?= e($old['nik_pemilik']) ?>" placeholder="16 digit NIK KTP" required maxlength="25" inputmode="numeric">
        <label for="alamat_pemilik">ALAMAT DOMISILI PEMILIK</label>
        <input id="alamat_pemilik" name="alamat_pemilik" value="<?= e($old['alamat_pemilik']) ?>" placeholder="Alamat rumah tinggal pemilik" required>
      </div>

      <div style="margin-top:12px;padding:12px;border:1px solid var(--line);border-radius:10px">
        <b style="display:block;margin-bottom:6px">2. Data Toko & Tim Tukang</b>
        <label for="nama_toko" style="margin-top:6px">NAMA TOKO PLAFON</label>
        <input id="nama_toko" name="nama_toko" value="<?= e($old['nama_toko']) ?>" placeholder="Contoh: Toko Plafon Jaya" pattern="^[A-Z][a-z]+( [A-Z][a-z]+)*$" title="Hanya huruf tanpa angka/simbol, diawali huruf kapital di setiap kata" required maxlength="120">
        <label for="spesialisasi">LAYANAN UTAMA TOKO</label>
        <select id="spesialisasi" name="spesialisasi">
          <option value="Pemasangan Plafon" <?= $old['spesialisasi'] === 'Pemasangan Plafon' ? 'selected' : '' ?>>Pemasangan Plafon</option>
          <option value="Renovasi Plafon" <?= $old['spesialisasi'] === 'Renovasi Plafon' ? 'selected' : '' ?>>Renovasi Plafon</option>
          <option value="Pemasangan & Renovasi Plafon" <?= $old['spesialisasi'] === 'Pemasangan & Renovasi Plafon' ? 'selected' : '' ?>>Pemasangan & Renovasi Plafon</option>
        </select>
        <label for="nama_tukang">NAMA TUKANG / TIM LAPANGAN</label>
        <input id="nama_tukang" name="nama_tukang_lapangan" value="<?= e($old['nama_tukang_lapangan']) ?>" placeholder="mis. Pak Hendra & Tim" required maxlength="100">
        <label for="pengalaman">PENGALAMAN TOKO (TAHUN)</label>
        <input id="pengalaman" type="number" min="0" max="60" name="pengalaman" value="<?= e($old['pengalaman']) ?>" required>
        <label for="telp">NO. TELEPON / WHATSAPP TOKO</label>
        <input id="telp" name="telp" value="<?= e($old['telp']) ?>" required maxlength="20" inputmode="tel">
        <label for="lokasi">AREA / KECAMATAN LAYANAN</label>
        <input id="lokasi" name="lokasi" value="<?= e($old['lokasi']) ?>" placeholder="mis. Ilir Timur, Palembang" required maxlength="60">
        <label for="alamat">ALAMAT LENGKAP TOKO</label>
        <input id="alamat" name="alamat" value="<?= e($old['alamat']) ?>" required>
        <label for="deskripsi_toko">DESKRIPSI SINGKAT TOKO</label>
        <textarea id="deskripsi_toko" name="deskripsi_toko" rows="2" placeholder="Keunggulan bahan, garansi pemasangan, dll."><?= e($old['deskripsi_toko']) ?></textarea>
      </div>

      <div style="margin-top:12px;padding:12px;border:1px solid var(--line);border-radius:10px">
        <b style="display:block;margin-bottom:6px">3. Foto Toko & Foto Tukang (Wajib)</b>
        <label for="foto_toko" style="margin-top:6px">FOTO TOKO (JPG/PNG/WEBP, MAKS. 3 MB)</label>
        <input id="foto_toko" type="file" name="foto_toko" accept="image/jpeg,image/png,image/webp" required>
        <label for="foto_tukang">FOTO TUKANG (JPG/PNG/WEBP, MAKS. 3 MB)</label>
        <input id="foto_tukang" type="file" name="foto_tukang" accept="image/jpeg,image/png,image/webp" required>
      </div>
    <?php endif ?>
    <label for="email">EMAIL TOKO</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" placeholder="toko@contoh.com" required autocomplete="email">
    <label for="pw">PASSWORD</label><div class="pw"><input id="pw" type="password" name="password" required autocomplete="<?= $mode === 'daftar' ? 'new-password' : 'current-password' ?>"><button type="button" data-pw aria-label="Tampilkan password">👁</button></div>
    <?php if ($mode === 'daftar'): ?><label for="pw2">ULANGI PASSWORD</label><input id="pw2" type="password" name="password2" required autocomplete="new-password">
    <?php else: ?><div style="text-align:right"><a class="sm muted" href="https://wa.me/<?= WA_NUMBER ?>?text=<?= rawurlencode('Halo admin, saya lupa password akun Mitra Toko Tufon.com saya.') ?>" target="_blank" rel="noopener">Lupa password?</a></div><?php endif ?>
    <button class="btn" style="width:100%;margin-top:18px;background:var(--navy);border-color:var(--navy)"><?= $mode === 'daftar' ? 'AJUKAN PENDAFTARAN TOKO (MENUNGGU ACC)' : 'MASUK KE DASHBOARD TOKO' ?></button>
  </form>
  <div class="or"><span>ATAU</span></div>
  <a class="btn ghost" style="width:100%;text-align:center;display:block" href="?mode=<?= $mode === 'login' ? 'daftar' : 'login' ?>"><?= $mode === 'login' ? 'DAFTARKAN TOKO BARU' : 'LOGIN TOKO' ?></a>
</main></body></html>
