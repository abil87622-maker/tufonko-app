<?php
// settingan ke database
$host = "localhost";
$user = "root";
$password = "";
$database = "tufon";

// membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
