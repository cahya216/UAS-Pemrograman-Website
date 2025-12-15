<?php
require_once "../config/db.php";

if(isset($_POST['simpan'])){
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($conn,"
        INSERT INTO members (nama, alamat, no_hp)
        VALUES ('$nama','$alamat','$no_hp')
    ");

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4 fade-in">
    <div class="card shadow">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>➕ Tambah Anggota</h4>
                <a href="list.php" class="btn btn-secondary">← Kembali</a>
            </div>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" required>
                </div>

                <button name="simpan" class="btn btn-primary shadow">Simpan</button>
                <a href="list.php" class="btn btn-outline-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
