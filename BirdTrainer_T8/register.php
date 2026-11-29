<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (isset($_SESSION['nama_pengguna'])) {
    header('Location: admin/index.php');
    exit;
}

$pesan = [
    'invalid' => 'Periksa nama, email, password, dan jenis kelamin.',
    'exists' => 'Email sudah terdaftar. Silakan login.',
    'mismatch' => 'Konfirmasi password belum cocok.',
    'database' => 'Database belum siap. Impor database_birdtrainer.sql dan pastikan MySQL aktif.',
];

$pesanError = $pesan[$_GET['status'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BirdTrainer</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <div class="logo">Bird<span>Trainer</span></div>
            <h1>Register</h1>
            <p class="deskripsi">Buat akun BirdTrainer untuk mengelola booking penitipan.</p>

            <?php if ($pesanError !== ''): ?>
                <p class="auth-alert" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form action="register-proses.php" method="post">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="konfirmasi">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="konfirmasi"
                        name="konfirmasi"
                        placeholder="Masukkan ulang password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <span class="gender-title">Jenis Kelamin</span>
                    <div class="gender">
                        <label>
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                            Laki-laki
                        </label>
                        <label>
                            <input type="radio" name="jenis_kelamin" value="Perempuan">
                            Perempuan
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-register">Buat Akun</button>
            </form>

            <p class="login">
                Sudah punya akun?
                <a href="login.php">Login</a>
            </p>

            <a href="index.php" class="home">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
