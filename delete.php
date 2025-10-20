<?php
require "connect.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "DELETE FROM buku WHERE id = $id";
    $eksekusi = mysqli_query($db_connect, $sql);

    header("Location: list_buku.php");
    exit;

} else {
    header("Location: list_buku.php");
    exit;
}

mysqli_close($db_connect); 
?>