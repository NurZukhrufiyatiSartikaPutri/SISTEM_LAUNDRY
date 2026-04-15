<?php
include '../config/database.php';

$pesanan_id = $_POST['pesanan_id'];
$file = $_FILES['bukti']['name'];
$tmp  = $_FILES['bukti']['tmp_name'];

$nama_file = time() . '_' . $file;
move_uploaded_file($tmp, "../assets/img/bukti/" . $nama_file);

mysqli_query($conn, "INSERT INTO pembayaran
(pesanan_id, bukti_bayar, status)
VALUES ($pesanan_id, '$nama_file', 'menunggu_verifikasi')");

mysqli_query($conn, "UPDATE pesanan SET status='dibayar' WHERE id=$pesanan_id");

header("Location: status.php");
