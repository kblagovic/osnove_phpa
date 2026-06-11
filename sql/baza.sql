-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 11, 2026 at 09:18 PM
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
-- Database: `osnove_phpa`
--

-- --------------------------------------------------------

--
-- Table structure for table `korisnici_sportoprema`
--

CREATE TABLE `korisnici_sportoprema` (
  `id` int(11) NOT NULL,
  `ime` varchar(50) NOT NULL,
  `prezime` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `k_ime` varchar(50) NOT NULL,
  `lozinka` varchar(255) NOT NULL,
  `uloga` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Dumping data for table `korisnici_sportoprema`
--

INSERT INTO `korisnici_sportoprema` (`id`, `ime`, `prezime`, `email`, `k_ime`, `lozinka`, `uloga`) VALUES
(1, 'Admin', 'Admin', 'admin@trgovinasport.com', 'admin', '$2y$10$vJ6m2Dn85ITDVCjL3BSBoOTmMRYmLfFhKSatGqu3oNJybi7RMkILC', 'admin'),
(2, 'Test', 'Tester', 'tester@gmail.com', 'tester', '$2y$10$DXPh2bkKwzshfmikD6U8.Oe/E1zsWZ0jee7M1B2LiZ9nM/s2JylaW', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `proizvodi_sportoprema`
--

CREATE TABLE `proizvodi_sportoprema` (
  `id` int(11) NOT NULL,
  `proizvod` varchar(100) NOT NULL,
  `opis` text DEFAULT NULL,
  `kolicina` int(11) NOT NULL DEFAULT 0,
  `cijena` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Dumping data for table `proizvodi_sportoprema`
--

INSERT INTO `proizvodi_sportoprema` (`id`, `proizvod`, `opis`, `kolicina`, `cijena`) VALUES
(1, 'Adidas čarape', 'Čarape veličine 43-46, jedan par', 10, 9.99),
(3, 'Puma trenerka', 'Trenerka veličine XL', 4, 19.99);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `korisnici_sportoprema`
--
ALTER TABLE `korisnici_sportoprema`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `k_ime` (`k_ime`);

--
-- Indexes for table `proizvodi_sportoprema`
--
ALTER TABLE `proizvodi_sportoprema`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `korisnici_sportoprema`
--
ALTER TABLE `korisnici_sportoprema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `proizvodi_sportoprema`
--
ALTER TABLE `proizvodi_sportoprema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
