<?php
session_start();
if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: url("../assets/img/login-bg.jpg") no-repeat center center fixed;
            background-size: cover;
        }
        .login-card{
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card login-card shadow p-4" style="width:360px;">
        <h4 class="text-center mb-3">Login Perpustakaan</h4>

        <?php if(isset($_GET['error'])){ ?>
            <div class="alert alert-danger">Login gagal</div>
        <?php } ?>

        <form method="post" action="../admin/check_login.php">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

</body>
</html>
