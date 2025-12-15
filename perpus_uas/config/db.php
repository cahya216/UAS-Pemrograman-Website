<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "perpus_uas";

$conn = mysqli_connect($host, $user, $pass, $db);

if ($conn === false) {
    die("ERROR KONEKSI DATABASE: " . mysqli_connect_error());
}
