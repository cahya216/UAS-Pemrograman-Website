<?php
require_once "../config/db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM members WHERE id='$id'")
);

if(isset($_POST['update'])){
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($conn,"
        UPDATE members SET
        nama='$nama',
        alamat='$alamat',
        no_hp='$no_hp'
        WHERE id='$id'
    ");

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4 fade-in">
    <div class="card shadow">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>✏ Edit Anggota</h4>
                <a href="list.php" class="btn btn-secondary">← Kembali</a>
            </div>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" required><?= $data['alamat'] ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" value="<?= $data['no_hp'] ?>" class="form-control" required>
                </div>

                <button name="update" class="btn btn-warning shadow">Update</button>
                <a href="list.php" class="btn btn-outline-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
