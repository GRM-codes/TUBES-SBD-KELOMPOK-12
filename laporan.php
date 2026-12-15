<?php
require_once "config.php";
require_once "auth.php";
wajibRole(["admin", "manajer"]);

// Ringkasan penjualan
$ringkasan = $pdo->query("
    SELECT
        COUNT(*) AS total_transaksi,
        COALESCE(SUM(total_bayar), 0) AS total_pendapatan,
        COALESCE(AVG(total_bayar), 0) AS rata_rata_transaksi
    FROM transaksi
    WHERE status_transaksi = 'Selesai'
")->fetch(PDO::FETCH_ASSOC);

// Total produk terjual
$produkTerjual = $pdo->query("
    SELECT COALESCE(SUM(d.jumlah), 0)
    FROM detail_transaksi d
    JOIN transaksi t
        ON d.id_transaksi = t.id_transaksi
    WHERE t.status_transaksi = 'Selesai'
")->fetchColumn();

// Penjualan berdasarkan kategori produk
$kategori = $pdo->query("
    SELECT
        p.kategori,
        SUM(d.jumlah) AS total_terjual,
        SUM(d.subtotal) AS total_pendapatan
    FROM detail_transaksi d
    JOIN produk p
        ON d.id_produk = p.id_produk
    JOIN transaksi t
        ON d.id_transaksi = t.id_transaksi
    WHERE t.status_transaksi = 'Selesai'
    GROUP BY p.kategori
    ORDER BY total_pendapatan DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Transaksi terbaru
$transaksi = $pdo->query("
    SELECT
        t.id_transaksi,
        p.nama_pelanggan,
        t.tanggal_transaksi,
        t.total_bayar,
        t.metode_pembayaran
    FROM transaksi t
    JOIN pelanggan p
        ON t.id_pelanggan = p.id_pelanggan
    WHERE t.status_transaksi = 'Selesai'
    ORDER BY t.id_transaksi DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
</head>
<body>

<h1>Laporan Penjualan Toko Elektronik</h1>

<a href="index.php">Kembali ke Dashboard</a>

<hr>

<h2>Ringkasan Penjualan</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Total Transaksi Selesai</th>
        <th>Total Pendapatan</th>
        <th>Rata-rata Transaksi</th>
        <th>Produk Terjual</th>
    </tr>

    <tr>
        <td><?= number_format($ringkasan["total_transaksi"]) ?></td>
        <td>Rp<?= number_format($ringkasan["total_pendapatan"]) ?></td>
        <td>Rp<?= number_format($ringkasan["rata_rata_transaksi"]) ?></td>
        <td><?= number_format($produkTerjual) ?></td>
    </tr>
</table>

<hr>

<h2>Penjualan Berdasarkan Kategori</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Kategori Produk</th>
        <th>Jumlah Terjual</th>
        <th>Total Pendapatan</th>
    </tr>

    <?php foreach ($kategori as $k): ?>
    <tr>
        <td><?= htmlspecialchars($k["kategori"]) ?></td>
        <td><?= number_format($k["total_terjual"]) ?></td>
        <td>Rp<?= number_format($k["total_pendapatan"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<hr>

<h2>10 Transaksi Terbaru</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID Transaksi</th>
        <th>Nama Pelanggan</th>
        <th>Tanggal</th>
        <th>Total Bayar</th>
        <th>Metode Pembayaran</th>
    </tr>

    <?php foreach ($transaksi as $t): ?>
    <tr>
        <td><?= $t["id_transaksi"] ?></td>
        <td><?= htmlspecialchars($t["nama_pelanggan"]) ?></td>
        <td><?= htmlspecialchars($t["tanggal_transaksi"]) ?></td>
        <td>Rp<?= number_format($t["total_bayar"]) ?></td>
        <td><?= htmlspecialchars($t["metode_pembayaran"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
