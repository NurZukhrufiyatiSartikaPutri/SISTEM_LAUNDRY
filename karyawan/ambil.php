<?php
include '../config/database.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE pesanan SET status='diambil' WHERE id=$id");

header("Location: pesanan.php");