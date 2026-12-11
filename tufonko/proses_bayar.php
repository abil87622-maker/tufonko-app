<?php
require_once __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pesanan = post('id_pesanan');
    $p = $id_pesanan ? one('SELECT * FROM pesanan WHERE kode=?', [$id_pesanan]) : null;
    if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] === UPLOAD_ERR_OK) {
        $info = $_FILES['bukti_bayar']['size'] <= 3145728 ? @getimagesize($_FILES['bukti_bayar']['tmp_name']) : false;
        $ext = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
        if (!$ext) { exit('Format file tidak didukung. Gunakan PNG, JPG, atau WEBP (maks. 3 MB).'); }
        $upload_dir = __DIR__ . '/uploads/bukti/';
        if (!is_dir($upload_dir)) { @mkdir($upload_dir, 0755, true); }
        $prefix = $p ? 'bukti_' . (int)$p['id'] : 'bukti_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $id_pesanan);
        foreach (glob($upload_dir . $prefix . '_*.*') ?: [] as $old) @unlink($old);
        $dest = $upload_dir . $prefix . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $dest)) {
            $redir = $p ? url('pesanan-berhasil.php?kode=' . urlencode($p['kode'])) : url('bayar.php');
            echo "<script>alert('Bukti pembayaran berhasil diunggah!'); window.location.href='" . $redir . "';</script>";
        } else { echo 'Gagal menyimpan file bukti pembayaran.'; }
    } else { echo 'Silakan pilih file bukti pembayaran terlebih dahulu.'; }
}
