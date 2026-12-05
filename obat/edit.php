<?php
require '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM obat WHERE id_obat='$id'");
$data = mysqli_fetch_assoc($query);
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori_obat ORDER BY nama_kategori ASC");

if (isset($_POST['update'])) {
    $kode = $_POST['kode_obat'];
    $nama = $_POST['nama_obat'];
    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE obat SET kode_obat='$kode', nama_obat='$nama', id_kategori='$id_kategori', harga='$harga', stok='$stok' WHERE id_obat='$id'");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Apotek Sehat</h1>
        <ul>
            <li><a href="../index.php">Dashboard</a></li>
            <li><a href="../kategori/index.php">Kategori Obat</a></li>
            <li><a href="index.php" class="active">Data Obat</a></li>
        </ul>
    </nav>
    <div class="container">
        <h2>Edit Obat</h2>
        <form method="POST">
            <label>Kode Obat</label>
            <input type="text" name="kode_obat" value="<?= htmlspecialchars($data['kode_obat']) ?>" required>

            <label>Nama Obat</label>
            <input type="text" name="nama_obat" value="<?= htmlspecialchars($data['nama_obat']) ?>" required>

            <label>Kategori</label>
            <select name="id_kategori" required>
                <?php while ($k = mysqli_fetch_assoc($kategori)) : ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Harga</label>
            <input type="number" name="harga" value="<?= $data['harga'] ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $data['stok'] ?>" required>

            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>