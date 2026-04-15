<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM layanan WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];

    mysqli_query($conn, "UPDATE layanan SET
        nama_layanan='$nama',
        harga='$harga'
        WHERE id=$id");

    header("Location: layanan.php");
    exit;
}
?>

<!-- CONTENT -->
<div class="flex-1 p-6">

<h2 class="text-2xl font-bold mb-4">Edit Layanan</h2>

<form method="POST"
      class="bg-white p-6 rounded shadow w-full max-w-md">

  <label class="block mb-2 font-semibold">Nama Layanan</label>
  <input type="text"
         name="nama"
         value="<?= htmlspecialchars($row['nama_layanan']) ?>"
         class="w-full border p-2 rounded mb-4"
         required>

  <label class="block mb-2 font-semibold">Harga / Kg</label>
  <input type="number"
         name="harga"
         value="<?= $row['harga'] ?>"
         class="w-full border p-2 rounded mb-6"
         required>

  <button name="update"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
    Update
  </button>

  <a href="layanan.php"
     class="ml-3 text-gray-600 hover:underline">
     Batal
  </a>
</form>

</div>
<!-- END CONTENT -->

<?php include '../template/footer.php'; ?>
