<?php
session_start();
require_once __DIR__ . '/fungsi.php';

$user = userSekarang();

$nama = trim($_POST['nama'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$telp = trim($_POST['no_telepon'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($nama == '' || $alamat == '') {
  header('Location: profil.php#kosong');
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  header('Location: profil.php#email');
} elseif (!preg_match('/^[0-9+\-\s]{5,20}$/', $telp)) {
  header('Location: profil.php#telp');
} elseif (emailAda($email, (int)$user['id'])) {
  header('Location: profil.php#dipakai');
} elseif (ubahUser($user['id'], [
  'nama'       => $nama,
  'email'      => $email,
  'alamat'     => $alamat,
  'no_telepon' => $telp
])) {
  header('Location: profil.php#tersimpan');
} else {
  header('Location: profil.php#dipakai');
}
exit;
