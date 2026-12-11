<?php
require __DIR__ . '/../includes/panel.php';
users_manage(require_role('owner'), ['pengguna', 'pelanggan', 'tukang', 'admin', 'owner'], 'Kelola User', 'kelola-users');
