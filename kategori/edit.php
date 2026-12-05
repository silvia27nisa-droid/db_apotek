<?php
require '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM kategori_obat WHERE id_kategori='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_kategori'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($koneksi, "UPDATE kategori_obat SET nama_kategori='$nama', keterangan='$keterangan' WHERE id_kategori='$id'");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Apotek Sehat</h1>
        <ul>
            <li><a href="../index.php">Dashboard</a></li>
            <li><a href="index.php" class="active">Kategori Obat</a></li>
            <li><a href="../obat/index.php">Data Obat</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Edit Kategori</h2>
        <form method="POST">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= htmlspecialchars($data['nama_kategori']) ?>" required>

            <label>Keterangan</label>
            <textarea name="keterangan"><?= htmlspecialchars($data['keterangan']) ?></textarea>

            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>