<?php
include '../config/database.php';

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn, "UPDATE pesanan SET status='$status' WHERE id=$id");

header("Location: pesanan.php");
