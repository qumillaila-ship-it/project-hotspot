-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 02:49 PM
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
-- Database: `karhutla_kalteng`
--

-- --------------------------------------------------------

--
-- Table structure for table `hotspot_bulanan`
--

CREATE TABLE `hotspot_bulanan` (
  `id` int(11) NOT NULL,
  `kabupaten` varchar(50) NOT NULL,
  `bulan` tinyint(4) NOT NULL,
  `jumlah_hotspot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotspot_bulanan`
--

INSERT INTO `hotspot_bulanan` (`id`, `kabupaten`, `bulan`, `jumlah_hotspot`) VALUES
(2, 'Barito Selatan', 1, 6),
(3, 'Barito Utara', 1, 11),
(4, 'Gunung Mas', 1, 9),
(5, 'Kapuas', 1, 15),
(6, 'Katingan', 1, 11),
(7, 'Kotawaringin Barat', 1, 1),
(8, 'Kotawaringin Timur', 1, 8),
(9, 'Lamandau', 1, 9),
(10, 'Murung Raya', 1, 2),
(11, 'Palangka Raya', 1, 1),
(12, 'Seruyan', 1, 9),
(13, 'Sukamara', 1, 1),
(14, 'Barito Utara', 2, 1),
(15, 'Kotawaringin Barat', 2, 1),
(16, 'Murung Raya', 2, 1),
(17, 'Seruyan', 2, 2),
(18, 'Sukamara', 2, 3),
(19, 'Barito Timur', 3, 4),
(20, 'Barito Utara', 3, 1),
(21, 'Gunung Mas', 3, 7),
(22, 'Kapuas', 3, 4),
(23, 'Katingan', 3, 3),
(24, 'Kotawaringin Timur', 3, 6),
(25, 'Lamandau', 3, 15),
(26, 'Murung Raya', 3, 5),
(27, 'Pulang Pisau', 3, 1),
(28, 'Seruyan', 3, 7),
(29, 'Sukamara', 3, 2),
(30, 'Barito Timur', 4, 1),
(31, 'Barito Utara', 4, 8),
(32, 'Gunung Mas', 4, 1),
(33, 'Kapuas', 4, 5),
(34, 'Katingan', 4, 8),
(35, 'Kotawaringin Timur', 4, 3),
(36, 'Lamandau', 4, 2),
(37, 'Murung Raya', 4, 2),
(38, 'Seruyan', 4, 6),
(39, 'Barito Utara', 5, 1),
(40, 'Katingan', 5, 1),
(41, 'Kotawaringin Barat', 5, 1),
(42, 'Kotawaringin Timur', 5, 2),
(43, 'Seruyan', 5, 1),
(44, 'Sukamara', 5, 1),
(45, 'Barito Timur', 6, 1),
(46, 'Barito Utara', 6, 5),
(47, 'Gunung Mas', 6, 2),
(48, 'Kapuas', 6, 2),
(49, 'Katingan', 6, 1),
(50, 'Kotawaringin Barat', 6, 2),
(51, 'Kotawaringin Timur', 6, 3),
(52, 'Lamandau', 6, 6),
(53, 'Seruyan', 6, 3),
(54, 'Sukamara', 6, 6),
(55, 'Barito Selatan', 7, 11),
(56, 'Barito Timur', 7, 4),
(57, 'Barito Utara', 7, 8),
(58, 'Gunung Mas', 7, 14),
(59, 'Kapuas', 7, 31),
(60, 'Katingan', 7, 12),
(61, 'Kotawaringin Barat', 7, 7),
(62, 'Kotawaringin Timur', 7, 36),
(63, 'Lamandau', 7, 59),
(64, 'Murung Raya', 7, 6),
(65, 'Palangka Raya', 7, 4),
(66, 'Pulang Pisau', 7, 93),
(67, 'Seruyan', 7, 26),
(68, 'Sukamara', 7, 51),
(69, 'Barito Selatan', 8, 269),
(70, 'Barito Timur', 8, 73),
(71, 'Barito Utara', 8, 40),
(72, 'Gunung Mas', 8, 494),
(73, 'Kapuas', 8, 1430),
(74, 'Katingan', 8, 693),
(75, 'Kotawaringin Barat', 8, 213),
(76, 'Kotawaringin Timur', 8, 1622),
(77, 'Lamandau', 8, 387),
(78, 'Murung Raya', 8, 47),
(79, 'Palangka Raya', 8, 720),
(80, 'Pulang Pisau', 8, 578),
(81, 'Seruyan', 8, 609),
(82, 'Sukamara', 8, 339),
(83, 'Barito Selatan', 9, 502),
(84, 'Barito Timur', 9, 72),
(85, 'Barito Utara', 9, 81),
(86, 'Gunung Mas', 9, 293),
(87, 'Kapuas', 9, 1850),
(88, 'Katingan', 9, 1152),
(89, 'Kotawaringin Barat', 9, 1182),
(90, 'Kotawaringin Timur', 9, 2204),
(91, 'Lamandau', 9, 565),
(92, 'Murung Raya', 9, 118),
(93, 'Palangka Raya', 9, 889),
(94, 'Pulang Pisau', 9, 3436),
(95, 'Seruyan', 9, 1767),
(96, 'Sukamara', 9, 522),
(97, 'Barito Selatan', 10, 272),
(98, 'Barito Timur', 10, 36),
(99, 'Barito Utara', 10, 31),
(100, 'Gunung Mas', 10, 138),
(101, 'Kapuas', 10, 1895),
(102, 'Katingan', 10, 1669),
(103, 'Kotawaringin Barat', 10, 1027),
(104, 'Kotawaringin Timur', 10, 1283),
(105, 'Lamandau', 10, 323),
(106, 'Murung Raya', 10, 17),
(107, 'Palangka Raya', 10, 614),
(108, 'Pulang Pisau', 10, 2055),
(109, 'Seruyan', 10, 2463),
(110, 'Sukamara', 10, 225),
(111, 'Barito Selatan', 11, 88),
(112, 'Barito Timur', 11, 11),
(113, 'Barito Utara', 11, 35),
(114, 'Gunung Mas', 11, 4),
(115, 'Kapuas', 11, 205),
(116, 'Katingan', 11, 35),
(117, 'Kotawaringin Barat', 11, 10),
(118, 'Kotawaringin Timur', 11, 25),
(119, 'Lamandau', 11, 5),
(120, 'Murung Raya', 11, 12),
(121, 'Palangka Raya', 11, 11),
(122, 'Pulang Pisau', 11, 66),
(123, 'Seruyan', 11, 35),
(124, 'Sukamara', 11, 3),
(125, 'Kotawaringin Timur', 12, 2),
(126, 'Lamandau', 12, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hotspot_bulanan`
--
ALTER TABLE `hotspot_bulanan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hotspot_bulanan`
--
ALTER TABLE `hotspot_bulanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
