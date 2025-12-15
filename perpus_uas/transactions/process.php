<?php
require_once "../config/db.php";

$member_id = $_POST['member_id'];
$book_id   = $_POST['book_id'];

$tanggal_pinjam = date('Y-m-d');
$tanggal_kembali = date('Y-m-d', strtotime('+3 days'));


// 🔒 CEK STOK (WAJIB)
$cek = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT stok FROM books WHERE id='$book_id'")
);

if($cek['stok'] <= 0){
    header("Location: borrow.php?error=stok_habis");
    exit;
}


// ✅ SIMPAN TRANSAKSI
mysqli_query($conn,"
    INSERT INTO transactions 
    (member_id, book_id, tanggal_pinjam, tanggal_kembali, status)
    VALUES
    ('$member_id','$book_id','$tanggal_pinjam','$tanggal_kembali','Dipinjam')
");


// 🔽 KURANGI STOK BUKU
mysqli_query($conn,"
    UPDATE books SET stok = stok - 1 WHERE id='$book_id'
");

header("Location: list.php");
exit;
