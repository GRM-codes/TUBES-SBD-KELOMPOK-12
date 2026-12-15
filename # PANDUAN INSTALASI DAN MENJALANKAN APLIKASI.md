# PANDUAN INSTALASI DAN MENJALANKAN APLIKASI TOKO ELEKTRONIK

## 1. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- Windows 10/11.
- Laragon.
- PHP yang tersedia melalui Laragon.
- MySQL.
- Web Browser (Google Chrome atau sejenisnya).

## 2. Persiapan File Aplikasi

1. Salin atau ekstrak folder proyek `toko_elektro.zip` dari github berikut: https://github.com/GRM-codes/TUBES-SBD-KELOMPOK-12.
2. Pindahkan folder tersebut ke direktori:

   `C:\laragon\www\toko-elektro`

3. Pastikan file aplikasi PHP tersedia di dalam folder tersebut.

## 3. Persiapan Database

1. Buka Laragon.
2. Jalankan layanan Apache dan MySQL.
3. Buka browser dan akses `http://localhost/phpmyadmin`.
4. Buat database dengan nama `toko_elektro_tubes`(informasi, file database dapat di unduh pada link github yang telah tertera dengan nama database   tubes sbd.zip).
5. Pilih database tersebut.
6. Buka menu Import.
7. Pilih file backup database berekstensi `.sql`.
8. Jalankan proses import dan tunggu sampai selesai.

## 4. Konfigurasi Koneksi Database

Buka file `config.php` pada folder aplikasi.

Pastikan konfigurasi koneksi database sesuai dengan pengaturan MySQL lokal:

- Host: `localhost`
- Database: `toko_elektro_tubes`
- Username: `root`
- Password: Sesuai konfigurasi MySQL lokal.

Simpan perubahan apabila diperlukan.

## 5. Menjalankan Aplikasi

1. Pastikan Apache dan MySQL dalam keadaan berjalan.
2. Buka browser.
3. Masukkan alamat:

   `http://localhost/toko_elektro_tubes/`

4. Aplikasi akan menampilkan halaman utama atau halaman login.

## 6. Login Aplikasi

Gunakan akun pengguna yang telah tersedia di dalam database untuk masuk ke aplikasi.
- ggs (admin), password: yakyakan.
- tarno (operator), password: bukcubung.
- boss (manajer), password: pakboss76.

Aplikasi memiliki tiga jenis hak akses:

- Admin: Mengelola data aplikasi.
- Operator: Mengakses detail transaksi dan membuat transaksi.
- Manajer: Mengakses detail transaksi dan laporan.

## 7. Menghentikan Aplikasi

Untuk menghentikan aplikasi, buka Laragon dan tekan tombol Stop All untuk menghentikan layanan Apache dan MySQL.

## 8. Catatan

Pastikan file backup database tersedia sebelum melakukan instalasi ulang. Jika database belum tersedia, aplikasi tidak dapat menampilkan data yang sebelumnya sudah dibuat.

Konfigurasi username dan password database perlu disesuaikan dengan lingkungan komputer yang digunakan.