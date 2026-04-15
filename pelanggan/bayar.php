<?php
session_start();
include '../template/header.php';
include '../template/sidebar.php';

$id = $_GET['id'];
?>

<div class="flex-1 p-6">
<h2 class="text-2xl font-bold mb-4">Pembayaran</h2>

<div class="bg-white p-6 rounded shadow w-full max-w-md">
  <p class="mb-3 font-semibold">Scan QR untuk pembayaran:</p>

  <img src="../assets/img/image.png"
       class="w-64 mx-auto mb-4">

  <form action="proses_bayar.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="pesanan_id" value="<?= $id ?>">

    <label class="block mb-2 font-semibold">Upload Bukti Pembayaran</label>
    <input type="file" name="bukti"
           class="w-full border p-2 rounded mb-4" required>

    <button
      class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full">
      Kirim Bukti
    </button>
  </form>
</div>
</div>

<?php include '../template/footer.php'; ?>
