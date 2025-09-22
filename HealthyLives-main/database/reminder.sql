-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2024 at 05:12 AM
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
-- Table structure for table `reminder`
--

CREATE TABLE `reminder` (
  `RemID` int(11) NOT NULL,
  `rem_title` varchar(250) DEFAULT NULL,
  `rem_date` date DEFAULT NULL,
  `rem_time` time NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reminder`
--

INSERT INTO `reminder` (`RemID`, `rem_title`, `rem_date`, `rem_time`, `username`) VALUES
(3014, 'Drink Medicine', '2024-05-02', '06:00:00', 'Salma'),
(3015, 'IWT assignment II deadline', '2024-05-07', '07:00:00', 'Salma'),
(3016, 'Drink Medicine', '2024-05-08', '22:30:00', 'Salma'),
(3017, 'BP test', '2024-05-23', '12:40:00', 'Salma'),
(3019, 'Eye test', '2024-04-11', '08:00:00', 'Ann'),
(3020, 'doctor appointment', '2024-05-09', '17:30:00', 'Ann');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reminder`
--
ALTER TABLE `reminder`
  ADD PRIMARY KEY (`RemID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reminder`
--
ALTER TABLE `reminder`
  MODIFY `RemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3021;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
