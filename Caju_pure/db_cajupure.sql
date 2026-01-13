-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2026 at 06:03 AM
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
-- Database: `db_cajupure`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `nama_oil` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL,
  `satuan` varchar(20) DEFAULT 'botol',
  `gudang` varchar(50) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama_oil`, `stok`, `satuan`, `gudang`, `tanggal_masuk`, `created_at`) VALUES
(1, 'Eucalyptus', 1100, 'botol', 'Gudang 1', '2026-01-02', '2026-01-06 13:19:47'),
(2, 'Lavender', 1147, 'botol', 'Gudang 2', '2026-04-28', '2026-01-06 13:19:47'),
(7, 'Teatree', 1142, 'botol', 'Gudang 3', '2026-01-07', '2026-01-07 09:07:23'),
(9, 'Teatree', 1050, 'botol', 'Gudang 2', '2026-01-08', '2026-01-08 07:01:52'),
(10, 'chili oil', 500, 'botol', 'Gudang 2', '2026-01-12', '2026-01-12 03:29:47');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `negara` varchar(50) DEFAULT NULL,
  `produk` varchar(100) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `harga_satuan` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `metode` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id`, `tanggal`, `negara`, `produk`, `qty`, `harga_satuan`, `total`, `status`, `metode`) VALUES
(1, '2026-07-08', 'Jepang', 'Lavender', 15, 65000, 975000, 'Paid', 'Bank Transfer'),
(2, '2026-07-09', 'Australia', 'Teatree', 20, 75000, 1500000, 'Paid', 'Transfer'),
(3, '2026-07-10', 'Belanda', 'Eucalyptus', 120, 55000, 660000, 'Paid', 'Paypal'),
(4, '2026-07-11', 'Singapura', 'Lavender', 25, 65000, 1625000, 'Paid', 'Bank Transfer'),
(5, '2026-07-12', 'Jepang', 'Teatree', 18, 75000, 1350000, 'Paid', 'Transfer'),
(6, '2026-07-13', 'Australia', 'Eucalyptus', 30, 55000, 1650000, 'Paid', 'Bank Transfer'),
(7, '2026-07-14', 'Belanda', 'Lavender', 22, 65000, 1430000, 'Paid', 'Transfer'),
(8, '2026-07-15', 'Singapura', 'Teatree', 10, 75000, 750000, 'Paid', 'Paypal'),
(9, '2026-07-16', 'Jepang', 'Eucalyptus', 15, 55000, 825000, 'Paid', 'Bank Transfer'),
(10, '2026-07-17', 'Australia', 'Lavender', 28, 65000, 1820000, 'Paid', 'Transfer'),
(11, '2026-07-18', 'Belanda', 'Teatree', 14, 75000, 1050000, 'Paid', 'Bank Transfer'),
(12, '2026-07-19', 'Singapura', 'Eucalyptus', 20, 55000, 1100000, 'Paid', 'Paypal'),
(13, '2026-07-20', 'Jepang', 'Lavender', 17, 65000, 1105000, 'Paid', 'Bank Transfer'),
(14, '2026-07-21', 'Australia', 'Teatree', 23, 75000, 1725000, 'Paid', 'Transfer'),
(15, '2026-07-22', 'Belanda', 'Eucalyptus', 19, 55000, 1045000, 'Paid', 'Bank Transfer'),
(16, '2026-07-23', 'Singapura', 'Lavender', 11, 65000, 715000, 'Paid', 'Paypal'),
(17, '2026-07-24', 'Jepang', 'Teatree', 26, 75000, 1950000, 'Paid', 'Bank Transfer'),
(18, '2026-07-25', 'Australia', 'Eucalyptus', 15, 55000, 825000, 'Paid', 'Transfer'),
(19, '2026-07-26', 'Belanda', 'Lavender', 30, 65000, 1950000, 'Paid', 'Bank Transfer'),
(20, '2026-07-27', 'Singapura', 'Teatree', 12, 75000, 900000, 'Paid', 'Paypal'),
(21, '2026-07-28', 'Jepang', 'Eucalyptus', 21, 55000, 1155000, 'Paid', 'Bank Transfer'),
(22, '2026-07-29', 'Australia', 'Lavender', 16, 65000, 1040000, 'Paid', 'Transfer'),
(23, '2026-07-30', 'Belanda', 'Teatree', 24, 75000, 1800000, 'Paid', 'Bank Transfer'),
(24, '2026-07-31', 'Singapura', 'Eucalyptus', 13, 55000, 715000, 'Paid', 'Paypal'),
(25, '2026-08-01', 'Jepang', 'Lavender', 18, 65000, 1170000, 'Paid', 'Bank Transfer'),
(26, '2026-08-02', 'Australia', 'Teatree', 22, 75000, 1650000, 'Paid', 'Transfer'),
(27, '2026-08-03', 'Belanda', 'Eucalyptus', 15, 55000, 825000, 'Paid', 'Bank Transfer'),
(28, '2026-08-04', 'Singapura', 'Lavender', 27, 65000, 1755000, 'Paid', 'Paypal'),
(29, '2026-08-05', 'Jepang', 'Teatree', 14, 75000, 1050000, 'Paid', 'Bank Transfer'),
(30, '2026-08-06', 'Australia', 'Eucalyptus', 19, 55000, 1045000, 'Paid', 'Transfer'),
(31, '2026-08-07', 'Belanda', 'Lavender', 20, 65000, 1300000, 'Paid', 'Bank Transfer'),
(32, '2026-08-08', 'Singapura', 'Teatree', 16, 75000, 1200000, 'Paid', 'Paypal'),
(33, '2026-08-09', 'Jepang', 'Eucalyptus', 25, 55000, 1375000, 'Paid', 'Bank Transfer'),
(34, '2026-08-10', 'Australia', 'Lavender', 11, 65000, 715000, 'Paid', 'Transfer'),
(35, '2026-08-11', 'Belanda', 'Teatree', 30, 75000, 2250000, 'Paid', 'Bank Transfer'),
(36, '2026-08-12', 'Singapura', 'Eucalyptus', 17, 55000, 935000, 'Paid', 'Paypal'),
(37, '2026-08-13', 'Jepang', 'Lavender', 23, 65000, 1495000, 'Paid', 'Bank Transfer'),
(38, '2026-08-14', 'Australia', 'Teatree', 13, 75000, 975000, 'Paid', 'Transfer'),
(39, '2026-08-15', 'Belanda', 'Eucalyptus', 21, 55000, 1155000, 'Paid', 'Bank Transfer'),
(40, '2026-08-16', 'Singapura', 'Lavender', 15, 65000, 975000, 'Paid', 'Paypal'),
(41, '2026-08-17', 'Jepang', 'Teatree', 24, 75000, 1800000, 'Paid', 'Bank Transfer'),
(42, '2026-08-18', 'Australia', 'Eucalyptus', 10, 55000, 550000, 'Paid', 'Transfer'),
(43, '2026-08-19', 'Belanda', 'Lavender', 26, 65000, 1690000, 'Paid', 'Bank Transfer'),
(44, '2026-08-20', 'Singapura', 'Teatree', 19, 75000, 1425000, 'Paid', 'Paypal'),
(45, '2026-08-21', 'Jepang', 'Eucalyptus', 12, 55000, 660000, 'Paid', 'Bank Transfer'),
(46, '2026-08-22', 'Australia', 'Lavender', 28, 65000, 1820000, 'Paid', 'Transfer'),
(47, '2026-08-23', 'Belanda', 'Teatree', 16, 75000, 1200000, 'Paid', 'Bank Transfer'),
(48, '2026-08-24', 'Singapura', 'Eucalyptus', 22, 55000, 1210000, 'Paid', 'Paypal'),
(49, '2026-08-25', 'Jepang', 'Lavender', 20, 65000, 1300000, 'Paid', 'Bank Transfer'),
(50, '2026-08-26', 'Australia', 'Teatree', 14, 75000, 1050000, 'Paid', 'Transfer'),
(51, '2026-08-27', 'Belanda', 'Eucalyptus', 18, 55000, 990000, 'Paid', 'Bank Transfer'),
(52, '2026-08-28', 'Singapura', 'Lavender', 25, 65000, 1625000, 'Paid', 'Paypal'),
(53, '2026-08-29', 'Jepang', 'Teatree', 11, 75000, 825000, 'Paid', 'Bank Transfer'),
(54, '2026-08-30', 'Australia', 'Eucalyptus', 29, 55000, 1595000, 'Paid', 'Transfer'),
(55, '2026-08-31', 'Belanda', 'Lavender', 17, 65000, 1105000, 'Paid', 'Bank Transfer'),
(56, '2026-09-01', 'Singapura', 'Teatree', 23, 75000, 1725000, 'Paid', 'Paypal'),
(57, '2026-09-02', 'Jepang', 'Eucalyptus', 19, 55000, 1045000, 'Paid', 'Bank Transfer'),
(58, '2026-09-03', 'Australia', 'Lavender', 21, 65000, 1365000, 'Paid', 'Transfer'),
(59, '2026-09-04', 'Belanda', 'Teatree', 15, 75000, 1125000, 'Paid', 'Bank Transfer'),
(60, '2026-09-05', 'Singapura', 'Eucalyptus', 27, 55000, 1485000, 'Paid', 'Paypal'),
(61, '2026-09-06', 'Jepang', 'Lavender', 12, 65000, 780000, 'Paid', 'Bank Transfer'),
(62, '2026-09-07', 'Australia', 'Teatree', 30, 75000, 2250000, 'Paid', 'Transfer'),
(63, '2026-09-08', 'Belanda', 'Eucalyptus', 14, 55000, 770000, 'Paid', 'Bank Transfer'),
(64, '2026-09-09', 'Singapura', 'Lavender', 18, 65000, 1170000, 'Paid', 'Paypal'),
(65, '2026-09-10', 'Jepang', 'Teatree', 20, 75000, 1500000, 'Paid', 'Bank Transfer'),
(66, '2026-09-11', 'Australia', 'Eucalyptus', 22, 55000, 1210000, 'Paid', 'Transfer'),
(67, '2026-09-12', 'Belanda', 'Lavender', 16, 65000, 1040000, 'Paid', 'Bank Transfer'),
(68, '2026-09-13', 'Singapura', 'Teatree', 25, 75000, 1875000, 'Paid', 'Paypal'),
(69, '2026-09-14', 'Jepang', 'Eucalyptus', 13, 55000, 715000, 'Paid', 'Bank Transfer'),
(70, '2026-09-15', 'Australia', 'Lavender', 19, 65000, 1235000, 'Paid', 'Transfer'),
(71, '2026-09-16', 'Belanda', 'Teatree', 28, 75000, 2100000, 'Paid', 'Bank Transfer'),
(72, '2026-09-17', 'Singapura', 'Eucalyptus', 10, 55000, 550000, 'Paid', 'Paypal'),
(73, '2026-09-18', 'Jepang', 'Lavender', 24, 65000, 1560000, 'Paid', 'Bank Transfer'),
(74, '2026-09-19', 'Australia', 'Teatree', 17, 75000, 1275000, 'Paid', 'Transfer'),
(75, '2026-09-20', 'Belanda', 'Eucalyptus', 23, 55000, 1265000, 'Paid', 'Bank Transfer'),
(76, '2026-09-21', 'Singapura', 'Lavender', 15, 65000, 975000, 'Paid', 'Paypal'),
(77, '2026-09-22', 'Jepang', 'Teatree', 21, 75000, 1575000, 'Paid', 'Bank Transfer'),
(78, '2026-09-23', 'Australia', 'Eucalyptus', 12, 55000, 660000, 'Paid', 'Transfer'),
(79, '2026-09-24', 'Belanda', 'Lavender', 29, 65000, 1885000, 'Paid', 'Bank Transfer'),
(80, '2026-09-25', 'Singapura', 'Teatree', 18, 75000, 1350000, 'Paid', 'Paypal'),
(81, '2026-09-26', 'Jepang', 'Eucalyptus', 26, 55000, 1430000, 'Paid', 'Bank Transfer'),
(82, '2026-09-27', 'Australia', 'Lavender', 14, 65000, 910000, 'Paid', 'Transfer'),
(83, '2026-09-28', 'Belanda', 'Teatree', 20, 75000, 1500000, 'Paid', 'Bank Transfer'),
(84, '2026-09-29', 'Singapura', 'Eucalyptus', 22, 55000, 1210000, 'Paid', 'Paypal'),
(85, '2026-09-30', 'Jepang', 'Lavender', 16, 65000, 1040000, 'Paid', 'Bank Transfer'),
(86, '2026-10-01', 'Australia', 'Teatree', 18, 75000, 1350000, 'Paid', 'Transfer'),
(87, '2026-10-02', 'Belanda', 'Eucalyptus', 25, 55000, 1375000, 'Paid', 'Bank Transfer'),
(88, '2026-10-03', 'Singapura', 'Lavender', 13, 65000, 845000, 'Paid', 'Paypal'),
(89, '2026-10-04', 'Jepang', 'Teatree', 21, 75000, 1575000, 'Paid', 'Bank Transfer'),
(90, '2026-10-05', 'Australia', 'Eucalyptus', 10, 55000, 550000, 'Paid', 'Transfer'),
(91, '2026-10-06', 'Belanda', 'Lavender', 27, 65000, 1755000, 'Paid', 'Bank Transfer'),
(92, '2026-10-07', 'Singapura', 'Teatree', 15, 75000, 1125000, 'Paid', 'Paypal'),
(93, '2026-10-08', 'Jepang', 'Eucalyptus', 29, 55000, 1595000, 'Paid', 'Bank Transfer'),
(94, '2026-10-09', 'Australia', 'Lavender', 12, 65000, 780000, 'Paid', 'Transfer'),
(95, '2026-10-10', 'Belanda', 'Teatree', 23, 75000, 1725000, 'Paid', 'Bank Transfer'),
(96, '2026-10-11', 'Singapura', 'Eucalyptus', 17, 55000, 935000, 'Paid', 'Paypal'),
(97, '2026-10-12', 'Jepang', 'Lavender', 19, 65000, 1235000, 'Paid', 'Bank Transfer'),
(98, '2026-10-13', 'Australia', 'Teatree', 24, 75000, 1800000, 'Paid', 'Transfer'),
(99, '2026-10-14', 'Belanda', 'Eucalyptus', 16, 55000, 880000, 'Paid', 'Bank Transfer'),
(100, '2026-10-15', 'Singapura', 'Lavender', 22, 65000, 1430000, 'Paid', 'Paypal'),
(101, '2026-10-16', 'Jepang', 'Teatree', 30, 75000, 2250000, 'Paid', 'Bank Transfer'),
(102, '2026-10-17', 'Australia', 'Eucalyptus', 14, 55000, 770000, 'Paid', 'Transfer'),
(103, '2026-10-18', 'Belanda', 'Lavender', 20, 65000, 1300000, 'Paid', 'Bank Transfer'),
(104, '2026-10-19', 'Singapura', 'Teatree', 11, 75000, 825000, 'Paid', 'Paypal'),
(105, '2026-10-20', 'Jepang', 'Eucalyptus', 25, 55000, 1375000, 'Paid', 'Bank Transfer'),
(106, '2026-10-21', 'Australia', 'Lavender', 18, 65000, 1170000, 'Paid', 'Transfer'),
(107, '2026-10-22', 'Belanda', 'Teatree', 15, 75000, 1125000, 'Paid', 'Bank Transfer'),
(108, '2026-10-23', 'Singapura', 'Eucalyptus', 27, 55000, 1485000, 'Paid', 'Paypal'),
(109, '2026-10-24', 'Jepang', 'Lavender', 13, 65000, 845000, 'Paid', 'Bank Transfer'),
(110, '2026-10-25', 'Australia', 'Teatree', 21, 75000, 1575000, 'Paid', 'Transfer'),
(111, '2026-10-26', 'Belanda', 'Eucalyptus', 19, 55000, 1045000, 'Paid', 'Bank Transfer'),
(112, '2026-10-27', 'Singapura', 'Lavender', 16, 65000, 1040000, 'Paid', 'Paypal'),
(113, '2026-10-28', 'Jepang', 'Teatree', 24, 75000, 1800000, 'Paid', 'Bank Transfer'),
(114, '2026-10-29', 'Australia', 'Eucalyptus', 12, 55000, 660000, 'Paid', 'Transfer'),
(115, '2026-10-30', 'Belanda', 'Lavender', 29, 65000, 1885000, 'Paid', 'Bank Transfer'),
(116, '2026-10-31', 'Singapura', 'Teatree', 10, 75000, 750000, 'Paid', 'Paypal'),
(117, '2026-11-01', 'Jepang', 'Eucalyptus', 22, 55000, 1210000, 'Paid', 'Bank Transfer'),
(118, '2026-11-02', 'Australia', 'Lavender', 15, 65000, 975000, 'Paid', 'Transfer'),
(119, '2026-11-03', 'Belanda', 'Teatree', 26, 75000, 1950000, 'Paid', 'Bank Transfer'),
(120, '2026-11-04', 'Singapura', 'Eucalyptus', 18, 55000, 990000, 'Paid', 'Paypal'),
(121, '2026-11-05', 'Jepang', 'Lavender', 20, 65000, 1300000, 'Paid', 'Bank Transfer'),
(122, '2026-11-06', 'Australia', 'Teatree', 14, 75000, 1050000, 'Paid', 'Transfer'),
(123, '2026-11-07', 'Belanda', 'Eucalyptus', 23, 55000, 1265000, 'Paid', 'Bank Transfer'),
(124, '2026-11-08', 'Singapura', 'Lavender', 11, 65000, 715000, 'Paid', 'Paypal'),
(125, '2026-11-09', 'Jepang', 'Teatree', 30, 75000, 2250000, 'Paid', 'Bank Transfer'),
(126, '2026-11-10', 'Australia', 'Eucalyptus', 17, 55000, 935000, 'Paid', 'Transfer'),
(127, '2026-11-11', 'Belanda', 'Lavender', 25, 65000, 1625000, 'Paid', 'Bank Transfer'),
(128, '2026-11-12', 'Singapura', 'Teatree', 13, 75000, 975000, 'Paid', 'Paypal'),
(129, '2026-11-13', 'Jepang', 'Eucalyptus', 21, 55000, 1155000, 'Paid', 'Bank Transfer'),
(130, '2026-11-14', 'Australia', 'Lavender', 19, 65000, 1235000, 'Paid', 'Transfer'),
(131, '2026-11-15', 'Belanda', 'Teatree', 12, 75000, 900000, 'Paid', 'Bank Transfer'),
(132, '2026-11-16', 'Singapura', 'Eucalyptus', 28, 55000, 1540000, 'Paid', 'Paypal'),
(133, '2026-11-17', 'Jepang', 'Lavender', 15, 65000, 975000, 'Paid', 'Bank Transfer'),
(134, '2026-11-18', 'Australia', 'Teatree', 24, 75000, 1800000, 'Paid', 'Transfer'),
(135, '2026-11-19', 'Belanda', 'Eucalyptus', 10, 55000, 550000, 'Paid', 'Bank Transfer'),
(136, '2026-11-20', 'Singapura', 'Lavender', 22, 65000, 1430000, 'Paid', 'Paypal'),
(137, '2026-11-21', 'Jepang', 'Teatree', 16, 75000, 1200000, 'Paid', 'Bank Transfer'),
(138, '2026-11-22', 'Australia', 'Eucalyptus', 30, 55000, 1650000, 'Paid', 'Transfer'),
(139, '2026-11-23', 'Belanda', 'Lavender', 18, 65000, 1170000, 'Paid', 'Bank Transfer'),
(140, '2026-11-24', 'Singapura', 'Teatree', 20, 75000, 1500000, 'Paid', 'Paypal'),
(141, '2026-11-25', 'Jepang', 'Eucalyptus', 13, 55000, 715000, 'Paid', 'Bank Transfer'),
(142, '2026-11-26', 'Australia', 'Lavender', 27, 65000, 1755000, 'Paid', 'Transfer'),
(143, '2026-11-27', 'Belanda', 'Teatree', 15, 75000, 1125000, 'Paid', 'Bank Transfer'),
(144, '2026-11-28', 'Singapura', 'Eucalyptus', 25, 55000, 1375000, 'Paid', 'Paypal'),
(145, '2026-11-29', 'Jepang', 'Lavender', 19, 65000, 1235000, 'Paid', 'Bank Transfer'),
(146, '2026-11-30', 'Australia', 'Teatree', 11, 75000, 825000, 'Paid', 'Transfer'),
(147, '2026-12-01', 'Belanda', 'Eucalyptus', 23, 55000, 1265000, 'Paid', 'Bank Transfer'),
(148, '2026-12-02', 'Singapura', 'Lavender', 16, 65000, 1040000, 'Paid', 'Paypal'),
(149, '2026-12-03', 'Jepang', 'Teatree', 28, 75000, 2100000, 'Paid', 'Bank Transfer'),
(150, '2026-12-04', 'Australia', 'Eucalyptus', 12, 55000, 660000, 'Paid', 'Transfer'),
(151, '2026-12-05', 'Belanda', 'Lavender', 30, 65000, 1950000, 'Paid', 'Bank Transfer'),
(152, '2026-12-06', 'Singapura', 'Teatree', 17, 75000, 1275000, 'Paid', 'Paypal'),
(153, '2026-12-07', 'Jepang', 'Eucalyptus', 21, 55000, 1155000, 'Paid', 'Bank Transfer'),
(154, '2026-12-08', 'Australia', 'Lavender', 14, 65000, 910000, 'Paid', 'Transfer'),
(155, '2026-12-09', 'Belanda', 'Teatree', 25, 75000, 1875000, 'Paid', 'Bank Transfer'),
(156, '2026-12-10', 'Singapura', 'Eucalyptus', 19, 55000, 1045000, 'Paid', 'Paypal'),
(157, '2026-12-11', 'Jepang', 'Lavender', 22, 65000, 1430000, 'Paid', 'Bank Transfer'),
(158, '2026-12-12', 'Australia', 'Teatree', 13, 75000, 975000, 'Paid', 'Transfer'),
(159, '2026-12-13', 'Belanda', 'Eucalyptus', 29, 55000, 1595000, 'Paid', 'Bank Transfer'),
(160, '2026-12-14', 'Singapura', 'Lavender', 10, 65000, 650000, 'Paid', 'Paypal'),
(161, '2026-12-15', 'Jepang', 'Teatree', 24, 75000, 1800000, 'Paid', 'Bank Transfer'),
(162, '2026-12-16', 'Australia', 'Eucalyptus', 18, 55000, 990000, 'Paid', 'Transfer'),
(163, '2026-12-17', 'Belanda', 'Lavender', 26, 65000, 1690000, 'Paid', 'Bank Transfer'),
(164, '2026-12-18', 'Singapura', 'Teatree', 15, 75000, 1125000, 'Paid', 'Paypal'),
(165, '2026-12-19', 'Jepang', 'Eucalyptus', 30, 55000, 1650000, 'Paid', 'Bank Transfer'),
(166, '2026-12-20', 'Australia', 'Lavender', 11, 65000, 715000, 'Paid', 'Transfer'),
(167, '2026-12-21', 'Belanda', 'Teatree', 23, 75000, 1725000, 'Paid', 'Bank Transfer'),
(168, '2026-12-22', 'Singapura', 'Eucalyptus', 16, 55000, 880000, 'Paid', 'Paypal'),
(169, '2026-12-23', 'Jepang', 'Lavender', 28, 65000, 1820000, 'Paid', 'Bank Transfer'),
(170, '2026-12-24', 'Australia', 'Teatree', 12, 75000, 900000, 'Paid', 'Transfer'),
(171, '2026-12-25', 'Belanda', 'Eucalyptus', 20, 55000, 1100000, 'Paid', 'Bank Transfer'),
(172, '2026-12-26', 'Singapura', 'Lavender', 14, 65000, 910000, 'Paid', 'Paypal'),
(173, '2026-12-27', 'Jepang', 'Teatree', 27, 75000, 2025000, 'Paid', 'Bank Transfer'),
(174, '2026-12-28', 'Australia', 'Eucalyptus', 25, 55000, 1375000, 'Paid', 'Transfer'),
(175, '2026-12-29', 'Belanda', 'Lavender', 18, 65000, 1170000, 'Paid', 'Bank Transfer'),
(176, '2026-12-30', 'Singapura', 'Teatree', 22, 75000, 1650000, 'Paid', 'Paypal'),
(177, '2026-12-31', 'Jepang', 'Eucalyptus', 15, 55000, 825000, 'Paid', 'Bank Transfer');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pegawai') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Alodia', 'admin', 'admin', 'admin', '2026-01-06 11:38:41'),
(2, 'Alodia', 'pegawai', 'pegawai', 'pegawai', '2026-01-07 07:31:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
