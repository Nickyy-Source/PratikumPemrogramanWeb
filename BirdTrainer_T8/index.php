<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BirdTrainer - Penitipan Burung</title>
        <link rel="stylesheet" href="css/style.css">

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
    <div class="logo">
        <img src="images/logo.png" alt="BirdTrainer">
        <span>BirdTrainer</span>
    </div>

        <div class="menu">
            <a href="index.php">Beranda</a>
            <a href="layanan.php">Layanan</a>
            <a href="tentang.php">Tentang Kami</a>
            <a href="kontak.php">Kontak</a>
        </div>

        <a href="login.php" class="btn-login-nav">Login</a>
        <a href="booking.php" class="btn-booking">Booking</a>
    </nav>


    <!-- Hero -->
    <section class="hero">

        <div class="hero-text">
            <p class="small-title">PENITIPAN & PERAWATAN BURUNG</p>

            <h1>
                Rawat Burungmu<br>
                Dengan <span>Lebih Baik</span>
            </h1>

            <p class="description">
                BirdTrainer menyediakan layanan penitipan dan
                perawatan burung dengan tempat yang nyaman,
                bersih, dan aman.
            </p>

            <div class="hero-button">
                <a href="booking.php" class="btn-primary">
                    Booking Sekarang
                </a>

                <a href="layanan.php" class="btn-secondary">
                    Lihat Layanan
                </a>
            </div>
        </div>

        <div class="hero-image">
            <img src="images/manuk1.jpg" alt="Burung">
        </div>

    </section>


    <!-- Layanan -->
    <section class="services">

        <div class="section-title">
            <p class="small-title">LAYANAN KAMI</p>
            <h2>Perawatan yang Dibutuhkan Burungmu</h2>
            <p>
                Kami menyediakan beberapa layanan untuk membantu
                menjaga kondisi burung selama dititipkan.
            </p>
        </div>

        <div class="service-container">

            <div class="service-card">
                <div class="service-number">01</div>
                <h3>Penitipan Burung</h3>
                <p>
                    Tempat penitipan yang nyaman dan aman
                    selama kamu sedang bepergian.
                </p>
                <a href="layanan.php">Lihat Detail →</a>
            </div>

            <div class="service-card">
                <div class="service-number">02</div>
                <h3>Perawatan Harian</h3>
                <p>
                    Pemberian pakan, minum, dan perawatan
                    rutin sesuai kebutuhan burung.
                </p>
                <a href="layanan.php">Lihat Detail →</a>
            </div>

            <div class="service-card">
                <div class="service-number">03</div>
                <h3>Perawatan Khusus</h3>
                <p>
                    Perawatan tambahan untuk burung yang
                    membutuhkan perhatian lebih.
                </p>
                <a href="layanan.php">Lihat Detail →</a>
            </div>

        </div>

    </section>


    <!-- Interaksi JavaScript / DOM -->
    <section class="dom-practice">
        <div class="dom-practice-content">
            <p class="small-title">COBA FITUR KAMI</p>
            <h2 id="judulInteraktif">Perawatan yang Lebih Mudah</h2>
            <p id="teksInteraktif">Klik tombol di bawah untuk mencoba interaksi JavaScript pada halaman BirdTrainer.</p>
            <div class="dom-buttons">
                <button type="button" id="ubahTeksBtn">Ubah Teks</button>
                <button type="button" id="sorotLayananBtn">Sorot Layanan</button>
                <button type="button" id="tipsBtn">Tips Perawatan</button>
            </div>
        </div>
    </section>

    <!-- Keunggulan -->
    <section class="advantages">

        <div class="advantage-image">
            <img src="images/manuk2.jpg" alt="Perawatan burung">
        </div>

        <div class="advantage-text">

            <p class="small-title">KENAPA BIRDTRAINER?</p>

            <h2>
                Karena Burungmu
                Juga Butuh Perhatian
            </h2>

            <p>
                Kami memahami bahwa setiap burung memiliki
                kebutuhan yang berbeda. Karena itu, kami
                berusaha memberikan perawatan yang sesuai
                agar burung tetap nyaman selama dititipkan.
            </p>

            <div class="advantage-list">

                <div>
                    <h3>✓ Tempat Bersih</h3>
                    <p>Kandang dan area perawatan dijaga kebersihannya.</p>
                </div>

                <div>
                    <h3>✓ Pakan Teratur</h3>
                    <p>Pakan diberikan sesuai jadwal dan kebutuhan.</p>
                </div>

                <div>
                    <h3>✓ Pemantauan Rutin</h3>
                    <p>Kondisi burung diperhatikan selama penitipan.</p>
                </div>

            </div>

        </div>

    </section>


    <!-- Cara Booking -->
    <section class="booking-info">

        <div class="section-title">
            <p class="small-title">CARA BOOKING</p>
            <h2>Penitipan Jadi Lebih Mudah</h2>
        </div>

        <div class="steps">

            <div class="step">
                <span>01</span>
                <h3>Pilih Layanan</h3>
                <p>
                    Tentukan layanan yang sesuai dengan kebutuhan
                    burungmu.
                </p>
            </div>

            <div class="step">
                <span>02</span>
                <h3>Isi Data</h3>
                <p>
                    Masukkan data pemilik dan informasi
                    burung yang akan dititipkan.
                </p>
            </div>

            <div class="step">
                <span>03</span>
                <h3>Konfirmasi</h3>
                <p>
                    Konfirmasi jadwal penitipan dan
                    selesaikan proses booking.
                </p>
            </div>

        </div>

        <div class="center-button">
            <a href="booking.php" class="btn-primary">
                Mulai Booking
            </a>
        </div>

    </section>


    <!-- Footer -->
    <footer>

        <div class="footer-content">

            <div>
                <h2>BirdTrainer</h2>
                <p>
                    Penitipan dan perawatan burung
                    yang nyaman dan terpercaya.
                </p>
            </div>

            <div>
                <h3>Menu</h3>
                <a href="index.php">Beranda</a>
                <a href="layanan.php">Layanan</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="kontak.php">Kontak</a>
            </div>

            <div>
                <h3>Kontak</h3>
                <p>Malang, Jawa Timur</p>
                <p>08xxxxxxxxxx</p>
                <p>Senin - Minggu</p>
            </div>

        </div>

        <div class="copyright">
            © 2026 BirdTrainer. All Rights Reserved.
        </div>

    </footer>

    <!-- Toast / Snackbar -->
    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <script>
        // DOM 1: Mengubah isi teks elemen HTML
        const judulInteraktif = document.getElementById("judulInteraktif");
        const teksInteraktif = document.getElementById("teksInteraktif");
        const ubahTeksBtn = document.getElementById("ubahTeksBtn");

        ubahTeksBtn.addEventListener("click", function () {
            judulInteraktif.textContent = "Burung Sehat, Pemilik Tenang!";
            teksInteraktif.textContent = "BirdTrainer membantu menjaga kebutuhan burung selama dititipkan.";
            showToast("Teks berhasil diubah!");
        });

        // DOM 2: Mengubah style elemen layanan dengan class CSS
        const sorotLayananBtn = document.getElementById("sorotLayananBtn");
        sorotLayananBtn.addEventListener("click", function () {
            const kartuLayanan = document.querySelectorAll(".service-card");
            kartuLayanan.forEach(function (kartu) {
                kartu.classList.toggle("service-highlight");
            });
            showToast("Tampilan kartu layanan berhasil diubah!");
        });

        // DOM 3: Menambahkan elemen HTML baru secara dinamis
        const tipsBtn = document.getElementById("tipsBtn");
        tipsBtn.addEventListener("click", function () {
            let tips = document.getElementById("tipsPerawatan");
            if (!tips) {
                tips = document.createElement("p");
                tips.id = "tipsPerawatan";
                tips.className = "tips-perawatan";
                tips.textContent = "Tips: pastikan burung mendapat pakan, air bersih, dan waktu istirahat yang cukup.";
                document.querySelector(".dom-practice-content").appendChild(tips);
            } else {
                tips.remove();
            }
            showToast(tips.isConnected ? "Tips perawatan ditampilkan." : "Tips perawatan disembunyikan.");
        });

        // Toast/Snackbar dibuat dengan JavaScript murni tanpa framework
        let toastTimer;
        function showToast(pesan) {
            const toast = document.getElementById("toast");
            toast.textContent = pesan;
            toast.classList.add("show");
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () {
                toast.classList.remove("show");
            }, 2800);
        }
    </script>

</body>
</html>