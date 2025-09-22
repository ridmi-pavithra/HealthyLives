-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2024 at 05:18 AM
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
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payID` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `paying_for` varchar(50) DEFAULT NULL,
  `pay_amount` int(11) DEFAULT NULL,
  `email` varchar(60) NOT NULL,
  `paymentDateTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payID`, `name`, `paying_for`, `pay_amount`, `email`, `paymentDateTime`) VALUES
(33, 'Salma', 'Donation', 1500, 'mashle@gmail.com', '2024-05-06 04:47:09'),
(34, 'S H Levi', 'Donation', 15500, 'levi@gmail.com', '2024-05-06 04:50:29'),
(35, 'Ann', 'Health Checkup Package', 12950, 'ann@gmail.com', '2024-05-06 05:13:45'),
(36, 'Ann', 'Health Checkup Package', 24750, 'ha@gmail.com', '2024-05-06 05:14:13'),
(37, 'Ann', 'Donation', 1000, 'joe@hotmail.com', '2024-05-06 05:14:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
