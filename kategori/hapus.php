<?php
require '../config/koneksi.php';

$id = $_GET['id'];

// Cek dulu, apakah kategori ini masih dipakai di tabel obat?
$cek = mysqli_query($koneksi, "SELECT * FROM obat WHERE id_kategori='$id'");
if (mysqli_num_rows($cek) > 0) {
    // Kalau masih dipakai, balik lagi + kasih pesan error
    header("Location: index.php?error=relasi");
    exit;
} else {
    // Kalau nggak dipakai, baru hapus
    mysqli_query($koneksi, "DELETE FROM kategori_obat WHERE id_kategori='$id'");
    header("Location: index.php");
    exit;
}
?>