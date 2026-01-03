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
-- Table structure for table `a5_comments`
--

CREATE TABLE `a5_comments` (
  `user_id` int(10) NOT NULL,
  `review_id` int(10) NOT NULL,
  `comment_id` int(10) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `comment_creation_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `a5_comments`
--

INSERT INTO `a5_comments` (`user_id`, `review_id`, `comment_id`, `comment`, `comment_creation_date`) VALUES
(3, 4, 1, 'Still can\'t believe this game was real.', '2025-04-17 01:14:03'),
(4, 4, 2, 'Loved this one. Divine Beasts were kinda lackluster compared to other dungeons though...', '2025-04-17 01:14:03'),
(4, 2, 3, 'Alternate title: Lost Potential: The Game', '2025-04-17 01:14:03'),
(1, 2, 4, 'Square Enix really was a mess in the early 2010s.', '2025-04-17 01:14:03'),
(2, 2, 5, 'Remember that \"special livestream\" they had where they canceled all of the season 2 DLC', '2025-04-17 01:19:26'),
(3, 2, 6, 'Guess they figured they wasted enough money on it by that point...', '2025-04-17 01:19:26'),
(1, 4, 7, 'This one is great, though I miss the old style of Zelda.', '2025-04-17 01:19:26'),
(3, 4, 8, 'People who complain about this style of Zelda forget that people were constantly complaining about the series being stale before BOTW.', '2025-04-17 01:19:26'),
(3, 5, 9, 'Hopefully Sonic Team finally stops trying to reinvent the wheel after this one.', '2025-04-17 01:24:38'),
(2, 5, 10, 'Funny how everyone though this was gonna be the next Sonic \'06 before it came out.', '2025-04-17 01:24:38'),
(4, 5, 11, 'I still don\'t trust them not to mess up the next 3d game.', '2025-04-17 01:24:38'),
(1, 5, 12, 'From the interviews I\'ve read post-launch, they may have finally got the message.', '2025-04-17 01:24:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `a5_comments`
--
ALTER TABLE `a5_comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `a5_comments`
--
ALTER TABLE `a5_comments`
  MODIFY `comment_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
