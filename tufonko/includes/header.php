<?php
require_once __DIR__ . '/../config.php';
$u = user();
/* Beranda & halaman publik hanya untuk pelanggan/tamu. Admin, tukang, owner langsung ke dashboard. */
if ($u && empty($allowStaff) && in_array($u['role'], ['admin', 'tukang', 'owner'], true)) redirect(home_for($u['role']));
$nav = $nav ?? '';
$isHome = $isHome ?? false;
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($title ?? 'Tukang Plafon Profesional') . ' — Tufon.com') ?></title>
<meta name="description" content="Tufon.com — CV. Green Gold. Jasa pemasangan dan renovasi plafon profesional di Sumatera Selatan.">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Open+Sans:wght@400;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<script src="<?= url('assets/js/app.js') ?>" defer></script>
</head>
<body>
<header class="nav"><div class="nav-in">
  <?php if ($isHome): ?><a class="brand" href="<?= url('index.php') ?>">TUFON<span>.COM</span></a>
  <?php else: ?><a class="home-link" href="<?= url('index.php') ?>">HOME</a><?php endif ?>
  <nav aria-label="Menu utama">
    <?php foreach (['layanan' => 'Layanan', 'pemesanan' => 'Pemesanan', 'portofolio' => 'Portofolio', 'kontak' => 'Kontak'] as $k => $l): ?>
      <a class="navbtn <?= $nav === $k ? 'on' : '' ?>" href="<?= url($k . '.php') ?>"><?= $l ?></a>
    <?php endforeach ?>
  </nav>
  <div style="display:flex;align-items:center;gap:10px">
    <button type="button" class="ib" data-theme-toggle aria-label="Ganti tema gelap atau terang" title="Mode Gelap / Terang">☾</button>
    <?php if ($u): $__r = $u['role'] === 'pengguna' ? 'pelanggan' : $u['role']; $__nt = notif_count((int)$u['id']); ?>
      <details class="usermenu">
        <summary class="pill" aria-label="Menu akun"><i><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></i><?= e(explode(' ', $u['nama'])[0]) ?><?php if ($__nt): ?><em class="dot"><?= $__nt ?></em><?php endif ?></summary>
        <div class="umenu" role="menu">
          <div class="uhead"><b><?= e($u['nama']) ?></b><small><?= e(ucfirst($__r)) ?></small></div>
          <a role="menuitem" href="<?= url(home_for($u['role'])) ?>">Dashboard</a>
          <a role="menuitem" href="<?= url($__r . '/profile.php') ?>">Profil Saya</a>
          <?php if ($__r === 'pelanggan'): ?><a role="menuitem" href="<?= url('riwayat.php') ?>">Riwayat Pemesanan</a><?php endif ?>
          <a role="menuitem" href="<?= url('notifikasi.php') ?>">Notifikasi<?php if ($__nt): ?> (<?= $__nt ?>)<?php endif ?></a>
          <a role="menuitem" class="out" href="<?= url('logout.php') ?>">Log Out</a>
        </div>
      </details>
    <?php else: ?>
      <a class="btn ghost sm" href="<?= url('login-toko.php') ?>">Login Toko</a>
      <a class="btn" href="<?= url('login.php') ?>">Login</a>
    <?php endif ?>
  </div>
</div></header>
<?php if ($f = flash()): ?><div class="flash <?= e($f[1]) ?>" role="status"><?= e($f[0]) ?></div><?php endif ?>
