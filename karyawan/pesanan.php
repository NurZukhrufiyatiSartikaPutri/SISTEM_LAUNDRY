<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

// proteksi role
if ($_SESSION['user']['role'] != 'karyawan') {
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn, "
  SELECT 
    pesanan.*, 
    users.nama, 
    layanan.nama_layanan,
    pembayaran.bukti_bayar
  FROM pesanan
  JOIN users ON pesanan.user_id = users.id
  JOIN layanan ON pesanan.layanan_id = layanan.id
  LEFT JOIN pembayaran ON pembayaran.pesanan_id = pesanan.id
  WHERE pesanan.status IN ('dibayar','diproses','selesai')
  ORDER BY pesanan.id DESC
");
?>

<div class="flex-1 p-6">

<h2 class="text-2xl font-bold mb-4">Pesanan Laundry</h2>

<table class="w-full bg-white shadow rounded">
  <thead class="bg-gray-200">
    <tr>
      <th class="p-3">Pelanggan</th>
      <th class="p-3">Layanan</th>
      <th class="p-3">Berat</th>
      <th class="p-3">Bukti</th>
      <th class="p-3">Status</th>
      <th class="p-3">Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php while($p = mysqli_fetch_assoc($data)) { ?>
    <tr class="border-t">
      <td class="p-3"><?= $p['nama'] ?></td>
      <td class="p-3"><?= $p['nama_layanan'] ?></td>
      <td class="p-3 text-center"><?= $p['berat'] ?> Kg</td>

      <!-- PREVIEW BUKTI -->
      <td class="p-3 text-center">
        <?php if ($p['bukti_bayar']) { ?>
          <img src="../assets/img/bukti/<?= $p['bukti_bayar'] ?>"
               class="w-16 mx-auto cursor-pointer"
               onclick="window.open(this.src)">
        <?php } else { echo '-'; } ?>
      </td>

      <!-- STATUS -->
      <td class="p-3 text-center font-semibold">
        <?= ucfirst($p['status']) ?>
      </td>

      <!-- AKSI -->
      <td class="p-3 text-center space-x-2">
        <?php if ($p['status'] == 'dibayar') { ?>
          <a href="proses.php?id=<?= $p['id'] ?>"
             class="text-blue-600 hover:underline">
             Proses
          </a>
        <?php } elseif ($p['status'] == 'diproses') { ?>
          <a href="proses.php?id=<?= $p['id'] ?>&done=1"
             class="text-green-600 hover:underline">
             Selesai
          </a>
        <?php } elseif ($p['status'] == 'selesai') { ?>
          <a href="ambil.php?id=<?= $p['id'] ?>"
             class="text-purple-600 hover:underline">
             Diambil
          </a>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

</div>

<?php include '../template/footer.php'; ?>
