<?php
require_once "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📄 Data Transaksi</h4>
            <a href="../public/dashboard.php" class="btn btn-secondary">
                ← Dashboard
            </a>
        </div>
    </div>

    <a href="borrow.php" class="btn btn-primary mb-3 shadow">
        + Pinjam Buku
    </a>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th width="140">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $q = mysqli_query($conn,"
            SELECT transactions.*, members.nama, books.judul
            FROM transactions
            JOIN members ON transactions.member_id = members.id
            JOIN books ON transactions.book_id = books.id
            ORDER BY transactions.id DESC
        ");

        while($d = mysqli_fetch_assoc($q)){
        ?>
            <tr>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['judul'] ?></td>
                <td><?= $d['tanggal_pinjam'] ?></td>
                <td>
                    <?= $d['tanggal_dikembalikan'] ?? '-' ?>
                </td>
                <td>
                    <?php
                    if($d['status'] == 'Dipinjam'){
                        echo "<span class='badge bg-warning'>Dipinjam</span>";
                    }else{
                        echo "<span class='badge bg-success'>Dikembalikan</span>";
                    }
                    ?>
                </td>
                <td>
                    Rp <?= number_format($d['denda'] ?? 0) ?>
                </td>
                <td>
                    <?php if($d['status'] == 'Dipinjam'){ ?>
                        <a href="return.php?id=<?= $d['id'] ?>"
                           class="btn btn-success btn-sm">
                           Kembalikan
                        </a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>
