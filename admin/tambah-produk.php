

<?php
require_once "../includes/proteksi.php";
require_once "../includes/koneksi.php";

$pesanError = "";

// Proses menyimpan produk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $gambar = trim($_POST['gambar'] ?? '');
    $alt = trim($_POST['alt'] ?? '');

    if (
        $nama === '' || $jenis === '' || $deskripsi === '' ||
        $gambar === '' || $alt === '' || $harga <= 0 || $stok < 0
    ) {
        $pesanError = "Semua data wajib diisi dengan benar.";
    } else {
        try {
            // Mengecek apakah nama produk sudah digunakan
            $cek = $pdo->prepare(
                "SELECT COUNT(*) FROM produk WHERE nama_produk = ?"
            );
            $cek->execute([$nama]);

            $jumlahNama = (int) $cek->fetchColumn();

            if ($jumlahNama > 0) {
                $pesanError = "Nama produk sudah dipakai, gunakan nama lain.";
            } else {
                // Menyimpan produk baru
                $sql = "INSERT INTO produk
                        (nama_produk, jenis, deskripsi, harga, stok, gambar, alt)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nama,
                    $jenis,
                    $deskripsi,
                    $harga,
                    $stok,
                    $gambar,
                    $alt
                ]);

                header("Location: produk.php?sukses=tambah");
                exit;
            }

        } catch (PDOException $e) {
            $pesanError = "Produk gagal disimpan. Silakan periksa kembali data.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Toko Bunga Dila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">

    <style>
        .tambah-content { color: #1e293b; }
        .tambah-content h2 { color: #1e293b; }
        .tambah-content .description { color: #64748b; }

        .form-produk { background: #ffffff; }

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

        .tombol-batal {
            background: #e2e8f0;
            color: #1e293b !important;
        }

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
            aria-expanded="false" aria-controls="nav-menu">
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

        <div class="mb-8 flex flex-wrap justify-between items-center gap-4">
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

        <section class="form-produk p-6 rounded-xl shadow-sm max-w-3xl">

            <?php if ($pesanError !== ''): ?>
                <div class="mb-5 rounded-lg bg-red-100 p-3 text-red-700">
                    <?= htmlspecialchars($pesanError) ?>
                </div>
            <?php endif; ?>

<form action="tambah-produk.php" method="POST">

                <div class="mb-5">
                    <label for="nama">Nama Produk</label>
                    <input type="text" id="nama" name="nama"
                        required placeholder="Contoh: Buket Mawar">
                </div>

                <div class="mb-5">
                    <label for="jenis">Jenis Bunga</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">Pilih Jenis Bunga</option>
                        <option value="Mawar">Mawar</option>
                        <option value="Lily">Lily</option>
                        <option value="Tulip">Tulip</option>
                        <option value="Matahari">Matahari</option>
                        <option value="Campuran">Campuran</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label for="harga">Harga Produk</label>
                    <input type="number" id="harga" name="harga"
                        min="1" required placeholder="Contoh: 150000">
                </div>

                <div class="mb-5">
                    <label for="stok">Jumlah Stok</label>
                    <input type="number" id="stok" name="stok"
                        min="0" required placeholder="Masukkan jumlah stok">
                </div>

                <div class="mb-5">
                    <label for="deskripsi">Deskripsi Produk</label>
                    <textarea id="deskripsi" name="deskripsi"
                        rows="4" required
                        placeholder="Masukkan deskripsi produk..."></textarea>
                </div>

                <div class="mb-5">
                    <label for="gambar">Nama File Gambar</label>
                    <input type="text" id="gambar" name="gambar"
                        required placeholder="Contoh: img/bungatulip.jpg">
                </div>

                <div class="mb-6">
                    <label for="alt">Deskripsi Gambar (Alt)</label>
                    <input type="text" id="alt" name="alt"
                        required placeholder="Contoh: Buket bunga tulip pink">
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
