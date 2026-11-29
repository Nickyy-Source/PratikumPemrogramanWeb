<?php
require_once __DIR__ . '/bootstrap.php';

$activePage = 'pesanan';
$pageTitle = 'Data Booking';

if (!isset($_SESSION['csrf_booking'])) {
    $_SESSION['csrf_booking'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_booking'];
$flash = $_SESSION['flash_booking'] ?? '';
unset($_SESSION['flash_booking']);
$error = '';
$hargaLayanan = [];
foreach ($daftarLayanan as $layananTersedia) {
    if (in_array($layananTersedia['status'], ['Tersedia', 'Konsultasi'], true)) {
        $hargaLayanan[$layananTersedia['nama']] = (int) $layananTersedia['harga'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = (string) ($_POST['csrf'] ?? '');
    if (!hash_equals($csrf, $postedToken)) {
        $_SESSION['flash_booking'] = 'Formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
        header('Location: pesanan.php');
        exit;
    }

    $action = (string) ($_POST['aksi'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $bookings = $_SESSION['pesanan_birdtrainer'] ?? [];

    if ($id === false || $id < 0 || !array_key_exists($id, $bookings)) {
        $_SESSION['flash_booking'] = 'Data booking tidak ditemukan.';
        header('Location: pesanan.php');
        exit;
    }

    if ($action === 'hapus') {
        unset($bookings[$id]);
        $_SESSION['pesanan_birdtrainer'] = array_values($bookings);
        $_SESSION['flash_booking'] = 'Booking berhasil dihapus.';
        header('Location: pesanan.php');
        exit;
    }

    if ($action === 'simpan') {
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));
        $layanan = trim((string) ($_POST['layanan'] ?? ''));
        $catatan = trim((string) ($_POST['catatan'] ?? ''));

        if ($nama === '' || $whatsapp === '' || !isset($hargaLayanan[$layanan])) {
            $_SESSION['flash_booking'] = 'Isi nama, nomor WhatsApp, dan pilih layanan yang tersedia.';
            header('Location: pesanan.php?edit=' . $id);
            exit;
        }

        $bookings[$id]['nama'] = $nama;
        $bookings[$id]['whatsapp'] = $whatsapp;
        $bookings[$id]['layanan'] = $layanan;
        $bookings[$id]['harga'] = $hargaLayanan[$layanan];
        $bookings[$id]['catatan'] = $catatan;
        $_SESSION['pesanan_birdtrainer'] = $bookings;
        $_SESSION['flash_booking'] = 'Data booking berhasil diperbarui.';
        header('Location: pesanan.php');
        exit;
    }

    $_SESSION['flash_booking'] = 'Aksi booking tidak dikenal.';
    header('Location: pesanan.php');
    exit;
}

$bookings = $_SESSION['pesanan_birdtrainer'] ?? [];
$totalEstimasi = array_sum(array_map(static fn($booking) => (float) ($booking['harga'] ?? 0), $bookings));
$editIndex = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$editBooking = $editIndex !== false && $editIndex !== null && $editIndex >= 0
    ? ($bookings[$editIndex] ?? null)
    : null;
if (isset($_GET['edit']) && $editBooking === null) {
    $error = 'Data booking yang akan diubah tidak ditemukan.';
}

require __DIR__ . '/partials/header.php';
?>
<section class="page-intro booking-hero">
    <div class="booking-hero-copy">
        <p class="eyebrow">BOOKING PELANGGAN</p>
        <h2>Semua permintaan booking</h2>
        <p>Kelola detail pelanggan dan layanan dalam satu tempat.</p>
    </div>
    <div class="booking-hero-badge" aria-hidden="true"><span>BT</span><strong>BirdTrainer<br>Booking Desk</strong></div>
</section>
<section class="booking-stats" aria-label="Ringkasan booking">
    <article class="booking-stat-card">
        <span class="booking-stat-icon">01</span>
        <div><p>Total booking</p><strong><?= count($bookings) ?></strong><small>permintaan diterima</small></div>
    </article>
    <article class="booking-stat-card booking-stat-highlight">
        <span class="booking-stat-icon">Rp</span>
        <div><p>Total estimasi</p><strong>Rp <?= number_format($totalEstimasi, 0, ',', '.') ?></strong><small>akumulasi seluruh booking</small></div>
    </article>
</section>

<?php if ($flash !== ''): ?>
    <div class="crud-alert"><?= admin_escape($flash) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="crud-alert error"><?= admin_escape($error) ?></div>
<?php endif; ?>

<?php if ($editBooking !== null): ?>
    <section class="content-panel booking-edit-panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">UBAH DATA</p>
                <h2>Edit booking <?= admin_escape($editBooking['id'] ?? '') ?></h2>
            </div>
            <a class="text-link" href="pesanan.php">Batal</a>
        </div>
        <form class="booking-form" method="post">
            <input type="hidden" name="csrf" value="<?= admin_escape($csrf) ?>">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= (int) $editIndex ?>">
            <label>Nama pelanggan
                <input name="nama" maxlength="100" required value="<?= admin_escape($editBooking['nama'] ?? '') ?>">
            </label>
            <label>No. WhatsApp
                <input name="whatsapp" type="tel" maxlength="30" required value="<?= admin_escape($editBooking['whatsapp'] ?? '') ?>">
            </label>
            <label>Layanan
                <select name="layanan" required>
                    <?php foreach ($hargaLayanan as $namaLayanan => $harga): ?>
                        <option value="<?= admin_escape($namaLayanan) ?>" <?= ($editBooking['layanan'] ?? '') === $namaLayanan ? 'selected' : '' ?>>
                            <?= admin_escape($namaLayanan) ?> — Rp <?= number_format($harga, 0, ',', '.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="booking-notes-field">Catatan
                <textarea name="catatan" rows="3"><?= admin_escape($editBooking['catatan'] ?? '') ?></textarea>
            </label>
            <div class="booking-submit-row">
                <button class="admin-primary-button" type="submit">Simpan perubahan</button>
            </div>
        </form>
    </section>
<?php endif; ?>

<section class="content-panel booking-list-panel">
    <div class="booking-list-toolbar">
        <div><p class="eyebrow">DATA MASUK</p><h2>Daftar booking</h2></div>
        <span class="booking-count-pill"><?= count($bookings) ?> booking</span>
    </div>
    <?php if ($bookings === []): ?>
        <div class="empty-state">
            <span class="empty-icon">â–¤</span>
            <h3>Data booking masih kosong</h3>
            <p>Setelah form booking dikirim, datanya akan tampil di sini.</p>
            <a href="../booking.php" class="admin-primary-button">
                Buka halaman booking <span>â†’</span>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($bookings, true) as $index => $item): ?>
                        <tr>
                            <td>
                                <span class="booking-code"><?= admin_escape($item['id'] ?? '') ?></span>
                                <small class="table-subtext"><?= admin_escape($item['waktu'] ?? '') ?></small>
                            </td>
                            <td><?= admin_escape($item['nama'] ?? '') ?></td>
                            <td><?= admin_escape($item['whatsapp'] ?? '') ?></td>
                            <td><?= admin_escape($item['layanan'] ?? '') ?></td>
                            <td>Rp <?= number_format((float) ($item['harga'] ?? 0), 0, ',', '.') ?></td>
                            <td class="note-cell"><?= nl2br(admin_escape($item['catatan'] ?? '')) ?: '—' ?></td>
                            <td class="booking-actions">
                                <a class="booking-edit-link" href="pesanan.php?edit=<?= (int) $index ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Hapus booking ini?')">
                                    <input type="hidden" name="csrf" value="<?= admin_escape($csrf) ?>">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?= (int) $index ?>">
                                    <button class="booking-delete-button" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
