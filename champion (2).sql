-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 21, 2025 at 08:50 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `champion`
--

-- --------------------------------------------------------

--
-- Table structure for table `ekspor_barang`
--

CREATE TABLE `ekspor_barang` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `tujuan_negara` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `nama_perusahaan` varchar(100) NOT NULL,
  `nomor_surat_jalan` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ekspor_barang`
--

INSERT INTO `ekspor_barang` (`id`, `nama_produk`, `satuan`, `tujuan_negara`, `jumlah`, `nama_perusahaan`, `nomor_surat_jalan`, `tanggal`, `keterangan`) VALUES
(6, 'RG 4 HC', 'PCS', 'Amerika', 150, 'Asitert', '21CH2025', '2025-10-10', 'siap dikirim'),
(7, 'Z 9 Y', 'PCS', 'Singapura', 250, 'Singapura Manufaktur', '22CH2025', '2025-10-11', 'varian busi motor sport');

-- --------------------------------------------------------

--
-- Table structure for table `import_barang`
--

CREATE TABLE `import_barang` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `nama_supplier` varchar(100) DEFAULT NULL,
  `asal_negara` varchar(100) DEFAULT NULL,
  `keterangan` enum('OK','TIDAK') DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `import_barang`
--

INSERT INTO `import_barang` (`id`, `nama_barang`, `jumlah`, `satuan`, `nama_supplier`, `asal_negara`, `keterangan`, `tanggal`) VALUES
(5, 'Insulator', 5, 'BOX', NULL, 'amerika', 'OK', NULL),
(6, 'Resistor', 5, 'BOX', NULL, 'india', 'OK', NULL),
(9, 'Gasket', 2, 'PCS', NULL, 'amerika', 'OK', '2025-08-30'),
(10, 'Nickle Wire', 5, 'PCS', NULL, 'london', 'OK', '2025-09-02'),
(11, 'Gasket', 3, 'PCS', 'PT. Uzbek', 'india', 'OK', '2025-09-05'),
(12, 'Center Electrode', 200, 'PCS', 'PT.Multi Prima Sejahtera', 'london', 'OK', '2025-09-05'),
(13, 'Gasket', 1, 'PCS', 'PT.Indokordsa', 'india', 'TIDAK', '2025-09-05'),
(14, 'Nickle Wire', 500, 'PCS', 'Bounjour', 'prancis', 'OK', '2025-09-08');

-- --------------------------------------------------------

--
-- Table structure for table `lokal_barang`
--

CREATE TABLE `lokal_barang` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `keterangan` enum('OK','TIDAK') NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokal_barang`
--

INSERT INTO `lokal_barang` (`id`, `nama_barang`, `jumlah`, `satuan`, `nama_supplier`, `keterangan`, `tanggal`) VALUES
(3, 'Dus Packaging', 100, 'BOX', 'PT. Packaging Indonesia', 'OK', '2025-09-05'),
(4, 'Resin', 200, 'PCS', 'PT.Indokordsa', 'OK', '2025-09-08'),
(6, 'Stell Wire', 3, 'PCS', 'PT.Multi Prima Sejahtera', 'OK', '2025-09-09');

-- --------------------------------------------------------

--
-- Table structure for table `lokal_keluar`
--

CREATE TABLE `lokal_keluar` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `satuan` enum('PCS','BOX') NOT NULL,
  `jumlah` int(11) NOT NULL,
  `nama_perusahaan` varchar(150) NOT NULL,
  `nomor_surat_jalan` varchar(100) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokal_keluar`
--

INSERT INTO `lokal_keluar` (`id`, `nama_produk`, `satuan`, `jumlah`, `nama_perusahaan`, `nomor_surat_jalan`, `tanggal`, `keterangan`) VALUES
(4, 'RER 8 MC', 'PCS', 250, 'PT. ASKI', '23HC2025', '2025-10-10', 'citeureup');

-- --------------------------------------------------------

--
-- Table structure for table `produksi_masuk`
--

CREATE TABLE `produksi_masuk` (
  `id` int(11) NOT NULL,
  `jenis_busi` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(10) NOT NULL,
  `keterangan` varchar(50) DEFAULT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produksi_masuk`
--

INSERT INTO `produksi_masuk` (`id`, `jenis_busi`, `jumlah`, `satuan`, `keterangan`, `tanggal`) VALUES
(1, 'RG 4 HC', 200, 'PCS', 'OK', '2025-10-10'),
(2, 'Z 9 Y', 1000, 'PCS', 'OK', '2025-10-10'),
(3, 'RER 8 MC', 1200, 'PCS', 'OK', '2025-10-10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(2, 'rakha', 'rakha@gmail.com', '$2y$10$oe4klRvfbKqMHQFTnIh9kOLsOREroGvTciHN3VtvuxNrMoaC7MQ9e', '2025-08-18 09:06:04'),
(3, 'satria', 'satria@gmail.com', '$2y$10$cqYKQ2zqNSI3O9yXBIDY3uan5RUmC9RbaVhdNJxJPceqpeIu1tW96', '2025-08-18 09:08:11'),
(5, 'admin', 'uno@gmail.com', '$2y$10$fjC.5NQ1Mjp1yYPxpSJfRO1aejezZktUVdUF28mcy0UqNecq5ixZm', '2025-08-30 00:21:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ekspor_barang`
--
ALTER TABLE `ekspor_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `import_barang`
--
ALTER TABLE `import_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokal_barang`
--
ALTER TABLE `lokal_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokal_keluar`
--
ALTER TABLE `lokal_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produksi_masuk`
--
ALTER TABLE `produksi_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ekspor_barang`
--
ALTER TABLE `ekspor_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `import_barang`
--
ALTER TABLE `import_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `lokal_barang`
--
ALTER TABLE `lokal_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `lokal_keluar`
--
ALTER TABLE `lokal_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `produksi_masuk`
--
ALTER TABLE `produksi_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
