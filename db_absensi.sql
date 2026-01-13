-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2026 at 09:27 AM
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
-- Database: `db_absensi`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `nisn` varchar(50) NOT NULL,
  `jam` time NOT NULL,
  `status` enum('Hadir','Terlambat','Izin') NOT NULL DEFAULT 'Hadir',
  `tanggal` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `nisn`, `jam`, `status`, `tanggal`) VALUES
(2, '00123', '13:01:59', 'Hadir', '2026-01-13'),
(4, '00124', '13:23:46', 'Hadir', '2026-01-13'),
(5, '00125', '13:59:18', 'Hadir', '2026-01-13'),
(6, '00126', '15:05:52', 'Hadir', '2026-01-13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nisn` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nisn`, `nama`, `password`, `role`) VALUES
(7, 'admin', 'Administrator SMK', '$2y$10$CnWEUJG2i29.9kHpVtbSF.YQ1NTdb3C0b73XHWQjiTGiC/MtCQgGW', 'admin'),
(8, '00123', 'Theresia', '$2y$10$9LAB1xhIt2CkNwGz98W2gePOOKLcujuRd.cZBkT6Wtns8IzrXwIWi', 'siswa'),
(10, '00125', 'Amel', '$2y$10$nIBXNz4IbT68DNW7kKkb1O25TSBr4/Oxq9KF9iW3XDUbk2he7/3Se', 'siswa'),
(11, '00124', 'Delya', '$2y$10$T7F1aUF0yI6iENgfZOmBSuq/QlJj5USJdrzpiWs4qtp0Ji/ahKpaG', 'siswa'),
(12, '00126', 'Agus', '$2y$10$7/OBg.2VeqkBSSxDj5tV/O.QYzznI5er5URvke6nbFvjnuyynlFIW', 'siswa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_absensi_users` (`nisn`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nisn` (`nisn`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `fk_absensi_users` FOREIGN KEY (`nisn`) REFERENCES `users` (`nisn`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
