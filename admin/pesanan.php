<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

$data = mysqli_query($conn, "
  SELECT pesanan.*, users.nama, layanan.nama_layanan
  FROM pesanan
  JOIN users ON pesanan.user_id = users.id
  JOIN layanan ON pesanan.layanan_id = layanan.id
  ORDER BY pesanan.id DESC
");
?>

<!-- CONTENT WRAPPER (WAJIB) -->
<div class="flex-1 p-6">

<h2 class="text-2xl font-bold mb-4">Data Pesanan</h2>

<table class="w-full bg-white shadow rounded">
  <thead class="bg-gray-200">
    <tr>
      <th class="p-3 text-left">Pelanggan</th>
      <th class="p-3 text-left">Layanan</th>
      <th class="p-3 text-center">Berat</th>
      <th class="p-3 text-center">Total</th>
      <th class="p-3 text-center">Status</th>
      <th class="p-3 text-center">Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php while($p = mysqli_fetch_assoc($data)) { ?>
    <tr class="border-t">
      <td class="p-3"><?= $p['nama'] ?></td>
      <td class="p-3"><?= $p['nama_layanan'] ?></td>
      <td class="p-3 text-center"><?= $p['berat'] ?> Kg</td>
      <td class="p-3 text-center">Rp <?= number_format($p['total']) ?></td>
      <td class="p-3 text-center font-semibold">
        <?= ucfirst($p['status']) ?>
      </td>
      <td class="p-3 text-center space-x-2">
        <a href="ubah_status.php?id=<?= $p['id'] ?>&status=diproses"
           class="text-blue-600 hover:underline">
           Proses
        </a>
        <a href="ubah_status.php?id=<?= $p['id'] ?>&status=selesai"
           class="text-green-600 hover:underline">
           Selesai
        </a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

</div> <!-- END CONTENT -->

<?php include '../template/footer.php'; ?>
