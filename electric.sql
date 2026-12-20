-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 09:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `electric`
--

-- --------------------------------------------------------

--
-- Table structure for table `charging_station`
--

CREATE TABLE `charging_station` (
  `Station_name` varchar(20) DEFAULT NULL,
  `Station_Location` varchar(20) DEFAULT NULL,
  `City` varchar(20) DEFAULT NULL,
  `Connector_type` varchar(20) DEFAULT NULL,
  `Power` int(20) DEFAULT NULL,
  `Status` varchar(20) DEFAULT NULL,
  `TechName` varchar(20) DEFAULT NULL,
  `TechEmail` varchar(20) DEFAULT NULL,
  `LastDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `charging_station`
--

INSERT INTO `charging_station` (`Station_name`, `Station_Location`, `City`, `Connector_type`, `Power`, `Status`, `TechName`, `TechEmail`, `LastDate`) VALUES
('virar', 'mumbai', 'virar', 'abc', 18, 'onn', 'kundan', 'kun@gmail.com', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `vahicle`
--

CREATE TABLE `vahicle` (
  `name` varchar(20) DEFAULT NULL,
  `email` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` int(10) DEFAULT NULL,
  `dob` varchar(8) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `city` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vahicle`
--

INSERT INTO `vahicle` (`name`, `email`, `password`, `phone`, `dob`, `address`, `city`) VALUES
('Kundan Mishra', 'kun@gmail.com', '$2y$10$SNT7jT9w.k6Pe8n0sKZ08OtNLVecX0alsdQ6rlsSbFBoP7atRs9s.', 2147483647, '12032006', 'virar', 'mumbai'),
('Shital', 'shi@gmail.com', '$2y$10$dWDVZ05PPr0MhswxEtnOaeWAz5AOPrj5LRprW1Xj3n2p1lcUITb9i', 2147483647, '2006-03-', 'virar', 'mumbai');

-- --------------------------------------------------------

--
-- Table structure for table `vahicles`
--

CREATE TABLE `vahicles` (
  `name` varchar(20) DEFAULT NULL,
  `email` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` int(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `city` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vahicles`
--

INSERT INTO `vahicles` (`name`, `email`, `password`, `phone`, `dob`, `address`, `city`) VALUES
('sonu', 'kun@gmail.com', '$2y$10$zjoJHTf5uwJEOt0HMSi0r.VtPJKd5kNk.48liuEr0hnvhUkikiUQG', 73333, '0000-00-00', 'virar', 'mumbai');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
