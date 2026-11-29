<?php
require_once __DIR__ . '/bootstrap.php';

$activePage = 'layanan';
$pageTitle = 'Kelola Layanan';
$allowedStatuses = ['Tersedia', 'Konsultasi', 'Tidak tersedia'];

if (!isset($_SESSION['csrf_layanan'])) {
    $_SESSION['csrf_layanan'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_layanan'];
$flash = $_SESSION['flash_layanan'] ?? '';
unset($_SESSION['flash_layanan']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string) ($_POST['csrf'] ?? ''))) {
        $_SESSION['flash_layanan'] = 'Formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
        header('Location: layanan.php');
        exit;
    }

    $action = (string) ($_POST['aksi'] ?? '');
    $id = filter_var($_POST['id_layanan'] ?? null, FILTER_VALIDATE_INT);
    $nama = trim((string) ($_POST['nama_layanan'] ?? ''));
    $hargaRaw = trim((string) ($_POST['harga'] ?? ''));
    $satuan = trim((string) ($_POST['satuan'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? ''));
    $harga = filter_var($hargaRaw, FILTER_VALIDATE_INT);

    if ($action === 'hapus') {
        if ($id === false || $id < 1) {
            $_SESSION['flash_layanan'] = 'Data layanan tidak valid.';
        } else {
            try {
                $statement = koneksi_db()->prepare('DELETE FROM tb_layanan WHERE id_layanan = ?');
                $statement->execute([$id]);
                $_SESSION['flash_layanan'] = 'Layanan berhasil dihapus.';
            } catch (PDOException $exception) {
                $_SESSION['flash_layanan'] = $exception->getCode() === '23000'
                    ? 'Layanan sudah dipakai booking, jadi tidak dapat dihapus. Ubah statusnya menjadi Tidak tersedia.'
                    : 'Layanan gagal dihapus. Periksa koneksi database.';
            }
        }
        header('Location: layanan.php');
        exit;
    }

    if (!in_array($action, ['tambah', 'simpan'], true)) {
        $_SESSION['flash_layanan'] = 'Aksi layanan tidak dikenal.';
        header('Location: layanan.php');
        exit;
    }

    $isUpdate = $action === 'simpan';
    if (
        ($isUpdate && ($id === false || $id < 1)) ||
        $nama === '' || mb_strlen($nama) > 100 ||
        $harga === false || $harga < 0 ||
        $satuan === '' || mb_strlen($satuan) > 30 ||
        !in_array($status, $allowedStatuses, true)
    ) {
        $_SESSION['flash_layanan'] = 'Periksa nama, harga, satuan, dan status layanan.';
        header('Location: layanan.php' . ($isUpdate && $id ? '?edit=' . $id : ''));
        exit;
    }

    try {
        $db = koneksi_db();
        if ($isUpdate) {
            $statement = $db->prepare('UPDATE tb_layanan SET nama_layanan = ?, harga = ?, satuan = ?, status = ? WHERE id_layanan = ?');
            $statement->execute([$nama, $harga, $satuan, $status, $id]);
            $_SESSION['flash_layanan'] = 'Layanan berhasil diperbarui.';
        } else {
            $statement = $db->prepare('INSERT INTO tb_layanan (nama_layanan, harga, satuan, status) VALUES (?, ?, ?, ?)');
            $statement->execute([$nama, $harga, $satuan, $status]);
            $_SESSION['flash_layanan'] = 'Layanan baru berhasil ditambahkan.';
        }
    } catch (PDOException $exception) {
        $_SESSION['flash_layanan'] = $exception->getCode() === '23000'
            ? 'Nama layanan sudah digunakan. Pilih nama lain.'
            : 'Data layanan gagal disimpan. Periksa koneksi database.';
        header('Location: layanan.php' . ($isUpdate && $id ? '?edit=' . $id : ''));
        exit;
    }

    header('Location: layanan.php');
    exit;
}

$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$editLayanan = null;
if ($editId !== false && $editId !== null && $editId > 0) {
    foreach ($daftarLayanan as $item) {
        if ((int) $item['id'] === $editId) {
            $editLayanan = $item;
            break;
        }
    }
    if ($editLayanan === null) {
        $error = 'Layanan yang akan diubah tidak ditemukan.';
    }
}

require __DIR__ . '/partials/header.php';
?>
<section class="page-intro">
    <p class="eyebrow">KATALOG BIRDTRAINER</p>
    <h2>Kelola layanan</h2>
    <p>Tambah layanan baru atau perbarui informasi yang tampil di form booking.</p>
</section>

<?php if ($flash !== ''): ?><div class="crud-alert"><?= admin_escape($flash) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="crud-alert error"><?= admin_escape($error) ?></div><?php endif; ?>
<?php if (!empty($adminDbError)): ?><div class="crud-alert error">Database belum siap. Impor database_birdtrainer.sql terlebih dahulu.</div><?php endif; ?>

<section class="content-panel service-form-panel">
    <div class="panel-heading">
        <div>
            <p class="eyebrow"><?= $editLayanan ? 'PERBARUI KATALOG' : 'KATALOG BARU' ?></p>
            <h2><?= $editLayanan ? 'Edit layanan' : 'Tambah layanan' ?></h2>
        </div>
        <?php if ($editLayanan): ?><a class="text-link" href="layanan.php">Batal</a><?php endif; ?>
    </div>
    <form class="service-form" method="post">
        <input type="hidden" name="csrf" value="<?= admin_escape($csrf) ?>">
        <input type="hidden" name="aksi" value="<?= $editLayanan ? 'simpan' : 'tambah' ?>">
        <input type="hidden" name="id_layanan" value="<?= (int) ($editLayanan['id'] ?? 0) ?>">
        <label>Nama layanan
            <input name="nama_layanan" maxlength="100" required placeholder="Contoh: Penitipan Bulanan" value="<?= admin_escape($editLayanan['nama'] ?? '') ?>">
        </label>
        <label>Harga (Rp)
            <input name="harga" type="number" min="0" step="1" required placeholder="Contoh: 300000" value="<?= admin_escape($editLayanan['harga'] ?? '') ?>">
        </label>
        <label>Satuan harga
            <input name="satuan" maxlength="30" required placeholder="Contoh: per bulan" value="<?= admin_escape($editLayanan['satuan'] ?? '') ?>">
        </label>
        <label>Status
            <select name="status" required>
                <?php foreach ($allowedStatuses as $option): ?>
                    <option value="<?= admin_escape($option) ?>" <?= ($editLayanan['status'] ?? 'Tersedia') === $option ? 'selected' : '' ?>><?= admin_escape($option) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="service-form-actions">
            <button class="admin-primary-button" type="submit"><?= $editLayanan ? 'Simpan perubahan' : 'Tambah layanan' ?></button>
        </div>
    </form>
</section>

<div class="service-section-heading">
    <div><p class="eyebrow">DAFTAR AKTIF</p><h2>Semua layanan</h2></div>
    <span class="booking-count-pill"><?= count($daftarLayanan) ?> layanan</span>
</div>
<?php if ($daftarLayanan === []): ?>
    <section class="content-panel empty-state"><h3>Belum ada layanan</h3><p>Isi form di atas untuk menambahkan layanan pertama.</p></section>
<?php else: ?>
<section class="service-admin-grid">
    <?php foreach ($daftarLayanan as $index => $layanan): ?>
        <article class="service-admin-card">
            <div class="service-card-top">
                <span class="service-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="status-pill <?= $layanan['status'] === 'Tidak tersedia' ? 'status-inactive' : '' ?>"><?= admin_escape($layanan['status']) ?></span>
            </div>
            <div class="service-symbol" aria-hidden="true"><?= $index % 3 === 0 ? '✦' : ($index % 3 === 1 ? '◷' : '✧') ?></div>
            <h3><?= admin_escape($layanan['nama']) ?></h3>
            <p>Layanan perawatan dan penitipan burung untuk pelanggan BirdTrainer.</p>
            <div class="service-price">
                <strong>Rp <?= number_format((int) $layanan['harga'], 0, ',', '.') ?></strong>
                <span><?= admin_escape($layanan['satuan']) ?></span>
            </div>
            <div class="service-card-actions">
                <a class="service-edit-button" href="layanan.php?edit=<?= (int) $layanan['id'] ?>">Edit</a>
                <form method="post" onsubmit="return confirm('Hapus layanan ini?')">
                    <input type="hidden" name="csrf" value="<?= admin_escape($csrf) ?>">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id_layanan" value="<?= (int) $layanan['id'] ?>">
                    <button class="service-delete-button" type="submit">Hapus</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<p class="notice-note">Layanan berstatus Tidak tersedia disembunyikan dari pilihan booking. Layanan yang sudah dipakai booking dapat dinonaktifkan agar riwayat tetap aman.</p>

<?php require __DIR__ . '/partials/footer.php'; ?>