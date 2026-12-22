<?php
require_once "functions.php";
require_once "includes/koneksi.php";

$judulHalaman = "Katalog - Toko Bunga Dila";

// Mengambil kategori dari URL
$kategori = strtolower(trim($_GET['kategori'] ?? ''));

// Mengambil produk dari database menggunakan PDO
$sql = "SELECT id, nama_produk AS nama, jenis, deskripsi, harga, gambar, alt
        FROM produk";

if ($kategori !== '' && $kategori !== 'semua') {
    $sql .= " WHERE LOWER(jenis) = :kategori";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['kategori' => $kategori]);
} else {
    $stmt = $pdo->query($sql);
}

$produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once "includes/header.php";
?>

<main id="main-content" class="mx-auto max-w-6xl p-4 md:p-8 space-y-8">

    <section class="space-y-6">

        <h2 class="text-3xl font-bold text-center">Produk Bunga</h2>

        <!-- Pencarian dan Filter -->
        <div class="bg-white rounded-2xl shadow-md p-5 space-y-4">

            <h3 class="text-xl font-bold">Cari Produk Bunga</h3>

            <input type="search" id="search-produk"
                placeholder="Cari nama bunga..."
                class="w-full border border-gray-300 rounded-lg p-3"
                aria-label="Cari produk bunga">

            <select id="filter-produk"
                name="kategori"
                class="w-full border border-gray-300 rounded-lg p-3"
                onchange="window.location.href='katalog.php?kategori=' + this.value">

                <option value="semua" <?= ($kategori === '' || $kategori === 'semua') ? 'selected' : '' ?>>
                    Semua Jenis Bunga
                </option>

                <option value="mawar" <?= $kategori === 'mawar' ? 'selected' : '' ?>>Mawar</option>
                <option value="lily" <?= $kategori === 'lily' ? 'selected' : '' ?>>Lily</option>
                <option value="tulip" <?= $kategori === 'tulip' ? 'selected' : '' ?>>Tulip</option>
                <option value="matahari" <?= $kategori === 'matahari' ? 'selected' : '' ?>>Matahari</option>
                <option value="campuran" <?= $kategori === 'campuran' ? 'selected' : '' ?>>Campuran</option>

            </select>

            <select id="sort-produk"
                class="w-full border border-gray-300 rounded-lg p-3">

                <option value="default">Urutan Default</option>
                <option value="termurah">Harga Termurah</option>
                <option value="termahal">Harga Termahal</option>
                <option value="nama">Nama Produk A-Z</option>

            </select>

            <p id="jumlah-hasil" class="font-semibold text-pink-600">
                Menampilkan <?= count($produk) ?> produk
            </p>

            <!-- FITUR FAVORIT -->
            <div class="flex items-center justify-between bg-pink-50 rounded-xl p-4">

                <div>
                    <h3 class="font-bold text-pink-700">❤️ Bunga Favorit</h3>
                    <p class="text-sm text-gray-600">
                        Produk yang kamu sukai
                    </p>
                </div>

                <p class="font-bold text-pink-600">
                    <span id="jumlah-favorit">0</span> Favorit
                </p>

            </div>

        </div>

        <!-- Daftar Produk -->
        <div id="daftar-produk"
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php foreach ($produk as $item): ?>

                <article
                    data-nama="<?= htmlspecialchars(strtolower($item['nama'])) ?>"
                    data-jenis="<?= htmlspecialchars(strtolower($item['jenis'])) ?>"
                    data-harga="<?= $item['harga'] ?>"
                    class="kartu-produk bg-white rounded-2xl shadow-md p-4 transition duration-300 hover:shadow-xl">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="font-bold text-xl">
                            <a href="detail.php?id=<?= $item['id'] ?>">
                                <?= htmlspecialchars($item['nama']) ?>
                            </a>
                        </h3>

                        <button
                            type="button"
                            class="tombol-favorit text-2xl hover:scale-125 transition"
                            data-produk="<?= htmlspecialchars($item['nama']) ?>"
                            aria-label="Tambahkan ke favorit"
                            aria-pressed="false">
                            ♡
                        </button>

                    </div>

                    <img
                        src="<?= htmlspecialchars($item['gambar']) ?>"
                        alt="<?= htmlspecialchars($item['alt']) ?>"
                        class="w-full h-56 object-cover rounded-xl"
                        width="250">

                    <p class="mt-3">
                        <?= htmlspecialchars(singkatDeskripsi($item['deskripsi'], 45)) ?>
                    </p>

                    <p class="font-semibold mt-2">
                        Harga: <?= formatRupiah($item['harga']) ?>
                    </p>

                    <a href="detail.php?id=<?= $item['id'] ?>"
                        class="inline-block mt-3 bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition">
                        Lihat Detail
                    </a>

                </article>

            <?php endforeach; ?>

        </div>

        <p id="produk-kosong"
            class="hidden text-center text-red-500 font-semibold">
            Produk tidak ditemukan. Coba kata kunci lain.
        </p>

    </section>

    <!-- Tabel Data Produk -->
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

                    <?php foreach ($produk as $index => $item): ?>

                        <tr
                            class="baris-produk"
                            data-nama="<?= htmlspecialchars(strtolower($item['nama'])) ?>"
                            data-jenis="<?= htmlspecialchars(strtolower($item['jenis'])) ?>"
                            data-harga="<?= $item['harga'] ?>">

                            <th scope="row"><?= $index + 1 ?></th>
                            <td><?= htmlspecialchars($item['nama']) ?></td>
                            <td><?= htmlspecialchars($item['jenis']) ?></td>
                            <td><?= formatRupiah($item['harga']) ?></td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<script>
    const pencarian = document.getElementById("search-produk");
    const filter = document.getElementById("filter-produk");
    const pengurutan = document.getElementById("sort-produk");
    const daftarProduk = document.getElementById("daftar-produk");
    const tabelProduk = document.getElementById("tabel-produk");
    const jumlahHasil = document.getElementById("jumlah-hasil");
    const produkKosong = document.getElementById("produk-kosong");

    // Menyimpan data favorit
    let favorit = JSON.parse(localStorage.getItem("favoritBunga")) || [];

    const tombolFavorit = document.querySelectorAll(".tombol-favorit");
    const jumlahFavorit = document.getElementById("jumlah-favorit");

    function simpanFavorit() {
        localStorage.setItem("favoritBunga", JSON.stringify(favorit));
        jumlahFavorit.textContent = favorit.length;
    }

    function perbaruiTombolFavorit() {
        tombolFavorit.forEach(function(tombol) {
            const nama = tombol.dataset.produk;
            const disukai = favorit.includes(nama);

            tombol.textContent = disukai ? "❤️" : "♡";
            tombol.setAttribute("aria-pressed", disukai);
            tombol.setAttribute(
                "aria-label",
                disukai ? "Hapus dari favorit" : "Tambahkan ke favorit"
            );
        });

        simpanFavorit();
    }

    tombolFavorit.forEach(function(tombol) {
        tombol.addEventListener("click", function() {
            const nama = tombol.dataset.produk;

            if (favorit.includes(nama)) {
                favorit = favorit.filter(item => item !== nama);
            } else {
                favorit.push(nama);
            }

            perbaruiTombolFavorit();
        });
    });

    perbaruiTombolFavorit();

    // Pencarian dan pengurutan produk
    function tampilkanProduk() {
        const kataKunci = pencarian.value.toLowerCase().trim();

        const kartu = Array.from(
            daftarProduk.querySelectorAll(".kartu-produk")
        );

        const baris = Array.from(
            tabelProduk.querySelectorAll(".baris-produk")
        );

        let hasil = kartu.filter(function(produk) {
            return produk.dataset.nama.includes(kataKunci);
        });

        if (pengurutan.value === "termurah") {
            hasil.sort((a, b) =>
                Number(a.dataset.harga) - Number(b.dataset.harga)
            );
        } else if (pengurutan.value === "termahal") {
            hasil.sort((a, b) =>
                Number(b.dataset.harga) - Number(a.dataset.harga)
            );
        } else if (pengurutan.value === "nama") {
            hasil.sort((a, b) =>
                a.dataset.nama.localeCompare(b.dataset.nama)
            );
        }

        kartu.forEach(produk => produk.hidden = true);
        baris.forEach(produk => produk.hidden = true);

        hasil.forEach((produk, index) => {
            produk.hidden = false;
            daftarProduk.appendChild(produk);

            const barisCocok = baris.find(
                item => item.dataset.nama === produk.dataset.nama
            );

            if (barisCocok) {
                barisCocok.hidden = false;
                barisCocok.querySelector("th").textContent = index + 1;
                tabelProduk.appendChild(barisCocok);
            }
        });

        jumlahHasil.textContent =
            `Menampilkan ${hasil.length} dari ${kartu.length} produk`;

        produkKosong.classList.toggle("hidden", hasil.length !== 0);
    }

    pencarian.addEventListener("input", tampilkanProduk);
    pengurutan.addEventListener("change", tampilkanProduk);
</script>

<?php
require_once "includes/footer.php";
?>
