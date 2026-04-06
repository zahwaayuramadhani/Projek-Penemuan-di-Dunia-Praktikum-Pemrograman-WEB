-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 06, 2026 at 10:20 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_penemuan`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_member`
--

CREATE TABLE `login_member` (
  `id_login_member` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `level` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_member`
--

INSERT INTO `login_member` (`id_login_member`, `username`, `password`, `level`) VALUES
(1, 'admin', '123', 'admin'),
(2, 'user', '123', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `sj_penemuan`
--

CREATE TABLE `sj_penemuan` (
  `kode_sjp` int NOT NULL,
  `tahun` int NOT NULL,
  `penemuan` varchar(100) NOT NULL,
  `bidang` varchar(100) NOT NULL,
  `nama_tokoh` varchar(70) NOT NULL,
  `jk` varchar(20) NOT NULL,
  `asal_tokoh` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sj_penemuan`
--

INSERT INTO `sj_penemuan` (`kode_sjp`, `tahun`, `penemuan`, `bidang`, `nama_tokoh`, `jk`, `asal_tokoh`) VALUES
(3, 1879, 'Lampu Pijar', 'Energi', 'Thomas Alva Edison', 'Laki-laki', 'Amerika Serikat'),
(4, 1928, 'Penisilin', 'Kesehatan & Kedokteran', 'Alexander Fleming', 'Laki-laki', 'Skotlandia'),
(5, 1876, 'Telepon', 'Komunikasi & Informasi', 'Alexander Graham Bell', 'Laki-laki', 'Skotlandia'),
(6, 1938, 'Hukum Gravitasi', 'Matematika & Logika', 'Isaac Newton', 'Laki-laki', 'Inggris'),
(7, 1969, 'Internet', 'Komunikasi & Informasi', 'Vinton Cerf', 'Laki-laki', 'Amerika Serikat');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sj_penemuan`
--
ALTER TABLE `sj_penemuan`
  ADD PRIMARY KEY (`kode_sjp`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sj_penemuan`
--
ALTER TABLE `sj_penemuan`
  MODIFY `kode_sjp` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
