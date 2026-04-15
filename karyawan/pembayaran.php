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

// ambil pembayaran belum diverifikasi
$data = mysqli_query($conn, "
  SELECT pembayaran.*, users.nama, pesanan.id AS pesanan_id
  FROM pembayaran
  JOIN pesanan ON pembayaran.pesanan_id = pesanan.id
  JOIN users ON pesanan.user_id = users.id
  WHERE pembayaran.status = 'menunggu_verifikasi'
  ORDER BY pembayaran.id DESC
");
?>

<div class="flex-1 p-6">

<h2 class="text-2xl font-bold mb-4">Verifikasi Pembayaran</h2>

<table class="w-full bg-white shadow rounded">
  <thead class="bg-gray-200">
    <tr>
      <th class="p-3">Pelanggan</th>
      <th class="p-3">Bukti</th>
      <th class="p-3">Status</th>
      <th class="p-3">Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php while($b = mysqli_fetch_assoc($data)) { ?>
    <tr class="border-t">
      <td class="p-3"><?= $b['nama'] ?></td>

      <td class="p-3 text-center">
        <img src="../assets/img/bukti/<?= $b['bukti_bayar'] ?>"
             class="w-20 mx-auto cursor-pointer"
             onclick="window.open(this.src)">
      </td>

      <td class="p-3 text-center font-semibold text-orange-600">
        Menunggu
      </td>

      <td class="p-3 text-center space-x-2">
        <a href="verifikasi.php?id=<?= $b['id'] ?>"
           class="text-green-600 hover:underline"
           onclick="return confirm('Verifikasi pembayaran ini?')">
           Verifikasi
        </a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

</div>

<?php include '../template/footer.php'; ?>
