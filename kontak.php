<?php
$judulHalaman = "Kontak - Toko Bunga Dila";
require_once "includes/header.php";
?>

<main id="main-content"
    class="mx-auto max-w-6xl p-4 md:p-8 space-y-8">

    <!-- GAMBAR KONTAK -->
    <section class="bg-white p-4 rounded-2xl shadow-md">
        <img src="img/bungalily.jpg"
            alt="Buket bunga lily untuk pelanggan Toko Bunga Dila"
            class="w-full max-h-[450px] object-contain rounded-xl">
    </section>

    <!-- INFORMASI KONTAK -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">

        <h2>Hubungi Kami</h2>

        <p>
            Jika ingin bertanya mengenai produk atau melakukan
            pemesanan, silakan hubungi Toko Bunga Dila.
        </p>

        <p>
            <strong>Email:</strong>
            <a href="mailto:tokobungadila@example.com">
                tokobungadila@example.com
            </a>
        </p>

        <p>
            <strong>Telepon:</strong>
            <a href="tel:+6281234567890">0812-3456-7890</a>
        </p>

        <button id="salin-nomor"
            class="mt-3 rounded-lg bg-pink-500 px-4 py-2 text-white hover:bg-pink-600">
            Salin Nomor Telepon
        </button>

    </section>

    <!-- FORM KONTAK -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">

        <h2>Form Pemesanan / Pertanyaan</h2>

        <form onsubmit="event.preventDefault(); alert('Pesan berhasil dikirim!'); this.reset();">

            <div class="mb-4">
                <label for="nama" class="block font-semibold mb-2">
                    Nama
                </label>

                <input type="text" id="nama" name="nama"
                    required placeholder="Masukkan nama kamu"
                    class="w-full rounded-lg border border-slate-300 p-3">
            </div>

            <div class="mb-4">
                <label for="email" class="block font-semibold mb-2">
                    Email
                </label>

                <input type="email" id="email" name="email"
                    required placeholder="Masukkan email kamu"
                    class="w-full rounded-lg border border-slate-300 p-3">
            </div>

            <div class="mb-4">
                <label for="produk" class="block font-semibold mb-2">
                    Produk yang diminati
                </label>

                <select id="produk" name="produk"
                    class="w-full rounded-lg border border-slate-300 p-3">

                    <option value="">-- Pilih Produk --</option>
                    <option value="mawar">Buket Mawar Putih Pink</option>
                    <option value="lily">Buket Lily</option>
                    <option value="tulip">Buket Tulip</option>
                    <option value="matahari">Buket Matahari</option>
                    <option value="thumbelina">Buket Thumbelina Pink</option>

                </select>
            </div>

            <div class="mb-4">
                <label for="pesan" class="block font-semibold mb-2">
                    Pesan
                </label>

                <textarea id="pesan" name="pesan" rows="5"
                    required placeholder="Tuliskan pesan atau kebutuhan kamu..."
                    class="w-full rounded-lg border border-slate-300 p-3"></textarea>
            </div>

            <button type="submit"
                class="rounded-lg bg-pink-500 px-6 py-3 text-white font-semibold hover:bg-pink-600">
                Kirim Pesan
            </button>

        </form>

    </section>

    <!-- CTA -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md text-center">

        <h2>Sudah Menemukan Bunga yang Kamu Suka?</h2>

        <p>
            Lihat katalog kami untuk memilih rangkaian bunga
            yang sesuai dengan momen spesialmu.
        </p>

        <a href="katalog.php"
            class="inline-block rounded-lg bg-pink-500 px-6 py-3 text-white font-semibold hover:bg-pink-600">
            Lihat Katalog
        </a>

    </section>

</main>

<?php
require_once "includes/footer.php";
?>