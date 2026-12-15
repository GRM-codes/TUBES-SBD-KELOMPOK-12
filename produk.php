<?php
require_once "config.php";
require_once "auth.php";
wajibRole(["admin"]);

$pesan = "";

// Menambah atau mengubah produk
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";

    if ($aksi === "tambah") {
        $sql = "INSERT INTO produk
                (sku, nama_produk, kategori, harga, stok)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST["sku"],
            $_POST["nama_produk"],
            $_POST["kategori"],
            $_POST["harga"],
            $_POST["stok"]
        ]);

        $pesan = "Produk berhasil ditambahkan.";

    } elseif ($aksi === "ubah") {
        $sql = "UPDATE produk
                SET sku = ?, nama_produk = ?, kategori = ?,
                    harga = ?, stok = ?
                WHERE id_produk = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST["sku"],
            $_POST["nama_produk"],
            $_POST["kategori"],
            $_POST["harga"],
            $_POST["stok"],
            $_POST["id_produk"]
        ]);

        $pesan = "Produk berhasil diperbarui.";

    } elseif ($aksi === "hapus") {
        $stmt = $pdo->prepare(
            "DELETE FROM produk WHERE id_produk = ?"
        );
        $stmt->execute([$_POST["id_produk"]]);

        $pesan = "Produk berhasil dihapus.";
    }
}

// Mengambil data produk untuk diedit
$edit = null;

if (isset($_GET["edit"])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM produk WHERE id_produk = ?"
    );
    $stmt->execute([$_GET["edit"]]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Pagination
$batas = 20;
$halaman = max(1, (int)($_GET["halaman"] ?? 1));
$offset = ($halaman - 1) * $batas;

$total = $pdo->query(
    "SELECT COUNT(*) FROM produk"
)->fetchColumn();

$totalHalaman = ceil($total / $batas);

$stmt = $pdo->prepare(
    "SELECT * FROM produk
     ORDER BY id_produk
     LIMIT ? OFFSET ?"
);
$stmt->bindValue(1, $batas, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();

$produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
</head>
<body>

<h1>Pengelolaan Data Produk</h1>
<a href="index.php">Kembali ke Dashboard</a>

<hr>

<?php if ($pesan): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<h2><?= $edit ? "Edit Produk" : "Tambah Produk" ?></h2>

<form method="POST">
    <input type="hidden" name="aksi"
           value="<?= $edit ? 'ubah' : 'tambah' ?>">

    <?php if ($edit): ?>
        <input type="hidden" name="id_produk"
               value="<?= $edit['id_produk'] ?>">
    <?php endif; ?>

    <p>
        SKU:
        <input type="text" name="sku"
               value="<?= htmlspecialchars($edit['sku'] ?? '') ?>"
               required>
    </p>

    <p>
        Nama Produk:
        <input type="text" name="nama_produk"
               value="<?= htmlspecialchars($edit['nama_produk'] ?? '') ?>"
               required>
    </p>

    <p>
        Kategori:
        <input type="text" name="kategori"
               value="<?= htmlspecialchars($edit['kategori'] ?? '') ?>"
               required>
    </p>

    <p>
        Harga:
        <input type="number" name="harga" min="0"
               value="<?= $edit['harga'] ?? '' ?>"
               required>
    </p>

    <p>
        Stok:
        <input type="number" name="stok" min="0"
               value="<?= $edit['stok'] ?? '' ?>"
               required>
    </p>

    <button type="submit">
        <?= $edit ? "Simpan Perubahan" : "Tambah Produk" ?>
    </button>

    <?php if ($edit): ?>
        <a href="produk.php">Batal</a>
    <?php endif; ?>
</form>

<hr>

<h2>Daftar Produk</h2>

<p>Total produk: <?= number_format($total) ?></p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>SKU</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($produk as $p): ?>
    <tr>
        <td><?= $p["id_produk"] ?></td>
        <td><?= htmlspecialchars($p["sku"]) ?></td>
        <td><?= htmlspecialchars($p["nama_produk"]) ?></td>
        <td><?= htmlspecialchars($p["kategori"]) ?></td>
        <td><?= number_format($p["harga"]) ?></td>
        <td><?= $p["stok"] ?></td>
        <td>
            <a href="produk.php?edit=<?= $p['id_produk'] ?>">
                Edit
            </a>

            <form method="POST" style="display:inline"
                  onsubmit="return confirm('Hapus produk ini?')">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_produk"
                       value="<?= $p['id_produk'] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<p>
    <?php if ($halaman > 1): ?>
        <a href="?halaman=1">Halaman Pertama</a>
        |
        <a href="?halaman=<?= $halaman - 1 ?>">Sebelumnya</a>
    <?php endif; ?>

    |

    Halaman <?= $halaman ?> dari <?= max(1, $totalHalaman) ?>

    |

    <?php if ($halaman < $totalHalaman): ?>
        <a href="?halaman=<?= $halaman + 1 ?>">Selanjutnya</a>
        |
        <a href="?halaman=<?= $totalHalaman ?>">Halaman Terakhir</a>
    <?php endif; ?>
</p>

</body>
</html>
