-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2024 at 12:51 PM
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
-- Table structure for table `workout_plan_form`
--

CREATE TABLE `workout_plan_form` (
  `workoutplanID` int(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` int(15) NOT NULL,
  `gender` varchar(15) NOT NULL,
  `weight` int(10) NOT NULL,
  `email` varchar(60) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `medical` int(200) DEFAULT NULL,
  `surgeries` varchar(15) NOT NULL,
  `weight_gain_or_loss` varchar(10) NOT NULL,
  `percentage_of_weight` int(10) NOT NULL,
  `timeframe` varchar(15) NOT NULL,
  `frequency` varchar(15) NOT NULL,
  `duration` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout_plan_form`
--

INSERT INTO `workout_plan_form` (`workoutplanID`, `name`, `age`, `gender`, `weight`, `email`, `phone`, `medical`, `surgeries`, `weight_gain_or_loss`, `percentage_of_weight`, `timeframe`, `frequency`, `duration`) VALUES
(1, 'kamala', 34, 'Female', 56, 'ha@gmail.com', '1234567890', 0, 'Yes', 'Weight los', 20, 'Within 2 weeks', '3-4 time per we', '1 hour'),
(4, 'haafila', 45, 'Female', 74, 'ummusalmahasmy@gmail.com', '4411', 0, 'Yes', 'Weight los', 13, '', 'Daily', '1 hour'),
(6, 'dala', 34, 'Female', 74, 'it23190870@my.sliit.lk', '1234567890', 0, 'Yes', 'Weight gai', 21, '', '1-2 time per we', '2 hours or more'),
(7, 'haafilamazeer', 20, 'Female', 58, 'haafi@gmail.com', '0773765122', 0, 'Yes', 'Weight los', 13, 'Above 1 month', '3-4 time per we', '30 minutes'),
(8, 'john', 20, 'male', 58, 'haafi@gmail.com', '0773765122', 0, 'Yes', 'Weight los', 13, 'Above 1 month', '3-4 time per we', '30 minutes');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `workout_plan_form`
--
ALTER TABLE `workout_plan_form`
  ADD PRIMARY KEY (`workoutplanID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `workout_plan_form`
--
ALTER TABLE `workout_plan_form`
  MODIFY `workoutplanID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
