<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$akun = $_SESSION['akun_birdtrainer'][$email] ?? null;

if (!$akun || !password_verify($password, $akun['password_hash'])) {
    header('Location: login.php?status=invalid');
    exit;
}

session_regenerate_id(true);

$_SESSION['nama_pengguna'] = $akun['nama'];
$_SESSION['email_pengguna'] = $email;

header('Location: admin/index.php');
exit;
