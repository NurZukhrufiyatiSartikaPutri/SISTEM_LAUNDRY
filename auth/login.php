<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Laundry App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded shadow w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Login Laundry</h2>

    <form action="proses_login.php" method="POST">
        <label class="block mb-2 font-semibold">Email</label>
        <input type="email" name="email"
               class="w-full border p-2 rounded mb-4" required>

        <label class="block mb-2 font-semibold">Password</label>
        <input type="password" name="password"
               class="w-full border p-2 rounded mb-4" required>

        <button
          class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
          Login
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        Belum punya akun?
        <a href="register.php" class="text-blue-600 hover:underline">
            Daftar di sini
        </a>
    </p>
</div>

</body>
</html>
