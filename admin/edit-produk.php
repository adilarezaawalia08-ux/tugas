
<?php
require_once "../includes/proteksi.php";
require_once "../includes/koneksi.php";
require_once "../functions.php";

// Mengambil ID produk dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID produk tidak valid.");
}

// Mengambil data produk berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    die("Produk tidak ditemukan.");
}

$error = "";

// Memproses perubahan produk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $gambar = trim($_POST['gambar'] ?? '');
    $alt = trim($_POST['alt'] ?? '');

    if (
        $nama === '' || $jenis === '' || $harga <= 0 ||
        $stok < 0 || $deskripsi === '' ||
        $gambar === '' || $alt === ''
    ) {
        $error = "Semua kolom wajib diisi dengan benar.";
    } else {
        // Mengecek nama produk selain produk yang sedang diedit
        $cek = $pdo->prepare(
            "SELECT COUNT(*) FROM produk
             WHERE nama_produk = ? AND id != ?"
        );
        $cek->execute([$nama, $id]);

        $jumlahNama = (int) $cek->fetchColumn();

        if ($jumlahNama > 0) {
            $error = "Nama produk sudah dipakai, gunakan nama lain.";
        } else {
            $sql = "UPDATE produk SET
                    nama_produk = ?,
                    jenis = ?,
                    harga = ?,
                    stok = ?,
                    deskripsi = ?,
                    gambar = ?,
                    alt = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $nama,
                $jenis,
                $harga,
                $stok,
                $deskripsi,
                $gambar,
                $alt,
                $id
            ]);

            header("Location: produk.php?sukses=ubah");
            exit;
        }
    }

    // Menampilkan kembali data yang sedang diedit
    $produk['nama_produk'] = $nama;
    $produk['jenis'] = $jenis;
    $produk['harga'] = $harga;
    $produk['stok'] = $stok;
    $produk['deskripsi'] = $deskripsi;
    $produk['gambar'] = $gambar;
    $produk['alt'] = $alt;
}

function aman($nilai) {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Toko Bunga Dila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">

    <style>
        .form-edit {
            background-color: #FFFFFF !important;
            color: #172B3A !important;
            border: 1px solid #94A3B8 !important;
        }

        .form-label {
            color: #172B3A !important;
        }

        .form-edit option {
            background-color: #FFFFFF !important;
            color: #172B3A !important;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-slate-900 text-white p-6 shrink-0">
        <h1 class="text-2xl font-bold mb-4">Dila Admin</h1>

        <nav class="space-y-3">
            <a href="dashboard.php" class="block rounded-lg px-4 py-3 text-white hover:bg-slate-700">Dashboard</a>
            <a href="produk.php" class="block bg-pink-600 rounded-lg px-4 py-3 text-white">Data Produk</a>
            <a href="tambah-produk.php" class="block rounded-lg px-4 py-3 text-white hover:bg-slate-700">Tambah Produk</a>
            <a href="login.php" class="block rounded-lg px-4 py-3 text-white hover:bg-slate-700">Keluar</a>
        </nav>
    </aside>

    <main class="flex-1 min-w-0 p-6 md:p-8">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Edit Produk</h2>
                <p class="text-slate-600 mt-2">Ubah informasi produk Toko Bunga Dila.</p>
            </div>

            <button id="dark-mode-toggle"
                class="rounded-lg bg-pink-500 px-4 py-2 text-white">
                🌙 Dark Mode
            </button>
        </div>

        <section class="bg-white p-6 rounded-xl shadow-sm max-w-3xl">

            <?php if ($error !== ''): ?>
                <p class="mb-5 rounded-lg bg-red-100 p-3 text-red-700">
                    <?= aman($error) ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-5">
                    <label class="form-label block font-semibold mb-2">Nama Produk</label>
                    <input type="text" name="nama" required
                        value="<?= aman($produk['nama_produk']) ?>"
                        class="form-edit w-full rounded-lg p-3">
                </div>

                <div class="mb-5">
                    <label class="form-label block font-semibold mb-2">Jenis Bunga</label>
                    <select name="jenis" required class="form-edit w-full rounded-lg p-3">
                        <?php foreach (['Mawar', 'Lily', 'Tulip', 'Matahari', 'Campuran'] as $jenis): ?>
                            <option value="<?= aman($jenis) ?>"
                                <?= $produk['jenis'] === $jenis ? 'selected' : '' ?>>
                                <?= aman($jenis) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-5">
                    <label class="form-label block font-semibold mb-2">Harga Produk</label>
                    <input type="number" name="harga" min="1" required
                        value="<?= aman($produk['harga']) ?>"
                        class="form-edit w-full rounded-lg p-3">
                </div>

                <div class="mb-5">
                    <label class="form-label block font-semibold mb-2">Jumlah Stok</label>
                    <input type="number" name="stok" min="0" required
                        value="<?= aman($produk['stok']) ?>"
                        class="form-edit w-full rounded-lg p-3">
                </div>

                <div class="mb-5">
                    <label class="form-label block font-semibold mb-2">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="4" required
                        class="form-edit w-full rounded-lg p-3"><?= aman($produk['deskripsi']) ?></textarea>
                </div>

                <div class="mb-5">
                    <label class="form-label block font-semibold mb-2">Nama File Gambar</label>
                    <input type="text" name="gambar" required
                        value="<?= aman($produk['gambar']) ?>"
                        class="form-edit w-full rounded-lg p-3">
                </div>

                <div class="mb-6">
                    <label class="form-label block font-semibold mb-2">Deskripsi Gambar (Alt)</label>
                    <input type="text" name="alt" required
                        value="<?= aman($produk['alt']) ?>"
                        class="form-edit w-full rounded-lg p-3">
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                        class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg">
                        Simpan Perubahan
                    </button>

                    <a href="produk.php"
                        class="bg-slate-200 text-slate-800 px-5 py-3 rounded-lg">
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
