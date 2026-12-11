<?php
session_start();
require __DIR__ . '/fungsi.php';

$user = userSekarang();

$html = file_get_contents(__DIR__ . '/templates/beranda.html');
$nama = htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8');

header('Content-Type: text/html; charset=utf-8');
echo str_replace('{{nama}}', $nama, $html);
?>
