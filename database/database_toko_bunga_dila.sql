-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 21, 2026 at 06:47 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_bunga_dila`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `jenis` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `harga` int DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `stok`, `jenis`, `deskripsi`, `harga`, `gambar`, `alt`) VALUES
(1, 'Buket Mawar Putih Pink', 2, 'Mawar', 'Buket mawar putih pink yang cocok untuk menyampaikan kasih sayang.', 150000, 'img/mawarputihpink.jpg', 'Buket mawar putih dan pink yang elegan'),
(2, 'Buket Lily', 0, 'Lily', 'Buket bunga lily pink dengan tampilan elegan dan segar.', 175000, 'img/bungalily.jpg', 'Buket bunga lily pink yang elegan'),
(3, 'Buket Tulip', 8, 'Tulip', 'Buket tulip pink untuk berbagai acara spesial.', 200000, 'img/bungatulip.jpg', 'Buket bunga tulip pink'),
(4, 'Buket Matahari', 4, 'Matahari', 'Buket bunga matahari yang cerah dan cocok untuk hadiah.', 180000, 'img/bungamatahari.jpg', 'Buket bunga matahari berwarna kuning'),
(5, 'Buket Thumbelina Pink', 10, 'Campuran', 'Buket berisi berbagai jenis bunga yang dirangkai dengan indah.', 225000, 'img/thumbelinabouquetpink.jpg', 'Buket thumbelina pink');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
