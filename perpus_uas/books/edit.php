<?php
require_once "../config/db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM books WHERE id='$id'")
);

if(isset($_POST['update'])){
    $judul   = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun   = $_POST['tahun'];
    $stok    = $_POST['stok'];

    mysqli_query($conn,"
        UPDATE books SET
        judul='$judul',
        penulis='$penulis',
        tahun='$tahun',
        stok='$stok'
        WHERE id='$id'
    ");

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4 fade-in">

    <div class="card shadow">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>✏ Edit Buku</h4>
                <a href="list.php" class="btn btn-secondary">← Kembali</a>
            </div>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" value="<?= $data['judul'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" value="<?= $data['penulis'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun" value="<?= $data['tahun'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" value="<?= $data['stok'] ?>" class="form-control" required>
                </div>

                <button name="update" class="btn btn-warning shadow">
                    Update
                </button>
                <a href="list.php" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
