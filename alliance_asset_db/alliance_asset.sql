-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 19, 2026 at 02:44 PM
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
-- Database: `alliance_asset`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone_number` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `created_at` date DEFAULT curdate(),
  `profile_picture` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `password`, `role`, `status`, `created_at`, `profile_picture`) VALUES
(1, 'Stephen', 'Omondi', 'admin@allianceasset.local', '+254795657442', '$2y$10$lg7wIn9OWz9a6a/7ng6//uQcA44BeVv5uRyRX1nbIchwol9fAhOO2', 'admin', 'active', '2025-12-15', 'default.png'),
(7, 'Mark', 'Kinyanjui', 'kinyanjui@gmail.com', '+254799890586', '$2y$10$s8gCShsJoC5q8X1EqLY7Ju6AFeY/TwJMMpSYvC9dFuLFDMWFbr5bu', 'member', 'active', '2026-01-02', 'default.png'),
(8, 'Alex', 'Mutua', 'alexmutua@gmail.com', '+25487120998', '$2y$10$GP65B.KCNluyQ6jqf.kOyuCJLOzkp9Jc1pZGHmtg/NYERtW9JF6KG', 'member', 'active', '2026-01-14', 'default.png'),
(9, 'Billy', 'Ochieng', 'billyochieng@gmail.com', '+254712611660', '$2y$10$UPhVgdhz7OJc3YtFeFHawer3mY51ABBwkRBZCM0HOWJ7RYAZTwgjW', 'member', 'inactive', '2026-01-14', 'default.png'),
(10, 'Lily', 'Rachel', 'lilyrachel@gmail.com', '+254709201229', '$2y$10$Jo59xwe7ry.1Ft8kRJLRXO5bJFI3OefQBC1AqwVahLxl5bFjQOWHK', 'member', 'active', '2026-01-19', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
