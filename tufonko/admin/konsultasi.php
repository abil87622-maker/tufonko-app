<?php
require __DIR__ . '/../includes/panel.php';
$u = require_role('admin'); csrf_check();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { q('UPDATE konsultasi SET dibaca=1 WHERE id=?', [(int)post('id')]); redirect('admin/konsultasi.php'); }
$rows = all('SELECT * FROM konsultasi ORDER BY dibaca, created_at DESC LIMIT 50');
panel_top($u, 'Konsultasi', 'dashboard');
page_head('Permintaan Konsultasi', 'Pesan dari formulir konsultasi di website.'); ?>
<div class="panel"><?php foreach ($rows as $r): ?><div class="item"><div class="t"><b><?= e($r['nama']) ?> <small class="muted">• <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/\D/', '', $r['telp'])) ?>" target="_blank" rel="noopener"><?= e($r['telp']) ?></a></small></b><span><?= e($r['pesan']) ?></span><small class="muted"><?= tgl($r['created_at']) . ' ' . jam($r['created_at']) ?></small></div>
  <?php if (!$r['dibaca']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn sm ghost">Tandai dibaca</button></form><?php else: ?><span class="badge ok">Dibaca</span><?php endif ?></div>
<?php endforeach; if (!$rows) echo '<p class="muted">Belum ada permintaan.</p>'; ?></div>
<?php panel_bottom();
