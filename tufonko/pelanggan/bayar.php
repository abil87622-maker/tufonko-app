<?php
/* Pelanggan mengunggah foto bukti pembayaran QRIS → masuk ke admin untuk diverifikasi. */
require __DIR__ . '/../config.php';
$u = require_role('pelanggan');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('pelanggan/pesanan-saya.php');
csrf_check();
$p = one(ORDER_SELECT . 'WHERE p.id=? AND p.pelanggan_id=?', [(int)post('id'), $u['id']]);
$back = post('back');
$back = ($back !== '' && !str_contains($back, '//') && !str_contains($back, '..') && preg_match('~^[a-z0-9_\-/]+\.php(\?[a-zA-Z0-9=&%_\-]*)?$~i', $back)) ? $back : 'pelanggan/pesanan-saya.php';
if (!$p) { flash('Pesanan tidak ditemukan.', 'err'); redirect('pelanggan/pesanan-saya.php'); }
if ($p['metode'] !== 'qris' || $p['status'] === 'dibatalkan') { flash('Pesanan ini tidak memakai pembayaran QRIS.', 'err'); redirect($back); }
if (in_array($p['pay_status'], ['lunas', 'dp_lunas'], true)) { flash('Pembayaran Anda sudah diverifikasi admin.'); redirect($back); }
$f = $_FILES['bukti'] ?? null;
$info = ($f && $f['error'] === UPLOAD_ERR_OK && $f['size'] <= 3145728) ? @getimagesize($f['tmp_name']) : false;
$ext = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
if (!$ext) { flash('Unggah foto bukti berformat PNG/JPG/WEBP maksimal 3 MB.', 'err'); redirect($back); }
$dir = __DIR__ . '/../uploads/bukti'; if (!is_dir($dir)) @mkdir($dir, 0755, true);
foreach (glob($dir . '/bukti_' . (int)$p['id'] . '_*.*') ?: [] as $old) @unlink($old);
if (!move_uploaded_file($f['tmp_name'], $dir . '/bukti_' . (int)$p['id'] . '_' . bin2hex(random_bytes(6)) . '.' . $ext)) { flash('Gagal menyimpan bukti (periksa izin folder uploads/bukti).', 'err'); redirect($back); }
$dp = (int)($p['dp_persen'] ?? 100);
$nom = (int)($p['pay_jumlah'] ?? $p['total']);
$ket = $dp < 100 ? "DP {$dp}% sebesar " . rupiah($nom) : "Lunas 100% sebesar " . rupiah($nom);
foreach (all("SELECT id FROM tb_user WHERE role='admin'") as $a)
    notify((int)$a['id'], 'Bukti pembayaran masuk', "Bukti pembayaran QRIS ({$ket}) pesanan {$p['kode']} dari {$p['nama_pemesan']} menunggu verifikasi.");
flash('Bukti pembayaran terkirim. Admin akan memverifikasi pembayaran Anda.');
redirect($back);
