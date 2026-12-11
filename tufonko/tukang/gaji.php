<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('tukang'); $id = (int)$u['id']; csrf_check();
q('INSERT IGNORE INTO tukang_profiles(user_id) VALUES(?)', [$id]);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('aksi') === 'tarik') {
    $jml = (int)preg_replace('/\D/', '', post('jumlah')); $metode = post('metode'); $rek = cut(trim(post('rekening')), 60); $an = cut(trim(post('atas_nama')), 100);
    $err = null;
    if (!in_array($metode, ['Transfer Bank', 'E-Wallet', 'Tunai'], true)) $err = 'Pilih metode pencairan.';
    elseif ($jml < MIN_TARIK) $err = 'Penarikan minimal ' . rupiah(MIN_TARIK) . '.';
    elseif ($metode !== 'Tunai' && ($rek === '' || $an === '')) $err = 'Isi nomor rekening/e-wallet dan nama pemilik.';
    else {
        $pdo = db(); $pdo->beginTransaction();
        try {
            $saldo = (int)val('SELECT saldo FROM tukang_profiles WHERE user_id=? FOR UPDATE', [$id]);
            if ($jml > $saldo) { $pdo->rollBack(); $err = 'Saldo toko tidak mencukupi.'; }
            else {
                q('UPDATE tukang_profiles SET saldo=saldo-? WHERE user_id=?', [$jml, $id]);
                q('INSERT INTO penarikan_saldo(tukang_id,jumlah,metode,rekening,atas_nama) VALUES(?,?,?,?,?)', [$id, $jml, $metode, $metode === 'Tunai' ? '' : $rek, $metode === 'Tunai' ? '' : $an]);
                $wid = (int)$pdo->lastInsertId(); q('UPDATE penarikan_saldo SET kode=? WHERE id=?', [sprintf('WD-%s-%05d', date('y'), $wid), $wid]);
                foreach (all("SELECT id FROM tb_user WHERE role='admin'") as $a) notify((int)$a['id'], 'Pengajuan pencairan saldo toko', $u['nama'] . ' mengajukan pencairan ' . rupiah($jml) . ' (' . $metode . ').');
                $pdo->commit();
            }
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); $err = 'Gagal mengajukan pencairan.'; }
    }
    flash($err ?? 'Pengajuan pencairan saldo toko terkirim. Admin akan memprosesnya.', $err ? 'err' : 'ok'); redirect('tukang/gaji.php');
}
$tp = one('SELECT * FROM tukang_profiles WHERE user_id=?', [$id]);
$tot = (int)val('SELECT COALESCE(SUM(upah),0) FROM penghasilan_tukang WHERE tukang_id=?', [$id]);
$wd = array_column(all('SELECT status, COALESCE(SUM(jumlah),0) n FROM penarikan_saldo WHERE tukang_id=? GROUP BY status', [$id]), 'n', 'status');
$hist = all('SELECT h.*, p.kode, p.selesai_at, p.nominal_fee_web FROM penghasilan_tukang h JOIN pesanan p ON p.id=h.pesanan_id WHERE h.tukang_id=? ORDER BY h.created_at DESC LIMIT 20', [$id]);
$tarik = all('SELECT * FROM penarikan_saldo WHERE tukang_id=? ORDER BY created_at DESC LIMIT 20', [$id]);
$bd = ['diajukan' => ['warn', 'Diproses admin'], 'dibayar' => ['ok', 'Sudah dibayar'], 'ditolak' => ['bad', 'Ditolak']];
panel_top($u, 'Penghasilan Toko', 'gaji');
page_head('Penghasilan & Saldo Toko', 'Pendapatan bersih toko (83% dari subtotal pekerjaan) dan riwayat pencairan.'); ?>
<div class="stat4"><?= stat_card('Saldo Toko Tersedia', rupiah((int)$tp['saldo']), 'Bisa dicairkan', 'g') . stat_card('Total Penghasilan Bersih', rupiah($tot), 'Hak toko 83%') . stat_card('Sudah Dicairkan', rupiah((int)($wd['dibayar'] ?? 0)), 'Telah ditransfer admin') . stat_card('Menunggu Pencairan', rupiah((int)($wd['diajukan'] ?? 0)), 'Diproses admin', 'o') ?></div>
<div class="grid2e grid2" style="margin-top:20px">
  <div class="panel"><h3>Skema Bagi Hasil Marketplace</h3><ul class="muted" style="line-height:1.8;padding-left:18px">
    <li>Pembeli menanggung <b>PPN <?= PPN_PERSEN ?>%</b> di luar harga dasar pekerjaan.</li>
    <li>Dari subtotal nilai pekerjaan, dikenakan biaya layanan website sebesar <b><?= FEE_WEB_PERSEN ?>%</b>.</li>
    <li>Penghasilan bersih toko sebesar <b><?= UPAH_PERSEN ?>%</b> (setelah dipotong 5% fee website) otomatis masuk saldo toko saat pesanan ditandai <b>Selesai</b>.</li>
    <li>Ajukan pencairan minimal <b><?= rupiah(MIN_TARIK) ?></b>. Jika ditolak, saldo dikembalikan penuh.</li></ul></div>
  <form class="panel" id="tarik" method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="tarik"><h3>Ajukan Pencairan Saldo Toko</h3>
    <label for="jm">Jumlah (Rp)</label><input id="jm" name="jumlah" inputmode="numeric" placeholder="min. <?= number_format(MIN_TARIK, 0, ',', '.') ?>" required>
    <label for="mt">Metode pencairan</label><select id="mt" name="metode"><option>Transfer Bank</option><option>E-Wallet</option><option>Tunai</option></select>
    <label for="rk">No. rekening / e-wallet</label><input id="rk" name="rekening" maxlength="60" placeholder="mis. BRI 1234567890 / DANA 0812…">
    <label for="an">Atas nama</label><input id="an" name="atas_nama" maxlength="100">
    <p><button class="btn blue" data-confirm="Ajukan pencairan saldo toko? Saldo akan ditahan sampai admin memproses.">Ajukan Pencairan</button></p></form></div>
<div class="panel" style="margin-top:20px"><h3>Riwayat Penghasilan Toko</h3><div class="tw"><table><tr><th>Pesanan</th><th>Selesai</th><th>Subtotal Pekerjaan</th><th>Fee Website (<?= FEE_WEB_PERSEN ?>%)</th><th>Hak Toko (<?= UPAH_PERSEN ?>%)</th></tr>
<?php foreach ($hist as $h): $fee = (int)($h['nominal_fee_web'] ?: round($h['total_pesanan'] * FEE_WEB_PERSEN / 100)); ?><tr><td><b><?= e($h['kode']) ?></b></td><td><?= tgl($h['selesai_at'] ?: $h['created_at']) ?></td><td><?= rupiah($h['total_pesanan']) ?></td><td>- <?= rupiah($fee) ?></td><td><b><?= rupiah($h['upah']) ?></b></td></tr>
<?php endforeach; if (!$hist) echo '<tr><td colspan="5" class="muted">Belum ada penghasilan. Pendapatan masuk setelah pesanan toko selesai.</td></tr>'; ?></table></div></div>
<div class="panel" style="margin-top:20px"><h3>Riwayat Pencairan</h3><div class="tw"><table><tr><th>ID</th><th>Tanggal</th><th>Jumlah</th><th>Metode</th><th>Tujuan</th><th>Status</th><th>Catatan</th></tr>
<?php foreach ($tarik as $w): [$cls, $lb] = $bd[$w['status']]; ?><tr><td><b><?= e($w['kode']) ?></b></td><td><?= tgl($w['created_at']) ?> <?= jam($w['created_at']) ?></td><td><?= rupiah($w['jumlah']) ?></td><td><?= e($w['metode']) ?></td><td class="sm"><?= $w['rekening'] !== '' ? e($w['rekening'] . ' a.n. ' . $w['atas_nama']) : '-' ?></td><td><span class="badge <?= $cls ?>"><?= $lb ?></span></td><td class="sm"><?= e($w['catatan'] ?? '-') ?></td></tr>
<?php endforeach; if (!$tarik) echo '<tr><td colspan="7" class="muted">Belum ada pengajuan pencairan.</td></tr>'; ?></table></div></div>
<?php panel_bottom();
