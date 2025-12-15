<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .banner{
            height: 260px;
            background: url("../assets/img/dashboard-bg.jpeg") center/cover no-repeat;
            border-radius: 15px;
            position: relative;
        }
        .banner-overlay{
            background: rgba(0,0,0,0.5);
            color: white;
            height: 100%;
            border-radius: 15px;
            display: flex;
            align-items: center;
            padding-left: 30px;
        }
        .menu-card:hover{
            transform: scale(1.05);
            transition: .3s;
        }
    </style>
</head>

<body class="bg-light">

<!-- HEADER -->
<div class="header mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h3 class="text-white mb-0">📚 Sistem Perpustakaan</h3>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<style>
.header{
    background: url("../assets/img/header-bg.jpg") center/cover no-repeat;
    padding: 20px 0;
}
</style>

<div class="container">

    <!-- GAMBAR BANNER -->
    <div class="banner shadow mb-4">
        <div class="banner-overlay">
            <div>
                <h2>Selamat Datang</h2>
                <p class="mb-0">
                    <?= $_SESSION['user'] ?> di Sistem Perpustakaan
                </p>
            </div>
        </div>
    </div>

    <!-- MENU -->
    <div class="row text-center">

        <div class="col-md-4 mb-3">
            <a href="../books/list.php" class="text-decoration-none text-dark">
                <div class="card shadow menu-card">
                    <div class="card-body">
                        <h5>📚 Data Buku</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="../members/list.php" class="text-decoration-none text-dark">
                <div class="card shadow menu-card">
                    <div class="card-body">
                        <h5>👤 Data Anggota</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="../transactions/list.php" class="text-decoration-none text-dark">
                <div class="card shadow menu-card">
                    <div class="card-body">
                        <h5>🔄 Transaksi</h5>
                    </div>
                </div>
            </a>
        </div>

    </div>

</div>

</body>
</html>
