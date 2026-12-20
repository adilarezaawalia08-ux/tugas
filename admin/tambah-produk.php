<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Toko Bunga Dila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">

    <style>
        /* LIGHT MODE */
        .tambah-content {
            color: #1e293b;
        }

        .tambah-content h2 {
            color: #1e293b;
        }

        .tambah-content .description {
            color: #64748b;
        }

        .form-produk {
            background: #ffffff;
        }

        .form-produk label {
            display: block;
            color: #334155 !important;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-produk input,
        .form-produk textarea,
        .form-produk select {
            width: 100%;
            background: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px;
        }

        .form-produk input::placeholder,
        .form-produk textarea::placeholder {
            color: #94a3b8 !important;
        }

        .form-produk select option {
            background: #ffffff;
            color: #1e293b;
        }

        .tombol-batal {
            background: #e2e8f0;
            color: #1e293b !important;
        }

        /* DARK MODE */
        body.dark-mode .tambah-content h2 {
            color: #f8fafc !important;
        }

        body.dark-mode .tambah-content .description {
            color: #cbd5e1 !important;
        }

        body.dark-mode .form-produk {
            background: #1e293b !important;
        }

        body.dark-mode .form-produk label {
            color: #f8fafc !important;
        }

        body.dark-mode .form-produk input,
        body.dark-mode .form-produk textarea,
        body.dark-mode .form-produk select {
            background: #334155 !important;
            color: #ffffff !important;
            border-color: #64748b !important;
        }

        body.dark-mode .form-produk input::placeholder,
        body.dark-mode .form-produk textarea::placeholder {
            color: #cbd5e1 !important;
        }

        body.dark-mode .form-produk select option {
            background: #334155;
            color: #ffffff;
        }

        body.dark-mode .tombol-batal {
            background: #475569 !important;
            color: #ffffff !important;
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
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                    Data Produk
                </a>

                <a href="tambah-produk.php"
                    class="block bg-pink-600 rounded-lg px-4 py-3">
                    Tambah Produk
                </a>

                <a href="login.php"
                    class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                    Keluar
                </a>
            </nav>
        </aside>

        <!-- KONTEN -->
        <main class="tambah-content flex-1 min-w-0 p-6 md:p-8">

            <div class="mb-8">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div>
                        <h2 class="text-3xl font-bold">Tambah Produk</h2>
                        <p class="description mt-2">
                            Masukkan informasi produk bunga baru.
                        </p>
                    </div>

                    <button id="dark-mode-toggle"
                        class="rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600">
                        🌙 Dark Mode
                    </button>
                </div>
            </div>

            <!-- FORM TAMBAH PRODUK -->
            <section class="form-produk p-6 rounded-xl shadow-sm max-w-3xl">

                <form onsubmit="event.preventDefault(); alert('Form produk berhasil disimpan sebagai simulasi.'); this.reset();">

                    <div class="mb-5">
                        <label for="nama">Nama Produk</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            required
                            placeholder="Contoh: Buket Mawar">
                    </div>

                    <div class="mb-5">
                        <label for="harga">Harga Produk</label>
                        <input
                            type="number"
                            id="harga"
                            name="harga"
                            required
                            min="1"
                            placeholder="Contoh: 150000">
                    </div>

                    <div class="mb-5">
                        <label for="deskripsi">Deskripsi Produk</label>
                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            required
                            placeholder="Masukkan deskripsi produk..."></textarea>
                    </div>

                    <div class="mb-6">
                        <label for="status">Status Produk</label>
                        <select id="status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Habis</option>
                        </select>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit"
                            class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg">
                            Simpan Produk
                        </button>

                        <a href="produk.php"
                            class="tombol-batal px-5 py-3 rounded-lg">
                            Batal
                        </a>
                    </div>

                </form>
            </section>

        </main>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>