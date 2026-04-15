<?php
include '../config/database.php';

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role     = 'pelanggan';

// cek email
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Email sudah terdaftar');
        window.location='register.php';
    </script>";
    exit;
}

mysqli_query($conn, "INSERT INTO users (nama,email,password,role)
VALUES ('$nama','$email','$password','$role')");

echo "<script>
    alert('Registrasi berhasil, silakan login');
    window.location='login.php';
</script>";
