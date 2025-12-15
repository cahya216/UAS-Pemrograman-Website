<?php
require_once "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .fade-in{animation:fadeIn .6s ease-in-out;}
        @keyframes fadeIn{
            from{opacity:0; transform:translateY(10px);}
            to{opacity:1; transform:translateY(0);}
        }
        .btn:hover{transform:scale(1.03); transition:.2s;}
    </style>
</head>

<body class="bg-light">

<div class="container mt-4 fade-in">

    <div class="card shadow mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📚 Data Buku</h4>
            <a href="../public/dashboard.php" class="btn btn-secondary">
                ← Dashboard
            </a>
        </div>
    </div>

    <a href="add.php" class="btn btn-primary mb-3 shadow">
        + Tambah Buku
    </a>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $q = mysqli_query($conn,"SELECT * FROM books ORDER BY id DESC");
        while($d = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?= $d['judul'] ?></td>
            <td><?= $d['penulis'] ?></td>
            <td><?= $d['tahun'] ?></td>
            <td>
                <?php
                if($d['stok'] > 0){
                    echo "<span class='badge bg-success'>{$d['stok']}</span>";
                }else{
                    echo "<span class='badge bg-danger'>Habis</span>";
                }
                ?>
            </td>
            <td>
                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>
                <a href="delete.php?id=<?= $d['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus buku ini?')">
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
