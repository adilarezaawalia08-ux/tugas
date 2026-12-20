<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judulHalaman ?? 'Toko Bunga Dila') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="adl.css">
</head>

<body class="bg-slate-100 text-slate-800">

    <a href="#main-content">Lewati ke konten utama</a>

    <header class="bg-slate-900 text-white p-6 md:p-10 rounded-2xl shadow-lg">

        <h1>Toko Bunga Dila</h1>
        <p>Bunga segar untuk setiap momen spesial.</p>

        <button id="mobile-menu-toggle"
            class="mt-6 rounded-lg bg-pink-500 px-4 py-2 text-white md:hidden"
            aria-expanded="false"
            aria-controls="nav-menu">
            ☰ Menu
        </button>

        <nav id="nav-menu" aria-label="Navigasi utama" class="hidden mt-4 md:block">
            <ul class="flex flex-col gap-4 md:flex-row">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="katalog.php">Katalog</a></li>
                <li><a href="tentang.php">Tentang Kami</a></li>
                <li><a href="kontak.php">Kontak</a></li>
            </ul>
        </nav>

        <button id="dark-mode-toggle"
            class="mt-4 rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600 transition">
            🌙 Dark Mode
        </button>

    </header>