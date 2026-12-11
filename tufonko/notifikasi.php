<?php
require __DIR__ . '/includes/panel.php';
$u = require_role();
$rows = all('SELECT * FROM notifikasi WHERE user_id=? ORDER BY created_at DESC LIMIT 50', [$u['id']]);
q('UPDATE notifikasi SET dibaca=1 WHERE user_id=?', [$u['id']]);
panel_top($u, 'Notifikasi', '');
page_head('Notifikasi', 'Pembaruan terbaru untuk akun Anda.'); ?>
<div class="panel"><?php foreach ($rows as $r): ?>
  <div class="item"><span style="font-size:24px">🔔</span><div class="t"><b><?= e($r['judul']) ?></b><span class="muted"><?= e($r['isi']) ?></span></div><small class="muted"><?= tgl($r['created_at']) . ' ' . jam($r['created_at']) ?></small></div>
<?php endforeach; if (!$rows) echo '<p class="muted">Belum ada notifikasi.</p>'; ?></div>
<?php panel_bottom();
