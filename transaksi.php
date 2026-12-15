<?php
require_once "config.php";
require_once "auth.php";
wajibRole(["admin", "operator"]);

$pesan = "";
$error = "";

// Mengambil daftar produk yang memiliki stok
$produk = $pdo->query("
    SELECT id_produk, nama_produk, harga, stok
    FROM produk
    WHERE stok > 0
    ORDER BY nama_produk
")->fetchAll(PDO::FETCH_ASSOC);

// Mengambil daftar pelanggan
$pelanggan = $pdo->query("
    SELECT id_pelanggan, nama_pelanggan
    FROM pelanggan
    ORDER BY nama_pelanggan
")->fetchAll(PDO::FETCH_ASSOC);

// Memproses transaksi penjualan
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_pelanggan = (int)($_POST["id_pelanggan"] ?? 0);
    $id_produk = (int)($_POST["id_produk"] ?? 0);
    $jumlah = (int)($_POST["jumlah"] ?? 0);
    $metode = $_POST["metode_pembayaran"] ?? "";

    try {
        if ($id_pelanggan <= 0 || $id_produk <= 0 || $jumlah <= 0) {
            throw new Exception("Data transaksi tidak valid.");
        }

        if (!in_array($metode, ["Tunai", "Transfer", "E-Wallet"], true)) {
            throw new Exception("Metode pembayaran tidak valid.");
        }

        $pdo->beginTransaction();

        // Mengunci data produk agar stok tidak berubah
        // sebelum proses transaksi selesai.
        $stmt = $pdo->prepare("
            SELECT harga, stok
            FROM produk
            WHERE id_produk = ?
            FOR UPDATE
        ");
        $stmt->execute([$id_produk]);
        $barang = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$barang) {
            throw new Exception("Produk tidak ditemukan.");
        }

        if ($barang["stok"] < $jumlah) {
            throw new Exception("Stok produk tidak mencukupi.");
        }

        // Memastikan pelanggan tersedia
        $stmt = $pdo->prepare("
            SELECT id_pelanggan
            FROM pelanggan
            WHERE id_pelanggan = ?
        ");
        $stmt->execute([$id_pelanggan]);

        if (!$stmt->fetch()) {
            throw new Exception("Pelanggan tidak ditemukan.");
        }

        $harga = (int)$barang["harga"];
        $subtotal = $harga * $jumlah;

        // Membuat transaksi
        $stmt = $pdo->prepare("
            INSERT INTO transaksi
            (id_pelanggan, tanggal_transaksi, total_bayar,
             metode_pembayaran, status_transaksi)
            VALUES (?, NOW(), ?, ?, 'Selesai')
        ");

        $stmt->execute([
            $id_pelanggan,
            $subtotal,
            $metode
        ]);

        $id_transaksi = $pdo->lastInsertId();

        // Menyimpan detail transaksi
        $stmt = $pdo->prepare("
            INSERT INTO detail_transaksi
            (id_transaksi, id_produk, jumlah, harga_satuan, subtotal)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $id_transaksi,
            $id_produk,
            $jumlah,
            $harga,
            $subtotal
        ]);

        // Mengurangi stok produk
        $stmt = $pdo->prepare("
            UPDATE produk
            SET stok = stok - ?
            WHERE id_produk = ?
        ");

        $stmt->execute([
            $jumlah,
            $id_produk
        ]);

        // Menyelesaikan seluruh proses
        $pdo->commit();

        $pesan = "Transaksi berhasil dibuat. ID Transaksi: " . $id_transaksi;

        // Memuat ulang daftar produk setelah stok berubah
        $produk = $pdo->query("
            SELECT id_produk, nama_produk, harga, stok
            FROM produk
            WHERE stok > 0
            ORDER BY nama_produk
        ")->fetchAll(PDO::FETCH_ASSOC);

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = $e->getMessage();
    }
}

// Mengambil riwayat transaksi terbaru
$riwayat = $pdo->query("
    SELECT
        t.id_transaksi,
        p.nama_pelanggan,
        t.tanggal_transaksi,
        t.total_bayar,
        t.metode_pembayaran,
        t.status_transaksi
    FROM transaksi t
    JOIN pelanggan p
        ON t.id_pelanggan = p.id_pelanggan
    ORDER BY t.id_transaksi DESC
    LIMIT 20
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Penjualan</title>
</head>
<body>

<h1>Transaksi Penjualan</h1>

<a href="index.php">Kembali ke Dashboard</a>

<hr>

<?php if ($pesan): ?>
    <p style="color:green;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<h2>Buat Transaksi Baru</h2>

<form method="POST">

    <p>
        Pelanggan:
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>

            <?php foreach ($pelanggan as $p): ?>
                <option value="<?= $p["id_pelanggan"] ?>">
                    <?= htmlspecialchars($p["nama_pelanggan"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        Produk:
        <select name="id_produk" required>
            <option value="">-- Pilih Produk --</option>

            <?php foreach ($produk as $p): ?>
                <option value="<?= $p["id_produk"] ?>">
                    <?= htmlspecialchars($p["nama_produk"]) ?>
                    - Rp<?= number_format($p["harga"]) ?>
                    (Stok: <?= $p["stok"] ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        Jumlah:
        <input type="number" name="jumlah"
               min="1" required>
    </p>

    <p>
        Metode Pembayaran:
        <select name="metode_pembayaran" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Tunai">Tunai</option>
            <option value="Transfer">Transfer</option>
            <option value="E-Wallet">E-Wallet</option>
        </select>
    </p>

    <button type="submit">Simpan Transaksi</button>

</form>

<hr>

<h2>Riwayat Transaksi Terbaru</h2>

<table border="1" cellpadding="8" cellspacing="0">

    <tr>
        <th>ID Transaksi</th>
        <th>Nama Pelanggan</th>
        <th>Tanggal</th>
        <th>Total Bayar</th>
        <th>Metode Pembayaran</th>
        <th>Status</th>
    </tr>

    <?php foreach ($riwayat as $r): ?>
    <tr>
        <td><?= $r["id_transaksi"] ?></td>
        <td><?= htmlspecialchars($r["nama_pelanggan"]) ?></td>
        <td><?= htmlspecialchars($r["tanggal_transaksi"]) ?></td>
        <td>Rp<?= number_format($r["total_bayar"]) ?></td>
        <td><?= htmlspecialchars($r["metode_pembayaran"]) ?></td>
        <td><?= htmlspecialchars($r["status_transaksi"]) ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
