<?php
session_start();
include '../config/database.php';

$user_id    = $_SESSION['user']['id'];
$layanan_id = $_POST['layanan_id'];
$berat      = $_POST['berat'];

$q = mysqli_query($conn, "SELECT harga FROM layanan WHERE id=$layanan_id");
$data = mysqli_fetch_assoc($q);

$harga_perkg = $data['harga'];

// pembulatan ke atas (aturan laundry)
$berat = ceil($berat);

$total = $berat * $harga_perkg;

mysqli_query($conn, "INSERT INTO pesanan
(user_id, layanan_id, berat, total, status)
VALUES ($user_id, $layanan_id, $berat, $total, 'menunggu')");

header("Location: status.php");
