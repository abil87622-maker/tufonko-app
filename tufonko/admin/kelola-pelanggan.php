<?php
require __DIR__ . '/../includes/panel.php';
users_manage(require_role('admin'), ['pengguna', 'pelanggan'], 'Kelola Pelanggan', 'kelola-pelanggan');
