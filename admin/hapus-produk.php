
<?php
require_once "../includes/proteksi.php";
require_once "../includes/koneksi.php";

// Mengambil ID produk dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID produk tidak valid.");
}

// Menghapus produk menggunakan prepared statement
$stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
$stmt->execute([$id]);

// Kembali ke halaman produk
header("Location: produk.php?sukses=hapus");
exit;
?>
