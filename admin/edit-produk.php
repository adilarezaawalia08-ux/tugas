<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Toko Bunga Dila</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">

    <style>
        /* Kotak form */
        .form-edit {
            background-color: #FFFFFF !important;
            color: #172B3A !important;
            border: 1px solid #94A3B8 !important;
        }

        .form-edit::placeholder {
            color: #64748B !important;
        }

        /* LABEL FORM: SELALU GELAP */
        main label.form-label,
        body.dark-mode main label.form-label {
            color: #172B3A !important;
        }

        /* Judul dan keterangan */
        main h2,
        body.dark-mode main h2 {
            color: #102A43 !important;
        }

        main > div p,
        body.dark-mode main > div p {
            color: #425466 !important;
        }

        /* Tombol kembali */
        .tombol-kembali {
            background-color: #E2E8F0 !important;
            color: #102A43 !important;
            text-decoration: none !important;
        }

        .tombol-kembali:hover {
            background-color: #CBD5E1 !important;
            color: #102A43 !important;
        }

        /* Pilihan status */
        .form-edit option {
            background-color: #FFFFFF !important;
            color: #172B3A !important;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- SIDEBAR -->
        <aside class="w-full md:w-64 bg-slate-900 text-white p-6 shrink-0">

            <h1 class="text-2xl font-bold mb-4 text-white">Dila Admin</h1>

            <button id="mobile-menu-toggle"
                class="mb-4 rounded-lg bg-pink-600 px-4 py-2 text-white md:hidden"
                aria-expanded="false"
                aria-controls="nav-menu">
                ☰ Menu
            </button>

            <nav id="nav-menu" class="hidden space-y-3 md:block">

                <a href="dashboard.php"
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3 !text-white">
                    Dashboard
                </a>

                <a href="produk.php"
                    class="block bg-pink-600 rounded-lg px-4 py-3 !text-white">
                    Data Produk
                </a>

                <a href="tambah-produk.php"
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3 !text-white">
                    Tambah Produk
                </a>

                <a href="login.php"
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3 !text-white">
                    Keluar
                </a>

            </nav>

        </aside>

        <!-- KONTEN -->
        <main class="flex-1 min-w-0 p-6 md:p-8">

            <div class="mb-8">

                <div class="flex flex-wrap justify-between items-center gap-4">

                    <div>
                        <h2 class="text-3xl font-bold text-slate-900">
                            Edit Produk
                        </h2>

                        <p class="text-slate-600 mt-2">
                            Ubah informasi produk Toko Bunga Dila.
                        </p>
                    </div>

                    <button id="dark-mode-toggle"
                        class="rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600">
                        🌙 Dark Mode
                    </button>

                </div>

            </div>

            <!-- FORM EDIT -->
            <section
                style="background-color: #FFFFFF !important;"
                class="p-6 rounded-xl shadow-sm max-w-3xl">

                <form onsubmit="event.preventDefault(); alert('Perubahan produk berhasil disimpan sebagai simulasi.');">

                    <div class="mb-5">

                        <label for="nama" class="form-label block font-semibold mb-2">
                            Nama Produk
                        </label>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="Mawar Putih Pink"
                            required
                            class="form-edit w-full rounded-lg p-3">

                    </div>

                    <div class="mb-5">

                        <label for="harga" class="form-label block font-semibold mb-2">
                            Harga Produk
                        </label>

                        <input
                            type="number"
                            id="harga"
                            name="harga"
                            value="150000"
                            min="1"
                            required
                            class="form-edit w-full rounded-lg p-3">

                    </div>

                    <div class="mb-5">

                        <label for="deskripsi" class="form-label block font-semibold mb-2">
                            Deskripsi Produk
                        </label>

                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            required
                            class="form-edit w-full rounded-lg p-3">Buket bunga mawar putih pink yang cocok untuk hadiah spesial.</textarea>

                    </div>

                    <div class="mb-6">

                        <label for="status" class="form-label block font-semibold mb-2">
                            Status Produk
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="form-edit w-full rounded-lg p-3">

                            <option value="tersedia" selected>Tersedia</option>
                            <option value="habis">Habis</option>

                        </select>

                    </div>

                    <div class="flex flex-wrap gap-3">

                        <button type="submit"
                            class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg">
                            Simpan Perubahan
                        </button>

                        <a href="produk.php"
                            class="tombol-kembali px-5 py-3 rounded-lg">
                            Kembali
                        </a>

                    </div>

                </form>

            </section>

        </main>

    </div>

    <script src="../assets/js/main.js"></script>

</body>
</html>