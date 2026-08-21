<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /auth/login.php');
    exit;
}
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('Akses ditolak.');
}
require_once __DIR__ . '/../config/koneksi.php';

$total_mobil = $koneksi->query("SELECT COUNT(*) AS total FROM mobil")->fetch_assoc()['total'];
$tersedia = $koneksi->query("SELECT COUNT(*) AS total FROM mobil WHERE status = 'tersedia'")->fetch_assoc()['total'];
$disewa = $koneksi->query("SELECT COUNT(*) AS total FROM mobil WHERE status = 'disewa'")->fetch_assoc()['total'];

$page_title = 'Dashboard Admin';
include __DIR__ . '/../templates/header.php';
?>

<h1>Dashboard Admin</h1>
<p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>.</p>

<div class="cards">
    <div class="card"><h2><?= (int)$total_mobil ?></h2><p>Total Mobil</p></div>
    <div class="card"><h2><?= (int)$tersedia ?></h2><p>Tersedia</p></div>
    <div class="card"><h2><?= (int)$disewa ?></h2><p>Disewa</p></div>
</div>

<p style="margin-top:20px"><a href="/admin/kelola_mobil.php" class="btn">Kelola Data Mobil</a></p>

<?php include __DIR__ . '/../templates/footer.php'; ?>
