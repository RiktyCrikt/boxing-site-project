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
-- Table structure for table `boxers`
--

CREATE TABLE `boxers` (
  `boxer_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `alias` varchar(100) DEFAULT NULL,
  `date_of_birth` date NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `height_cm` decimal(5,2) DEFAULT NULL,
  `reach_cm` decimal(5,2) DEFAULT NULL,
  `division_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `stance` enum('Orthodox','Southpaw','Switch') NOT NULL,
  `wins` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `losses` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `draws` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `knockouts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `no_contests` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('Active','Inactive','Retired') DEFAULT 'Active',
  `image_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `boxers`
--

INSERT INTO `boxers` (`boxer_id`, `first_name`, `last_name`, `alias`, `date_of_birth`, `sex`, `height_cm`, `reach_cm`, `division_id`, `country_id`, `stance`, `wins`, `losses`, `draws`, `knockouts`, `no_contests`, `status`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'Manny', 'Pacquiao', 'PacMan', '1978-12-17', 'Male', 166.00, 170.00, 2, 1, 'Southpaw', 62, 8, 3, 39, 0, 'Active', NULL, '2026-12-14 20:44:11', '2026-12-14 20:44:11'),
(2, 'Gervonta', 'Davis', 'Tank', '1994-11-07', 'Male', 166.00, 171.00, 1, 2, 'Southpaw', 30, 0, 1, 28, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(3, 'Vasiliy', 'Lomachenko', 'Hi-Tech', '1988-02-17', 'Male', 170.00, 166.00, 1, 7, 'Southpaw', 18, 3, 0, 12, 0, 'Retired', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(4, 'Katie', 'Taylor', 'KT', '1986-07-02', 'Female', 165.00, 168.00, 1, 12, 'Orthodox', 24, 1, 0, 6, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(5, 'Shakur', 'Stevenson', 'Fearless', '1997-06-28', 'Male', 173.00, 173.00, 1, 2, 'Southpaw', 23, 0, 0, 11, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(6, 'Floyd', 'Mayweather Jr.', 'Money', '1977-02-24', 'Male', 173.00, 183.00, 2, 2, 'Orthodox', 50, 0, 0, 27, 0, 'Retired', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(7, 'Terence', 'Crawford', 'Bud', '1987-09-28', 'Male', 173.00, 188.00, 2, 2, 'Switch', 40, 0, 0, 31, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(8, 'Errol', 'Spence Jr.', 'The Truth', '1990-03-03', 'Male', 177.00, 183.00, 2, 2, 'Southpaw', 28, 1, 0, 22, 0, 'Inactive', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(9, 'Miguel', 'Cotto', 'Junito', '1980-10-29', 'Male', 170.00, 170.00, 2, 13, 'Orthodox', 41, 6, 0, 33, 0, 'Retired', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(10, 'Gennady', 'Golovkin', 'GGG', '1982-04-08', 'Male', 179.00, 178.00, 3, 10, 'Orthodox', 42, 2, 1, 37, 0, 'Inactive', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(11, 'Saul', 'Alvarez', 'Canelo', '1990-07-18', 'Male', 171.00, 179.00, 3, 3, 'Orthodox', 62, 2, 2, 39, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(12, 'Claressa', 'Shields', 'T-Rex', '1995-03-17', 'Female', 173.00, 173.00, 3, 2, 'Orthodox', 15, 0, 0, 3, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(13, 'Jai', 'Opetaia', '', '1995-06-30', 'Male', 188.00, 193.00, 4, 11, 'Southpaw', 27, 0, 0, 21, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-17 06:31:39'),
(14, 'Oleksandr', 'Usyk', 'The Cat', '1987-01-17', 'Male', 191.00, 198.00, 5, 7, 'Southpaw', 23, 0, 0, 14, 0, 'Active', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(15, 'Tyson', 'Fury', 'The Gypsy King', '1988-08-12', 'Male', 206.00, 216.00, 5, 4, 'Orthodox', 34, 2, 1, 24, 0, 'Inactive', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(16, 'Mike', 'Tyson', 'Iron Mike', '1966-06-30', 'Male', 178.00, 180.00, 5, 2, 'Orthodox', 50, 7, 0, 44, 2, 'Retired', NULL, '2026-12-14 21:33:55', '2026-12-14 21:33:55'),
(17, 'Christopher', 'ff', 'RiktyCrikt', '1997-02-03', 'Male', 180.23, 180.88, 1, 6, 'Orthodox', 20, 6, 5, 6, 0, 'Active', NULL, '2026-12-15 22:48:14', '2026-12-17 19:04:19'),
(18, 'Sal', 'Vulcano', 'Joker', '1970-09-03', 'Male', 179.00, 180.00, 4, 2, 'Southpaw', 19, 0, 0, 8, 0, 'Active', NULL, '2026-12-15 22:50:06', '2026-12-17 17:10:39'),
(34, 'Erica', 'Dolores', 'Bubbalo', '2001-03-08', 'Female', 123.20, 122.20, 5, 1, 'Southpaw', 123, 1, 1, 1, 1, 'Active', NULL, '2026-12-17 17:09:01', '2026-12-17 17:09:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `boxers`
--
ALTER TABLE `boxers`
  ADD PRIMARY KEY (`boxer_id`),
  ADD KEY `division_id` (`division_id`),
  ADD KEY `country_id` (`country_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `boxers`
--
ALTER TABLE `boxers`
  MODIFY `boxer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `boxers`
--
ALTER TABLE `boxers`
  ADD CONSTRAINT `boxers_ibfk_1` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`division_id`),
  ADD CONSTRAINT `boxers_ibfk_2` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
