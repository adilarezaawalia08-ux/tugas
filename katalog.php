<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Toko Bunga Dila</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="adl.css">
</head>

<body class="bg-slate-100 text-slate-800">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:bg-white focus:text-black focus:p-2">
        Lewati ke konten utama
    </a>

    <header class="bg-slate-900 text-white p-6 md:p-10 shadow-lg rounded-2xl">
        <h1>Katalog Toko Bunga Dila</h1>
        <p>Pilih bunga yang sesuai untuk momen spesialmu.</p>

        <button id="mobile-menu-toggle"
            class="mt-6 rounded-lg bg-pink-500 px-4 py-2 text-white md:hidden"
            aria-expanded="false"
            aria-controls="nav-menu">
            ☰ Menu
        </button>

        <nav id="nav-menu" aria-label="Navigasi utama" class="hidden mt-4 md:block">
            <ul class="flex flex-col gap-4 md:flex-row">
                <li><a href="index.html">Beranda</a></li>
                <li><a href="katalog.php">Katalog</a></li>
            </ul>
        </nav>

        <button id="dark-mode-toggle"
            class="mt-4 rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600 transition">
            🌙 Dark Mode
        </button>
    </header>

    <main id="main-content" class="mx-auto max-w-6xl p-4 md:p-8 space-y-8">

        <section class="space-y-6">

            <h2 class="text-3xl font-bold text-center">Produk Bunga</h2>

            <div class="bg-white rounded-2xl shadow-md p-5 space-y-4">

                <h3 class="text-xl font-bold">Cari Produk Bunga</h3>

                <input
                    type="search"
                    id="search-produk"
                    placeholder="Cari nama bunga..."
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-pink-400"
                    aria-label="Cari produk bunga">

                <select
                    id="filter-produk"
                    class="w-full border border-gray-300 rounded-lg p-3"
                    aria-label="Filter jenis bunga">

                    <option value="semua">Semua Jenis Bunga</option>
                    <option value="mawar">Mawar</option>
                    <option value="lily">Lily</option>
                    <option value="tulip">Tulip</option>
                    <option value="matahari">Matahari</option>
                    <option value="campuran">Campuran</option>
                </select>

                <select
                    id="sort-produk"
                    class="w-full border border-gray-300 rounded-lg p-3"
                    aria-label="Urutkan produk">

                    <option value="default">Urutan Default</option>
                    <option value="termurah">Harga Termurah</option>
                    <option value="termahal">Harga Termahal</option>
                    <option value="nama">Nama Produk A-Z</option>
                </select>

                <p id="jumlah-hasil"
                    class="font-semibold text-pink-600"
                    aria-live="polite">
                    Memuat produk...
                </p>

            </div>

            <div id="daftar-produk"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            </div>

            <p id="produk-kosong"
                class="hidden text-center text-red-500 font-semibold">
                Produk tidak ditemukan. Coba kata kunci lain.
            </p>

        </section>

        <section class="space-y-4">

            <h2 class="text-2xl font-bold">Data Produk</h2>

            <div class="overflow-x-auto rounded-xl shadow-md">

                <table class="w-full border-collapse bg-white text-left">

                    <caption>Daftar harga produk Toko Bunga Dila</caption>

                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Harga</th>
                        </tr>
                    </thead>

                    <tbody id="tabel-produk">
                    </tbody>

                </table>

            </div>
        </section>

    </main>

    <footer class="bg-slate-900 text-white text-center p-6 mt-8">
        <p>&copy; 2026 Toko Bunga Dila. Semua hak dilindungi.</p>
    </footer>

    <script src="assets/js/katalog.js"></script>
    <script src="assets/js/main.js"></script>

</body>
</html>