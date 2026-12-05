<?php
require '../config/koneksi.php';
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori_obat ORDER BY nama_kategori ASC");

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_obat'];
    $nama = $_POST['nama_obat'];
    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO obat (kode_obat, nama_obat, id_kategori, harga, stok) VALUES ('$kode', '$nama', '$id_kategori', '$harga', '$stok')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Obat</title>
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
        <h2>Tambah Obat Baru</h2>
        <form method="POST">
            <label>Kode Obat</label>
            <input type="text" name="kode_obat" placeholder="Contoh: OBT-006" required>

            <label>Nama Obat</label>
            <input type="text" name="nama_obat" placeholder="Contoh: Paracetamol" required>

            <label>Kategori</label>
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while ($k = mysqli_fetch_assoc($kategori)) : ?>
                    <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Harga</label>
            <input type="number" name="harga" placeholder="Contoh: 15000" required>

            <label>Stok</label>
            <input type="number" name="stok" placeholder="Contoh: 100" required>

            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>