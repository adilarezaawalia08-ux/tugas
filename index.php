<?php
$judulHalaman = "Beranda - Toko Bunga Dila";
require_once "includes/header.php";
?>

<main id="main-content" class="mx-auto max-w-6xl p-4 md:p-8 space-y-8">

    <!-- Selamat datang -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h2>Selamat Datang di Toko Bunga Dila</h2>

        <p>
            Kami menyediakan berbagai macam rangkaian bunga segar
            untuk ulang tahun, pernikahan, wisuda, dan berbagai
            momen spesial lainnya.
        </p>

        <img src="img/bungalily.jpg"
            alt="Bunga lily segar impor"
            class="w-full max-w-lg h-auto rounded-xl object-cover"
            width="500">
    </section>

    <!-- Tentang kami -->
    <section id="tentang" class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h2>Tentang Kami</h2>

        <p>
            Toko Bunga Dila adalah usaha yang menyediakan
            rangkaian bunga dengan berbagai pilihan sesuai kebutuhan pelanggan.
        </p>
    </section>

    <!-- Layanan -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h3>Layanan Kami</h3>

        <ul>
            <li>Buket bunga</li>
            <li>Bunga untuk wisuda</li>
            <li>Bunga untuk ulang tahun</li>
            <li>Bunga untuk pernikahan</li>
            <li>Pesanan bunga sesuai permintaan</li>
        </ul>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h4>Kontak Kami</h4>

        <p>Silakan hubungi kami untuk informasi dan pemesanan.</p>

        <p>
            Email:
            <a href="mailto:tokobungadila@example.com">
                tokobungadila@example.com
            </a>
        </p>

        <p>
            Telepon:
            <a href="tel:+6281234567890">
                0812-3456-7890
            </a>
        </p>
    </section>

    <!-- FAQ -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">

        <h2 class="text-2xl font-bold mb-6">
            Pertanyaan yang Sering Ditanyakan
        </h2>

        <div class="space-y-4">

            <div>
                <button class="faq-question font-semibold text-left w-full p-4 bg-pink-100 rounded-lg">
                    1. Apakah bisa memesan bunga sesuai keinginan?
                </button>

                <div class="hidden p-4">
                    Ya, pelanggan dapat memesan rangkaian bunga sesuai keinginan dan kebutuhan.
                </div>
            </div>

            <div>
                <button class="faq-question font-semibold text-left w-full p-4 bg-pink-100 rounded-lg">
                    2. Apakah Toko Bunga Dila menyediakan buket wisuda?
                </button>

                <div class="hidden p-4">
                    Ya, kami menyediakan buket bunga khusus untuk acara wisuda.
                </div>
            </div>

            <div>
                <button class="faq-question font-semibold text-left w-full p-4 bg-pink-100 rounded-lg">
                    3. Bagaimana cara memesan bunga?
                </button>

                <div class="hidden p-4">
                    Pelanggan dapat menghubungi kami melalui email atau nomor telepon yang tersedia di halaman Kontak.
                </div>
            </div>

        </div>
    </section>

</main>

<?php
require_once "includes/footer.php";
?>