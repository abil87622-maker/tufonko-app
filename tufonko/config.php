<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

const DB_HOST = '127.0.0.1';
const DB_NAME = 'tufon';
const DB_USER = 'root';
const DB_PASS = '';
const WA_NUMBER = '6281373029705';

$__doc = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$__dir = str_replace('\\', '/', __DIR__);
define('BASE_URL', rtrim(str_replace($__doc, '', $__dir), '/'));

const STATUS = [
    'menunggu'   => ['Menunggu Konfirmasi', 'warn'],
    'diterima'   => ['Diterima Toko', 'info'],
    'diproses'   => ['Sedang Dikerjakan', 'proc'],
    'selesai'    => ['Selesai', 'ok'],
    'dibatalkan' => ['Dibatalkan', 'bad'],
];
const METODE = [
    'qris' => 'QRIS', 'cash' => 'Tunai (COD)',
    'transfer_mandiri' => 'Transfer Bank Mandiri', 'transfer_sumselbabel' => 'Transfer Bank Sumsel Babel',
];
const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const HARI  = ['Minggu','Senin','Selasa','Rabu','Kamis',"Jum'at",'Sabtu'];
const BANGUNAN = ['Rumah Tinggal','Ruko','Kantor','Masjid','Lainnya'];

const PPN_PERSEN = 12;
const FEE_WEB_PERSEN = 5;
const UPAH_PERSEN = 83;
const MIN_TARIK = 50000;

const SCHEMA_EXTRA = [
    <<<'SQL'
CREATE TABLE IF NOT EXISTS `penghasilan_tukang` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` int(11) NOT NULL UNIQUE,
  `tukang_id` int(11) NOT NULL,
  `total_pesanan` bigint(20) NOT NULL,
  `persen` tinyint(3) unsigned NOT NULL,
  `upah` bigint(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `tukang_id` (`tukang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL,
    <<<'SQL'
CREATE TABLE IF NOT EXISTS `penarikan_saldo` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `kode` varchar(20) NULL UNIQUE,
  `tukang_id` int(11) NOT NULL,
  `jumlah` bigint(20) NOT NULL,
  `metode` varchar(30) NOT NULL,
  `rekening` varchar(60) NOT NULL DEFAULT '',
  `atas_nama` varchar(100) NOT NULL DEFAULT '',
  `status` enum('diajukan','dibayar','ditolak') NOT NULL DEFAULT 'diajukan',
  `catatan` varchar(255) NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diproses_at` datetime NULL,
  KEY `tukang_id` (`tukang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL,
    "ALTER TABLE `pembayaran` ADD COLUMN IF NOT EXISTS `dp_persen` tinyint(3) unsigned NOT NULL DEFAULT 100 AFTER `metode`",
    "ALTER TABLE `pembayaran` MODIFY COLUMN `status` enum('belum_bayar','dp_lunas','lunas') NOT NULL DEFAULT 'belum_bayar'",
    <<<'SQL'
CREATE TABLE IF NOT EXISTS `jadwal_kedatangan` (
  `pesanan_id` int(11) PRIMARY KEY,
  `tukang_id` int(11) NOT NULL,
  `tanggal_datang` date NOT NULL,
  `catatan` varchar(150) NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL,
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `nama_toko` varchar(120) NOT NULL DEFAULT '' AFTER `user_id`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `deskripsi_toko` text NULL AFTER `nama_toko`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `nama_tukang_lapangan` varchar(100) NOT NULL DEFAULT '' AFTER `deskripsi_toko`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `subtotal` bigint(20) NOT NULL DEFAULT 0 AFTER `harga_per_m`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `ppn_persen` tinyint(3) unsigned NOT NULL DEFAULT 12 AFTER `subtotal`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `nominal_ppn` bigint(20) NOT NULL DEFAULT 0 AFTER `ppn_persen`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `fee_web_persen` tinyint(3) unsigned NOT NULL DEFAULT 5 AFTER `nominal_ppn`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `nominal_fee_web` bigint(20) NOT NULL DEFAULT 0 AFTER `fee_web_persen`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `pendapatan_toko_persen` tinyint(3) unsigned NOT NULL DEFAULT 83 AFTER `nominal_fee_web`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `nominal_pendapatan_toko` bigint(20) NOT NULL DEFAULT 0 AFTER `pendapatan_toko_persen`",
    "ALTER TABLE `pesanan` ADD COLUMN IF NOT EXISTS `nama_tukang_ditugaskan` varchar(100) NULL AFTER `total`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `nik_pemilik` varchar(25) NOT NULL DEFAULT '' AFTER `lokasi`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `alamat_pemilik` text NULL AFTER `nik_pemilik`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `foto_toko` varchar(255) NOT NULL DEFAULT 'uploads/toko/default_toko.jpg' AFTER `alamat_pemilik`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `foto_tukang` varchar(255) NOT NULL DEFAULT 'uploads/toko/default_tukang.jpg' AFTER `foto_toko`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `promo_jasa_persen` tinyint(3) unsigned NOT NULL DEFAULT 0 AFTER `foto_tukang`",
    "ALTER TABLE `tukang_profiles` ADD COLUMN IF NOT EXISTS `promo_jasa_judul` varchar(120) NOT NULL DEFAULT '' AFTER `promo_jasa_persen`",
    <<<'SQL'
CREATE TABLE IF NOT EXISTS `harga_toko_plafon` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `tukang_id` int(11) NOT NULL,
  `jenis_plafon_id` int(11) NOT NULL,
  `harga_pasang` bigint(20) NOT NULL DEFAULT 0,
  `harga_renovasi` bigint(20) NOT NULL DEFAULT 0,
  `diskon_pasang_persen` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `diskon_renovasi_persen` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `label_promo` varchar(100) NOT NULL DEFAULT '',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  UNIQUE KEY `uniq_toko_plafon` (`tukang_id`, `jenis_plafon_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL,
    <<<'SQL'
CREATE TABLE IF NOT EXISTS `penghasilan_admin` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `pesanan_id` int(11) NOT NULL UNIQUE,
  `admin_id` int(11) NULL,
  `total_pesanan` bigint(20) NOT NULL DEFAULT 0,
  `persen` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `upah_admin` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `admin_id` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
SQL
];

function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Koneksi database gagal. Pastikan database "tufon" sudah diimpor dan kredensial di config.php benar.');
        }
        if (($_SESSION['schema_extra'] ?? 0) < 6) {
            foreach (SCHEMA_EXTRA as $sql) { try { $pdo->exec($sql); } catch (Throwable $e) {} }
            try {
                $pdo->exec("UPDATE tukang_profiles tp JOIN tb_user u ON u.id = tp.user_id SET tp.nama_toko = u.nama WHERE tp.nama_toko = ''");
                $pdo->exec("UPDATE pesanan SET subtotal = total WHERE subtotal = 0 AND total > 0");
                $pdo->exec("INSERT IGNORE INTO tb_user (id, nama, email, password, alamat, no_telepon, role) VALUES
                    (7, 'Hendra Wijaya', 'tokojaya@gmail.com', 'toko12345', 'Jl. Sudirman No. 12, Palembang', '081234567807', 'tukang'),
                    (8, 'Budi Santoso', 'tokoberkah@gmail.com', 'toko12345', 'Jl. Demang Lebar Daun, Palembang', '081234567808', 'tukang'),
                    (9, 'Rizky Pratama', 'tokomulia@gmail.com', 'toko12345', 'Jl. MP Mangkunegara, Kenten, Palembang', '081234567809', 'tukang'),
                    (10, 'Dedi Kurniawan', 'tokokarya@gmail.com', 'toko12345', 'Jl. KH Azhari, Seberang Ulu, Palembang', '081234567810', 'tukang')");
                $pdo->exec("INSERT IGNORE INTO tukang_profiles (user_id, nama_toko, deskripsi_toko, nama_tukang_lapangan, spesialisasi, pengalaman, verified, saldo, lokasi, nik_pemilik, alamat_pemilik, foto_toko, foto_tukang, promo_jasa_persen, promo_jasa_judul) VALUES
                    (7, 'Toko Plafon Jaya', 'Spesialis pemasangan plafon baru (PVC, gypsum, triplek) presisi tinggi dan bergaransi.', 'Pak Hendra & Tim', 'Pemasangan Plafon', 6, 1, 0, 'Ilir Timur, Palembang', '1671011205850001', 'Jl. Sudirman No. 12, Ilir Timur, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 10, 'Diskon Jasa Pasang 10%'),
                    (8, 'Toko Plafon Sriwijaya', 'Ahli pemasangan rangka hollow galvanis dan plafon PVC modern untuk hunian maupun ruko.', 'Pak Budi & Tim', 'Pemasangan Plafon', 5, 1, 0, 'Ilir Barat, Palembang', '1671022408880002', 'Jl. Demang Lebar Daun No. 45, Ilir Barat, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 5, 'Promo Rangka Hollow 5%'),
                    (9, 'Toko Berkah Renovasi Plafon', 'Spesialis renovasi plafon bocor, kendur, ganti rangka lama, dan peremajaan plafon cepat.', 'Pak Rizky & Tim', 'Renovasi Plafon', 7, 1, 0, 'Kalidoni, Palembang', '1671031501820003', 'Jl. MP Mangkunegara No. 8, Kalidoni, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 15, 'Promo Renovasi Bocor 15%'),
                    (10, 'Toko Karya Mandiri Plafon', 'Layanan renovasi plafon total, perbaikan gypsum retak, dan upgrade model drop ceiling.', 'Pak Dedi & Tim', 'Renovasi Plafon', 4, 1, 0, 'Seberang Ulu, Palembang', '1671040911900004', 'Jl. KH Azhari No. 19, Seberang Ulu, Palembang', 'uploads/toko/default_toko.jpg', 'uploads/toko/default_tukang.jpg', 8, 'Diskon Perbaikan Gypsum 8%')");
                $pdo->exec("UPDATE tukang_profiles SET foto_toko='uploads/toko/default_toko.jpg' WHERE foto_toko IS NULL OR foto_toko=''");
                $pdo->exec("UPDATE tukang_profiles SET foto_tukang='uploads/toko/default_tukang.jpg' WHERE foto_tukang IS NULL OR foto_tukang=''");
                $pdo->exec("UPDATE tukang_profiles SET promo_jasa_persen=10, promo_jasa_judul='Diskon Jasa Pasang 10%' WHERE user_id=7 AND promo_jasa_persen=0");
                $pdo->exec("UPDATE tukang_profiles SET promo_jasa_persen=5, promo_jasa_judul='Promo Rangka Hollow 5%' WHERE user_id=8 AND promo_jasa_persen=0");
                $pdo->exec("UPDATE tukang_profiles SET promo_jasa_persen=15, promo_jasa_judul='Promo Renovasi Bocor 15%' WHERE user_id=9 AND promo_jasa_persen=0");
                $pdo->exec("UPDATE tukang_profiles SET promo_jasa_persen=8, promo_jasa_judul='Diskon Perbaikan Gypsum 8%' WHERE user_id=10 AND promo_jasa_persen=0");
                $pdo->exec("INSERT IGNORE INTO harga_toko_plafon (tukang_id, jenis_plafon_id, harga_pasang, harga_renovasi, diskon_pasang_persen, diskon_renovasi_persen, label_promo, aktif) VALUES
                    (7, 1, 145000, 115000, 10, 5, 'Promo PVC Jaya', 1),
                    (7, 2, 130000, 100000, 5, 0, 'Harga Spesial Gypsum', 1),
                    (7, 3, 95000, 75000, 0, 0, '', 1),
                    (8, 1, 155000, 120000, 12, 5, 'Diskon PVC Sriwijaya 12%', 1),
                    (8, 2, 138000, 105000, 8, 5, 'Promo Gypsum Sriwijaya', 1),
                    (8, 3, 102000, 80000, 5, 0, 'Promo Triplek Rapi', 1),
                    (9, 1, 150000, 110000, 5, 15, 'Diskon Renovasi PVC 15%', 1),
                    (9, 2, 135000, 95000, 5, 10, 'Promo Renovasi Gypsum 10%', 1),
                    (9, 3, 98000, 72000, 0, 12, 'Hemat Renovasi Triplek', 1),
                    (10, 1, 160000, 125000, 8, 10, 'Promo Drop Ceiling 10%', 1),
                    (10, 2, 142000, 108000, 10, 8, 'Diskon Gypsum Mandiri', 1),
                    (10, 3, 105000, 82000, 5, 5, 'Promo Hemat Mandiri', 1)");
            } catch (Throwable $e) {}
            $_SESSION['schema_extra'] = 6;
        }
    }
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function one(string $sql, array $p = []): ?array { $r = q($sql, $p)->fetch(); return $r ?: null; }
function all(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function val(string $sql, array $p = []) { $r = q($sql, $p)->fetchColumn(); return $r === false ? null : $r; }

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $p = ''): string { return BASE_URL . '/' . ltrim($p, '/'); }
function redirect(string $p): never { header('Location: ' . (str_starts_with($p, 'http') ? $p : url($p))); exit; }
function cut(string $s, int $n): string { return preg_match('/^.{0,' . $n . '}/su', $s, $m) ? $m[0] : substr($s, 0, $n); }
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }
function get(string $k): string { return trim((string)($_GET[$k] ?? '')); }
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function tgl($d, bool $hari = false): string {
    $t = strtotime((string)$d); if (!$t) return '-';
    return ($hari ? HARI[(int)date('w', $t)] . ', ' : '') . date('d', $t) . ' ' . BULAN[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}
function jam($d): string { return date('H:i', strtotime((string)$d)) . ' WIB'; }

function badge_o(array $r): string {
    if (($r['status'] ?? '') === 'diterima' && !empty($r['tukang_id'])) return '<span class="badge info">Diterima Toko</span>';
    return badge((string)($r['status'] ?? ''));
}
function badge(string $s): string { [$l, $c] = STATUS[$s] ?? [$s, 'info']; return '<span class="badge ' . $c . '">' . e($l) . '</span>'; }
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function img(string $name, string $alt = '', string $cls = ''): string {
    return '<img src="' . url('assets/img/' . $name) . '" alt="' . e($alt) . '" class="' . e($cls) . '" loading="lazy">';
}

function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf() . '">'; }
function csrf_check(): void {
    $tok = (string)($_SESSION['csrf'] ?? '');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($tok === '' || !hash_equals($tok, (string)($_POST['_csrf'] ?? '')))) {
        http_response_code(419); exit('Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

function norm_user(?array $u): ?array {
    if (!$u) return null;
    $u['telp'] = $u['no_telepon'] ?? ($u['telp'] ?? '');
    $u['username'] = $u['username'] ?? strtolower(preg_replace('/[^a-z0-9]+/i', '.', $u['nama']));
    $u['kode'] = $u['kode'] ?? kode_user($u['role'], (int)$u['id']);
    $u['status'] = $u['status'] ?? 'active';
    $u['jenis_kelamin'] = $u['jenis_kelamin'] ?? null;
    $u['tanggal_lahir'] = $u['tanggal_lahir'] ?? null;
    $u['bio'] = $u['bio'] ?? null;
    $u['created_at'] = $u['created_at'] ?? date('Y-m-d H:i:s');
    return $u;
}
function check_pw(string $plain, string $stored): bool {
    return password_verify($plain, $stored) || hash_equals($stored, $plain);
}
function user(): ?array {
    static $u = false;
    if ($u === false) {
        $u = isset($_SESSION['uid']) ? norm_user(one('SELECT * FROM tb_user WHERE id=?', [$_SESSION['uid']])) : null;
        if (!$u) unset($_SESSION['uid']);
    }
    return $u;
}
function home_for(string $role): string {
    return ['pelanggan' => 'pelanggan/dashboard.php', 'pengguna' => 'pelanggan/dashboard.php', 'tukang' => 'tukang/dashboard.php',
            'admin' => 'admin/dashboard.php', 'owner' => 'owner/dashboard.php'][$role] ?? 'index.php';
}
function require_role(string ...$roles): array {
    $u = user();
    if (!$u) { $_SESSION['next'] = $_SERVER['REQUEST_URI'] ?? ''; flash('Silakan login terlebih dahulu.', 'err'); redirect('login.php'); }
    $normRole = $u['role'] === 'pengguna' ? 'pelanggan' : $u['role'];
    if ($roles && !in_array($u['role'], $roles, true) && !in_array($normRole, $roles, true)) { flash('Anda tidak memiliki akses ke halaman itu.', 'err'); redirect(home_for($u['role'])); }
    return $u;
}
function kode_user(string $role, int $id): string {
    return match ($role) {
        'pelanggan' => sprintf('PLG-%05d', $id), 'pengguna' => sprintf('PLG-%05d', $id), 'tukang' => sprintf('TKO-%s-%05d', date('Y'), $id),
        'admin' => sprintf('ADM-%05d', $id), default => sprintf('OWN-%05d', $id),
    };
}
function unique_username(string $nama): string {
    $b = trim(strtolower(preg_replace('/[^a-z0-9]+/i', '.', $nama)), '.') ?: 'user';
    return $b;
}
function create_user(array $d): int {
    $role = ($d['role'] ?? 'pengguna') === 'pelanggan' ? 'pengguna' : ($d['role'] ?? 'pengguna');
    q('INSERT INTO tb_user(nama,email,password,alamat,no_telepon,role) VALUES(?,?,?,?,?,?)', [
        $d['nama'], $d['email'], password_hash($d['password'], PASSWORD_DEFAULT),
        $d['alamat'] ?? 'Palembang, Sumatera Selatan', $d['telp'] ?? ($d['no_telepon'] ?? ''), $role,
    ]);
    $id = (int)db()->lastInsertId();
    if ($role === 'tukang') {
        $namaToko = trim((string)($d['nama_toko'] ?? $d['nama']));
        $deskToko = trim((string)($d['deskripsi_toko'] ?? ''));
        $namaTukang = trim((string)($d['nama_tukang_lapangan'] ?? ''));
        $spesialisasi = trim((string)($d['spesialisasi'] ?? 'Pemasangan & Renovasi Plafon'));
        $pengalaman = max(0, min(60, (int)($d['pengalaman'] ?? 1)));
        $lokasi = trim((string)($d['lokasi'] ?? ($d['alamat'] ?? 'Palembang')));
        $nikPemilik = trim((string)($d['nik_pemilik'] ?? ''));
        $alamatPemilik = trim((string)($d['alamat_pemilik'] ?? ($d['alamat'] ?? '')));
        $fotoToko = trim((string)($d['foto_toko'] ?? 'uploads/toko/default_toko.jpg')) ?: 'uploads/toko/default_toko.jpg';
        $fotoTukang = trim((string)($d['foto_tukang'] ?? 'uploads/toko/default_tukang.jpg')) ?: 'uploads/toko/default_tukang.jpg';
        $promoJasaPersen = max(0, min(80, (int)($d['promo_jasa_persen'] ?? 0)));
        $promoJasaJudul = trim((string)($d['promo_jasa_judul'] ?? ''));
        $verified = (int)($d['verified'] ?? 0);
        q('INSERT INTO tukang_profiles(user_id,nama_toko,deskripsi_toko,nama_tukang_lapangan,spesialisasi,pengalaman,verified,lokasi,nik_pemilik,alamat_pemilik,foto_toko,foto_tukang,promo_jasa_persen,promo_jasa_judul) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            $id, $namaToko, $deskToko, $namaTukang, $spesialisasi, $pengalaman, $verified, $lokasi,
            $nikPemilik, $alamatPemilik, $fotoToko, $fotoTukang, $promoJasaPersen, $promoJasaJudul
        ]);
        $baseOffset = ($id % 5) * 3500;
        foreach (all('SELECT id, harga_pasang, harga_renovasi FROM jenis_plafon') as $jp) {
            q("INSERT IGNORE INTO harga_toko_plafon(tukang_id,jenis_plafon_id,harga_pasang,harga_renovasi,diskon_pasang_persen,diskon_renovasi_persen,label_promo,aktif) VALUES(?,?,?,?,0,0,'',1)", [
                $id, (int)$jp['id'], (int)$jp['harga_pasang'] + $baseOffset, (int)$jp['harga_renovasi'] + $baseOffset
            ]);
        }
    }
    return $id;
}
function password_ok(string $p): bool { return strlen($p) >= 8 && preg_match('/[A-Za-z]/', $p) && preg_match('/\d/', $p); }
function nama_kapital_ok(string $nama): bool {
    $nama = trim($nama);
    if ($nama === '') return false;
    return (bool)preg_match('/^[A-Z][a-z]+(?: [A-Z][a-z]+)*$/', $nama);
}

function notify(int $uid, string $judul, string $isi): void {
    q('INSERT INTO notifikasi(user_id,judul,isi) VALUES(?,?,?)', [$uid, $judul, $isi]);
}
function notif_count(int $uid): int { return (int)val('SELECT COUNT(*) FROM notifikasi WHERE user_id=? AND dibaca=0', [$uid]); }

function hitung_keuangan_pesanan(int $subtotal): array {
    $ppn = (int)round($subtotal * PPN_PERSEN / 100);
    $totalPembeli = $subtotal + $ppn;
    $feeWeb = (int)round($subtotal * FEE_WEB_PERSEN / 100);
    $upahAdmin = $feeWeb;
    $pendapatanToko = max(0, $subtotal - $feeWeb);
    return [
        'subtotal' => $subtotal,
        'ppn_persen' => PPN_PERSEN,
        'nominal_ppn' => $ppn,
        'fee_web_persen' => FEE_WEB_PERSEN,
        'nominal_fee_web' => $feeWeb,
        'upah_admin' => $upahAdmin,
        'pendapatan_toko_persen' => UPAH_PERSEN,
        'nominal_pendapatan_toko' => $pendapatanToko,
        'total' => $totalPembeli,
    ];
}

function upah_admin_pesanan(array $p): int {
    $subtotal = (int)($p['subtotal'] ?? 0);
    if ($subtotal <= 0) $subtotal = (int)($p['total_pesanan'] ?? 0);
    if ($subtotal <= 0) $subtotal = (int)($p['total'] ?? 0);
    $fee = (int)($p['nominal_fee_web'] ?? 0);
    if ($fee > 0) return $fee;
    $pct = (int)($p['fee_web_persen'] ?? FEE_WEB_PERSEN);
    return (int)round($subtotal * ($pct > 0 ? $pct : FEE_WEB_PERSEN) / 100);
}

function unggah_foto_toko(string $field, string $prefix): array {
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
        return ['err' => 'File ' . $field . ' wajib diunggah.'];
    }
    $f = $_FILES[$field];
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['err' => 'Gagal mengunggah file ' . $field . ' (kode error ' . (int)($f['error'] ?? 0) . ').'];
    }
    if ((int)($f['size'] ?? 0) > 3 * 1024 * 1024) {
        return ['err' => 'Ukuran foto maksimal 3 MB.'];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, (string)$f['tmp_name']) : '';
    if ($finfo) finfo_close($finfo);
    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        default => '',
    };
    if ($ext === '') {
        return ['err' => 'Format foto harus JPG, PNG, atau WEBP.'];
    }
    $dir = __DIR__ . '/uploads/toko';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $fname = $prefix . '_' . time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    $dest = $dir . '/' . $fname;
    if (!move_uploaded_file((string)$f['tmp_name'], $dest)) {
        return ['err' => 'Gagal menyimpan file foto ke folder uploads/toko.'];
    }
    return ['path' => 'uploads/toko/' . $fname];
}

function harga_toko_untuk_plafon(int $tokoId, int $plafonId): array {
    $pl = one('SELECT id, nama, harga_pasang, harga_renovasi FROM jenis_plafon WHERE id=?', [$plafonId]);
    if (!$pl) {
        return [
            'harga_pasang_asli' => 0, 'harga_renovasi_asli' => 0,
            'diskon_pasang_persen' => 0, 'diskon_renovasi_persen' => 0,
            'harga_pasang_net' => 0, 'harga_renovasi_net' => 0,
            'label_promo' => '', 'promo_jasa_persen' => 0, 'promo_jasa_judul' => ''
        ];
    }
    $ht = one('SELECT * FROM harga_toko_plafon WHERE tukang_id=? AND jenis_plafon_id=?', [$tokoId, $plafonId]);
    $tp = one('SELECT promo_jasa_persen, promo_jasa_judul FROM tukang_profiles WHERE user_id=?', [$tokoId]);
    $hpAsli = (int)($ht['harga_pasang'] ?? 0) > 0 ? (int)$ht['harga_pasang'] : (int)$pl['harga_pasang'];
    $hrAsli = (int)($ht['harga_renovasi'] ?? 0) > 0 ? (int)$ht['harga_renovasi'] : (int)$pl['harga_renovasi'];
    $dp = min(80, max(0, (int)($ht['diskon_pasang_persen'] ?? 0)));
    $dr = min(80, max(0, (int)($ht['diskon_renovasi_persen'] ?? 0)));
    $pj = min(80, max(0, (int)($tp['promo_jasa_persen'] ?? 0)));
    $hpNet = (int)round($hpAsli * (100 - $dp) / 100 * (100 - $pj) / 100);
    $hrNet = (int)round($hrAsli * (100 - $dr) / 100 * (100 - $pj) / 100);
    return [
        'harga_pasang_asli' => $hpAsli,
        'harga_renovasi_asli' => $hrAsli,
        'diskon_pasang_persen' => $dp,
        'diskon_renovasi_persen' => $dr,
        'harga_pasang_net' => max(1000, $hpNet),
        'harga_renovasi_net' => max(1000, $hrNet),
        'label_promo' => trim((string)($ht['label_promo'] ?? '')),
        'promo_jasa_persen' => $pj,
        'promo_jasa_judul' => trim((string)($tp['promo_jasa_judul'] ?? '')),
    ];
}

function daftar_toko_terverifikasi(?string $tipe = null): array {
    $where = "WHERE u.role = 'tukang' AND tp.verified = 1";
    $params = [];
    if ($tipe !== null && $tipe !== '') {
        $t = strtolower(trim($tipe)) === 'renovasi' ? 'Renovasi' : 'Pemasangan';
        $where .= " AND (tp.spesialisasi LIKE ? OR tp.spesialisasi = 'Pemasangan & Renovasi Plafon')";
        $params[] = '%' . $t . '%';
    }
    $rows = all("SELECT u.id, u.nama AS pemilik, u.alamat, u.no_telepon,
                COALESCE(NULLIF(tp.nama_toko,''), u.nama) AS nama_toko,
                tp.deskripsi_toko, tp.nama_tukang_lapangan, tp.spesialisasi, tp.pengalaman, tp.lokasi,
                tp.nik_pemilik, tp.alamat_pemilik, tp.foto_toko, tp.foto_tukang,
                tp.promo_jasa_persen, tp.promo_jasa_judul,
                ROUND(AVG(ul.rating), 1) AS rating_avg, COUNT(ul.id) AS jumlah_ulasan
                FROM tb_user u
                JOIN tukang_profiles tp ON tp.user_id = u.id
                LEFT JOIN ulasan ul ON ul.tukang_id = u.id
                $where
                GROUP BY u.id, u.nama, u.alamat, u.no_telepon, tp.nama_toko, tp.deskripsi_toko, tp.nama_tukang_lapangan, tp.spesialisasi, tp.pengalaman, tp.lokasi, tp.nik_pemilik, tp.alamat_pemilik, tp.foto_toko, tp.foto_tukang, tp.promo_jasa_persen, tp.promo_jasa_judul
                ORDER BY rating_avg DESC, jumlah_ulasan DESC, nama_toko ASC", $params);
    foreach ($rows as &$r) {
        $r['foto_toko_url'] = url(!empty($r['foto_toko']) && is_file(__DIR__ . '/' . $r['foto_toko']) ? $r['foto_toko'] : 'uploads/toko/default_toko.jpg');
        $r['foto_tukang_url'] = url(!empty($r['foto_tukang']) && is_file(__DIR__ . '/' . $r['foto_tukang']) ? $r['foto_tukang'] : 'uploads/toko/default_tukang.jpg');
        $r['daftar_harga'] = [];
        foreach (all('SELECT id, nama FROM jenis_plafon WHERE aktif=1 ORDER BY id') as $jp) {
            $r['daftar_harga'][(int)$jp['id']] = ['nama' => $jp['nama']] + harga_toko_untuk_plafon((int)$r['id'], (int)$jp['id']);
        }
    }
    unset($r);
    return $rows;
}

function buat_pesanan(array $u, array $d): array {
    $tokoId = (int)($d['toko_id'] ?? 0);
    $toko = one("SELECT u.id, COALESCE(NULLIF(tp.nama_toko,''), u.nama) AS nama_toko
                 FROM tb_user u JOIN tukang_profiles tp ON tp.user_id=u.id
                 WHERE u.id=? AND u.role='tukang' AND tp.verified=1", [$tokoId]);
    if (!$toko) return ['err' => 'Pilih toko terverifikasi terlebih dahulu.'];
    $pl = one('SELECT * FROM jenis_plafon WHERE id=? AND aktif=1', [(int)$d['plafon']]);
    if (!$pl || !in_array($d['tipe'], ['Pemasangan', 'Renovasi'], true)) return ['err' => 'Jenis layanan tidak valid.'];
    $luas = (float)str_replace(',', '.', (string)$d['luas']);
    if ($luas <= 0 || $luas > 5000) return ['err' => 'Luas pekerjaan harus lebih dari 0 dan maksimal 5000 m².'];
    if (!isset(METODE[$d['metode']]) || !in_array($d['metode'], ['qris', 'cash'], true)) return ['err' => 'Pilih metode pembayaran (QRIS atau Tunai).'];
    $dpPersen = (int)($d['dp_persen'] ?? 100);
    if ($d['metode'] === 'qris') {
        if (!in_array($dpPersen, [30, 50, 70, 100], true)) return ['err' => 'Pilih persentase pembayaran DP QRIS (30%, 50%, 70%, atau 100%).'];
    } else {
        $dpPersen = 100;
    }
    if ($d['nama'] === '' || $d['telp'] === '' || $d['alamat'] === '') return ['err' => 'Nama, nomor telepon, dan alamat wajib diisi.'];
    if (!nama_kapital_ok($d['nama'])) return ['err' => 'Nama pemesan hanya boleh huruf (tanpa angka/simbol) dengan huruf awal kapital di setiap kata (contoh: Budi Santoso).'];
    if (!preg_match('/^[0-9+\-\s()]{8,20}$/', $d['telp'])) return ['err' => 'Format nomor telepon tidak valid.'];
    $tgl = DateTime::createFromFormat('Y-m-d', $d['tanggal']);
    if (!$tgl || $tgl->format('Y-m-d') !== $d['tanggal'] || $d['tanggal'] < date('Y-m-d')) return ['err' => 'Tanggal pengerjaan tidak boleh sebelum hari ini.'];
    $bang = in_array($d['bangunan'], BANGUNAN, true) ? $d['bangunan'] : 'Rumah Tinggal';
    $htInfo = harga_toko_untuk_plafon($tokoId, (int)$pl['id']);
    $harga = (int)($d['tipe'] === 'Pemasangan' ? $htInfo['harga_pasang_net'] : $htInfo['harga_renovasi_net']);
    $subtotal = (int)round($harga * $luas);
    $keu = hitung_keuangan_pesanan($subtotal);
    $lay = (int)val('SELECT id FROM layanan WHERE nama=?', [$d['tipe'] . ' Plafon']) ?: null;
    $pdo = db(); $pdo->beginTransaction();
    try {
        q('INSERT INTO pesanan(pelanggan_id,tukang_id,layanan_id,jenis_plafon_id,tipe_pekerjaan,jenis_bangunan,nama_pemesan,telp,alamat,tanggal_pengerjaan,deskripsi,luas,harga_per_m,subtotal,ppn_persen,nominal_ppn,fee_web_persen,nominal_fee_web,pendapatan_toko_persen,nominal_pendapatan_toko,total)
           VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            $u['id'], $tokoId, $lay, $pl['id'], $d['tipe'], $bang, $d['nama'], $d['telp'], $d['alamat'],
            $d['tanggal'], $d['deskripsi'], $luas, $harga,
            $keu['subtotal'], $keu['ppn_persen'], $keu['nominal_ppn'],
            $keu['fee_web_persen'], $keu['nominal_fee_web'],
            $keu['pendapatan_toko_persen'], $keu['nominal_pendapatan_toko'],
            $keu['total']
        ]);
        $id = (int)$pdo->lastInsertId();
        $kode = sprintf('TBG-%s-%05d', date('y'), $id);
        q('UPDATE pesanan SET kode=? WHERE id=?', [$kode, $id]);
        $nominalBayar = (int)round($keu['total'] * $dpPersen / 100);
        q('INSERT INTO pembayaran(pesanan_id,metode,dp_persen,jumlah) VALUES(?,?,?,?)', [$id, $d['metode'], $dpPersen, $nominalBayar]);
        notify($tokoId, 'Pesanan baru masuk ke toko', "Pesanan $kode dari {$d['nama']} masuk ke {$toko['nama_toko']}.");
        foreach (all("SELECT id FROM tb_user WHERE role='admin'") as $a)
            notify((int)$a['id'], 'Pesanan marketplace baru', "Pesanan $kode dari {$d['nama']} ke {$toko['nama_toko']} telah dibuat.");
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); return ['err' => 'Gagal menyimpan pesanan. Coba lagi.']; }
    return ['kode' => $kode];
}

function ubah_status(int $id, string $to, array $actor, string $alasan = ''): ?string {
    $p = one('SELECT * FROM pesanan WHERE id=?', [$id]);
    if (!$p) return 'Pesanan tidak ditemukan.';
    $role = $actor['role']; $from = $p['status'];
    $isOwnerCust = in_array($role, ['pelanggan', 'pengguna'], true) && (int)$p['pelanggan_id'] === (int)$actor['id'];
    $isMyToko    = $role === 'tukang' && (int)$p['tukang_id'] === (int)$actor['id'];
    $kuasa = $role === 'admin';
    $ok = match (true) {
        $to === 'diterima' => $from === 'menunggu' && ($kuasa || $isMyToko),
        $to === 'diproses' => $from === 'diterima' && $p['tukang_id'] && ($kuasa || $isMyToko),
        $to === 'selesai'  => $from === 'diproses' && ($kuasa || $isMyToko) && selesai_file($id) !== null,
        $to === 'dibatalkan' => in_array($from, ['menunggu', 'diterima', 'diproses'], true)
            && ($kuasa || ($isOwnerCust && $from === 'menunggu') || $isMyToko),
        default => false,
    };
    if (!$ok) return 'Perubahan status tidak diizinkan.';
    $pdo = db(); $pdo->beginTransaction();
    try {
        if ($to === 'dibatalkan') {
            q("UPDATE pesanan SET status='dibatalkan', alasan_batal=?, dibatalkan_oleh=? WHERE id=?", [$alasan ?: null, $role, $id]);
        } elseif ($to === 'selesai') {
            if (!selesai_file($id)) { $pdo->rollBack(); return 'Bukti foto penyelesaian pemasangan wajib diunggah terlebih dahulu sebelum menandai pesanan selesai.'; }
            q("UPDATE pesanan SET status='selesai', selesai_at=NOW() WHERE id=?", [$id]);
            q("UPDATE pembayaran SET status='lunas', dibayar_at=COALESCE(dibayar_at,NOW()) WHERE pesanan_id=?", [$id]);
            $subtotal = (int)($p['subtotal'] > 0 ? $p['subtotal'] : $p['total']);
            $feePct = (int)($p['fee_web_persen'] > 0 ? $p['fee_web_persen'] : FEE_WEB_PERSEN);
            $upahAdm = upah_admin_pesanan($p);
            $admId = (int)(val("SELECT id FROM tb_user WHERE role='admin' ORDER BY id ASC LIMIT 1") ?? 0);
            if ($upahAdm > 0) {
                q('INSERT IGNORE INTO penghasilan_admin(pesanan_id,admin_id,total_pesanan,persen,upah_admin) VALUES(?,?,?,?,?)', [
                    $id, $admId ?: null, $subtotal, $feePct, $upahAdm
                ]);
            }
            if ($p['tukang_id']) {
                $hakToko = (int)($p['nominal_pendapatan_toko'] > 0 ? $p['nominal_pendapatan_toko'] : floor($subtotal * UPAH_PERSEN / 100));
                if (q('INSERT IGNORE INTO penghasilan_tukang(pesanan_id,tukang_id,total_pesanan,persen,upah) VALUES(?,?,?,?,?)', [$id, $p['tukang_id'], $subtotal, UPAH_PERSEN, $hakToko])->rowCount()) {
                    q('UPDATE tukang_profiles SET saldo=saldo+? WHERE user_id=?', [$hakToko, $p['tukang_id']]);
                    notify((int)$p['tukang_id'], 'Penghasilan toko masuk ke saldo', "Penghasilan bersih (" . UPAH_PERSEN . "%) sebesar " . rupiah($hakToko) . " dari pesanan {$p['kode']} masuk ke saldo toko.");
                }
            }
        } else {
            q('UPDATE pesanan SET status=? WHERE id=?', [$to, $id]);
        }
        $label = STATUS[$to][0];
        if ($to === 'diterima') {
            notify((int)$p['pelanggan_id'], 'Pesanan diterima toko', "Pesanan {$p['kode']} telah diterima dan sedang dijadwalkan tukangnya oleh toko.");
        } else {
            notify((int)$p['pelanggan_id'], 'Status pesanan diperbarui', "Pesanan {$p['kode']} kini: $label.");
        }
        if ($to === 'dibatalkan' && $p['tukang_id'] && $role !== 'tukang') notify((int)$p['tukang_id'], 'Pesanan dibatalkan', "Pesanan {$p['kode']} dibatalkan.");
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); return 'Gagal memperbarui status.'; }
    return null;
}

function rating_tukang(int $id): array {
    $r = one('SELECT ROUND(AVG(rating),1) avg, COUNT(*) n FROM ulasan WHERE tukang_id=?', [$id]);
    return ['avg' => $r['avg'] ?? null, 'n' => (int)($r['n'] ?? 0)];
}

const ORDER_SELECT = 'SELECT p.*, jp.nama plafon, pb.metode, COALESCE(pb.dp_persen,100) dp_persen, COALESCE(pb.jumlah,p.total) pay_jumlah, pb.status pay_status, pb.dibayar_at,
    COALESCE(NULLIF(tp.nama_toko,""), t.nama) tukang_nama, tp.nama_tukang_lapangan, c.nama pelanggan_nama
    FROM pesanan p LEFT JOIN jenis_plafon jp ON jp.id=p.jenis_plafon_id LEFT JOIN pembayaran pb ON pb.pesanan_id=p.id
    LEFT JOIN tb_user t ON t.id=p.tukang_id LEFT JOIN tukang_profiles tp ON tp.user_id=t.id LEFT JOIN tb_user c ON c.id=p.pelanggan_id ';

function pay_summary_text(array $p): string {
    $met = METODE[$p['metode'] ?? ''] ?? '-';
    $dp = (int)($p['dp_persen'] ?? 100);
    $st = $p['pay_status'] ?? 'belum_bayar';
    $jml = (int)($p['pay_jumlah'] ?? $p['total']);
    $sisa = max(0, (int)$p['total'] - $jml);
    $waktu = !empty($p['dibayar_at']) ? ' (' . tgl($p['dibayar_at']) . ' ' . jam($p['dibayar_at']) . ')' : '';
    if (($p['metode'] ?? '') === 'qris' && $dp < 100) {
        $opsi = "DP {$dp}% (" . rupiah($jml) . ", sisa " . rupiah($sisa) . " dibayar tunai saat selesai)";
        if ($st === 'lunas') return "{$met} ({$opsi}) — Lunas 100%{$waktu}";
        if ($st === 'dp_lunas') return "{$met} ({$opsi}) — DP {$dp}% Lunas{$waktu}, Sisa " . rupiah($sisa) . " belum dibayar";
        return "{$met} ({$opsi}) — Belum dibayar";
    }
    $opsi = ($p['metode'] ?? '') === 'qris' ? 'Bayar Penuh 100%' : 'Bayar di Tempat (COD)';
    return "{$met} ({$opsi}) — " . ($st === 'lunas' ? 'Lunas' . $waktu : 'Belum dibayar');
}

function order_detail_html(array $p): string {
    $sub = (int)($p['subtotal'] > 0 ? $p['subtotal'] : $p['total']);
    $ppn = (int)($p['nominal_ppn'] ?? 0);
    $rows = [
        ['🏪', 'Toko Pilihan', $p['tukang_nama'] ?: '-'],
        ['⚒', 'Jenis Layanan', $p['tipe_pekerjaan'] . ' ' . ($p['plafon'] ?? 'Plafon')],
        ['👤', 'Nama Pemesan', $p['nama_pemesan']],
        ['☎', 'Nomor Telepon', $p['telp']],
        ['📍', 'Alamat', $p['alamat'] . ' (' . $p['jenis_bangunan'] . ')'],
        ['📅', 'Tanggal Pengerjaan', tgl($p['tanggal_pengerjaan'], true)],
        ['📐', 'Luas', rtrim(rtrim(number_format((float)$p['luas'], 2, ',', '.'), '0'), ',') . ' m² × ' . rupiah($p['harga_per_m']) . ' = ' . rupiah($sub)],
        ['🧾', 'PPN (' . (int)($p['ppn_persen'] ?? PPN_PERSEN) . '% ditanggung pembeli)', rupiah($ppn)],
        ['💬', 'Deskripsi Pekerjaan', $p['deskripsi'] ?: '-'],
        ['💳', 'Metode Pembayaran', pay_summary_text($p)]
    ];
    $tukangLap = trim((string)($p['nama_tukang_ditugaskan'] ?? ($p['nama_tukang_lapangan'] ?? '')));
    if ($tukangLap !== '') $rows[] = ['🛠', 'Tukang dari Toko', $tukangLap];
    if ($est = estimasi_text($p)) $rows[] = ['🚚', 'Estimasi Kedatangan Tukang', $est];
    $h = '<div class="detail"><dl>';
    foreach ($rows as [$i, $l, $v]) $h .= '<dt>' . $i . '</dt><dd><small>' . e($l) . '</small>' . e($v) . '</dd>';
    return $h . '</dl><p style="margin:18px 0 0">Total Tagihan Pembeli: <span class="total">' . rupiah($p['total']) . '</span></p></div>';
}

function default_hari(array $p): int { return max(0, min(30, (int)floor((strtotime((string)$p['tanggal_pengerjaan']) - strtotime('today')) / 86400))); }
function set_estimasi(int $pesananId, int $tukangId, int $hari, string $catatan = ''): void {
    $hari = max(0, min(30, $hari));
    q('INSERT INTO jadwal_kedatangan(pesanan_id,tukang_id,tanggal_datang,catatan) VALUES(?,?,DATE_ADD(CURDATE(), INTERVAL ? DAY),?) ON DUPLICATE KEY UPDATE tukang_id=VALUES(tukang_id), tanggal_datang=VALUES(tanggal_datang), catatan=VALUES(catatan)', [$pesananId, $tukangId, $hari, $catatan ?: null]);
    $p = one('SELECT p.pelanggan_id, p.kode, j.tanggal_datang FROM pesanan p JOIN jadwal_kedatangan j ON j.pesanan_id=p.id WHERE p.id=?', [$pesananId]);
    if ($p) notify((int)$p['pelanggan_id'], 'Estimasi kedatangan tukang', 'Tukang dari toko untuk pesanan ' . $p['kode'] . ' akan datang ' . ($hari === 0 ? 'hari ini' : $hari . ' hari lagi') . ' (' . tgl($p['tanggal_datang'], true) . ').');
}
function estimasi_info(array $p): ?array { return one('SELECT tanggal_datang, catatan, DATEDIFF(tanggal_datang, CURDATE()) hari FROM jadwal_kedatangan WHERE pesanan_id=?', [$p['id']]); }
function estimasi_text(array $p): string {
    $st = $p['status'] ?? '';
    if ($st === 'diproses') return 'Tukang dari toko sudah di lokasi dan pekerjaan sedang berlangsung.';
    if ($st !== 'diterima') return '';
    $j = estimasi_info($p); if (!$j) return 'Toko belum menentukan jadwal kedatangan tukang.';
    $h = (int)$j['hari']; $d = tgl($j['tanggal_datang'], true);
    return ($h > 0 ? "Tukang datang $h hari lagi ($d)" : ($h === 0 ? "Tukang datang hari ini ($d)" : 'Jadwal kedatangan terlewat ' . abs($h) . " hari ($d), hubungi toko/admin")) . ($j['catatan'] ? ' — ' . $j['catatan'] : '');
}
function estimasi_short(array $p): string {
    if (($p['status'] ?? '') !== 'diterima' || empty($p['tukang_id'])) return '';
    $j = estimasi_info($p); if (!$j) return '🚚 Jadwal belum ditentukan';
    $h = (int)$j['hari']; return $h > 0 ? "🚚 Tiba $h hari lagi" : ($h === 0 ? '🚚 Tiba hari ini' : '🚚 Terlambat ' . abs($h) . ' hari');
}

function qris_file(): ?string {
    foreach (['png', 'jpg', 'jpeg', 'webp'] as $x) { $f = __DIR__ . '/assets/img/qris.' . $x; if (is_file($f)) return 'assets/img/qris.' . $x . '?v=' . filemtime($f); }
    return null;
}
function bukti_file(int $pesananId): ?string {
    $g = glob(__DIR__ . '/uploads/bukti/bukti_' . $pesananId . '_*.*'); if (!$g) return null;
    usort($g, fn($a, $b) => filemtime($b) <=> filemtime($a)); return 'uploads/bukti/' . basename($g[0]);
}
function selesai_file(int $pesananId): ?string {
    $g = glob(__DIR__ . '/uploads/selesai/selesai_' . $pesananId . '_*.*'); if (!$g) return null;
    usort($g, fn($a, $b) => filemtime($b) <=> filemtime($a)); return 'uploads/selesai/' . basename($g[0]);
}
function qris_html(array $p, string $back): string {
    if (($p['metode'] ?? '') !== 'qris' || $p['status'] === 'dibatalkan') return '';
    $dp = (int)($p['dp_persen'] ?? 100);
    $tagihan = (int)($p['pay_jumlah'] ?? round((int)$p['total'] * $dp / 100));
    $sisa = max(0, (int)$p['total'] - $tagihan);
    $waktu = !empty($p['dibayar_at']) ? ' pada ' . tgl($p['dibayar_at']) . ' ' . jam($p['dibayar_at']) : '';
    if (($p['pay_status'] ?? '') === 'lunas')
        return '<div class="card" style="margin-top:24px;text-align:center"><h3>Pembayaran QRIS</h3><p><span class="badge ok">Lunas 100%</span></p><p class="muted">Pembayaran ' . e($p['kode']) . ' sebesar <b>' . rupiah($p['total']) . '</b> sudah lunas' . $waktu . '.</p></div>';
    if (($p['pay_status'] ?? '') === 'dp_lunas')
        return '<div class="card" style="margin-top:24px;text-align:center"><h3>Pembayaran QRIS (DP ' . $dp . '%)</h3><p><span class="badge info">DP ' . $dp . '% Terverifikasi Lunas</span></p><p class="muted">Pembayaran DP ' . $dp . '% pesanan ' . e($p['kode']) . ' sebesar <b>' . rupiah($tagihan) . '</b> sudah diverifikasi admin' . $waktu . '.<br>Sisa tagihan sebesar <b>' . rupiah($sisa) . '</b> dibayarkan tunai langsung setelah pekerjaan selesai.</p></div>';
    $f = qris_file();
    $img = $f ? '<div style="display:flex;justify-content:center;align-items:center;margin:0 auto 14px auto"><img src="' . e(url($f)) . '" alt="QRIS pembayaran Tufon.com" style="display:block;margin:0 auto;max-width:300px;width:100%;border:1px solid var(--line);border-radius:12px;padding:8px;background:#fff"></div>'
              : '<p class="muted">QR pembayaran belum diatur oleh admin. Hubungi admin via WhatsApp untuk meminta QRIS.</p>';
    $b = bukti_file((int)$p['id']);
    $st = $b ? '<p style="margin:14px 0 4px"><span class="badge warn">Bukti terkirim — menunggu verifikasi admin</span></p><p><img src="' . e(url($b)) . '" alt="Bukti pembayaran" style="display:block;margin:8px auto;max-width:200px;border:1px solid var(--line);border-radius:10px"></p>' : '';
    $ketDp = $dp < 100
        ? 'Pembayaran DP <b>' . $dp . '%</b> dari total ' . rupiah($p['total']) . ' (termasuk PPN 12%, sisa ' . rupiah($sisa) . ' dibayar saat selesai).'
        : 'Pembayaran Penuh <b>100% (Lunas)</b> dari total ' . rupiah($p['total']) . ' (termasuk PPN 12%).';
    return '<div class="card" style="margin-top:24px;text-align:center"><h3>Bayar dengan QRIS</h3>' . $img
        . '<p style="margin:14px 0 4px">Scan QR di atas dari aplikasi pembayaran apa pun, lalu bayar sebesar</p>'
        . '<p class="total" style="margin:0">' . rupiah($tagihan) . '</p>'
        . '<p class="muted sm" style="margin:6px 0 2px">' . $ketDp . '</p>'
        . '<p class="muted sm">Cantumkan ID pesanan <b>' . e($p['kode']) . '</b> pada catatan pembayaran.</p>' . $st
        . '<form method="post" enctype="multipart/form-data" action="' . e(url('pelanggan/bayar.php')) . '">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$p['id'] . '"><input type="hidden" name="back" value="' . e($back) . '">'
        . '<label for="bk' . (int)$p['id'] . '" style="text-align:left">' . ($b ? 'Ganti foto bukti pembayaran' : 'Unggah foto bukti pembayaran') . ' (PNG/JPG/WEBP, maks. 3 MB)</label><input id="bk' . (int)$p['id'] . '" type="file" name="bukti" accept="image/png,image/jpeg,image/webp" required>'
        . '<p><button class="btn blue">' . ($b ? 'Kirim Ulang Bukti' : 'Kirim Bukti Pembayaran') . '</button></p></form></div>';
}
