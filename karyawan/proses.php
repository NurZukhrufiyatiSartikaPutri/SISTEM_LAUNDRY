<?php
include '../config/database.php';

$id = $_GET['id'];

if (isset($_GET['done'])) {
    $status = 'selesai';
} else {
    $status = 'diproses';
}

mysqli_query($conn, "UPDATE pesanan SET status='$status' WHERE id=$id");

header("Location: pesanan.php");
