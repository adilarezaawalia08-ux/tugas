<?php
session_start();
require_once "../includes/koneksi.php";

$pesanError = "";

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT id, username, password FROM admin WHERE username = ?"
    );
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: dashboard.php");
        exit;
    }

    $pesanError = "Username atau password salah.";
}
?>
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

        <button id="dark-mode-toggle" type="button"
            class="w-full mb-6 rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600 transition">
            🌙 Dark Mode
        </button>

        <?php if ($pesanError !== ""): ?>
            <p class="mb-4 rounded-lg bg-red-100 p-3 text-red-700" role="alert">
                <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-5">
                <label for="username" class="block font-semibold mb-2">
                    Username
                </label>
                <input type="text" id="username" name="username"
                    autocomplete="username" required
                    placeholder="Masukkan username"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>
            <div class="mb-6">
                <label for="password" class="block font-semibold mb-2">
                    Password
                </label>
                <input type="password" id="password" name="password"
                    autocomplete="current-password" required
                    placeholder="Masukkan password"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>
            <button type="submit"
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