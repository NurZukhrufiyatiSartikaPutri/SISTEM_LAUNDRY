<?php
session_start();

if (isset($_SESSION['login'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: dashboard/admin.php");
    } elseif ($_SESSION['user']['role'] == 'karyawan') {
        header("Location: dashboard/karyawan.php");
    } else {
        header("Location: dashboard/pelanggan.php");
    }
} else {
    header("Location: auth/login.php");
}
