  -- Database Bab 6 untuk project BirdTrainer
  -- Jalankan seluruh file ini dari tab SQL phpMyAdmin.
  CREATE DATABASE IF NOT EXISTS db_birdtrainer
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  USE db_birdtrainer;

  -- 1. Akun pelanggan/admin yang mendaftar melalui website
  CREATE TABLE tb_akun (
    id_akun INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    tanggal_daftar DATE NOT NULL,
    PRIMARY KEY (id_akun),
    UNIQUE KEY uq_tb_akun_email (email)
  ) ENGINE=InnoDB;

  -- 2. Katalog layanan BirdTrainer
  CREATE TABLE tb_layanan (
    id_layanan INT(11) NOT NULL AUTO_INCREMENT,
    nama_layanan VARCHAR(100) NOT NULL,
    harga INT(11) NOT NULL DEFAULT 0,
    satuan VARCHAR(30) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Tersedia',
    PRIMARY KEY (id_layanan),
    UNIQUE KEY uq_tb_layanan_nama (nama_layanan)
  ) ENGINE=InnoDB;

  -- 3. Permintaan booking pelanggan
  CREATE TABLE tb_booking (
    id_booking INT(11) NOT NULL AUTO_INCREMENT,
    kode_booking VARCHAR(30) NOT NULL,
    id_akun INT(11) NULL,
    id_layanan INT(11) NOT NULL,
    nama_pelanggan VARCHAR(100) NOT NULL,
    whatsapp VARCHAR(20) NOT NULL,
    catatan TEXT NULL,
    foto_burung VARCHAR(255) NULL,
    tanggal_booking DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
    PRIMARY KEY (id_booking),
    UNIQUE KEY uq_tb_booking_kode (kode_booking),
    KEY idx_tb_booking_akun (id_akun),
    KEY idx_tb_booking_layanan (id_layanan),
    CONSTRAINT fk_tb_booking_akun FOREIGN KEY (id_akun)
      REFERENCES tb_akun (id_akun) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_tb_booking_layanan FOREIGN KEY (id_layanan)
      REFERENCES tb_layanan (id_layanan) ON UPDATE CASCADE ON DELETE RESTRICT
  ) ENGINE=InnoDB;

  -- Data awal katalog sesuai pilihan pada form booking.
  INSERT INTO tb_layanan (nama_layanan, harga, satuan, status) VALUES
  ('Penitipan Harian', 25000, 'per hari', 'Tersedia'),
  ('Penitipan Mingguan', 150000, 'per minggu', 'Tersedia'),
  ('Perawatan Khusus', 1500000, 'mulai dari', 'Konsultasi');

  -- Contoh query laporan booking dengan nama layanan.
  -- SELECT b.kode_booking, b.nama_pelanggan, b.whatsapp, l.nama_layanan,
  --        b.tanggal_booking, b.status
  -- FROM tb_booking AS b
  -- JOIN tb_layanan AS l ON l.id_layanan = b.id_layanan
  -- ORDER BY b.tanggal_booking DESC;
