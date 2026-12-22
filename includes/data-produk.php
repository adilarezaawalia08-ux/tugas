
<?php

// Mengambil seluruh data produk dari database
$hasil = $pdo->query("SELECT * FROM produk");

// Menyimpan hasil query ke dalam array
$data_produk = $hasil->fetchAll(PDO::FETCH_ASSOC);

?>
