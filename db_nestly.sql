-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2026 at 08:33 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_nestly`
--

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id` int NOT NULL,
  `kode_kamar` varchar(10) NOT NULL,
  `tipe_kamar` varchar(20) NOT NULL,
  `harga` int NOT NULL,
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id`, `kode_kamar`, `tipe_kamar`, `harga`, `status`) VALUES
(1, 'K001', 'Standard', 850000, 'Terisi'),
(2, 'K002', 'VIP', 1500000, 'Terisi'),
(3, 'K003', 'Standard', 850000, 'Terisi'),
(4, 'K004', 'Deluxe', 1150000, 'Terisi'),
(5, 'K005', 'VIP', 1500000, 'Terisi'),
(6, 'K006', 'Standard', 850000, 'Terisi'),
(7, 'K007', 'Deluxe', 1150000, 'Terisi'),
(8, 'K008', 'VIP', 1500000, 'Terisi'),
(9, 'K009', 'Standard', 850000, 'Kosong'),
(10, 'K010', 'Deluxe', 1150000, 'Kosong');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int NOT NULL,
  `kode_pembayaran` varchar(10) NOT NULL,
  `penghuni_id` int NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `kode_pembayaran`, `penghuni_id`, `bulan`, `jumlah`, `tanggal_bayar`, `status`) VALUES
(1, 'TRX001', 1, 'Desember 2026', 850000, '2026-12-02', 'Lunas'),
(2, 'TRX002', 2, 'Desember 2026', 1500000, '2026-12-03', 'Lunas'),
(3, 'TRX003', 3, 'Desember 2026', 850000, '2026-12-05', 'Lunas'),
(4, 'TRX004', 4, 'Desember 2026', 1150000, '2026-12-06', 'Lunas'),
(5, 'TRX005', 5, 'Desember 2026', 1500000, '2026-12-08', 'Lunas'),
(6, 'TRX006', 6, 'Desember 2026', 850000, '2026-12-10', 'Belum Lunas'),
(7, 'TRX007', 7, 'Desember 2026', 1150000, '2026-12-11', 'Lunas'),
(8, 'TRX008', 8, 'Desember 2026', 1500000, '2026-12-12', 'Belum Lunas'),
(9, 'TRX009', 9, 'Desember 2026', 850000, '2026-12-14', 'Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `penghuni`
--

CREATE TABLE `penghuni` (
  `id` int NOT NULL,
  `kode_penghuni` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `kamar_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penghuni`
--

INSERT INTO `penghuni` (`id`, `kode_penghuni`, `nama`, `no_hp`, `kamar_id`) VALUES
(1, 'P001', 'Chika', '081234567890', 1),
(2, 'P002', 'Yoza', '081298765432', 2),
(3, 'P003', 'Belang', '082233445566', 3),
(4, 'P004', 'Chiko', '083344556677', 4),
(5, 'P005', 'Diva', '085211223344', 5),
(6, 'P006', 'Rizky Pratama', '081366778899', 6),
(7, 'P007', 'Nadia Putri', '082199887766', 7),
(8, 'P008', 'Dimas Saputra', '085344556611', 8),
(9, 'P009', 'wiskas', '0812', 1),
(12, 'P012', 'mocha', '08933', 10),
(13, 'P013', 'lepoy', '0832', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pembayaran_penghuni` (`penghuni_id`);

--
-- Indexes for table `penghuni`
--
ALTER TABLE `penghuni`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_penghuni_kamar` (`kamar_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penghuni`
--
ALTER TABLE `penghuni`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_penghuni` FOREIGN KEY (`penghuni_id`) REFERENCES `penghuni` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `penghuni`
--
ALTER TABLE `penghuni`
  ADD CONSTRAINT `fk_penghuni_kamar` FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
