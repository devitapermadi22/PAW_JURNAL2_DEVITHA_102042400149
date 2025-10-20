<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "perpustakaan_db"; // Ganti dengan nama database Anda
$port = 3306;

$db_connect = mysqli_connect($host, $username, $password, $database, $port);

if (!$db_connect) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
