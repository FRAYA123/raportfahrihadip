-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 05:05 AM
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
-- Database: `db_fahriuser`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi_fahri`
--

CREATE TABLE `absensi_fahri` (
  `id_absensi` int(11) NOT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `sakit` int(11) DEFAULT 0,
  `izin` int(11) DEFAULT 0,
  `alfa` int(11) DEFAULT 0,
  `semester` varchar(10) DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi_fahri`
--

INSERT INTO `absensi_fahri` (`id_absensi`, `nis`, `sakit`, `izin`, `alfa`, `semester`, `tahun_ajaran`) VALUES
(1, '10243300', 10, 0, 0, '2', '2024');

-- --------------------------------------------------------

--
-- Table structure for table `mapel_fahri`
--

CREATE TABLE `mapel_fahri` (
  `id_mapel` int(11) NOT NULL,
  `nama_mapel` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel_fahri`
--

INSERT INTO `mapel_fahri` (`id_mapel`, `nama_mapel`) VALUES
(1, 'Matematika'),
(2, 'Bahasa Indonesia'),
(3, 'Pemrograman'),
(4, 'Basis Data');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_fahri`
--

CREATE TABLE `nilai_fahri` (
  `id_nilai` varchar(11) NOT NULL,
  `nis` varchar(8) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `nilai_tugas` int(11) NOT NULL,
  `nilai_uts` int(11) NOT NULL,
  `nilai_uas` int(11) NOT NULL,
  `nilai_akhir` int(11) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `semester` int(11) NOT NULL,
  `tahun_ajaran` int(11) NOT NULL,
  `sakit` int(11) DEFAULT 0,
  `izin` int(11) DEFAULT 0,
  `alfa` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_fahri`
--

INSERT INTO `nilai_fahri` (`id_nilai`, `nis`, `id_mapel`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `nilai_akhir`, `deskripsi`, `semester`, `tahun_ajaran`, `sakit`, `izin`, `alfa`) VALUES
('NP001', '10243300', 4, 70, 60, 90, 73, 'Tidak Lulus / Remedial', 1, 2024, 0, 0, 0),
('NP002', '10243300', 1, 90, 90, 90, 90, 'Lulus / Tidak Remedial', 1, 2024, 0, 0, 0),
('NP003', '10243301', 2, 90, 90, 90, 90, 'Lulus / Tidak Remedial', 2, 2025, 0, 0, 0),
('NP004', '10243302', 4, 80, 70, 80, 77, 'Lulus / Tidak Remedial', 2, 2027, 0, 0, 0),
('NP005', '10243304', 2, 90, 80, 80, 83, 'Lulus / Tidak Remedial', 2, 2027, 0, 0, 0),
('NP006', '10243304', 1, 90, 80, 70, 80, 'Lulus / Tidak Remedial', 1, 2024, 0, 0, 0),
('NP007', '10243304', 3, 90, 98, 90, 93, 'Lulus / Tidak Remedial', 1, 2024, 0, 0, 0),
('NP008', '10243302', 4, 90, 90, 89, 90, 'Lulus / Tidak Remedial', 1, 2024, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `siswa_fahri`
--

CREATE TABLE `siswa_fahri` (
  `nis` varchar(8) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `kelas` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa_fahri`
--

INSERT INTO `siswa_fahri` (`nis`, `nama_siswa`, `kelas`) VALUES
('10243300', 'Aditya', 'XI RPL'),
('10243301', 'Budi', 'XI RPL'),
('10243302', 'Citra', 'XI RPL'),
('10243304', 'Dimas', 'XI RPL');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi_fahri`
--
ALTER TABLE `absensi_fahri`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `nis` (`nis`);

--
-- Indexes for table `mapel_fahri`
--
ALTER TABLE `mapel_fahri`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indexes for table `nilai_fahri`
--
ALTER TABLE `nilai_fahri`
  ADD PRIMARY KEY (`id_nilai`),
  ADD KEY `fk_nilai_siswa` (`nis`),
  ADD KEY `fk_nilai_mapel` (`id_mapel`);

--
-- Indexes for table `siswa_fahri`
--
ALTER TABLE `siswa_fahri`
  ADD PRIMARY KEY (`nis`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi_fahri`
--
ALTER TABLE `absensi_fahri`
  MODIFY `id_absensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mapel_fahri`
--
ALTER TABLE `mapel_fahri`
  MODIFY `id_mapel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi_fahri`
--
ALTER TABLE `absensi_fahri`
  ADD CONSTRAINT `absensi_fahri_ibfk_1` FOREIGN KEY (`nis`) REFERENCES `siswa_fahri` (`nis`) ON DELETE CASCADE;

--
-- Constraints for table `nilai_fahri`
--
ALTER TABLE `nilai_fahri`
  ADD CONSTRAINT `fk_nilai_mapel` FOREIGN KEY (`id_mapel`) REFERENCES `mapel_fahri` (`id_mapel`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_nilai_siswa` FOREIGN KEY (`nis`) REFERENCES `siswa_fahri` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
