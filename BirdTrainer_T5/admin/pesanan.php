<?php
require_once __DIR__ . '/bootstrap.php';

$activePage = 'pesanan';
$pageTitle = 'Data Booking';

require __DIR__ . '/partials/header.php';
?>
<section class="page-intro">
    <p class="eyebrow">BOOKING PELANGGAN</p>
    <h2>Semua permintaan booking</h2>
    <p><?= count($daftarBooking) ?> booking tersimpan pada sesi browser yang sedang aktif.</p>
</section>

<section class="content-panel">
    <?php if ($daftarBooking === []): ?>
        <div class="empty-state">
            <span class="empty-icon">▤</span>
            <h3>Data booking masih kosong</h3>
            <p>Setelah form booking dikirim, datanya akan tampil di sini.</p>
            <a href="../booking.php" class="admin-primary-button">
                Buka halaman booking <span>→</span>
            </a>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode / Waktu</th>
                        <th>Pelanggan</th>
                        <th>Kontak</th>
                        <th>Layanan</th>
                        <th>Estimasi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($daftarBooking) as $item): ?>
                        <tr>
                            <td>
                                <span class="booking-code">
                                    <?= admin_escape($item['id'] ?? '') ?>
                                </span>
                                <small class="table-subtext">
                                    <?= admin_escape($item['waktu'] ?? '') ?>
                                </small>
                            </td>
                            <td><?= admin_escape($item['nama'] ?? '') ?></td>
                            <td><?= admin_escape($item['whatsapp'] ?? '') ?></td>
                            <td><?= admin_escape($item['layanan'] ?? '') ?></td>
                            <td>Rp <?= number_format((float) ($item['harga'] ?? 0), 0, ',', '.') ?></td>
                            <td class="note-cell">
                                <?= nl2br(admin_escape($item['catatan'] ?? '')) ?: '—' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
