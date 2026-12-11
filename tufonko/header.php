<?php
$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUFON.COM - CV. Green Gold</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #ffffff;
            color: #1e293b;
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            font-size: 22px;
            font-weight: 800;
            color: #0b3b70;
            text-decoration: none;
            letter-spacing: 0.5px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .nav-links a {
            text-decoration: none;
            color: #334155;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: #0b3b70;
            font-weight: 700;
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn-outline-nav {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0b3b70;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-navy {
            background-color: #0b3b70;
            color: #ffffff;
            padding: 9px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .btn-navy:hover {
            background-color: #082b52;
        }
        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #f1f5f9;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            color: #0b3b70;
            text-decoration: none;
            border: 1px solid #cbd5e1;
        }
        .user-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #0b3b70;
            color: #fff;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .footer {
            background-color: #0b3b70;
            color: #ffffff;
            padding: 50px 6% 30px;
            margin-top: 60px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .footer h3 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 4px;
        }
        .footer .sub-cv {
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 14px;
        }
        .footer p, .footer li {
            font-size: 13px;
            color: #e2e8f0;
            line-height: 1.7;
        }
        .footer ul {
            list-style: none;
        }
        .footer-bottom {
            max-width: 1200px;
            margin: 30px auto 0;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.15);
            font-size: 12px;
            color: #cbd5e1;
        }
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="logo">TUFON.COM</a>
        <nav class="nav-links">
            <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="layanan.php" class="<?= $current_page == 'layanan.php' ? 'active' : '' ?>">Layanan</a>
            <a href="pemesanan.php" class="<?= $current_page == 'pemesanan.php' ? 'active' : '' ?>">Pemesanan</a>
            <a href="portofolio.php" class="<?= $current_page == 'portofolio.php' ? 'active' : '' ?>">Portofolio</a>
            <a href="kontak.php" class="<?= $current_page == 'kontak.php' ? 'active' : '' ?>">Kontak</a>
        </nav>
        <div class="nav-actions">
            <a href="konsultasi.php" class="btn-outline-nav">Chat</a>
            <?php if ($is_logged_in): ?>
                <a href="dashboard.php" class="user-pill">
                    <span class="user-avatar"><?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?></span>
                    <?= strtoupper(htmlspecialchars($_SESSION['nama'])) ?>
                </a>
            <?php else: ?>
                <a href="login.php" class="btn-navy">Login</a>
            <?php endif; ?>
        </div>
    </header>
