-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 17, 2025 at 01:44 AM
-- Server version: 10.11.5-MariaDB-1:10.11.5+maria~ubu2004-log
-- PHP Version: 8.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbj11Aj1xV2A`
--

-- --------------------------------------------------------

--
-- Table structure for table `a5_users`
--

CREATE TABLE `a5_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `access_level` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `a5_users`
--

INSERT INTO `a5_users` (`user_id`, `username`, `password`, `first_name`, `last_name`, `access_level`) VALUES
(1, 'review', '1c67665285fb6a7d761414e12578e574', 'Anon', 'Nymous', 'reviewer'),
(2, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Admin', 'Istrator', 'administrator'),
(3, 'justin', '80ca06abfa1a5104af9a770f485dad07', 'Justin', 'Ford', 'reviewer'),
(4, 'summer', '026d7c798b09524a2d2fb8b45634877c', 'Summer', 'Butler', 'reviewer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a5_users`
--
ALTER TABLE `a5_users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a5_users`
--
ALTER TABLE `a5_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
