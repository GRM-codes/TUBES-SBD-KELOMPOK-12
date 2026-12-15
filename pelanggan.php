<?php
require_once "config.php";
require_once "auth.php";
wajibRole(["admin"]);

$pesan = "";

// Proses tambah, ubah, dan hapus pelanggan
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";

    if ($aksi === "tambah") {
        $sql = "INSERT INTO pelanggan
                (nama_pelanggan, no_telepon, kota)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST["nama_pelanggan"],
            $_POST["no_telepon"],
            $_POST["kota"]
        ]);

        $pesan = "Pelanggan berhasil ditambahkan.";

    } elseif ($aksi === "ubah") {
        $sql = "UPDATE pelanggan
                SET nama_pelanggan = ?, no_telepon = ?, kota = ?
                WHERE id_pelanggan = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST["nama_pelanggan"],
            $_POST["no_telepon"],
            $_POST["kota"],
            $_POST["id_pelanggan"]
        ]);

        $pesan = "Data pelanggan berhasil diperbarui.";

    } elseif ($aksi === "hapus") {
        $stmt = $pdo->prepare(
            "DELETE FROM pelanggan WHERE id_pelanggan = ?"
        );
        $stmt->execute([$_POST["id_pelanggan"]]);

        $pesan = "Pelanggan berhasil dihapus.";
    }
}

// Mengambil data pelanggan untuk diedit
$edit = null;

if (isset($_GET["edit"])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM pelanggan WHERE id_pelanggan = ?"
    );
    $stmt->execute([$_GET["edit"]]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Pagination
$batas = 20;
$halaman = max(1, (int)($_GET["halaman"] ?? 1));

$total = $pdo->query(
    "SELECT COUNT(*) FROM pelanggan"
)->fetchColumn();

$totalHalaman = max(1, ceil($total / $batas));
$halaman = min($halaman, $totalHalaman);

$offset = ($halaman - 1) * $batas;

$stmt = $pdo->prepare(
    "SELECT * FROM pelanggan
     ORDER BY id_pelanggan
     LIMIT ? OFFSET ?"
);

$stmt->bindValue(1, $batas, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();

$pelanggan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
</head>
<body>

<h1>Pengelolaan Data Pelanggan</h1>

<a href="index.php">Kembali ke Dashboard</a>

<hr>

<?php if ($pesan): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<h2><?= $edit ? "Edit Pelanggan" : "Tambah Pelanggan" ?></h2>

<form method="POST">

    <input type="hidden" name="aksi"
           value="<?= $edit ? 'ubah' : 'tambah' ?>">

    <?php if ($edit): ?>
        <input type="hidden" name="id_pelanggan"
               value="<?= $edit['id_pelanggan'] ?>">
    <?php endif; ?>

    <p>
        Nama Pelanggan:
        <input type="text" name="nama_pelanggan"
               value="<?= htmlspecialchars($edit['nama_pelanggan'] ?? '') ?>"
               required>
    </p>

    <p>
        Nomor Telepon:
        <input type="text" name="no_telepon"
               value="<?= htmlspecialchars($edit['no_telepon'] ?? '') ?>"
               required>
    </p>

    <p>
        Kota:
        <input type="text" name="kota"
               value="<?= htmlspecialchars($edit['kota'] ?? '') ?>"
               required>
    </p>

    <button type="submit">
        <?= $edit ? "Simpan Perubahan" : "Tambah Pelanggan" ?>
    </button>

    <?php if ($edit): ?>
        <a href="pelanggan.php">Batal</a>
    <?php endif; ?>

</form>

<hr>

<h2>Daftar Pelanggan</h2>

<p>Total pelanggan: <?= number_format($total) ?></p>

<table border="1" cellpadding="8" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Nama Pelanggan</th>
        <th>Nomor Telepon</th>
        <th>Kota</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($pelanggan as $p): ?>
    <tr>
        <td><?= $p["id_pelanggan"] ?></td>
        <td><?= htmlspecialchars($p["nama_pelanggan"]) ?></td>
        <td><?= htmlspecialchars($p["no_telepon"]) ?></td>
        <td><?= htmlspecialchars($p["kota"]) ?></td>

        <td>
            <a href="pelanggan.php?edit=<?= $p['id_pelanggan'] ?>">
                Edit
            </a>

            <form method="POST" style="display:inline"
                  onsubmit="return confirm('Hapus pelanggan ini?')">

                <input type="hidden" name="aksi" value="hapus">

                <input type="hidden" name="id_pelanggan"
                       value="<?= $p['id_pelanggan'] ?>">

                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<p>
    <?php if ($halaman > 1): ?>
        <a href="?halaman=1">Halaman Pertama</a> |
        <a href="?halaman=<?= $halaman - 1 ?>">Sebelumnya</a> |
    <?php endif; ?>

    Halaman <?= $halaman ?> dari <?= $totalHalaman ?>

    <?php if ($halaman < $totalHalaman): ?>
        |
        <a href="?halaman=<?= $halaman + 1 ?>">Selanjutnya</a> |
        <a href="?halaman=<?= $totalHalaman ?>">Halaman Terakhir</a>
    <?php endif; ?>
</p>

</body>
</html>
