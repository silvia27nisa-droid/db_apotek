<?php
require '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_kategori'];
    $keterangan = $_POST['keterangan'];

    $sql = "INSERT INTO kategori_obat (nama_kategori, keterangan) VALUES ('$nama', '$keterangan')";
    mysqli_query($koneksi, $sql);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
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
        <h2>Tambah Kategori Baru</h2>
        <form method="POST">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" placeholder="Contoh: Antibiotik" required>

            <label>Keterangan</label>
            <textarea name="keterangan" placeholder="Keterangan kategori..."></textarea>

            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>