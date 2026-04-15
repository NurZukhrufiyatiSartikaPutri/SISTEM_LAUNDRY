<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

$layanan = mysqli_query($conn, "SELECT * FROM layanan");
?>

<div class="flex-1 p-6">
<h2 class="text-2xl font-bold mb-4">Pesan Laundry</h2>

<form action="proses_pesan.php" method="POST"
      class="bg-white p-6 rounded shadow w-full max-w-md">

  <label class="block mb-2 font-semibold">Pilih Layanan</label>
  <select name="layanan_id"
          class="w-full border p-2 rounded mb-4" required>
    <?php while($l = mysqli_fetch_assoc($layanan)) { ?>
      <option value="<?= $l['id'] ?>">
        <?= $l['nama_layanan'] ?> — Rp <?= number_format($l['harga']) ?>/Kg
      </option>
    <?php } ?>
  </select>

  <label class="block mb-2 font-semibold">Berat (Kg)</label>
  <input type="number" name="berat" step="0.1" min="1"
         class="w-full border p-2 rounded mb-4" required>

  <button
    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">
    Pesan Laundry
  </button>
</form>
</div>

<?php include '../template/footer.php'; ?>
