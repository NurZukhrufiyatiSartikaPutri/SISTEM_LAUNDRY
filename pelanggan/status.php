<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

$user_id = $_SESSION['user']['id'];

$data = mysqli_query($conn, "
  SELECT pesanan.*, layanan.nama_layanan
  FROM pesanan
  JOIN layanan ON pesanan.layanan_id = layanan.id
  WHERE pesanan.user_id = $user_id
  ORDER BY pesanan.id DESC
");
?>

<div class="flex-1 p-6">
<h2 class="text-2xl font-bold mb-4">Status Pesanan</h2>

<table class="w-full bg-white shadow rounded">
  <thead class="bg-gray-200">
    <tr>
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
      <td class="p-3"><?= $p['nama_layanan'] ?></td>
      <td class="p-3 text-center"><?= $p['berat'] ?> Kg</td>
      <td class="p-3 text-center">Rp <?= number_format($p['total']) ?></td>

      <td class="p-3 text-center font-semibold">
        <?= ucfirst($p['status']) ?>
      </td>

      <td class="p-3 text-center">
        <?php if ($p['status'] == 'menunggu') { ?>
          <a href="bayar.php?id=<?= $p['id'] ?>"
             class="text-blue-600 hover:underline">
             Bayar
          </a>
        <?php } else { ?>
          -
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
</div>

<?php include '../template/footer.php'; ?>
