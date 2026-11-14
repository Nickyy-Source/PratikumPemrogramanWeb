<?php
require_once __DIR__ . '/bootstrap.php';

$activePage = 'pelanggan';
$pageTitle = 'Pelanggan';

require __DIR__ . '/partials/header.php';
?>
<section class="page-intro">
    <p class="eyebrow">AKUN BIRDTRAINER</p>
    <h2>Daftar pelanggan</h2>
    <p>Akun yang dibuat melalui halaman registrasi tercatat pada sesi browser ini.</p>
</section>

<section class="content-panel">
    <?php if ($daftarAkun === []): ?>
        <div class="empty-state">
            <span class="empty-icon">◎</span>
            <h3>Belum ada akun pelanggan</h3>
            <p>Akun baru akan muncul setelah formulir register dikirim.</p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jenis kelamin</th>
                        <th>Tanggal daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarAkun as $email => $akun): ?>
                        <tr>
                            <td><?= admin_escape($akun['nama'] ?? '') ?></td>
                            <td><?= admin_escape($email) ?></td>
                            <td><?= admin_escape($akun['jenis_kelamin'] ?? '—') ?></td>
                            <td><?= admin_escape($akun['tanggal_daftar'] ?? '—') ?></td>
                            <td><span class="status-pill">Terdaftar</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
