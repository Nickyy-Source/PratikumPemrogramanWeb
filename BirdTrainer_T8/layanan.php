<?php
require_once __DIR__ . '/koneksi.php';
$layananPublik = [];
try {
    $query = koneksi_db()->query("SELECT nama_layanan, harga, satuan, status FROM tb_layanan WHERE status IN ('Tersedia', 'Konsultasi') ORDER BY id_layanan");
    $layananPublik = $query->fetchAll();
} catch (Throwable $exception) {
    $layananPublik = [];
}
$gambarLayanan = [
    'Penitipan Harian' => 'manuk5.jpg',
    'Penitipan Mingguan' => 'manuk4.jpg',
    'Perawatan Khusus' => 'manuk.jpg',
];
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - BirdTrainer</title>
        <link rel="stylesheet" href="css/style.css">

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <img src="images/logo.png" alt="BirdTrainer">
            <span>BirdTrainer</span>
        </div>

        <div class="menu">
            <a href="index.php">Beranda</a>
            <a href="layanan.php" class="active">Layanan</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="kontak.php">Kontak</a>
        </div>

        <a href="login.php" class="btn-login-nav">Login</a>
        <a href="booking.php" class="btn-booking">Booking</a>
    </nav>


    <!-- Header Layanan -->
    <section class="page-header">
        <p class="small-title">LAYANAN KAMI</p>

        <h1>
            Perawatan Terbaik<br>
            Untuk Burungmu
        </h1>

        <p>
            Pilih layanan yang sesuai dengan kebutuhan
            burung selama dititipkan di BirdTrainer.
        </p>
    </section>


    <!-- Daftar Layanan -->
    <section class="services">
        <?php foreach ($layananPublik as $index => $layanan): ?>
            <?php $gambar = $gambarLayanan[$layanan['nama_layanan']] ?? 'burung.jpg'; ?>
            <div class="service-card">
                <div class="service-image">
                    <img src="images/<?= htmlspecialchars($gambar, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($layanan['nama_layanan'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="service-content">
                    <p class="service-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></p>
                    <h2><?= htmlspecialchars($layanan['nama_layanan'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p>Layanan perawatan burung yang dapat disesuaikan dengan kebutuhan dan durasi penitipan.</p>
                    <ul>
                        <li>Kandang bersih dan nyaman</li>
                        <li>Pemberian pakan dan minum</li>
                        <li>Pemantauan kondisi burung</li>
                        <li>Catatan kebutuhan saat booking</li>
                    </ul>
                    <div class="service-bottom">
                        <h3><?= $layanan['satuan'] === 'mulai dari' ? 'Mulai ' : '' ?>Rp<?= number_format((int) $layanan['harga'], 0, ',', '.') ?> <span><?= $layanan['satuan'] !== 'mulai dari' ? '/ ' . htmlspecialchars($layanan['satuan'], ENT_QUOTES, 'UTF-8') : '' ?></span></h3>
                        <a href="booking.php">Booking â†’</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if ($layananPublik === []): ?>
            <p class="service-empty">Belum ada layanan yang tersedia. Silakan hubungi BirdTrainer untuk informasi.</p>
        <?php endif; ?>
    </section>

    <!-- Informasi Tambahan -->
    <section class="info">

        <div>
            <p class="small-title">INFORMASI</p>
            <h2>
                Setiap Burung<br>
                Memiliki Kebutuhan Berbeda
            </h2>
        </div>

        <div>
            <p>
                Jika kamu memiliki kebutuhan khusus untuk burungmu,
                kamu bisa menyampaikannya saat melakukan booking.
                Tim BirdTrainer akan menyesuaikan perawatan
                berdasarkan informasi yang diberikan.
            </p>

            <a href="booking.php" class="btn-primary">
                Booking Sekarang
            </a>
        </div>

    </section>


    <!-- Footer -->
    <footer>

        <div class="footer-content">

            <div>
                <h2>BirdTrainer</h2>
                <p>
                    Penitipan dan perawatan burung
                    yang nyaman dan terpercaya.
                </p>
            </div>

            <div>
                <h3>Menu</h3>
                <a href="index.php">Beranda</a>
                <a href="layanan.php">Layanan</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="kontak.php">Kontak</a>
            </div>

            <div>
                <h3>Kontak</h3>
                <p>Malang, Jawa Timur</p>
                <p>08xxxxxxxxxx</p>
                <p>Senin - Minggu</p>
            </div>

        </div>

        <div class="copyright">
            © 2026 BirdTrainer. All Rights Reserved.
        </div>

    </footer>

</body>
</html>