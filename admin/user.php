<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

$data = mysqli_query($conn, "SELECT * FROM users WHERE role!='pelanggan'");
?>

<h2 class="text-2xl font-bold mb-4">Data User</h2>

<a href="tambah_user.php"
   class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
   + Tambah User
</a>


<table class="w-full bg-white shadow rounded">
  <thead class="bg-gray-200">
    <tr>
      <th class="p-3">Nama</th>
      <th class="p-3">Email</th>
      <th class="p-3">Role</th>
      <th class="p-3">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while($u=mysqli_fetch_assoc($data)) { ?>
    <tr class="border-t">
      <td class="p-3"><?= $u['nama'] ?></td>
      <td class="p-3"><?= $u['email'] ?></td>
      <td class="p-3 text-center"><?= ucfirst($u['role']) ?></td>
      <td class="p-3 text-center">
        <a href="hapus_user.php?id=<?= $u['id'] ?>"
           class="text-red-600 hover:underline"
           onclick="return confirm('Hapus user?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<?php include '../template/footer.php'; ?>
