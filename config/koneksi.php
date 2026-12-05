<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_apotek";
$conn = mysqli_connect($host, $user, $pass, $db);
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>