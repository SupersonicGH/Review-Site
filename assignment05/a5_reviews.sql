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
-- Table structure for table `a5_reviews`
--

CREATE TABLE `a5_reviews` (
  `review_id` int(10) NOT NULL,
  `review_creation_date` datetime NOT NULL,
  `game_name` varchar(255) NOT NULL,
  `game_review` varchar(255) NOT NULL,
  `game_rating` int(10) NOT NULL,
  `game_image_url` varchar(255) NOT NULL,
  `user_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `a5_reviews`
--

INSERT INTO `a5_reviews` (`review_id`, `review_creation_date`, `game_name`, `game_review`, `game_rating`, `game_image_url`, `user_id`) VALUES
(1, '2025-04-17 01:04:41', 'God of War: Ragnarok', 'An epic sequel to God of War (2018) with more varied gameplay.', 9, 'gowr.jpg', 1),
(2, '2025-04-17 01:04:41', 'Final Fantasy XV', 'A great story that falls apart in the final stretch. The consequences of a poor dev cycle become more evident as the game progresses.', 7, 'ff15.png', 1),
(3, '2025-04-17 01:05:49', 'Kingdom Hearts III', 'A fantastic adventure that takes full advantage of modern hardware.', 8, 'KH3.png', 3),
(4, '2025-04-17 01:05:49', 'The Legend of Zelda: Breath of the Wild', 'One of the greatest open-world games of all time.', 10, 'wildboxart.jpg', 3),
(5, '2025-04-17 01:05:49', 'Sonic Frontiers', 'A promising, fun, and sometimes janky new take on the series.', 7, 'Sonic Frontiers.jpg', 4),
(6, '2025-04-17 01:05:49', 'Marvel\'s Spider-Man 2', 'An excellent sequel that sometimes plays it safe.', 8, 'Spider-man 2.jpeg', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a5_reviews`
--
ALTER TABLE `a5_reviews`
  ADD PRIMARY KEY (`review_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a5_reviews`
--
ALTER TABLE `a5_reviews`
  MODIFY `review_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
