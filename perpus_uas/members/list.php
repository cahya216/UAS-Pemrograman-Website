<?php
require_once "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .fade-in{animation:fadeIn .5s;}
        @keyframes fadeIn{
            from{opacity:0; transform:translateY(10px);}
            to{opacity:1;}
        }
        .btn:hover{transform:scale(1.03); transition:.2s;}
    </style>
</head>

<body class="bg-light">

<div class="container mt-4 fade-in">

    <div class="card shadow mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h4 class="mb-0">👤 Data Anggota</h4>
            <a href="../public/dashboard.php" class="btn btn-secondary">
                ← Dashboard
            </a>
        </div>
    </div>

    <a href="add.php" class="btn btn-primary mb-3 shadow">
        + Tambah Anggota
    </a>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $q = mysqli_query($conn,"SELECT * FROM members ORDER BY id DESC");
        while($d = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['alamat'] ?></td>
            <td><?= $d['no_hp'] ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $d['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus anggota ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>

</div>
</body>
</html>
