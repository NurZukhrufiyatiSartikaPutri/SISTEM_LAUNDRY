<?php
session_start();
include '../config/database.php';
include '../template/header.php';
include '../template/sidebar.php';

if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $role  = $_POST['role'];

    // password default
    $password = password_hash('123', PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (nama,email,password,role)
    VALUES ('$nama','$email','$password','$role')");

    header("Location: user.php");
}
?>

<h2 class="text-2xl font-bold mb-4">Tambah User</h2>

<form method="POST"
      class="bg-white p-6 rounded shadow w-full max-w-md">

  <label class="block mb-2 font-semibold">Nama</label>
  <input type="text" name="nama"
         class="w-full border p-2 rounded mb-4" required>

  <label class="block mb-2 font-semibold">Email</label>
  <input type="email" name="email"
         class="w-full border p-2 rounded mb-4" required>

  <label class="block mb-2 font-semibold">Role</label>
  <select name="role"
          class="w-full border p-2 rounded mb-4" required>
    <option value="admin">Admin</option>
    <option value="karyawan">Karyawan</option>
  </select>

  <button name="simpan"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
    Simpan
  </button>

  <a href="user.php"
     class="ml-3 text-gray-600 hover:underline">
     Batal
  </a>
</form>

<?php include '../template/footer.php'; ?>
