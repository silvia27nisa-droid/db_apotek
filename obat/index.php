<?php
require '../config/koneksi.php';
$data = mysqli_query($conn, "SELECT obat.*, kategori_obat.nama_kategori FROM obat LEFT JOIN kategori_obat ON obat.id_kategori = kategori_obat.id_kategori ORDER BY obat.id_obat DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Obat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <a href="../index.php" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>
  <h3>Data Obat</h3>
  <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Obat</a>
  <table class="table table-bordered table-striped">
    <thead><tr><th>No</th><th>Kode</th><th>Nama Obat</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['kode_obat'] ?></td>
        <td><?= $row['nama_obat'] ?></td>
        <td><?= $row['nama_kategori'] ?? '-' ?></td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
        <td><?= $row['stok'] ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id_obat'] ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="hapus.php?id=<?= $row['id_obat'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>