
<?php
require_once "../includes/proteksi.php";
require_once "../includes/koneksi.php";
require_once "../functions.php";

// Mengambil pesan sukses dari URL
$pesanSukses = "";

if (isset($_GET['sukses'])) {
    if ($_GET['sukses'] === 'tambah') {
        $pesanSukses = "Produk berhasil ditambahkan!";
    } elseif ($_GET['sukses'] === 'ubah') {
        $pesanSukses = "Produk berhasil diperbarui!";
    } elseif ($_GET['sukses'] === 'hapus') {
        $pesanSukses = "Produk berhasil dihapus!";
    }
}

// Mengambil data produk dari database
$stmt = $pdo->query(
    "SELECT id, nama_produk, harga, stok
     FROM produk
     ORDER BY id ASC"
);
$data_produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Toko Bunga Dila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">

    <style>
        .produk-content { color: #1e293b; }
        .produk-content h2,
        .produk-content th,
        .produk-content td { color: #1e293b; }

        .produk-table { background: white; }
        .produk-table thead { background: #f1f5f9; }

        .status-tersedia,
        .status-menipis,
        .status-habis {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-tersedia { background: #dcfce7; color: #15803d; }
        .status-menipis { background: #fef3c7; color: #b45309; }
        .status-habis { background: #fee2e2; color: #b91c1c; }

        .tombol-edit { color: #2563eb; font-weight: 600; }
        .tombol-hapus { color: #dc2626; font-weight: 600; }

        body.dark-mode .produk-content,
        body.dark-mode .produk-content h2,
        body.dark-mode .produk-content th,
        body.dark-mode .produk-content td {
            color: #f8fafc !important;
        }

        body.dark-mode .produk-table { background: #1e293b; }
        body.dark-mode .produk-table thead { background: #334155; }

        body.dark-mode .status-tersedia {
            background: #14532d; color: #bbf7d0;
        }
        body.dark-mode .status-menipis {
            background: #78350f; color: #fde68a;
        }
        body.dark-mode .status-habis {
            background: #7f1d1d; color: #fecaca;
        }
        body.dark-mode .tombol-edit { color: #93c5fd; }
        body.dark-mode .tombol-hapus { color: #fca5a5; }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">
<div class="min-h-screen flex flex-col md:flex-row">

    <aside class="w-full md:w-64 bg-slate-900 text-white p-6 shrink-0">
        <h1 class="text-2xl font-bold mb-4">Dila Admin</h1>

        <button id="mobile-menu-toggle"
            class="mb-4 rounded-lg bg-pink-600 px-4 py-2 text-white md:hidden"
            aria-expanded="false" aria-controls="nav-menu">
            ☰ Menu
        </button>

        <nav id="nav-menu" class="hidden space-y-3 md:block">
            <a href="dashboard.php" class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                Dashboard
            </a>
            <a href="produk.php" class="block bg-pink-600 rounded-lg px-4 py-3">
                Data Produk
            </a>
            <a href="tambah-produk.php" class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                Tambah Produk
            </a>
            <a href="login.php" class="block hover:bg-slate-700 rounded-lg px-4 py-3">
                Keluar
            </a>
        </nav>
    </aside>

    <main class="produk-content flex-1 min-w-0 p-6 md:p-8">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold">Data Produk</h2>
                <p class="mt-2">Kelola produk Toko Bunga Dila.</p>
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

        <?php if ($pesanSukses !== ''): ?>
            <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-800">
                <?= htmlspecialchars($pesanSukses) ?>
            </div>
        <?php endif; ?>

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
                    <?php if (count($data_produk) > 0): ?>
                        <?php foreach ($data_produk as $index => $produk): ?>
                            <?php
                            $status = tentukanStatusStok($produk['stok']);
                            $kelasStatus = 'status-' . strtolower($status);
                            ?>
                            <tr class="border-b border-slate-200">
                                <td class="p-4"><?= $index + 1 ?></td>

                                <td class="p-4">
                                    <?= htmlspecialchars($produk['nama_produk']) ?>
                                </td>

                                <td class="p-4">
                                    <?= formatRupiah($produk['harga']) ?>
                                </td>

                                <td class="p-4">
                                    <span class="<?= $kelasStatus ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>

                                <td class="p-4 whitespace-nowrap">
                                    <a href="edit-produk.php?id=<?= (int) $produk['id'] ?>"
                                        class="tombol-edit">Edit</a>

                                    <a href="hapus-produk.php?id=<?= (int) $produk['id'] ?>"
                                        class="tombol-hapus btn-hapus ml-3">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="p-4 text-center">
                                Belum ada data produk.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>
