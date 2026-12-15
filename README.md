# Aplikasi Pengelolaan Toko Elektronik

## 1. Deskripsi Aplikasi

Aplikasi Pengelolaan Toko Elektronik merupakan aplikasi berbasis web yang digunakan untuk membantu proses pengelolaan data pelanggan, produk, transaksi penjualan, dan laporan penjualan.

Aplikasi dibuat menggunakan PHP sebagai backend dan MySQL sebagai database. Aplikasi dijalankan menggunakan Laragon sebagai lingkungan server lokal.

## 2. Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- Laragon
- PDO (PHP Data Objects)

## 3. Fitur Aplikasi

- Login dengan dua jenis pengguna, yaitu Admin dan Kasir.
- Dashboard untuk menampilkan ringkasan data.
- CRUD data produk.
- CRUD data pelanggan.
- Pencarian dan filter detail transaksi.
- Pagination untuk menampilkan data secara bertahap.
- Pembuatan transaksi penjualan.
- Pengelolaan stok produk.
- Laporan dan rekapitulasi penjualan.
- Logout untuk mengakhiri sesi pengguna.

## 4. Struktur Database

Database yang digunakan bernama `toko_elektro_tubes`, dengan tabel:

1. pelanggan
2. produk
3. transaksi
4. detail_transaksi
5. pengguna

## 5. Struktur Folder

toko-elektro/
├── config.php
├── auth.php
├── login.php
├── logout.php
├── index.php
├── produk.php
├── pelanggan.php
├── detail_transaksi.php
├── transaksi.php
├── laporan.php
└── README.md

## 6. Cara Menjalankan Aplikasi

1. Pastikan Laragon sudah terinstal.
2. Jalankan Apache dan MySQL melalui Laragon.
3. Pastikan database `toko_elektro_tubes` sudah tersedia.
4. Pastikan konfigurasi database pada `config.php` sudah sesuai.
5. Simpan folder aplikasi di direktori `C:\laragon\www\toko-elektro`.
6. Buka browser.
7. Akses alamat `http://localhost/toko-elektro/login.php`.
8. Login menggunakan akun Admin atau Kasir yang sudah dibuat.

## 7. Hak Akses Pengguna

### Admin
- Mengakses dashboard.
- Mengelola data produk.
- Mengelola data pelanggan.
- Melihat detail transaksi.
- Membuat transaksi.
- Melihat laporan penjualan.

### Kasir
- Mengakses dashboard.
- Melihat detail transaksi.
- Membuat transaksi.
- Melihat laporan penjualan.

## 8. Pengelolaan Database

Aplikasi menggunakan PDO untuk menghubungkan PHP dengan MySQL. Operasi database menggunakan prepared statement untuk membantu mencegah SQL Injection.

Pembuatan transaksi menggunakan mekanisme database transaction agar perubahan data pada beberapa tabel dapat diproses secara bersamaan.
