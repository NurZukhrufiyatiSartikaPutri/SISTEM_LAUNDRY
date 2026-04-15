<?php
include '../config/database.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE pembayaran SET status='berhasil' WHERE id=$id");

mysqli_query($conn, "
  UPDATE pesanan SET status='diproses'
  WHERE id=(SELECT pesanan_id FROM pembayaran WHERE id=$id)
");

header("Location: pembayaran.php");
