const daftarProduk = document.getElementById("daftar-produk");
const pencarian = document.getElementById("search-produk");
const filter = document.getElementById("filter-produk");
const pengurutan = document.getElementById("sort-produk");
const jumlahHasil = document.getElementById("jumlah-hasil");
const produkKosong = document.getElementById("produk-kosong");
const tabelProduk = document.getElementById("tabel-produk");

let semuaProduk = [];

function formatRupiah(harga) {
    return "Rp" + harga.toLocaleString("id-ID");
}

function singkatDeskripsi(teks, panjang) {
    if (teks.length > panjang) {
        return teks.substring(0, panjang) + "...";
    }

    return teks;
}

function tampilkanProduk() {
    const kataKunci = pencarian.value.toLowerCase().trim();
    const jenisDipilih = filter.value;
    const urutanDipilih = pengurutan.value;

    let hasilProduk = semuaProduk.filter(function(produk) {
        const cocokNama = produk.nama.toLowerCase().includes(kataKunci);
        const cocokJenis = jenisDipilih === "semua" ||
            produk.jenis === jenisDipilih;

        return cocokNama && cocokJenis;
    });

    if (urutanDipilih === "termurah") {
        hasilProduk.sort((a, b) => a.harga - b.harga);
    } else if (urutanDipilih === "termahal") {
        hasilProduk.sort((a, b) => b.harga - a.harga);
    } else if (urutanDipilih === "nama") {
        hasilProduk.sort((a, b) => a.nama.localeCompare(b.nama));
    }

    daftarProduk.innerHTML = "";

    hasilProduk.forEach(function(produk) {
        const kartu = document.createElement("article");

        kartu.className = "bg-white rounded-2xl shadow-md p-4 transition duration-300 hover:shadow-xl";

        kartu.innerHTML = `
            <h3 class="font-bold text-xl mb-3">
                <a href="detail.html">${produk.nama}</a>
            </h3>

            <img src="${produk.gambar}"
                alt="${produk.alt}"
                class="w-full h-56 object-cover rounded-xl"
                width="250">

            <p class="mt-3">
                ${singkatDeskripsi(produk.deskripsi, 45)}
            </p>

            <p class="font-semibold mt-2">
                Harga: ${formatRupiah(produk.harga)}
            </p>

            <a href="detail.html"
                class="inline-block mt-3 bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition">
                Lihat Detail
            </a>
        `;

        daftarProduk.appendChild(kartu);
    });

    jumlahHasil.textContent =
        `Menampilkan ${hasilProduk.length} dari ${semuaProduk.length} produk`;

    produkKosong.classList.toggle("hidden", hasilProduk.length !== 0);

    tabelProduk.innerHTML = "";

    hasilProduk.forEach(function(produk, index) {
        const baris = document.createElement("tr");

        baris.innerHTML = `
            <th scope="row">${index + 1}</th>
            <td>${produk.nama}</td>
            <td>${produk.jenis}</td>
            <td>${formatRupiah(produk.harga)}</td>
        `;

        tabelProduk.appendChild(baris);
    });
}

async function ambilDataProduk() {
    try {
        const respons = await fetch("assets/data/produk.json");

        if (!respons.ok) {
            throw new Error("Gagal mengambil data produk.");
        }

        semuaProduk = await respons.json();

        tampilkanProduk();
    } catch (error) {
        console.error("Terjadi kesalahan:", error);

        daftarProduk.innerHTML =
            '<p class="text-red-500">Data produk gagal dimuat. Silakan coba lagi.</p>';

        jumlahHasil.textContent = "Data produk tidak tersedia.";
    }
}

pencarian.addEventListener("input", tampilkanProduk);
filter.addEventListener("change", tampilkanProduk);
pengurutan.addEventListener("change", tampilkanProduk);

ambilDataProduk();