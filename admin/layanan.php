<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

$data = mysqli_query($conn, "SELECT * FROM layanan");
?>

<h2 class="text-2xl font-bold mb-4">Data Layanan</h2>

<a href="tambah_layanan.php"
   class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
   + Tambah Layanan
</a>

<table class="w-full bg-white shadow rounded">
  <thead class="bg-gray-200">
    <tr>
      <th class="p-3">No</th>
      <th class="p-3 text-left">Nama Layanan</th>
      <th class="p-3">Harga / Kg</th>
      <th class="p-3">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no=1; while($l=mysqli_fetch_assoc($data)) { ?>
    <tr class="border-t">
      <td class="p-3 text-center"><?= $no++ ?></td>
      <td class="p-3"><?= $l['nama_layanan'] ?></td>
      <td class="p-3 text-center">Rp <?= number_format($l['harga']) ?></td>
      <td class="p-3 text-center space-x-2">
        <a href="edit_layanan.php?id=<?= $l['id'] ?>"
           class="text-yellow-600 hover:underline">Edit</a>
        <a href="hapus_layanan.php?id=<?= $l['id'] ?>"
           class="text-red-600 hover:underline"
           onclick="return confirm('Hapus layanan?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<?php include '../template/footer.php'; ?>
