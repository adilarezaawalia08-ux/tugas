<?php
$judulHalaman = "Tentang Kami - Toko Bunga Dila";
require_once "includes/header.php";
?>

<main id="main-content" class="mx-auto max-w-6xl p-4 md:p-8 space-y-8">

    <!-- Tentang Kami -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h2>Tentang Kami</h2>

        <p>
            Toko Bunga Dila merupakan usaha yang menyediakan
            berbagai macam rangkaian bunga segar untuk berbagai
            momen spesial.
        </p>

        <p>
            Kami menyediakan bunga untuk ulang tahun, wisuda,
            pernikahan, hadiah, dan berbagai acara lainnya.
            Setiap rangkaian dibuat dengan memperhatikan
            keindahan dan kebutuhan pelanggan.
        </p>
    </section>

    <!-- Keunggulan -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h2>Keunggulan Kami</h2>

        <ul>
            <li>Bunga segar dan berkualitas.</li>
            <li>Berbagai pilihan rangkaian bunga.</li>
            <li>Dapat menyesuaikan pesanan pelanggan.</li>
            <li>Cocok untuk berbagai macam momen spesial.</li>
            <li>Pelayanan yang ramah dan mudah dihubungi.</li>
        </ul>
    </section>

    <!-- Testimonial -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h2>Testimonial Pelanggan</h2>

        <article>
            <h3>Rina</h3>
            <p>
                "Bunganya cantik dan rangkaiannya sesuai dengan
                yang saya inginkan. Cocok sekali untuk hadiah."
            </p>
        </article>

        <article>
            <h3>Salsa</h3>
            <p>
                "Pelayanannya ramah dan pilihan bunganya banyak.
                Hasil buketnya juga terlihat rapi dan indah."
            </p>
        </article>
    </section>

    <!-- CTA -->
    <section class="bg-white p-6 md:p-8 rounded-2xl shadow-md">
        <h2>Ingin Memesan Bunga?</h2>

        <p>
            Temukan rangkaian bunga yang sesuai untuk
            momen spesialmu.
        </p>

        <a href="katalog.php"
            class="inline-block rounded-lg bg-pink-500 px-5 py-3 text-white font-semibold hover:bg-pink-600">
            Lihat Katalog
        </a>

        <a href="kontak.php"
            class="inline-block rounded-lg bg-slate-700 px-5 py-3 text-white font-semibold hover:bg-slate-800">
            Hubungi Kami
        </a>
    </section>

</main>

<?php
require_once "includes/footer.php";
?>