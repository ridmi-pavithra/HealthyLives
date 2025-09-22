-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2024 at 04:44 AM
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
-- Database: `healthylives`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `userID` int(10) NOT NULL,
  `username` varchar(50) NOT NULL,
  `fullname` varchar(60) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `DoB` date DEFAULT NULL,
  `bio` varchar(1000) NOT NULL,
  `height` int(10) DEFAULT NULL,
  `bmi` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`userID`, `username`, `fullname`, `email`, `password`, `gender`, `DoB`, `bio`, `height`, `bmi`) VALUES
(1012, 'Admin', 'Healthy Lives', 'admin@gmail.com', '$2y$10$ZyE3MKjCvBr.WPGuVnTM7uHVj38bNtma/Th5tBFXCrc25e8RssbB6', '', NULL, '', NULL, NULL),
(1013, 'Salma', 'Ummu Salma Hasmy', 'ummusalmahasmy@gmail.com', '$2y$10$.cUsMi5XvjhLP3VoXJAyEOu/XxM.rRBQcb1CszB/djlznyb0l6OzW', '', NULL, '', NULL, NULL),
(1014, 'Ann', 'Ann Heather', 'ha@gmail.com', '$2y$10$xD/UP36U.agCbNi5ro5iR.vCxeNKHToC.P6mDvTzGUE/UiWaJUxpi', '', NULL, '', NULL, NULL),
(1015, 'Kate', 'Kate Mary', 'kate@gmail.com', '$2y$10$nABnX11Us3NNfgYD8hl.D.XRgNKfcUP3qiqbgazhmhVOuX10EXlAe', '', NULL, '', NULL, NULL),
(1016, 'Saman23', 'Saman Sanka', 's@hotmail.com', '$2y$10$BqNDDf3qHByq5bVaFeqD7.QS/gXEqUbasLG4GmxNl6RiTq.zdrmfS', '', NULL, '', NULL, NULL),
(1017, 'Arman333', 'ArmanAkarman', 'aaa@hotmail.com', '$2y$10$Ov.G20mQydH3PuHM/xt4memGH0aBrkLvIKUByreI62MSfn5BbnycW', '', NULL, '', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `userID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1018;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
