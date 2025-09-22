-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2024 at 12:50 PM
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
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `apptID` int(11) NOT NULL,
  `patient_name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `mobile` varchar(30) NOT NULL,
  `docName` varchar(50) NOT NULL,
  `hospital` varchar(50) NOT NULL,
  `apptDate` date NOT NULL,
  `apptTime` time NOT NULL,
  `apptReason` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`apptID`, `patient_name`, `age`, `mobile`, `docName`, `hospital`, `apptDate`, `apptTime`, `apptReason`) VALUES
(8, 'Supun', 23, '0112245686', 'Manilka Sumanathilaka', 'Asiri Hospital', '2024-05-14', '15:37:00', 'Vomatic'),
(9, 'Madushika', 32, '0712115736', 'Gotabaya Jayasinghe', 'Lanka Hospital', '2024-05-20', '17:43:00', ''),
(11, 'Dayawantha', 53, '0710996236', 'Surani Ranasuriya', 'Ninewells Hospital', '2024-04-23', '16:46:00', ''),
(12, 'Sahan', 33, '0718577263', 'Surani Ranasuriya', 'Asiri Hospital', '2024-05-29', '16:00:00', 'Canser'),
(13, 'Dilki', 22, '0112345686', 'Surani Ranasuriya', 'Asiri Hospital', '2024-05-30', '16:56:00', 'Vomatic');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`apptID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `apptID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
