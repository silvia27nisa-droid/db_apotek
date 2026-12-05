<?php
include '../config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM kategori_obat");
?>
<!DOCTYPE html>
<html>
<head><title>Kategori</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
<h1>Daftar Kategori</h1>
<a class="btn" href="tambah.php">+ Tambah Kategori</a>
<a class="btn" href="../index.php">Kembali</a>
<table border="1" cellpadding="10">
<tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr>
<?php while($r = mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $r['id_kategori'] ?></td>
<td><?= $r['nama_kategori'] ?></td>
<td><a href="edit.php?id=<?= $r['id_kategori'] ?>">Edit</a> | <a href="hapus.php?id=<?= $r['id_kategori'] ?>">Hapus</a></td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>