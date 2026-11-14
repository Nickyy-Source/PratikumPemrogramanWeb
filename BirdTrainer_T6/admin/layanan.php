<?php
require_once __DIR__ . '/bootstrap.php';

$activePage = 'layanan';
$pageTitle = 'Kelola Layanan';

require __DIR__ . '/partials/header.php';
?>
<section class="page-intro">
    <p class="eyebrow">KATALOG BIRDTRAINER</p>
    <h2>Daftar layanan</h2>
    <p>Informasi layanan yang ditampilkan pada halaman publik BirdTrainer.</p>
</section>

<section class="service-admin-grid">
    <?php foreach ($daftarLayanan as $index => $layanan): ?>
        <article class="service-admin-card">
            <div class="service-card-top">
                <span class="service-number">0<?= $index + 1 ?></span>
                <span class="status-pill"><?= admin_escape($layanan['status']) ?></span>
            </div>

            <div class="service-symbol" aria-hidden="true">
                <?= $index === 0 ? '☼' : ($index === 1 ? '◷' : '✦') ?>
            </div>

            <h3><?= admin_escape($layanan['nama']) ?></h3>
            <p>Layanan perawatan dan penitipan burung untuk pelanggan BirdTrainer.</p>

            <div class="service-price">
                <strong>Rp <?= number_format($layanan['harga'], 0, ',', '.') ?></strong>
                <span><?= admin_escape($layanan['satuan']) ?></span>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<p class="notice-note">
    Daftar ini mengikuti pilihan pada form booking. Harga katalog perlu disamakan
    dengan harga pada form dan proses booking.
</p>

<?php require __DIR__ . '/partials/footer.php'; ?>
