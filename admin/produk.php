<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Toko Bunga Dila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">

    <style>
        /* LIGHT MODE */
        .produk-content {
            color: #1e293b;
        }

        .produk-content h2,
        .produk-content th,
        .produk-content td {
            color: #1e293b;
        }

        .produk-content .description {
            color: #64748b;
        }

        .produk-table {
            background: #ffffff;
        }

        .produk-table thead {
            background: #f1f5f9;
        }

        .produk-table tbody tr {
            border-color: #e2e8f0;
        }

        .status-tersedia {
            display: inline-block;
            background: #dcfce7 !important;
            color: #15803d !important;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-habis {
            display: inline-block;
            background: #fee2e2 !important;
            color: #b91c1c !important;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        .tombol-edit {
            color: #2563eb !important;
            font-weight: 600;
        }

        .tombol-hapus {
            color: #dc2626 !important;
            font-weight: 600;
        }

        /* DARK MODE */
        body.dark-mode .produk-content h2,
        body.dark-mode .produk-content th,
        body.dark-mode .produk-content td {
            color: #f8fafc !important;
        }

        body.dark-mode .produk-content .description {
            color: #cbd5e1 !important;
        }

        body.dark-mode .produk-table {
            background: #1e293b !important;
        }

        body.dark-mode .produk-table thead {
            background: #334155 !important;
        }

        body.dark-mode .produk-table tbody tr {
            border-color: #475569 !important;
        }

        body.dark-mode .status-tersedia {
            background: #14532d !important;
            color: #bbf7d0 !important;
        }

        body.dark-mode .status-habis {
            background: #7f1d1d !important;
            color: #fecaca !important;
        }

        body.dark-mode .tombol-edit {
            color: #93c5fd !important;
        }

        body.dark-mode .tombol-hapus {
            color: #fca5a5 !important;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- SIDEBAR -->
        <aside class="w-full md:w-64 bg-slate-900 text-white p-6 shrink-0">
            <h1 class="text-2xl font-bold mb-4">Dila Admin</h1>

            <button id="mobile-menu-toggle"
                class="mb-4 rounded-lg bg-pink-600 px-4 py-2 text-white md:hidden"
                aria-expanded="false"
                aria-controls="nav-menu">
                ☰ Menu
            </button>

            <nav id="nav-menu" class="hidden space-y-3 md:block">
                <a href="dashboard.php"
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                    Dashboard
                </a>

                <a href="produk.php"
                    class="block bg-pink-600 rounded-lg px-4 py-3">
                    Data Produk
                </a>

                <a href="tambah-produk.php"
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                    Tambah Produk
                </a>

                <a href="login.php"
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                    Keluar
                </a>
            </nav>
        </aside>

        <!-- KONTEN -->
        <main class="produk-content flex-1 min-w-0 p-6 md:p-8">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold">Data Produk</h2>
                    <p class="description mt-2">
                        Kelola produk Toko Bunga Dila.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button id="dark-mode-toggle"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-3 rounded-lg">
                        🌙 Dark Mode
                    </button>

                    <a href="tambah-produk.php"
                        class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg">
                        + Tambah Produk
                    </a>
                </div>
            </div>

            <!-- TABEL PRODUK -->
            <section class="produk-table rounded-xl shadow-sm p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[650px]">
                        <thead>
                            <tr>
                                <th class="p-4">No</th>
                                <th class="p-4">Nama Produk</th>
                                <th class="p-4">Harga</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr class="border-b">
                                <td class="p-4">1</td>
                                <td class="p-4">Mawar Putih Pink</td>
                                <td class="p-4">Rp150.000</td>
                                <td class="p-4">
                                    <span class="status-tersedia">Tersedia</span>
                                </td>
                                <td class="p-4">
                                    <a href="edit-produk.php" class="tombol-edit">Edit</a>
                                    <button onclick="if (konfirmasiHapus('Mawar Putih Pink')) this.closest('tr').remove()"
                                        class="tombol-hapus ml-3">Hapus</button>
                                </td>
                            </tr>

                            <tr class="border-b">
                                <td class="p-4">2</td>
                                <td class="p-4">Buket Lily</td>
                                <td class="p-4">Rp175.000</td>
                                <td class="p-4">
                                    <span class="status-tersedia">Tersedia</span>
                                </td>
                                <td class="p-4">
                                    <a href="edit-produk.php" class="tombol-edit">Edit</a>
                                    <button onclick="if (konfirmasiHapus('Buket Lily')) this.closest('tr').remove()"
                                        class="tombol-hapus ml-3">Hapus</button>
                                </td>
                            </tr>

                            <tr class="border-b">
                                <td class="p-4">3</td>
                                <td class="p-4">Buket Tulip</td>
                                <td class="p-4">Rp200.000</td>
                                <td class="p-4">
                                    <span class="status-habis">Habis</span>
                                </td>
                                <td class="p-4">
                                    <a href="edit-produk.php" class="tombol-edit">Edit</a>
                                    <button onclick="if (konfirmasiHapus('Buket Tulip')) this.closest('tr').remove()"
                                        class="tombol-hapus ml-3">Hapus</button>
                                </td>
                            </tr>

                            <tr class="border-b">
                                <td class="p-4">4</td>
                                <td class="p-4">Buket Matahari</td>
                                <td class="p-4">Rp180.000</td>
                                <td class="p-4">
                                    <span class="status-tersedia">Tersedia</span>
                                </td>
                                <td class="p-4">
                                    <a href="edit-produk.php" class="tombol-edit">Edit</a>
                                    <button onclick="if (konfirmasiHapus('Buket Matahari')) this.closest('tr').remove()"
                                        class="tombol-hapus ml-3">Hapus</button>
                                </td>
                            </tr>

                            <tr>
                                <td class="p-4">5</td>
                                <td class="p-4">Thumbelina Pink</td>
                                <td class="p-4">Rp225.000</td>
                                <td class="p-4">
                                    <span class="status-tersedia">Tersedia</span>
                                </td>
                                <td class="p-4">
                                    <a href="edit-produk.php" class="tombol-edit">Edit</a>
                                    <button onclick="if (konfirmasiHapus('Thumbelina Pink')) this.closest('tr').remove()"
                                        class="tombol-hapus ml-3">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>