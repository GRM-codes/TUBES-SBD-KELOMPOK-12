<?php
require_once "config.php";
require_once "auth.php";
wajibRole(["admin", "operator", "manajer"]);

// Mengambil filter pencarian
$id_transaksi = trim($_GET["id_transaksi"] ?? "");
$id_produk = trim($_GET["id_produk"] ?? "");
$nama_produk = trim($_GET["nama_produk"] ?? "");

// Menyusun kondisi pencarian
$where = [];
$params = [];

if ($id_transaksi !== "" && ctype_digit($id_transaksi)) {
    $where[] = "d.id_transaksi = ?";
    $params[] = (int)$id_transaksi;
}

if ($id_produk !== "" && ctype_digit($id_produk)) {
    $where[] = "d.id_produk = ?";
    $params[] = (int)$id_produk;
}

if ($nama_produk !== "") {
    $where[] = "p.nama_produk LIKE ?";
    $params[] = "%" . $nama_produk . "%";
}

$kondisi = "";

if (count($where) > 0) {
    $kondisi = " WHERE " . implode(" AND ", $where);
}

// Menghitung jumlah data sesuai filter
$sqlCount = "
    SELECT COUNT(*)
    FROM detail_transaksi d
    JOIN produk p ON d.id_produk = p.id_produk
    JOIN transaksi t ON d.id_transaksi = t.id_transaksi
    $kondisi
";

$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();

// Pagination
$batas = 20;
$halaman = max(1, (int)($_GET["halaman"] ?? 1));

$totalHalaman = max(1, (int)ceil($total / $batas));
$halaman = min($halaman, $totalHalaman);

$offset = ($halaman - 1) * $batas;

// Mengambil data hanya sebanyak 20 baris
$sql = "
    SELECT
        d.id_detail,
        d.id_transaksi,
        d.id_produk,
        p.nama_produk,
        d.jumlah,
        d.harga_satuan,
        d.subtotal,
        t.tanggal_transaksi
    FROM detail_transaksi d
    JOIN produk p ON d.id_produk = p.id_produk
    JOIN transaksi t ON d.id_transaksi = t.id_transaksi
    $kondisi
    ORDER BY d.id_detail
    LIMIT ? OFFSET ?
";

$stmt = $pdo->prepare($sql);

// Parameter pencarian
$posisi = 1;

foreach ($params as $param) {
    $stmt->bindValue($posisi, $param);
    $posisi++;
}

// Parameter pagination
$stmt->bindValue($posisi, $batas, PDO::PARAM_INT);
$stmt->bindValue($posisi + 1, $offset, PDO::PARAM_INT);

$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menyiapkan parameter agar filter tetap terbawa saat pindah halaman
$filterParams = [
    "id_transaksi" => $id_transaksi,
    "id_produk" => $id_produk,
    "nama_produk" => $nama_produk
];

$filterParams = array_filter(
    $filterParams,
    function ($nilai) {
        return $nilai !== "";
    }
);

$queryFilter = http_build_query($filterParams);
$separator = $queryFilter !== "" ? "&" : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
</head>
<body>

<h1>Data Detail Transaksi</h1>

<a href="index.php">Kembali ke Dashboard</a>

<hr>

<h2>Pencarian dan Filter</h2>

<form method="GET">
    <p>
        ID Transaksi:
        <input type="number" name="id_transaksi"
               value="<?= htmlspecialchars($id_transaksi) ?>">
    </p>

    <p>
        ID Produk:
        <input type="number" name="id_produk"
               value="<?= htmlspecialchars($id_produk) ?>">
    </p>

    <p>
        Nama Produk:
        <input type="text" name="nama_produk"
               value="<?= htmlspecialchars($nama_produk) ?>">
    </p>

    <button type="submit">Cari</button>
    <a href="detail_transaksi.php">Reset Filter</a>
</form>

<hr>

<h2>Daftar Detail Transaksi</h2>

<p>
    Total data ditemukan: <?= number_format($total) ?>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID Detail</th>
        <th>ID Transaksi</th>
        <th>Tanggal Transaksi</th>
        <th>ID Produk</th>
        <th>Nama Produk</th>
        <th>Jumlah</th>
        <th>Harga Satuan</th>
        <th>Subtotal</th>
    </tr>

    <?php foreach ($data as $d): ?>
    <tr>
        <td><?= $d["id_detail"] ?></td>
        <td><?= $d["id_transaksi"] ?></td>
        <td><?= htmlspecialchars($d["tanggal_transaksi"]) ?></td>
        <td><?= $d["id_produk"] ?></td>
        <td><?= htmlspecialchars($d["nama_produk"]) ?></td>
        <td><?= $d["jumlah"] ?></td>
        <td><?= number_format($d["harga_satuan"]) ?></td>
        <td><?= number_format($d["subtotal"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php if ($total === 0): ?>
    <p>Tidak ada data yang cocok dengan pencarian.</p>
<?php endif; ?>

<hr>

<p>
    <?php if ($halaman > 1): ?>
        <a href="?<?= $queryFilter ?><?= $separator ?>halaman=1">
            Halaman Pertama
        </a>
        |
        <a href="?<?= $queryFilter ?><?= $separator ?>halaman=<?= $halaman - 1 ?>">
            Sebelumnya
        </a>
        |
    <?php endif; ?>

    Halaman <?= $halaman ?> dari <?= $totalHalaman ?>

    <?php if ($halaman < $totalHalaman): ?>
        |
        <a href="?<?= $queryFilter ?><?= $separator ?>halaman=<?= $halaman + 1 ?>">
            Selanjutnya
        </a>
        |
        <a href="?<?= $queryFilter ?><?= $separator ?>halaman=<?= $totalHalaman ?>">
            Halaman Terakhir
        </a>
    <?php endif; ?>
</p>

</body>
</html>
