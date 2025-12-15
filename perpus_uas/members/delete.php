<?php
require_once "../config/db.php";

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM members WHERE id='$id'");
header("Location: list.php");
exit;
