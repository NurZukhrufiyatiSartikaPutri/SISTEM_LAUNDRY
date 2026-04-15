<?php
include '../config/database.php';

$nama  = 'admin Laundry';
$email = 'admin@gmail.com';
$role  = 'admin';

$password_hash = password_hash('123', PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO users (nama,email,password,role)
VALUES ('$nama','$email','$password_hash','$role')");

echo "Karyawan berhasil dibuat";
