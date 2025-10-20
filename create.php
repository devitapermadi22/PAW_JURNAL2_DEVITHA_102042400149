<?php
require "connect.php";

if (isset($_POST["create"])) {
    $judul          = $_POST["xjudul"];
    $penulis        = $_POST["xpenulis"];
    $penerbit       = $_POST["xpenerbit"];
    $tahun_terbit   = $_POST["xtahun_terbit"];
    $genre          = $_POST["xgenre"];
    $jumlah_halaman = $_POST["xjumlah_halaman"];
    $stok           = $_POST["xstok"];


    $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, genre, jumlah_halaman, stok) 
            VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$genre', '$jumlah_halaman', '$stok')";
    
    $eksekusi = mysqli_query($db_connect, $sql);

    if (mysqli_affected_rows($db_connect) > 0) {
        header("Location: list_buku.php");
    } else {
        header("Location: form_create_buku.php");
    }
}
?>
