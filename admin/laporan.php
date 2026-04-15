<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

$data = mysqli_query($conn, "
  SELECT users.nama, layanan.nama_layanan, pesanan.total, pesanan.created_at
  FROM pesanan
  JOIN users ON pesanan.user_id = users.id
  JOIN layanan ON pesanan.layanan_id = layanan.id
  WHERE pesanan.status='selesai'
");
?>

<h2 class="text-2xl font-bold mb-4">Laporan Transaksi</h2>

<table class="w-full bg-white shadow rounded">
  <thead class="bg-gray-200">
    <tr>
      <th class="p-3">Pelanggan</th>
      <th class="p-3">Layanan</th>
      <th class="p-3">Total</th>
      <th class="p-3">Tanggal</th>
    </tr>
  </thead>
  <tbody>
    <?php while($l=mysqli_fetch_assoc($data)) { ?>
    <tr class="border-t">
      <td class="p-3"><?= $l['nama'] ?></td>
      <td class="p-3"><?= $l['nama_layanan'] ?></td>
      <td class="p-3">Rp <?= number_format($l['total']) ?></td>
      <td class="p-3"><?= $l['created_at'] ?></td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<?php include '../template/footer.php'; ?>
