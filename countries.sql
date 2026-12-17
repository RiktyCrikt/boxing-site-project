-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 08:37 PM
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
-- Database: `serverside`
--

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `country_id` int(11) NOT NULL,
  `country_name` varchar(100) NOT NULL,
  `country_code` char(2) NOT NULL,
  `flag_url` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`country_id`, `country_name`, `country_code`, `flag_url`) VALUES
(1, 'Philippines', 'PH', 'https://flagcdn.com/w80/ph.png'),
(2, 'United States', 'US', 'https://flagcdn.com/w80/us.png'),
(3, 'Mexico', 'MX', 'https://flagcdn.com/w80/mx.png'),
(4, 'United Kingdom', 'GB', 'https://flagcdn.com/w80/gb.png'),
(5, 'Japan', 'JP', 'https://flagcdn.com/w80/jp.png'),
(6, 'Canada', 'CA', 'https://flagcdn.com/w80/ca.png'),
(7, 'Ukraine', 'UA', 'https://flagcdn.com/w80/ua.png'),
(8, 'Cuba', 'CU', 'https://flagcdn.com/w80/cu.png'),
(9, 'Russia', 'RU', 'https://flagcdn.com/w80/ru.png'),
(10, 'Kazakhstan', 'KZ', 'https://flagcdn.com/w80/kz.png'),
(11, 'Australia', 'AU', 'https://flagcdn.com/w80/au.png'),
(12, 'Ireland', 'IE', 'https://flagcdn.com/w80/ie.png'),
(13, 'Puerto Rico', 'PR', 'https://flagcdn.com/w80/pr.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`country_id`),
  ADD UNIQUE KEY `country_name` (`country_name`),
  ADD UNIQUE KEY `country_code` (`country_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
