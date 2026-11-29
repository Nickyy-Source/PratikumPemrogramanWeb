<?php
require_once __DIR__ . '/koneksi.php';
$layananBooking = [];
try {
    $query = koneksi_db()->query("SELECT nama_layanan, harga FROM tb_layanan WHERE status IN ('Tersedia', 'Konsultasi') ORDER BY id_layanan");
    $layananBooking = $query->fetchAll();
} catch (Throwable $exception) {
    $layananBooking = [
        ['nama_layanan' => 'Penitipan Harian', 'harga' => 25000],
        ['nama_layanan' => 'Penitipan Mingguan', 'harga' => 150000],
        ['nama_layanan' => 'Perawatan Khusus', 'harga' => 1500000],
    ];
}
$layananPertama = $layananBooking[0] ?? null;
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - BirdTrainer</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">
            <img src="images/logo.png" alt="BirdTrainer">
            <span>BirdTrainer</span>
        </a>
        <div class="menu">
            <a href="index.php">Beranda</a>
            <a href="layanan.php">Layanan</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="kontak.php">Kontak</a>
        </div>
        <a href="booking.php" class="btn-booking">Booking</a>
    </nav>

    <main class="booking-page">
        <div class="booking-box">
            <h1>Booking Penitipan</h1>
            <p>Isi data berikut untuk mengajukan booking di BirdTrainer.</p>

            <!-- Form mengikuti contoh PHP halaman 17: POST dan multipart/form-data. -->
            <form id="booking-form" action="booking-proses.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="simpan" value="Simpan Booking">

                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama" required>
                    <button type="button" id="isi-nama">Isi nama dengan Prompt</button>
                </div>
                <div class="form-group">
                    <label for="whatsapp">No. WhatsApp</label>
                    <input type="tel" id="whatsapp" name="whatsapp" placeholder="Masukkan nomor WhatsApp" required>
                </div>
                <div class="form-group">
                    <label for="layanan">Layanan</label>
                    <select id="layanan" name="categories" required>
                        <?php if ($layananBooking === []): ?>
                            <option value="">Belum ada layanan tersedia</option>
                        <?php else: ?>
                            <?php foreach ($layananBooking as $option): ?>
                                <option value="<?= htmlspecialchars($option['nama_layanan'], ENT_QUOTES, 'UTF-8') ?>" data-price="<?= (int) $option['harga'] ?>"><?= htmlspecialchars($option['nama_layanan'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <p id="info-layanan" aria-live="polite">Layanan yang dipilih: <?= htmlspecialchars($layananPertama['nama_layanan'] ?? 'Belum ada layanan', ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="form-group">
                    <label for="price">Estimasi Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="<?= (int) ($layananPertama['harga'] ?? 0) ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="catatan">Catatan kebutuhan burung</label>
                    <textarea id="catatan" name="description" placeholder="Tulis kebutuhan burungmu"></textarea>
                </div>
                <div class="form-group">
                    <label for="photo">Foto Burung (opsional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                </div>
                <button type="submit" id="kirim-booking">Periksa Booking</button>
            </form>
            <p id="status-booking" aria-live="polite"></p>
            <p>Total booking tersimpan di browser ini: <strong id="jumlah-booking">0</strong></p>
        </div>
    </main>

    <!-- ==================== MODAL 1: RINGKASAN BOOKING ==================== -->
    <div id="booking-modal" class="modal-container" aria-hidden="true">
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="judul-ringkasan">
            <div class="modal-header">
                <h2 id="judul-ringkasan" class="modal-title">Periksa Booking</h2>
                <button type="button" class="btn-close" data-tutup-modal="booking-modal" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body">
                <p>Pastikan data booking berikut sudah benar.</p>
                <dl class="ringkasan-booking">
                    <dt>Nama</dt><dd id="ringkasan-nama"></dd>
                    <dt>No. WhatsApp</dt><dd id="ringkasan-whatsapp"></dd>
                    <dt>Layanan</dt><dd id="ringkasan-layanan"></dd>
                    <dt>Harga</dt><dd id="ringkasan-harga"></dd>
                    <dt>Catatan</dt><dd id="ringkasan-catatan"></dd>
                    <dt>Foto</dt><dd id="ringkasan-foto"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-tutup-modal="booking-modal">Kembali</button>
                <button type="button" class="btn-yellow" id="konfirmasi-booking">Konfirmasi</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL 2: KONFIRMASI PENGIRIMAN PHP ==================== -->
    <div id="hasil-modal" class="modal-container" aria-hidden="true">
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="judul-hasil">
            <div class="modal-header">
                <h2 id="judul-hasil" class="modal-title">Data Siap Dikirim</h2>
                <button type="button" class="btn-close" data-tutup-modal="hasil-modal" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body">
                <p id="pesan-hasil"></p>
                <p>Tekan tombol untuk mengirim data ke file PHP dan menampilkan hasilnya.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-tutup-modal="hasil-modal">Kembali</button>
                <button type="button" class="btn-yellow" id="kirim-ke-php">Kirim ke PHP</button>
            </div>
        </div>
    </div>

    <script src="js/interaksi.js"></script>
</body>
</html>
