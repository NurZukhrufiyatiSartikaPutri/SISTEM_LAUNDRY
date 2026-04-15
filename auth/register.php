<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Laundry App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded shadow w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Registrasi Pelanggan</h2>

    <form action="proses_register.php" method="POST">
        <label class="block mb-2 font-semibold">Nama</label>
        <input type="text" name="nama"
               class="w-full border p-2 rounded mb-4" required>

        <label class="block mb-2 font-semibold">Email</label>
        <input type="email" name="email"
               class="w-full border p-2 rounded mb-4" required>

        <label class="block mb-2 font-semibold">Password</label>
        <input type="password" name="password"
               class="w-full border p-2 rounded mb-4" required>

        <button
          class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
          Daftar
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        Sudah punya akun?
        <a href="login.php" class="text-blue-600 hover:underline">
            Login
        </a>
    </p>
</div>

</body>
</html>
