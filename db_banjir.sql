-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 11, 2026 at 10:20 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_banjir`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `monitoring`
--

CREATE TABLE `monitoring` (
  `id` int(11) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `ketinggian` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monitoring`
--

INSERT INTO `monitoring` (`id`, `lokasi`, `ketinggian`, `status`, `waktu`) VALUES
(1, 'Situdam', 350, 'AMAN', '2026-02-11 14:48:47'),
(2, 'Situdam', 50, 'SIAGA', '2026-02-11 14:50:59'),
(3, 'Situdam', 102, 'AMAN', '2026-02-11 14:52:09'),
(4, 'Situdam', 20, 'BAHAYA', '2026-02-11 14:56:13'),
(5, 'Situdam (Manual)', 55, 'SIAGA', '2026-02-11 09:51:34'),
(6, 'Situdam', 350, 'AMAN', '2026-02-11 15:53:34'),
(7, 'Situdam (Manual Admin)', 58, 'SIAGA', '2026-02-11 09:55:06'),
(8, 'Situdam (Manual Admin)', 100, 'AMAN', '2026-02-11 10:00:09'),
(9, 'Situdam (Manual Admin)', 15, 'BAHAYA', '2026-02-11 16:01:40'),
(10, 'Situdam (Manual Admin)', 220, 'AMAN', '2026-02-11 16:05:32');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `batas_bahaya` int(11) NOT NULL,
  `batas_siaga` int(11) NOT NULL,
  `pengumuman` text NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `batas_bahaya`, `batas_siaga`, `pengumuman`) VALUES
(1, 10, 50, 'Selamat Datang di Sistem Monitoring Banjir Desa Situdam. Harap waspada jika hujan turun deras. Segera evakuasi Ketinggian air mencapai batas siaga!');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monitoring`
--
ALTER TABLE `monitoring`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `monitoring`
--
ALTER TABLE `monitoring`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
