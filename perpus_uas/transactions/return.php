<?php
require_once "../config/db.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM transactions WHERE id='$id'")
);

$book_id = $data['book_id'];
$tanggal_dikembalikan = date('Y-m-d');

// UPDATE TRANSAKSI
mysqli_query($conn,"
    UPDATE transactions SET
    status='Dikembalikan',
    tanggal_dikembalikan='$tanggal_dikembalikan'
    WHERE id='$id'
");

// TAMBAH STOK BUKU
mysqli_query($conn,"
    UPDATE books SET stok = stok + 1 WHERE id='$book_id'
");

header("Location: list.php");
exit;
