<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($_SESSION['nama_pengguna'])) {
    header('Location: ../login.php');
    exit;
}
function admin_escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
$adminNama = $_SESSION['nama_pengguna'];
require_once dirname(__DIR__) . '/koneksi.php';
$daftarBooking = $_SESSION['pesanan_birdtrainer'] ?? [];
$daftarLayanan = [];
$daftarAkun = [];
try {
    $db = koneksi_db();
    $daftarLayanan = $db->query('SELECT id_layanan AS id, nama_layanan AS nama, harga, satuan, status FROM tb_layanan ORDER BY id_layanan')->fetchAll();
    $daftarAkun = $db->query('SELECT id_akun, nama, email, jenis_kelamin, tanggal_daftar FROM tb_akun ORDER BY tanggal_daftar DESC, id_akun DESC')->fetchAll();
} catch (Throwable $exception) {
    $adminDbError = true;
}