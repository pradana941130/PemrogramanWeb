<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /auth/login.php');
    exit;
}
if ($_SESSION['role'] !== 'user') {
    http_response_code(403);
    die('Akses ditolak.');
}
require_once __DIR__ . '/../config/koneksi.php';

$data_mobil = $koneksi->query("SELECT nama_mobil, merk, tahun, harga_sewa, status FROM mobil WHERE status = 'tersedia' ORDER BY id ASC");

$page_title = 'Beranda';
include __DIR__ . '/../templates/header.php';
?>

<h1>Mobil Tersedia</h1>
<table>
    <thead>
        <tr><th>Nama Mobil</th><th>Merk</th><th>Tahun</th><th>Harga/Hari</th></tr>
    </thead>
    <tbody>
        <?php while ($m = $data_mobil->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($m['nama_mobil']) ?></td>
            <td><?= htmlspecialchars($m['merk']) ?></td>
            <td><?= htmlspecialchars($m['tahun']) ?></td>
            <td>Rp <?= number_format((int)$m['harga_sewa'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../templates/footer.php'; ?>
