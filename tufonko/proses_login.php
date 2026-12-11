<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE email = '$email' LIMIT 1");
    $user = mysqli_fetch_assoc($query);

    if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['email']    = $user['email'];
        $_SESSION['alamat']   = $user['alamat'];
        $_SESSION['telepon']  = $user['no_telepon'];
        $_SESSION['role']     = $user['role'];

        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: login.php?error=1");
        exit;
    }
}
?>