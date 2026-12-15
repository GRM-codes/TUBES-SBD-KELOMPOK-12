PAKET UJI JMETER - TOKO ELEKTRONIK

Isi paket:
- rencana.jmx: empat skenario JMeter 5.6.3 Non-GUI.
- persiapan_jmeter.sql: membuat 100 produk khusus tes dan query ekspor CSV.
- data/: template CSV akun dan file hasil ekspor.

Persiapan:
1. Isi akun_login.csv, akun_search.csv, dan akun_transaksi.csv dengan username,password
   akun Operator. Isi akun_manajer.csv dengan username,password akun Manajer.
2. Jalankan bagian A persiapan_jmeter.sql pada phpMyAdmin untuk membuat produk SKU
   JMETER-001 sampai JMETER-100 (stok awal masing-masing 10.000).
3. Jalankan query bagian B dan export hasilnya ke data/pencarian_detail.csv.
   Header: id_transaksi,id_produk,nama_produk,halaman.
4. Jalankan query bagian C dan export hasilnya ke data/transaksi_uji.csv.
   Header: id_pelanggan,id_produk,jumlah,metode_pembayaran.
5. Pastikan kedua CSV hasil ekspor tidak kosong.

Perhatian:
- Pengujian hanya untuk aplikasi milik sendiri pada localhost.
- Jangan unggah CSV yang berisi password ke GitHub.
- Skenario tulis benar-benar membuat transaksi dan mengurangi stok produk JMETER.
- Jangan jalankan skenario tulis sebelum produk dan CSV siap.
- Akun Manajer digunakan untuk laporan; Operator untuk pencarian dan transaksi.

Contoh load test 120 detik dengan 10 pengguna utama:
"C:\tools\apache-jmeter-5.6.3\bin\jmeter.bat" -n -t rencana.jmx -l hasil_load_10.jtl -e -o laporan_load_10 -Jlogin_users=1 -Jsearch_users=7 -Jreport_users=2 -Jwrite_users=1 -Jrampup=5 -Jduration=120 -Jthink_time=1000

Komposisi beban utama:
10: 7 pencarian, 2 laporan, 1 transaksi
25: 18 pencarian, 5 laporan, 2 transaksi
50: 35 pencarian, 10 laporan, 5 transaksi
100: 70 pencarian, 20 laporan, 10 transaksi
200: 140 pencarian, 40 laporan, 20 transaksi

Untuk tiap tahap stress, durasi minimal 120 detik dan gunakan nama file .jtl serta
folder laporan yang berbeda. Mulai dari 10 thread dan naikkan bertahap; hentikan bila
server lokal tidak stabil atau error meningkat tajam.

Default host localhost port 80. Jika port Apache berbeda, tambahkan -Jport=PORT.
