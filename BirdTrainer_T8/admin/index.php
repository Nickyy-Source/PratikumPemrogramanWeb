<?php
require_once __DIR__ . '/bootstrap.php';

$activePage = 'dashboard';
$pageTitle = 'Ringkasan';

require __DIR__ . '/partials/header.php';

$totalBooking = count($daftarBooking);
$totalPelanggan = count($daftarAkun);
$totalLayanan = count($daftarLayanan);
$totalHarian = 0;

foreach ($daftarBooking as $item) {
    if (($item['layanan'] ?? '') === 'Penitipan Harian') {
        $totalHarian++;
    }
}
?>
<section class="welcome-panel">
    <div>
        <p class="eyebrow">DASHBOARD BIRDTRAINER</p>
        <h2>Selamat datang, <?= admin_escape($adminNama) ?>.</h2>
        <p>Ringkasan booking dan layanan BirdTrainer untuk sesi ini.</p>
    </div>
    <a href="pesanan.php" class="admin-primary-button">
        Lihat data booking <span>→</span>
    </a>
</section>

<section class="stats-grid" aria-label="Ringkasan data">
    <article class="stat-card">
        <span class="stat-icon green">▤</span>
        <div>
            <p>Total booking</p>
            <strong><?= $totalBooking ?></strong>
            <small>tersimpan pada sesi ini</small>
        </div>
    </article>
    <article class="stat-card">
        <span class="stat-icon cream">◎</span>
        <div>
            <p>Akun pelanggan</p>
            <strong><?= $totalPelanggan ?></strong>
            <small>terdaftar di database</small>
        </div>
    </article>
    <article class="stat-card">
        <span class="stat-icon sage">L</span>
        <div>
            <p>Jumlah layanan</p>
            <strong><?= $totalLayanan ?></strong>
            <small>tersimpan di tabel layanan</small>
        </div>
    </article>
    <article class="stat-card">
        <span class="stat-icon sage">◇</span>
        <div>
            <p>Penitipan harian</p>
            <strong><?= $totalHarian ?></strong>
            <small>permintaan booking</small>
        </div>
    </article>
</section>

<section class="content-panel">
    <div class="panel-heading">
        <div>
            <p class="eyebrow">AKTIVITAS TERBARU</p>
            <h2>Booking terbaru</h2>
        </div>
        <a href="pesanan.php" class="text-link">Semua booking →</a>
    </div>

    <?php if ($daftarBooking === []): ?>
        <div class="empty-state">
            <span class="empty-icon">▤</span>
            <h3>Belum ada booking</h3>
            <p>Booking yang dikirim dari halaman publik akan muncul di sini.</p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Harga</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice(array_reverse($daftarBooking), 0, 5) as $item): ?>
                        <tr>
                            <td>
                                <span class="booking-code">
                                    <?= admin_escape($item['id'] ?? '') ?>
                                </span>
                            </td>
                            <td><?= admin_escape($item['nama'] ?? '') ?></td>
                            <td><?= admin_escape($item['layanan'] ?? '') ?></td>
                            <td>Rp <?= number_format((float) ($item['harga'] ?? 0), 0, ',', '.') ?></td>
                            <td><?= admin_escape($item['waktu'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
