<?php
$activePage = $activePage ?? '';
$pageTitle = $pageTitle ?? 'Panel BirdTrainer';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= admin_escape($pageTitle) ?> - BirdTrainer</title>
    <link rel="stylesheet" href="../css/admin.css?v=booking-20261129">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="admin-brand" href="index.php">
                <span class="brand-mark">B</span>
                <span>
                    <strong>BirdTrainer</strong>
                    <small>ADMIN PANEL</small>
                </span>
            </a>

            <p class="sidebar-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Navigasi admin">
                <a href="index.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
                    <span class="nav-icon">⌂</span>
                    Ringkasan
                </a>
                <a href="layanan.php" class="<?= $activePage === 'layanan' ? 'active' : '' ?>">
                    <span class="nav-icon">◇</span>
                    Kelola Layanan
                </a>
                <a href="pesanan.php" class="<?= $activePage === 'pesanan' ? 'active' : '' ?>">
                    <span class="nav-icon">▤</span>
                    Data Booking
                </a>
                <a href="pelanggan.php" class="<?= $activePage === 'pelanggan' ? 'active' : '' ?>">
                    <span class="nav-icon">◎</span>
                    Pelanggan
                </a>
            </nav>

            <div class="sidebar-bottom">
                <a href="../index.php" class="public-link">← Lihat website</a>
                <a href="../logout.php" class="logout-link">Keluar dari akun</a>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <button
                    type="button"
                    class="sidebar-toggle"
                    id="sidebar-toggle"
                    aria-label="Buka menu"
                >☰</button>

                <div class="topbar-heading">
                    <span>BirdTrainer / Admin</span>
                    <h1><?= admin_escape($pageTitle) ?></h1>
                </div>

                <div class="admin-user">
                    <span class="user-avatar">
                        <?= admin_escape(strtoupper(substr($adminNama, 0, 1))) ?>
                    </span>
                    <span class="user-name"><?= admin_escape($adminNama) ?></span>
                </div>
            </header>

            <div class="admin-content">
