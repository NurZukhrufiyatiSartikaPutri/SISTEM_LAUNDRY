<?php
session_start();
include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="flex-1 p-6">
  <h2 class="text-2xl font-bold mb-4">Dashboard Pelanggan</h2>

  <div class="bg-white p-6 rounded shadow">
    <p class="text-lg">
      Selamat datang,
      <span class="font-semibold"><?= $_SESSION['user']['nama']; ?></span>
    </p>
    <p class="text-gray-600 mt-2">
      Silakan pesan laundry dan cek status pesanan Anda.
    </p>
  </div>
</div>

<?php include '../template/footer.php'; ?>
