-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 03:44 PM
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
-- Database: `accountdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `credentials`
--

CREATE TABLE `credentials` (
  `id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `credentials`
--

INSERT INTO `credentials` (`id`, `fname`, `lname`, `address`, `telephone`, `username`, `password`, `created_at`) VALUES
(1, 'khadidja', 'kayaye', 'khadi', '+250794427410', 'khadidja', '$2y$10$G6eFCFrsZtCr.BY4LpR/zuIXc.qz/rOo9UF90nr6R9By8dl/TIMeu', '2026-04-11 17:01:16'),
(2, 'hawa', 'adam', 'khadi', '+250794427410', 'mami', '$2y$10$S5zx1OwGpcaCW0umgj4k0OavNj4Bs.b1UOAcc3d/u8TnZLvPGm.xu', '2026-04-12 13:27:29'),
(3, 'bintou', 'kayaye', 'bin', '+250794427410', 'bintou', '$2y$10$xqu2WGe0Jm9JNqgLU.Qb1OG5VDGs55syNrHczTyWMyc8z.g/qBoc2', '2026-04-12 16:24:47'),
(4, 'amina', 'kayaye', 'khadi', '+250794427410', 'amina', '$2y$10$j7.NgVsoD/XQSrw./D0auuRf5Xt0NpK2/GXnlEJmsNX1jFbhkJOS.', '2026-04-13 20:38:08'),
(5, 'hello', 'hi', 'aaa', '2585284152', 'hello', '$2y$10$Xz9pO3/O7D/jFrn8alQPFOYjxDyx.5frVFWUbhtW7sMP9a8TIU.V.', '2026-04-14 16:05:35'),
(6, 'khadidja', 'kayaye', 'khadi', '+250794427410', 'khadidjaadamkayaye1@gmail.com', '$2y$10$NLGFDZV2LsGGGig91khrneMzM8eTLxHw28e4nJsZnApfrlYCQTwLC', '2026-04-14 17:44:12'),
(7, 'khadidja', 'adam', 'khadi', '+250794427410', 'kayaye', '$2y$10$.SW1jHO/iT4eTJ60rmaaNe9x46s2UMp5xQtMiAh66aBe1Beb2kos.', '2026-04-14 18:09:29'),
(8, 'BINTOU', 'ADAM ABAKAR KAYAYE', 'girl', '+250796150079', 'KAYA', '$2y$10$ESkgfsu9vK9fN1WmwSMmbeHmi0eqAQQzTE9hXew8XgcrtufVp/cwi', '2026-04-14 19:39:36');

-- --------------------------------------------------------

--
-- Table structure for table `marksdb`
--

CREATE TABLE `marksdb` (
  `id` int(11) NOT NULL,
  `student_name` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `marksdb`
--

INSERT INTO `marksdb` (`id`, `student_name`) VALUES
(0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `credentials`
--
ALTER TABLE `credentials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `credentials`
--
ALTER TABLE `credentials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
