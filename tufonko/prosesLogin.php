<?php
session_start();
require_once __DIR__ . '/fungsi.php'; // sudah memanggil databaseCon.php

if (isset($_POST['email']) && isset($_POST['password'])) {
  $email = strtolower(trim($_POST['email']));
  $password = $_POST['password'];

  // cari akun di database dengan prepared statement
  $user = cariUser($email, $password);

  if ($user == null) {
    header('Location: login.html#gagal');
  } else {
    session_regenerate_id(true);
    $_SESSION['id'] = $user['id'];
    $_SESSION['login'] = date('Y-m-d H:i:s');
    header('Location: beranda.php#berhasil');
  }
  exit;
} else {
  echo "Data login belum dikirim!";
}
