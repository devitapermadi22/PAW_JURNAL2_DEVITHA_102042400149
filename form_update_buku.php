<?php
include("navbar.php");
include("connect.php"); 


$id = $_GET['id'];

$sql = "SELECT * FROM buku WHERE id = $id";
$hasil = mysqli_query($db_connect, $sql);
$data_lama = mysqli_fetch_assoc($hasil);

if (!$data_lama) {
    header("Location: list_buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Perbarui Detail Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <center><h1>Perbarui Detail Buku</h1></center>
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="update.php" method="POST">
                            <input type="hidden" name="id" value="<?= $data_lama['id'] ?>">

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="judul" id="judul" 
                                       value="<?= htmlspecialchars($data_lama['judul']) ?>" required>
                                <label for="judul">Judul Buku</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="penulis" id="penulis" 
                                       value="<?= htmlspecialchars($data_lama['penulis']) ?>" required>
                                <label for="penulis">Penulis</label>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="penerbit" id="penerbit" 
                                       value="<?= htmlspecialchars($data_lama['penerbit']) ?>">
                                <label for="penerbit">Penerbit</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="tahun_terbit" id="tahun_terbit" 
                                       value="<?= htmlspecialchars($data_lama['tahun_terbit']) ?>">
                                <label for="tahun_terbit">Tahun Terbit</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="genre" id="genre" 
                                       value="<?= htmlspecialchars($data_lama['genre']) ?>">
                                <label for="genre">Genre</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="jumlah_halaman" id="jumlah_halaman" 
                                       value="<?= htmlspecialchars($data_lama['jumlah_halaman']) ?>">
                                <label for="jumlah_halaman">Jumlah Halaman</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" name="stok" id="stok" 
                                       value="<?= htmlspecialchars($data_lama['stok']) ?>" required>
                                <label for="stok">Stok Buku</label>
                            </div>


                            <button type="submit" name="update" class="btn btn-primary w-100 mt-3">
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>