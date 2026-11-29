<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['simpan'])) {
    header('Location: booking.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$whatsapp = trim($_POST['whatsapp'] ?? '');
$layanan = trim($_POST['categories'] ?? '');
$catatan = trim($_POST['description'] ?? '');

require_once __DIR__ . '/koneksi.php';
$statement = koneksi_db()->prepare("SELECT nama_layanan, harga FROM tb_layanan WHERE nama_layanan = ? AND status IN ('Tersedia', 'Konsultasi') LIMIT 1");
$statement->execute([$layanan]);
$layananTerpilih = $statement->fetch();

if ($nama === '' || $whatsapp === '' || !$layananTerpilih) {
    header('Location: booking.php');
    exit;
}
$namaFoto = '';

if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $namaFoto = basename($_FILES['photo']['name']);
}

$booking = [
    'id' => 'BT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3))),
    'waktu' => date('d M Y, H:i'),
    'nama' => $nama,
    'whatsapp' => $whatsapp,
    'layanan' => $layanan,
    'harga' => (int) $layananTerpilih['harga'],
    'catatan' => $catatan,
    'foto' => $namaFoto,
];

$_SESSION['pesanan_birdtrainer'][] = $booking;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Diterima - BirdTrainer</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="booking-page">
        <section class="booking-box booking-success">
            <div class="success-mark" aria-hidden="true">✓</div>
            <p class="small-title">BOOKING TERCATAT</p>

            <h1>
                Terima kasih,
                <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>!
            </h1>
            <p>Permintaan booking kamu sudah dicatat di sesi browser ini.</p>

            <div class="php-hasil">
                <strong>Kode booking</strong><br>
                <?= htmlspecialchars($booking['id'], ENT_QUOTES, 'UTF-8') ?><br><br>

                <strong>No. WhatsApp</strong><br>
                <?= htmlspecialchars($whatsapp, ENT_QUOTES, 'UTF-8') ?><br><br>

                <strong>Layanan</strong><br>
                <?= htmlspecialchars($layanan, ENT_QUOTES, 'UTF-8') ?><br><br>

                <strong>Estimasi harga</strong><br>
                Rp <?= number_format($booking['harga'], 0, ',', '.') ?><br><br>

                <strong>Catatan</strong><br>
                <?= nl2br(htmlspecialchars($catatan !== '' ? $catatan : 'Tidak ada catatan', ENT_QUOTES, 'UTF-8')) ?>

                <?php if ($namaFoto !== ''): ?>
                    <br><br>
                    <strong>Nama file foto</strong><br>
                    <?= htmlspecialchars($namaFoto, ENT_QUOTES, 'UTF-8') ?>
                <?php endif; ?>
            </div>

            <div class="success-actions">
                <a href="booking.php" class="btn-booking">Booking Lagi</a>
                <a href="index.php" class="btn-secondary">Kembali ke Beranda</a>
            </div>
        </section>
    </main>
</body>
</html>
