<?php
require '../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($connection, "DELETE FROM obat WHERE id_obat='$id'");
header("Location: index.php");
exit;
?>