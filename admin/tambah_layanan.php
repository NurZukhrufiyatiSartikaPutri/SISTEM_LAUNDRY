<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO layanan (nama_layanan,harga)
    VALUES ('$_POST[nama]', '$_POST[harga]')");
    header("Location: layanan.php");
}
?>

<h2 class="text-2xl font-bold mb-4">Tambah Layanan</h2>

<form method="POST" class="bg-white p-6 rounded shadow w-96">
  <label class="block mb-2">Nama Layanan</label>
  <input type="text" name="nama"
         class="w-full border p-2 rounded mb-4" required>

  <label class="block mb-2">Harga / Kg</label>
  <input type="number" name="harga"
         class="w-full border p-2 rounded mb-4" required>

  <button name="simpan"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
    Simpan
  </button>
</form>

<?php include '../template/footer.php'; ?>
