<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../template/header.php';
include '../template/sidebar.php';
?>

<!-- CONTENT -->
<div class="flex-1 p-6">

<h2 class="text-2xl font-bold mb-4">Dashboard Admin</h2>

<div class="bg-white p-6 rounded shadow mb-6">
  <p class="text-lg">
    Halo,
    <span class="font-semibold"><?= $_SESSION['user']['nama']; ?></span>
  </p>
  <p class="text-gray-600 mt-2">
    Selamat datang di sistem manajemen Laundry.
  </p>
</div>

<!-- QUICK MENU -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

  <a href="../admin/layanan.php"
     class="bg-blue-600 text-white p-6 rounded shadow hover:bg-blue-700">
    <h3 class="text-xl font-bold">Kelola Layanan</h3>
    <p class="mt-2 text-sm">Tambah & edit layanan laundry</p>
  </a>

  <a href="../admin/user.php"
     class="bg-green-600 text-white p-6 rounded shadow hover:bg-green-700">
    <h3 class="text-xl font-bold">Kelola User</h3>
    <p class="mt-2 text-sm">Admin & karyawan</p>
  </a>

  <a href="../admin/pesanan.php"
     class="bg-purple-600 text-white p-6 rounded shadow hover:bg-purple-700">
    <h3 class="text-xl font-bold">Kelola Pesanan</h3>
    <p class="mt-2 text-sm">Pantau semua pesanan</p>
  </a>

  <a href="../admin/pembayaran.php"
     class="bg-orange-600 text-white p-6 rounded shadow hover:bg-orange-700">
    <h3 class="text-xl font-bold">Pembayaran</h3>
    <p class="mt-2 text-sm">Verifikasi bukti pembayaran</p>
  </a>

  <a href="../admin/laporan.php"
     class="bg-gray-700 text-white p-6 rounded shadow hover:bg-gray-800">
    <h3 class="text-xl font-bold">Laporan</h3>
    <p class="mt-2 text-sm">Laporan transaksi laundry</p>
  </a>

</div>

</div>
<!-- END CONTENT -->

<?php include '../template/footer.php'; ?>
