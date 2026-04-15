<?php
session_start();
include '../config/database.php';

// proteksi role
if ($_SESSION['user']['role'] != 'karyawan') {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

// update status pembayaran
mysqli_query($conn, "
  UPDATE pembayaran 
  SET status='berhasil' 
  WHERE id=$id
");

// update status pesanan
mysqli_query($conn, "
  UPDATE pesanan 
  SET status='diproses'
  WHERE id=(SELECT pesanan_id FROM pembayaran WHERE id=$id)
");

header("Location: pembayaran.php");
