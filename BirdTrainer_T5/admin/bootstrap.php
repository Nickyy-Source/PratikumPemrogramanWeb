<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['nama_pengguna'])) {
    header('Location: ../login.php');
    exit;
}

function admin_escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$adminNama = $_SESSION['nama_pengguna'];

$daftarLayanan = [
    [
        'nama' => 'Penitipan Harian',
        'harga' => 25000,
        'satuan' => 'per hari',
        'status' => 'Tersedia',
    ],
    [
        'nama' => 'Penitipan Mingguan',
        'harga' => 150000,
        'satuan' => 'per minggu',
        'status' => 'Tersedia',
    ],
    [
        'nama' => 'Perawatan Khusus',
        'harga' => 1500000,
        'satuan' => 'mulai dari',
        'status' => 'Konsultasi',
    ],
];

$daftarBooking = $_SESSION['pesanan_birdtrainer'] ?? [];
$daftarAkun = $_SESSION['akun_birdtrainer'] ?? [];
