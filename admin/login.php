<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Toko Bunga Dila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <main class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-800">
                Toko Bunga Dila
            </h1>
            <p class="text-slate-500 mt-2">
                Login Administrator
            </p>
        </div>
        <button id="dark-mode-toggle"
            class="w-full mb-6 rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600 transition">
            🌙 Dark Mode
        </button>
        <form onsubmit="event.preventDefault(); window.location.href='dashboard.php';">
            <div class="mb-5">
                <label for="username" class="block font-semibold mb-2">
                    Username
                </label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    required
                    placeholder="Masukkan username"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>
            <div class="mb-6">
                <label for="password" class="block font-semibold mb-2">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="Masukkan password"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>
            <button
                type="submit"
                class="w-full bg-pink-600 hover:bg-pink-700 text-white font-semibold py-3 rounded-lg">
                Masuk
            </button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-6">
            ©️ 2026 Toko Bunga Dila
        </p>
    </main>
    <script src="../assets/js/main.js"></script>
</body>
</html>