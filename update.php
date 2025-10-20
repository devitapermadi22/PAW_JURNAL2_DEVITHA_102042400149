<?php
require "./connect.php"; // Mengambil $db_connect

if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $stok = $_POST["stok"];
    $jumlah_halaman = $_POST["jumlah_halaman"];
    $genre = $_POST["genre"];
    $tahun_terbit = $_POST["tahun_terbit"];
    $penerbit = $_POST["penerbit"];
    $penulis = $_POST["penulis"];
    $judul = $_POST["judul"];

    $sql_update = "UPDATE buku SET 
                    judul = '$judul', 
                    penulis = '$penulis', 
                    penerbit = '$penerbit', 
                    tahun_terbit = '$tahun_terbit', 
                    genre = '$genre', 
                    jumlah_halaman = '$jumlah_halaman', 
                    stok = '$stok' 
                  WHERE id = $id";
    
    $hasil_update = mysqli_query($db_connect, $sql_update);

    if ($hasil_update) {
        header("Location: detail_buku.php?id=$id");
    } else {
        header("Location: form_update_buku.php?id=$id");
    }
    exit;
}
?>