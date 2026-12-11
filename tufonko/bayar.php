<?php
require_once __DIR__ . '/config.php';
$kode = get('kode');
$p = $kode ? one(ORDER_SELECT . 'WHERE p.kode=?', [$kode]) : null;
$total_pesanan = (int)($p['total'] ?? 300000);
$dp_persen = (int)($p['dp_persen'] ?? (int)(get('dp') ?: 100));
if (!in_array($dp_persen, [30, 50, 70, 100], true)) $dp_persen = 100;
$total_bayar = (int)($p['pay_jumlah'] ?? round($total_pesanan * $dp_persen / 100));
$sisa_bayar = max(0, $total_pesanan - $total_bayar);
$id_pesanan = $p['kode'] ?? 'TBG-26-00014';
$qris_src = qris_file() ? url(qris_file()) : url('assets/img/qris.jpg');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - Tufon.com</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; margin: 0; padding: 20px; }
        .card-pembayaran { background: #ffffff; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); max-width: 550px; margin: 20px auto; text-align: center; }
        .qris-wrapper { display: flex; justify-content: center; align-items: center; margin: 0 auto 16px auto; }
        .qris-img { display: block; margin: 0 auto; max-width: 280px; width: 100%; border-radius: 8px; border: 1px solid #e5e7eb; padding: 6px; background: #fff; }
        .nominal { color: #0d3b66; font-size: 26px; font-weight: bold; margin: 4px 0 12px 0; }
        .info-text { color: #6b7280; font-size: 13px; margin-bottom: 4px; }
        .form-upload { text-align: left; margin-top: 20px; }
        .form-upload label { display: block; font-size: 13px; color: #374151; margin-bottom: 6px; }
        .form-upload input[type="file"] { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { margin-top: 16px; width: 100%; padding: 12px; background-color: #0d3b66; color: #ffffff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px; }
        .btn-submit:hover { background-color: #092a4a; }
    </style>
</head>
<body>
<div class="card-pembayaran">
    <h3 style="margin-top: 0; margin-bottom: 16px; font-weight: bold;">Bayar dengan QRIS</h3>
    <div class="qris-wrapper">
        <img src="<?= htmlspecialchars($qris_src) ?>" alt="QRIS Pembayaran" class="qris-img">
    </div>
    <p style="margin-bottom: 6px; font-size: 15px;">Scan QR di atas untuk membayar tagihan sebesar</p>
    <div class="nominal">Rp <?= number_format($total_bayar, 0, ',', '.') ?></div>
    <p class="info-text">
        <?php if ($dp_persen < 100): ?>
            Pembayaran DP <strong><?= $dp_persen ?>%</strong> dari total Rp <?= number_format($total_pesanan, 0, ',', '.') ?> (Sisa Rp <?= number_format($sisa_bayar, 0, ',', '.') ?> dibayar saat selesai)
        <?php else: ?>
            Total Pesanan: Rp <?= number_format($total_pesanan, 0, ',', '.') ?> (Pembayaran Lunas 100%)
        <?php endif; ?>
    </p>
    <p class="info-text">Cantumkan ID pesanan <strong><?= htmlspecialchars($id_pesanan) ?></strong> pada catatan pembayaran.</p>
    <form action="<?= htmlspecialchars(url('proses_bayar.php')) ?>" method="POST" enctype="multipart/form-data" class="form-upload">
        <input type="hidden" name="id_pesanan" value="<?= htmlspecialchars($id_pesanan) ?>">
        <input type="hidden" name="dp_persen" value="<?= $dp_persen ?>">
        <input type="hidden" name="jumlah_bayar" value="<?= $total_bayar ?>">
        <label for="bukti_bayar">Unggah foto bukti pembayaran (PNG/JPG/WEBP, maks. 3 MB)</label>
        <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/png, image/jpeg, image/webp" required>
        <button type="submit" class="btn-submit">Kirim Bukti Pembayaran</button>
    </form>
</div>
</body>
</html>
