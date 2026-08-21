<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - Sewa Mobil' : 'Sewa Mobil' ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav>
    <span>Sewa Mobil</span>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <span>Halo, <?= htmlspecialchars($_SESSION['nama']) ?></span>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="/admin/admin_dashboard.php">Dashboard</a>
                <a href="/admin/kelola_mobil.php">Kelola Mobil</a>
            <?php else: ?>
                <a href="/user/user_home.php">Beranda</a>
            <?php endif; ?>
            <a href="/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="/auth/login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
