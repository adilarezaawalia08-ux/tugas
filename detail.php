
<?php
require_once "functions.php";
require_once "includes/koneksi.php";

// Mengambil ID produk dari URL
$id = $_GET['id'] ?? null;

// Mengambil data produk berdasarkan ID menggunakan PDO
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika produk tidak ditemukan
if (!$produk) {
    die("Produk tidak ditemukan. <a href='katalog.php'>Kembali ke Katalog</a>");
}

$judulHalaman = "Detail Produk - " . $produk['nama_produk'];

require_once "includes/header.php";
?>

<main id="main-content" class="mx-auto max-w-6xl p-4 md:p-8 space-y-8">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb">
        <ol class="flex flex-wrap gap-2 text-sm">
            <li><a href="index.php">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="katalog.php">Katalog</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">
                <?= htmlspecialchars($produk['nama_produk']) ?>
            </li>
        </ol>
    </nav>

    <!-- Detail produk -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

            <!-- Gambar produk -->
            <div>
                <span class="inline-block mb-4 rounded-full bg-pink-100 px-4 py-2 text-pink-700 font-semibold">
                    ⭐ Best Seller
                </span>

                <img
                    src="<?= htmlspecialchars($produk['gambar']) ?>"
                    alt="<?= htmlspecialchars($produk['alt']) ?>"
                    class="w-full rounded-2xl object-cover shadow-md">
            </div>

            <!-- Informasi produk -->
            <div>
                <h2><?= htmlspecialchars($produk['nama_produk']) ?></h2>

                <!-- Tabs -->
                <div data-tabs class="mt-5">

                    <div class="flex flex-wrap gap-2 border-b border-pink-200 pb-3">
                        <button
                            type="button"
                            data-tab-button="deskripsi"
                            aria-selected="true"
                            class="rounded-lg bg-pink-500 px-4 py-2 text-white font-semibold">
                            Deskripsi
                        </button>

                        <button
                            type="button"
                            data-tab-button="keunggulan"
                            aria-selected="false"
                            class="rounded-lg bg-slate-200 px-4 py-2 text-slate-800 font-semibold">
                            Keunggulan
                        </button>
                    </div>

                    <div data-tab-panel="deskripsi" class="py-4">
                        <p>
                            <?= htmlspecialchars($produk['deskripsi']) ?>
                        </p>
                    </div>

                    <div data-tab-panel="keunggulan" class="hidden py-4">
                        <ul class="list-disc pl-6 space-y-2">
                            <li>Menggunakan bunga segar.</li>
                            <li>Memiliki tampilan yang menarik.</li>
                            <li>Cocok untuk berbagai momen spesial.</li>
                            <li>Dapat digunakan sebagai hadiah.</li>
                        </ul>
                    </div>

                </div>

                
<!-- Harga produk -->
<div class="price-box mt-6 rounded-2xl border-2 border-pink-300 bg-pink-50 p-6">

    <p class="text-sm font-semibold text-pink-700 dark-harga-label">
        Harga
    </p>

    <p class="text-3xl font-bold text-slate-900 dark-harga-nilai">
        <?= formatRupiah($produk['harga']) ?>
    </p>

    <p class="text-sm text-slate-700 dark-harga-keterangan">
        Harga dapat menyesuaikan ukuran dan
        permintaan rangkaian.
    </p>

    <button
        type="button"
        data-modal-open="modal-pemesanan"
        class="mt-4 rounded-lg bg-pink-500 px-6 py-3 text-white font-semibold hover:bg-pink-600">
        Pesan Sekarang
    </button>

</div>

            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md text-center">
        <h2>Suka dengan Buket Ini?</h2>

        <p>
            Hubungi Toko Bunga Dila untuk melakukan pemesanan
            atau menanyakan informasi lebih lanjut.
        </p>

        <a href="kontak.php"
            class="inline-block rounded-lg bg-pink-500 px-6 py-3 text-white font-semibold hover:bg-pink-600">
            Hubungi Kami
        </a>

        <a href="katalog.php"
            class="inline-block rounded-lg bg-slate-700 px-6 py-3 text-white font-semibold hover:bg-slate-800">
            Kembali ke Katalog
        </a>
    </section>

</main>

<!-- Modal pemesanan -->
<div
    id="modal-pemesanan"
    data-modal
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="judul-modal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

        <h2 id="judul-modal" class="text-xl font-bold text-slate-900">
            Konfirmasi Pemesanan
        </h2>

        <p class="mt-3 text-slate-700">
            Kamu memilih
            <?= htmlspecialchars($produk['nama_produk']) ?>
            dengan harga
            <?= formatRupiah($produk['harga']) ?>.
            Apakah ingin melanjutkan pemesanan?
        </p>

        <div class="mt-6 flex flex-wrap justify-end gap-3">
            <button
                type="button"
                data-modal-close
                class="rounded-lg bg-slate-200 px-5 py-2 text-slate-800 hover:bg-slate-300">
                Batal
            </button>

            <a href="kontak.php"
                class="rounded-lg bg-pink-500 px-5 py-2 text-white hover:bg-pink-600">
                Lanjutkan
            </a>
        </div>

    </div>
</div>

<?php
require_once "includes/footer.php";
?>
