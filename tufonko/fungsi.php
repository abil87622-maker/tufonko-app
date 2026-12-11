<?php
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/databaseCon.php';

const BULAN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

function tanggalIndo($nilai, $denganJam = false)
{
  if (!$nilai) {
    return '-';
  }
  $t = strtotime($nilai);
  if ($t === false) {
    return '-';
  }
  $hasil = date('j', $t) . ' ' . BULAN[(int)date('n', $t)] . ' ' . date('Y', $t);
  if ($denganJam) {
    $hasil .= ', ' . date('H.i', $t) . ' WIB';
  }
  return $hasil;
}

function cariUser($email, $password)
{
  global $koneksi;

  // prepared statement: input pengguna dikirim sebagai data, bukan perintah SQL
  $query = "SELECT * FROM tb_user WHERE email = ? AND password = ?";
  $stmt = mysqli_prepare($koneksi, $query);
  mysqli_stmt_bind_param($stmt, "ss", $email, $password);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($result) > 0) {
    return mysqli_fetch_assoc($result);
  }
  return null;
}

function emailAda($email, $kecualiId = 0)
{
  global $koneksi;

  $stmt = mysqli_prepare($koneksi, "SELECT id FROM tb_user WHERE email = ? AND id <> ?");
  mysqli_stmt_bind_param($stmt, "si", $email, $kecualiId);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  return mysqli_num_rows($result) > 0;
}

function usernameAda($username, $kecualiId = 0)
{
  global $koneksi;

  $stmt = mysqli_prepare($koneksi, "SELECT id FROM tb_user WHERE username = ? AND id <> ?");
  mysqli_stmt_bind_param($stmt, "si", $username, $kecualiId);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  return mysqli_num_rows($result) > 0;
}

function tambahUser($u)
{
  global $koneksi;

  $query = "INSERT INTO tb_user (nama, username, email, password, alamat, no_telepon, role)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
  $stmt = mysqli_prepare($koneksi, $query);
  mysqli_stmt_bind_param(
    $stmt,
    "sssssss",
    $u['nama'], $u['username'], $u['email'], $u['password'], $u['alamat'], $u['no_telepon'], $u['role']
  );
  try {
    return mysqli_stmt_execute($stmt);
  } catch (mysqli_sql_exception $e) {
    return false; // email atau username sudah dipakai (UNIQUE)
  }
}

function ubahUser($id, $p)
{
  global $koneksi;

  $query = "UPDATE tb_user
            SET nama = ?, email = ?, alamat = ?, no_telepon = ?
            WHERE id = ?";
  $stmt = mysqli_prepare($koneksi, $query);
  mysqli_stmt_bind_param(
    $stmt,
    "ssssi",
    $p['nama'], $p['email'], $p['alamat'], $p['no_telepon'], $id
  );
  try {
    return mysqli_stmt_execute($stmt);
  } catch (mysqli_sql_exception $e) {
    return false;
  }
}

function userSekarang()
{
  global $koneksi;

  if (!isset($_SESSION['id'])) {
    header('Location: login.html#masuk');
    exit;
  }

  $stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_user WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "i", $_SESSION['id']);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($result) > 0) {
    return mysqli_fetch_assoc($result);
  }
  header('Location: prosesLogout.php');
  exit;
}

function tampil($halaman, $judul, $aktif)
{
  $u = userSekarang();
  $kata = explode(' ', trim($u['nama']));

  $nilai = [
    'judul'          => $judul,
    'nama'           => $u['nama'],
    'depan'          => $kata[0],
    'username'       => $u['username'],
    'email'          => $u['email'],
    'telp'           => $u['no_telepon'],
    'alamat'         => $u['alamat'],
    'role'           => ucfirst($u['role']),
    'id_pelanggan'   => sprintf('TBG-%05d', $u['id']),
    'login_terakhir' => tanggalIndo($_SESSION['login'] ?? '', true),
    'on_dashboard'   => $aktif === 'dashboard' ? 'on' : '',
    'on_pesanan'     => $aktif === 'pesanan' ? 'on' : '',
    'on_profil'      => $aktif === 'profil' ? 'on' : ''
  ];

  $pasang = [];
  foreach ($nilai as $kunci => $isi) {
    $pasang['{{' . $kunci . '}}'] = htmlspecialchars((string)$isi, ENT_QUOTES, 'UTF-8');
  }

  $isi = strtr(file_get_contents(__DIR__ . '/templates/' . $halaman . '.html'), $pasang);
  $pasang['{{isi}}'] = $isi;

  header('Content-Type: text/html; charset=utf-8');
  echo strtr(file_get_contents(__DIR__ . '/templates/layout.html'), $pasang);
}
