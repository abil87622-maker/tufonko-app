<?php
require __DIR__ . '/../includes/panel.php';
users_manage(require_role('admin'), ['tukang'], 'Kelola Toko Mitra', 'kelola-tukang');
