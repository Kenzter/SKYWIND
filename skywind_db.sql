-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 01:06 PM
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
-- Database: `skywind_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `service` varchar(255) NOT NULL,
  `units` int(10) NOT NULL,
  `aircontype` varchar(255) NOT NULL,
  `date_time` datetime NOT NULL,
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skywinddata`
--

CREATE TABLE `skywinddata` (
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(11) NOT NULL,
  `service` varchar(255) NOT NULL,
  `units` int(10) NOT NULL,
  `aircontype` varchar(255) NOT NULL,
  `date_time` datetime NOT NULL,
  `note` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact` varchar(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `address`, `contact`, `name`) VALUES
(1, 'dheejay@gmail.com', '$2y$10$9wM5awkW8aJ61V3rxSC5T.1oO3h.EsfJbDMnGE57SX4Z5m4ZmS1Se\r\n', 'qc', '09236315503', ''),
(2, 'kare@gmail.com', '$2y$10$ARbooqExvpXDMGPYppNSJOA59pthwk6EX0oOFvR1oo.r6gKT7tlzu', 'qc', '09123456789', 'dj'),
(3, 'geokenzter27@gmail.com', '$2y$10$vCzT4tBawDf3xXrPn8/yXexcvZ.TM3Of5XJGnxaG1NSHgpw8UdlQG', '2646-A, M Hizon St, Sta Cruz, Manila', '09164828732', 'Geo Kenzter'),
(4, 'admin@gmail.com', '$2y$10$CrzqRJ61HK2xi93SYy7hwOkCvDjuwpqJEB4gl/qVYYYY9la9DZ.8G', '2646-A, M Hizon St, Sta Cruz, Manila', '09164828732', 'admin');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
