# DFD dan rancangan database BirdTrainer (Bab 6)

## Langkah membuat database dan tabel

1. Buka Laragon, tekan **Start**, lalu buka `http://localhost/phpmyadmin`.
2. Pilih tab **SQL** dan jalankan isi file `database_birdtrainer.sql`.
3. Pastikan database `db_birdtrainer` berisi tabel `tb_akun`, `tb_layanan`, dan `tb_booking`.
4. Tabel `tb_layanan` otomatis terisi tiga layanan yang dipakai pada form booking.

## Relasi tabel

```mermaid
erDiagram
    TB_AKUN o|--o{ TB_BOOKING : mengajukan
    TB_LAYANAN ||--o{ TB_BOOKING : dipilih
    TB_AKUN {
        int id_akun PK
        varchar nama
        varchar email UK
        varchar password_hash
        enum jenis_kelamin
        date tanggal_daftar
    }
    TB_LAYANAN {
        int id_layanan PK
        varchar nama_layanan UK
        int harga
        varchar satuan
        varchar status
    }
    TB_BOOKING {
        int id_booking PK
        varchar kode_booking UK
        int id_akun FK
        int id_layanan FK
        varchar nama_pelanggan
        varchar whatsapp
        text catatan
        varchar foto_burung
        datetime tanggal_booking
        varchar status
    }
```

Satu akun dapat mengajukan banyak booking. Booking bisa dibuat tanpa akun sehingga `id_akun` boleh kosong. Setiap booking wajib memilih satu layanan, dan satu layanan dapat dipakai di banyak booking. Data layanan yang sedang dipakai booking tidak dapat dihapus (`ON DELETE RESTRICT`); jika akun dihapus, riwayat booking tetap ada dengan `id_akun` kosong (`ON DELETE SET NULL`).

## DFD Level 1

```mermaid
flowchart LR
    Pelanggan[Entitas: Pelanggan]
    Admin[Entitas: Admin]
    P1((1.0 Kelola akun))
    P2((2.0 Kelola katalog layanan))
    P3((3.0 Kelola booking))
    P4((4.0 Lihat laporan booking))
    D1[(D1 Data akun)]
    D2[(D2 Data layanan)]
    D3[(D3 Data booking)]

    Pelanggan -->|data registrasi/login| P1
    P1 <-->|simpan/verifikasi akun| D1
    Admin -->|data layanan| P2
    P2 <-->|simpan/baca katalog| D2
    Pelanggan -->|data permintaan booking| P3
    P3 -->|validasi layanan| D2
    P3 <-->|simpan dan ubah status| D3
    P3 -->|kode dan ringkasan booking| Pelanggan
    Admin -->|permintaan laporan| P4
    P4 -->|baca data booking| D3
    P4 -->|baca nama layanan| D2
    P4 -->|daftar dan rekap booking| Admin
```

## DFD Level 2 — Proses 3.0 Kelola booking

```mermaid
flowchart LR
    Pelanggan[Entitas: Pelanggan]
    Admin[Entitas: Admin]
    P31((3.1 Terima data booking))
    P32((3.2 Validasi data dan layanan))
    P33((3.3 Simpan booking))
    P34((3.4 Tampilkan konfirmasi))
    P35((3.5 Perbarui status booking))
    D2[(D2 Data layanan)]
    D3[(D3 Data booking)]

    Pelanggan -->|nama, WhatsApp, layanan, catatan, foto| P31
    P31 --> P32
    P32 <-->|cek layanan dan harga| D2
    P32 -->|data valid| P33
    P33 -->|kode, akun opsional, layanan, tanggal, status Menunggu| D3
    P33 --> P34
    P34 -->|kode dan ringkasan booking| Pelanggan
    Admin -->|status baru| P35
    P35 <-->|baca dan ubah status| D3
    P35 -->|status terkini| Admin
```

## Keterangan implementasi

- `tb_akun` menyimpan akun yang dibuat melalui form registrasi; kata sandi disimpan sebagai hash.
- `tb_layanan` menjadi sumber katalog dan harga.
- `tb_booking` menyimpan permintaan booking, kontak pelanggan, layanan, catatan, file foto, tanggal, dan status.
- Relasi akun bersifat opsional karena form booking saat ini menerima booking tanpa login. Relasi ke layanan wajib.
