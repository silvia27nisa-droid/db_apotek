<?php
include 'config/koneksi.php';
$kategori = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori_obat"));
$obat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM obat"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Apotek</title>
<style>
body{font-family:Arial;margin:0;background:#f4f4f4}
.header{background:#009688;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center}
.header a{color:white;text-decoration:none;margin-left:20px}
.box{background:white;margin:30px;padding:25px;border-radius:8px}
.cards{display:flex;gap:20px}
.card{flex:1;background:#fff;padding:20px;border-left:5px solid #009688;box-shadow:0 0 5px #ddd}
.card h2{margin:5px 0}
</style>
</head>
<body>
<div class="header">
<b>Apotek Sehat</b>
<div>
<a href="index.php">Dashboard</a>
<a href="kategori/index.php">Kategori Obat</a>
<a href="obat/index.php">Data Obat</a>
</div>
</div>
<div class="box">
<h2>Dashboard Apotek</h2>
<p>Selamat datang di praktikum CRUD PHP Native dengan relasi tabel Kategori Obat dan Obat.</p>
<div class="cards">
<div class="card"><small>Total Kategori Obat</small><h2><?php echo $kategori; ?> Kategori</h2></div>
<div class="card"><small>Total Jenis Obat</small><h2><?php echo $obat; ?> Item</h2></div>
</div>
</div>
</body>
</html>