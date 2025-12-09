-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 07, 2025 at 06:15 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spksaw`
--

-- --------------------------------------------------------

--
-- Table structure for table `alternatif`
--

CREATE TABLE `alternatif` (
  `id_alternatif` smallint(5) UNSIGNED NOT NULL,
  `nama_alternatif` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `alternatif`
--

INSERT INTO `alternatif` (`id_alternatif`, `nama_alternatif`) VALUES
(1, 'Institut Teknologi Sepuluh Nopember (ITS)'),
(2, 'Universitas Airlangga (UNAIR)'),
(3, 'UPN Veteran Jawa Timur'),
(4, 'Politeknik Elektronika Negeri Surabaya (PENS)'),
(5, 'UPN Veteran Jakarta'),
(6, 'Universitas Negeri Surabaya (UNESA)'),
(7, 'Universitas Hayam Wuruk Perbanas'),
(8, 'Universitas Narotama'),
(9, 'Universitas Wijaya Kusuma (UWKS)'),
(10, 'UPBJJ UT Surabaya'),
(11, 'Universitas Bhayangkara Surabaya'),
(12, 'Universitas 17 Agustus 1945 Surabaya'),
(13, 'Universitas Katolik Widya Mandala Surabaya'),
(14, 'Universitas Ciputra Surabaya'),
(15, 'Universitas Kristen Petra Surabaya'),
(16, 'Universitas Dinamika (STIKOM)'),
(17, 'Universitas Nahdlatul Ulama Surabaya'),
(18, 'Universitas Hang Tuah Surabaya'),
(19, 'Politeknik Perkapalan Negeri Surabaya (PPNS)'),
(20, 'UIN Sunan Ampel (UIN Surabaya)'),
(21, 'Universitas Gadjah Mada (UGM)'),
(22, 'Universitas Indonesia (UI)'),
(23, 'Institut Teknologi Bandung (ITB)'),
(24, 'Institut Pertanian Bogor (IPB)'),
(25, 'Universitas Sebelas Maret (UNS)'),
(26, 'Universitas Diponegoro (UNDIP)'),
(27, 'Universitas Brawijaya (UB)'),
(28, 'Universitas Muhammadiyah Malang (UMM)'),
(29, 'Politeknik Negeri Malang (Polinema)'),
(30, 'UIN Maulana Malik Ibrahim (UIN Malang)'),
(31, 'Telkom University'),
(32, 'Binus University'),
(33, 'Universitas Negeri Jakarta (UNJ)'),
(34, 'Universitas Pendidikan Indonesia (UPI)'),
(35, 'Universitas Andalas'),
(36, 'Universitas Riau'),
(37, 'Universitas Sriwijaya'),
(38, 'Universitas Lampung'),
(39, 'Universitas Sumatera Utara (USU)'),
(40, 'Universitas Hasanuddin'),
(41, 'Universitas Sam Ratulangi'),
(42, 'Universitas Tadulako'),
(43, 'Universitas Mulawarman'),
(44, 'Universitas Mataram'),
(45, 'Universitas Udayana');

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` tinyint(3) UNSIGNED NOT NULL,
  `kriteria` varchar(100) NOT NULL,
  `bobot` float NOT NULL,
  `atribut` enum('keuntungan','biaya') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `kriteria`, `bobot`, `atribut`) VALUES
(1, 'AKREDITASI', 0.562343, 'keuntungan'),
(2, 'FASILITAS', 0.16262, 'keuntungan'),
(3, 'BIAYA', 0.16262, 'biaya'),
(4, 'LOKASI', 0.075014, 'keuntungan'),
(5, 'DOSEN S3', 0.037402, 'keuntungan');

-- --------------------------------------------------------

--
-- Table structure for table `matriks`
--

CREATE TABLE `matriks` (
  `id_alternatif` smallint(5) UNSIGNED NOT NULL,
  `id_kriteria` tinyint(3) UNSIGNED NOT NULL,
  `nilai` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `matriks`
--

INSERT INTO `matriks` (`id_alternatif`, `id_kriteria`, `nilai`) VALUES
(1, 1, 4),
(1, 2, 5),
(1, 3, 3),
(1, 4, 5),
(1, 5, 5),
(2, 1, 4),
(2, 2, 4),
(2, 3, 3),
(2, 4, 4),
(2, 5, 4),
(3, 1, 3),
(3, 2, 3),
(3, 3, 2),
(3, 4, 3),
(3, 5, 3),
(4, 1, 3),
(4, 2, 4),
(4, 3, 2),
(4, 4, 4),
(4, 5, 3),
(5, 1, 3),
(5, 2, 3),
(5, 3, 2),
(5, 4, 3),
(5, 5, 3),
(6, 1, 3),
(6, 2, 3),
(6, 3, 2),
(6, 4, 3),
(6, 5, 3),
(7, 1, 2),
(7, 2, 3),
(7, 3, 2),
(7, 4, 3),
(7, 5, 2),
(8, 1, 2),
(8, 2, 3),
(8, 3, 2),
(8, 4, 3),
(8, 5, 2),
(9, 1, 2),
(9, 2, 2),
(9, 3, 2),
(9, 4, 2),
(9, 5, 2),
(10, 1, 2),
(10, 2, 2),
(10, 3, 1),
(10, 4, 2),
(10, 5, 1),
(11, 1, 2),
(11, 2, 2),
(11, 3, 2),
(11, 4, 3),
(11, 5, 2),
(12, 1, 2),
(12, 2, 2),
(12, 3, 2),
(12, 4, 2),
(12, 5, 2),
(13, 1, 3),
(13, 2, 4),
(13, 3, 2),
(13, 4, 4),
(13, 5, 3),
(14, 1, 3),
(14, 2, 4),
(14, 3, 2),
(14, 4, 4),
(14, 5, 3),
(15, 1, 3),
(15, 2, 4),
(15, 3, 2),
(15, 4, 4),
(15, 5, 3),
(16, 1, 2),
(16, 2, 3),
(16, 3, 1),
(16, 4, 3),
(16, 5, 2),
(17, 1, 2),
(17, 2, 2),
(17, 3, 1),
(17, 4, 2),
(17, 5, 1),
(18, 1, 2),
(18, 2, 2),
(18, 3, 2),
(18, 4, 2),
(18, 5, 2),
(19, 1, 3),
(19, 2, 4),
(19, 3, 2),
(19, 4, 3),
(19, 5, 3),
(20, 1, 3),
(20, 2, 3),
(20, 3, 2),
(20, 4, 3),
(20, 5, 3),
(21, 1, 4),
(21, 2, 5),
(21, 3, 2),
(21, 4, 5),
(21, 5, 5),
(22, 1, 4),
(22, 2, 4),
(22, 3, 3),
(22, 4, 4),
(22, 5, 5),
(23, 1, 4),
(23, 2, 4),
(23, 3, 3),
(23, 4, 5),
(23, 5, 5),
(24, 1, 4),
(24, 2, 3),
(24, 3, 3),
(24, 4, 5),
(24, 5, 5),
(25, 1, 3),
(25, 2, 4),
(25, 3, 3),
(25, 4, 4),
(25, 5, 4),
(26, 1, 4),
(26, 2, 4),
(26, 3, 3),
(26, 4, 4),
(26, 5, 4),
(27, 1, 4),
(27, 2, 4),
(27, 3, 3),
(27, 4, 4),
(27, 5, 4),
(28, 1, 3),
(28, 2, 3),
(28, 3, 2),
(28, 4, 3),
(28, 5, 2),
(29, 1, 3),
(29, 2, 4),
(29, 3, 1),
(29, 4, 3),
(29, 5, 3),
(30, 1, 3),
(30, 2, 3),
(30, 3, 2),
(30, 4, 3),
(30, 5, 3),
(31, 1, 4),
(31, 2, 4),
(31, 3, 4),
(31, 4, 4),
(31, 5, 4),
(32, 1, 4),
(32, 2, 4),
(32, 3, 5),
(32, 4, 4),
(32, 5, 4),
(33, 1, 3),
(33, 2, 3),
(33, 3, 2),
(33, 4, 3),
(33, 5, 3),
(34, 1, 3),
(34, 2, 3),
(34, 3, 2),
(34, 4, 3),
(34, 5, 3),
(35, 1, 3),
(35, 2, 3),
(35, 3, 2),
(35, 4, 3),
(35, 5, 3),
(36, 1, 2),
(36, 2, 2),
(36, 3, 1),
(36, 4, 2),
(36, 5, 2),
(37, 1, 3),
(37, 2, 3),
(37, 3, 2),
(37, 4, 3),
(37, 5, 3),
(38, 1, 2),
(38, 2, 2),
(38, 3, 1),
(38, 4, 2),
(38, 5, 2),
(39, 1, 3),
(39, 2, 3),
(39, 3, 2),
(39, 4, 3),
(39, 5, 3),
(40, 1, 4),
(40, 2, 4),
(40, 3, 3),
(40, 4, 4),
(40, 5, 4),
(41, 1, 2),
(41, 2, 2),
(41, 3, 2),
(41, 4, 2),
(41, 5, 2),
(42, 1, 2),
(42, 2, 2),
(42, 3, 2),
(42, 4, 2),
(42, 5, 2),
(43, 1, 2),
(43, 2, 2),
(43, 3, 2),
(43, 4, 2),
(43, 5, 2),
(44, 1, 2),
(44, 2, 2),
(44, 3, 1),
(44, 4, 2),
(44, 5, 2),
(45, 1, 3),
(45, 2, 3),
(45, 3, 2),
(45, 4, 4),
(45, 5, 3),
(46, 1, 4),
(46, 2, 5),
(46, 3, 4),
(46, 4, 4),
(46, 5, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_users` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_users`, `nama`, `username`, `password`) VALUES
(1, 'user', 'user_1', '0000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `matriks`
--
ALTER TABLE `matriks`
  ADD PRIMARY KEY (`id_alternatif`,`id_kriteria`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id_alternatif` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
