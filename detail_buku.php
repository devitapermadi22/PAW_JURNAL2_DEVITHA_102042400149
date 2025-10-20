<?php
include("connect.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>
            alert('ID buku tidak ditemukan!');
            window.location.href = 'list_buku.php';
          </script>";
    exit;
}

$id = intval($_GET['id']); 

$sql = "SELECT * FROM buku WHERE id = $id";
$hasil = mysqli_query($db_connect, $sql);

if (mysqli_num_rows($hasil) == 0) {
    header("Location: list_buku.php");
    exit;
}

$data_buku = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - <?= htmlspecialchars($data_buku["judul"]) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include("navbar.php"); ?>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><?= htmlspecialchars($data_buku["judul"]) ?></h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">Judul Buku</th>
                        <td><?= htmlspecialchars($data_buku["judul"]) ?></td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td><?= htmlspecialchars($data_buku["penulis"]) ?></td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td><?= htmlspecialchars($data_buku["penerbit"]) ?></td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td><?= htmlspecialchars($data_buku["tahun_terbit"]) ?></td>
                    </tr>
                    <tr>
                        <th>Genre</th>
                        <td><?= htmlspecialchars($data_buku["genre"]) ?></td>
                    </tr>
                    <tr>
                        <th>Jumlah Halaman</th>
                        <td><?= htmlspecialchars($data_buku["jumlah_halaman"]) ?></td>
                    </tr>
                    <tr>
                        <th>Stok Buku</th>
                        <td><?= htmlspecialchars($data_buku["stok"]) ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Input</th>
                        <td><?= htmlspecialchars($data_buku["tanggal_input"]) ?></td>
                    </tr>
                </table>
                <div class="mt-4">
                    <a href="list_buku.php" class="btn btn-secondary">Kembali</a>
                    <a href="form_update_buku.php?id=<?= $data_buku['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $data_buku['id'] ?>" class="btn btn-danger">Hapus</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>