
<?php

// Fungsi untuk mengubah angka menjadi format Rupiah
function formatRupiah($angka) {
    return "Rp" . number_format($angka, 0, ',', '.');
}

// Fungsi untuk mempersingkat deskripsi produk
function singkatDeskripsi($teks, $panjang = 45) {
    if (strlen($teks) > $panjang) {
        return substr($teks, 0, $panjang) . "...";
    }

    return $teks;
}

// Fungsi untuk menentukan status stok produk
function tentukanStatusStok($stok) {
    if ($stok <= 0) {
        return "Habis";
    } elseif ($stok < 5) {
        return "Menipis";
    } else {
        return "Tersedia";
    }
}

?>
// Fungsi menentukan status stok produk
function tentukanStatusStok($stok) {
    if ($stok <= 0) {
        return "Habis";
    } elseif ($stok < 5) {
        return "Menipis";
    } else {
        return "Tersedia";
    }
}