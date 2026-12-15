<?php
require_once "config.php";
require_once "auth.php";
wajibLogin();

// Mengambil jumlah data dari setiap tabel
$pelanggan = $pdo->query(
    "SELECT COUNT(*) FROM pelanggan"
)->fetchColumn();

$produk = $pdo->query(
    "SELECT COUNT(*) FROM produk"
)->fetchColumn();

$transaksi = $pdo->query(
    "SELECT COUNT(*) FROM transaksi"
)->fetchColumn();

$detail = $pdo->query(
    "SELECT COUNT(*) FROM detail_transaksi"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Elektronik</title>
</head>
<body>

    <p>
        Selamat datang, <?= htmlspecialchars($_SESSION["nama"]) ?>!
        (<?= htmlspecialchars($_SESSION["role"]) ?>)
    </p>

    <a href="logout.php">Logout</a>

    <h1>Sistem Informasi Penjualan Toko Elektronik</h1>
    <p>Dashboard Pengelolaan Data</p>

    <hr>

    <h2>Ringkasan Database</h2>

    <p>Total Pelanggan:
        <?= number_format($pelanggan) ?>
    </p>

    <p>Total Produk:
        <?= number_format($produk) ?>
    </p>

    <p>Total Transaksi:
        <?= number_format($transaksi) ?>
    </p>

    <p>Total Detail Transaksi:
        <?= number_format($detail) ?>
    </p>

    <hr>

    <h2>Menu Aplikasi</h2>

    
<ul>
    <li><a href="index.php">Dashboard</a></li>

    <?php if ($_SESSION["role"] === "admin"): ?>
        <li><a href="produk.php">Kelola Produk</a></li>
        <li><a href="pelanggan.php">Kelola Pelanggan</a></li>
    <?php endif; ?>

    <li>
        <a href="detail_transaksi.php">Detail Transaksi</a>
    </li>

    <?php if (in_array($_SESSION["role"], ["admin", "operator"], true)): ?>
        <li><a href="transaksi.php">Buat Transaksi</a></li>
    <?php endif; ?>

    <?php if (in_array($_SESSION["role"], ["admin", "manajer"], true)): ?>
        <li><a href="laporan.php">Laporan</a></li>
    <?php endif; ?>
</ul>


</body>
</html>
