<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';
$jenisKelamin = $_POST['jenis_kelamin'] ?? '';

if (
    $nama === ''
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($password) < 8
    || !in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true)
) {
    header('Location: register.php?status=invalid');
    exit;
}

if ($password !== $konfirmasi) {
    header('Location: register.php?status=mismatch');
    exit;
}

if (isset($_SESSION['akun_birdtrainer'][$email])) {
    header('Location: register.php?status=exists');
    exit;
}

$_SESSION['akun_birdtrainer'][$email] = [
    'nama' => $nama,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'jenis_kelamin' => $jenisKelamin,
    'tanggal_daftar' => date('Y-m-d'),
];

session_regenerate_id(true);

$_SESSION['nama_pengguna'] = $nama;
$_SESSION['email_pengguna'] = $email;

header('Location: admin/index.php');
exit;
