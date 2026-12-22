
<?php
require_once "../includes/koneksi.php";
require_once "../functions.php";

// Mengambil seluruh data produk
$stmt = $pdo->query("SELECT id, nama_produk, harga, stok, jenis FROM produk ORDER BY id ASC");
$data_produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung statistik
$totalProduk = count($data_produk);
$produkTersedia = 0;
$produkHabis = 0;
$totalJenis = 0;

$jenisProduk = [];

foreach ($data_produk as $produk) {
    $status = tentukanStatusStok($produk['stok']);

    if ($status === "Tersedia") {
        $produkTersedia++;
    }

    if ($status === "Habis") {
        $produkHabis++;
    }

    $jenisProduk[] = $produk['jenis'];
}

$totalJenis = count(array_unique($jenisProduk));

// Mengambil 3 produk pertama untuk ringkasan
$ringkasanProduk = array_slice($data_produk, 0, 3);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Toko Bunga Dila</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../adl.css">

    <style>
        .dashboard-content { color: #1e293b; }

        .dashboard-content h2,
        .dashboard-content h3,
        .dashboard-content td,
        .dashboard-content th {
            color: #1e293b;
        }

        .dashboard-content .description { color: #64748b; }

        .stat-card,
        .product-summary { background-color: #ffffff; }

        .stat-card p { color: #64748b; }
        .stat-card .green-number { color: #16a34a; }
        .stat-card .red-number { color: #dc2626; }

        .dashboard-content thead { background-color: #f1f5f9; }
        .dashboard-content tbody tr { border-color: #e2e8f0; }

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

        body.dark-mode .dashboard-content h2,
        body.dark-mode .dashboard-content h3,
        body.dark-mode .dashboard-content td,
        body.dark-mode .dashboard-content th {
            color: #f8fafc !important;
        }

        body.dark-mode .dashboard-content .description,
        body.dark-mode .stat-card p {
            color: #cbd5e1 !important;
        }

        body.dark-mode .stat-card,
        body.dark-mode .product-summary {
            background-color: #1e293b !important;
        }

        body.dark-mode .stat-card .green-number { color: #4ade80 !important; }
        body.dark-mode .stat-card .red-number { color: #f87171 !important; }
        body.dark-mode .dashboard-content thead { background: #334155 !important; }
        body.dark-mode .dashboard-content tbody tr { border-color: #475569 !important; }

        body.dark-mode .status-tersedia { background: #14532d; color: #bbf7d0; }
        body.dark-mode .status-menipis { background: #78350f; color: #fde68a; }
        body.dark-mode .status-habis { background: #7f1d1d; color: #fecaca; }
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
            <a href="dashboard.php" class="block bg-pink-600 rounded-lg px-4 py-3">
                Dashboard
            </a>

            <a href="produk.php" class="block hover:bg-slate-700 rounded-lg px-4 py-3">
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

    <!-- KONTEN UTAMA -->
    <main class="dashboard-content flex-1 min-w-0 p-6 md:p-8">

        <div class="mb-8">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h2 class="text-3xl font-bold">Dashboard Admin</h2>
                    <p class="description mt-2">
                        Selamat datang di pengelolaan Toko Bunga Dila.
                    </p>
                </div>

                <button id="dark-mode-toggle"
                    class="rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600">
                    🌙 Dark Mode
                </button>
            </div>
        </div>

        <!-- STATISTIK -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

            <div class="stat-card p-6 rounded-xl shadow-sm">
                <p>Total Produk</p>
                <h3 class="text-3xl font-bold mt-2"><?= $totalProduk ?></h3>
            </div>

            <div class="stat-card p-6 rounded-xl shadow-sm">
                <p>Produk Tersedia</p>
                <h3 class="green-number text-3xl font-bold mt-2">
                    <?= $produkTersedia ?>
                </h3>
            </div>

            <div class="stat-card p-6 rounded-xl shadow-sm">
                <p>Produk Habis</p>
                <h3 class="red-number text-3xl font-bold mt-2">
                    <?= $produkHabis ?>
                </h3>
            </div>

        </section>

        <!-- RINGKASAN PRODUK -->
        <section class="product-summary p-6 rounded-xl shadow-sm">

            <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                <h3 class="text-xl font-bold">Ringkasan Produk</h3>

                <a href="produk.php"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="p-3">Nama Produk</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($ringkasanProduk)): ?>
                        <?php foreach ($ringkasanProduk as $produk): ?>
                            <?php $status = tentukanStatusStok($produk['stok']); ?>

                            <tr class="border-b">
                                <td class="p-3">
                                    <?= htmlspecialchars($produk['nama_produk']) ?>
                                </td>

                                <td class="p-3">
                                    <?= formatRupiah($produk['harga']) ?>
                                </td>

                                <td class="p-3">
                                    <span class="status-<?= strtolower($status) ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="p-3 text-center">
                                Belum ada produk.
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
