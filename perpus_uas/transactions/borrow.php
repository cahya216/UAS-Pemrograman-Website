<?php
require_once "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>📖 Pinjam Buku</h4>
                <a href="../public/dashboard.php" class="btn btn-secondary">← Dashboard</a>
            </div>

            <?php if(isset($_GET['error'])){ ?>
                <div class="alert alert-danger">
                    ❌ Stok buku sudah habis, tidak bisa dipinjam.
                </div>
            <?php } ?>

            <form method="post" action="process.php">

                <div class="mb-3">
                    <label class="form-label">Anggota</label>
                    <select name="member_id" class="form-select" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php
                        $members = mysqli_query($conn,"SELECT * FROM members");
                        while($m = mysqli_fetch_assoc($members)){
                        ?>
                            <option value="<?= $m['id'] ?>">
                                <?= $m['nama'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Buku</label>
                    <select name="book_id" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php
                        // HANYA BUKU YANG STOK > 0
                        $books = mysqli_query($conn,"SELECT * FROM books WHERE stok > 0");
                        while($b = mysqli_fetch_assoc($books)){
                        ?>
                            <option value="<?= $b['id'] ?>">
                                <?= $b['judul'] ?> (Stok: <?= $b['stok'] ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button class="btn btn-primary">Pinjam Buku</button>
                <a href="list.php" class="btn btn-outline-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
