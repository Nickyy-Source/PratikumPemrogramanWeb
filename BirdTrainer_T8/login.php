<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (isset($_SESSION['nama_pengguna'])) {
    header('Location: admin/index.php');
    exit;
}

$pesan = [
    'invalid' => 'Email atau password belum terdaftar dengan benar.',
    'registered' => 'Akun berhasil dibuat. Silakan masuk.',
    'logout' => 'Kamu sudah keluar dari akun.',
    'database' => 'Database belum siap. Impor database_birdtrainer.sql dan pastikan MySQL aktif.',
];

$pesanError = $pesan[$_GET['status'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BirdTrainer</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">Bird<span>Trainer</span></div>
            <h1>Login</h1>
            <p class="deskripsi">Masuk untuk mengelola akun dan booking BirdTrainer.</p>

            <?php if ($pesanError !== ''): ?>
                <p class="auth-alert" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form action="login-proses.php" method="post">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    autocomplete="email"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit" class="btn-login">Login</button>
            </form>

            <p class="register">
                Belum punya akun?
                <a href="register.php">Register</a>
            </p>

            <a href="index.php" class="home">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
