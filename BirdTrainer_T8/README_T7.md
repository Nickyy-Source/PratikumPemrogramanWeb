# BirdTrainer T7
Register dan login menyimpan akun di database MySQL db_birdtrainer (tabel tb_akun). Kata sandi disimpan menggunakan password_hash dan diverifikasi saat login.
CRUD admin ada di menu Pelanggan: tambah, daftar, ubah, dan hapus akun. Dashboard menampilkan jumlah akun dari tabel tb_akun.
## Menjalankan
1. Start Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin dan impor database_birdtrainer.sql untuk membuat database dan tabel.
3. Buka http://localhost/WEB%20ALL%20IN%20ONE/BirdTrainer_T7/register.php, buat akun pertama, lalu login otomatis.
4. Login berikutnya melalui /BirdTrainer_T7/login.php. Setelah masuk, buka menu Pelanggan di dashboard untuk CRUD.
Koneksi default: host 127.0.0.1, database db_birdtrainer, user root, password kosong. Variabel BIRDTRAINER_DB_HOST, BIRDTRAINER_DB_NAME, BIRDTRAINER_DB_USER, BIRDTRAINER_DB_PASS bisa dipakai untuk mengganti konfigurasi.
