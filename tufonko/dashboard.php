<?php
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TUFON.COM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f8fafc; color: #1e293b; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #ffffff; border-right: 1px solid #e2e8f0; padding: 24px 16px; display: flex; flex-direction: column; justify-content: space-between; }
        .profile-mini { display: flex; align-items: center; gap: 10px; padding-bottom: 18px; border-bottom: 1px solid #e2e8f0; margin-bottom: 18px; }
        .av-circle { width: 38px; height: 38px; border-radius: 50%; background: #0b3b70; color: #fff; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .side-menu a { display: block; padding: 10px 14px; border-radius: 8px; text-decoration: none; color: #334155; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .side-menu a.active { background: #0b3b70; color: #ffffff; }
        .side-menu a:hover:not(.active) { background: #f1f5f9; color: #0b3b70; }
        .side-label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin: 16px 0 8px 14px; }
        .main { flex: 1; padding: 30px 4%; }
        .welcome-box { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px 26px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .stats-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px; }
        .stat-card span { font-size: 12px; color: #64748b; }
        .stat-card h3 { font-size: 24px; font-weight: 800; color: #0b3b70; margin-top: 4px; }
        .panel-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px; }
        .btn-navy { background: #0b3b70; color: #fff; padding: 9px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; }
        @media (max-width: 768px) { .layout { flex-direction: column; } .sidebar { width: 100%; } .stats-4 { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <div class="profile-mini">
                    <div class="av-circle"><?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?></div>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0f172a;"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                        <div style="font-size: 11px; color: #16a34a; font-weight: 600; text-transform: capitalize;"><?= htmlspecialchars($_SESSION['role']) ?> Online</div>
                    </div>
                </div>

                <div class="side-menu">
                    <a href="dashboard.php" class="active">Dashboard</a>
                    <a href="pemesanan.php">Pesanan Saya / Buat Baru</a>
                    <div class="side-label">Halaman Utama</div>
                    <a href="index.php">Home & Testimoni</a>
                    <a href="layanan.php">Layanan</a>
                    <a href="portofolio.php">Portofolio</a>
                    <a href="konsultasi.php">Konsultasi</a>
                    <a href="kontak.php">Kontak</a>
                </div>
            </div>

            <div class="side-menu">
                <a href="dashboard.php?logout=1" style="color: #dc2626;">Log Out</a>
            </div>
        </aside>

        <main class="main">
            <div class="welcome-box">
                <div>
                    <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h2>
                    <p style="font-size: 13px; color: #64748b;">Kelola pesanan dan informasi akun Anda dengan mudah.</p>
                </div>
                <a href="index.php" class="btn-navy">Ke Halaman Utama</a>
            </div>

            <div class="stats-4">
                <div class="stat-card">
                    <span>Email Akun</span>
                    <h3 style="font-size: 14px; margin-top: 10px;"><?= htmlspecialchars($_SESSION['email']) ?></h3>
                </div>
                <div class="stat-card">
                    <span>Nomor Telepon</span>
                    <h3 style="font-size: 15px; margin-top: 10px;"><?= htmlspecialchars($_SESSION['telepon']) ?></h3>
                </div>
                <div class="stat-card">
                    <span>Role Akses</span>
                    <h3 style="font-size: 16px; margin-top: 10px; text-transform: capitalize;"><?= htmlspecialchars($_SESSION['role']) ?></h3>
                </div>
                <div class="stat-card">
                    <span>Status Akun</span>
                    <h3 style="font-size: 16px; margin-top: 10px; color: #16a34a;">Aktif</h3>
                </div>
            </div>

            <div class="panel-card">
                <h3 style="font-size: 16px; font-weight: 700; color: #0b3b70; margin-bottom: 10px;">Alamat Terdaftar</h3>
                <p style="font-size: 13.5px; color: #475569;"><?= htmlspecialchars($_SESSION['alamat']) ?></p>
            </div>
        </main>
    </div>
</body>
</html>