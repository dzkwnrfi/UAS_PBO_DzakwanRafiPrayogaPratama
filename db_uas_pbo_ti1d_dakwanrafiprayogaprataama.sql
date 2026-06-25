-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 25, 2026 at 06:33 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas_pbo_ti1d_dakwanrafiprayogaprataama`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_mahasiswa`
--

CREATE TABLE `tabel_mahasiswa` (
  `id_mahasiswa` int NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `nim` varchar(15) NOT NULL,
  `semester` int NOT NULL,
  `tarif_ukt_nominal` decimal(10,2) NOT NULL,
  `jenis_pembayaran` enum('Mandiri','Bidikmisi','prestasi') NOT NULL,
  `golongan_ukt` varchar(10) DEFAULT NULL,
  `nama_wali` varchar(100) DEFAULT NULL,
  `nomor_kip_kuliah` varchar(30) DEFAULT NULL,
  `dana_aku_subsidi` decimal(10,2) DEFAULT NULL,
  `nama_instansi_beasiswa` varchar(100) DEFAULT NULL,
  `minimal_ipk_syarat` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_mahasiswa`
--

INSERT INTO `tabel_mahasiswa` (`id_mahasiswa`, `nama_mahasiswa`, `nim`, `semester`, `tarif_ukt_nominal`, `jenis_pembayaran`, `golongan_ukt`, `nama_wali`, `nomor_kip_kuliah`, `dana_aku_subsidi`, `nama_instansi_beasiswa`, `minimal_ipk_syarat`) VALUES
(1, 'Ahmad Fauzi', '250202101', 2, '4500000.00', 'Mandiri', 'Golongan 3', 'Budi Santoso', NULL, NULL, NULL, NULL),
(2, 'Siti Aminah', '250202102', 2, '5500000.00', 'Mandiri', 'Golongan 4', 'Rahmat Hidayat', NULL, NULL, NULL, NULL),
(3, 'Dzakwan Rafi', '250202103', 2, '4500000.00', 'Mandiri', 'Golongan 3', 'Pratama Siswanto', NULL, NULL, NULL, NULL),
(4, 'Budi Wijaya', '250202104', 4, '6000000.00', 'Mandiri', 'Golongan 5', 'Hendra Wijaya', NULL, NULL, NULL, NULL),
(5, 'Citra Lestari', '250202105', 4, '3000000.00', 'Mandiri', 'Golongan 2', 'Joko Lestari', NULL, NULL, NULL, NULL),
(6, 'Dimas Saputra', '250202106', 6, '5500000.00', 'Mandiri', 'Golongan 4', 'Agus Saputra', NULL, NULL, NULL, NULL),
(7, 'Eka Putri', '250202107', 6, '4500000.00', 'Mandiri', 'Golongan 3', 'Supardi', NULL, NULL, NULL, NULL),
(8, 'Fajar Ramadhan', '250202108', 2, '0.00', 'Bidikmisi', NULL, 'Andi Sukmono', 'KIP-2025-001', '2400000.00', NULL, NULL),
(9, 'Gita Permata', '250202109', 2, '0.00', 'Bidikmisi', NULL, 'Eko Permata', 'KIP-2025-002', '2400000.00', NULL, NULL),
(10, 'Hadi Sulistyo', '250202110', 4, '0.00', 'Bidikmisi', NULL, 'Mulyono', 'KIP-2024-045', '2400000.00', NULL, NULL),
(11, 'Indah Sari', '250202111', 4, '0.00', 'Bidikmisi', NULL, 'Suryono', 'KIP-2024-046', '2400000.00', NULL, NULL),
(12, 'Joko Susilo', '250202112', 6, '0.00', 'Bidikmisi', NULL, 'Siswanto', 'KIP-2023-089', '2400000.00', NULL, NULL),
(13, 'Kurniawan', '250202113', 6, '0.00', 'Bidikmisi', NULL, 'Wawan Kurnia', 'KIP-2023-090', '2400000.00', NULL, NULL),
(14, 'Larasati', '250202114', 2, '1500000.00', 'prestasi', 'Golongan 1', 'Bambang', NULL, NULL, 'Djarum Foundation', '3.50'),
(15, 'Muhammad Rizky', '250202115', 2, '2000000.00', 'prestasi', 'Golongan 2', 'Anwar Rizky', NULL, NULL, 'Beasiswa Unggulan Kemendikbud', '3.75'),
(16, 'Nadia Utami', '250202116', 4, '1500000.00', 'prestasi', 'Golongan 1', 'Edi Utami', NULL, NULL, 'Yayasan Toyota Astra', '3.30'),
(17, 'Oki Pratama', '250202117', 4, '0.00', 'prestasi', NULL, 'Sutrisno', NULL, NULL, 'Beasiswa Full Pemprov', '3.60'),
(18, 'Putri Rahayu', '250202118', 6, '2000000.00', 'prestasi', 'Golongan 2', 'Heri Rahayu', NULL, NULL, 'Bank Indonesia', '3.50'),
(19, 'Rian Hidayat', '250202119', 6, '1500000.00', 'prestasi', 'Golongan 1', 'Dedi Hidayat', NULL, NULL, 'Djarum Foundation', '3.50'),
(20, 'Sinta Dewi', '250202120', 2, '2000000.00', 'prestasi', 'Golongan 2', 'Wibowo', NULL, NULL, 'Karya Salemba Empat', '3.40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_mahasiswa`
--
ALTER TABLE `tabel_mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_mahasiswa`
--
ALTER TABLE `tabel_mahasiswa`
  MODIFY `id_mahasiswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
