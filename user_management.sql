-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
D:\xampp\htdocs\user-management\user_management.sql
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2026 at 02:27 PM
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
-- Database: `user_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-06-05 13:09:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `name_to_use` varchar(201) GENERATED ALWAYS AS (concat(`first_name`,' ',`last_name`)) STORED,
  `email` varchar(150) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'Rahul', 'Sharma', 'rahul.sharma@example.com', '9876543219', '2026-06-05 18:40:32', '2026-06-06 12:10:44'),
(2, 'Pratik', 'Thakur', 'pratik@gmail.com', '9854548458', '2026-06-05 19:37:55', '2026-06-05 19:37:55'),
(3, 'Lalkar', 'Chawda', 'leobanna@gmail.com', '8745765547', '2026-06-05 19:41:59', '2026-06-05 19:41:59'),
(4, 'Pratik', 'Kumar', 'kanke@gmail.com', '5476365460', '2026-06-05 19:42:35', '2026-06-05 19:42:35'),
(5, 'Anjali', 'Kumari', 'anjali@gmail.com', '7866567560', '2026-06-05 19:43:20', '2026-06-05 19:43:20'),
(6, 'Pujaa', 'Kumari', 'kumari97@gmail.com', '2162198498', '2026-06-05 22:59:35', '2026-06-05 22:59:35'),
(7, 'Ayush', 'Kumar', 'ayush@gmail.com', '3216584984', '2026-06-06 12:08:45', '2026-06-06 12:08:45'),
(8, 'Abhi', 'Thakur', 'abhi@gmail.com', '9357987454', '2026-06-06 12:09:55', '2026-06-06 12:09:55'),
(9, 'Vishal', 'Thakur', 'vishal@gmail.com', '9125786258', '2026-06-06 12:22:22', '2026-06-06 12:22:22'),
(11, 'Rave', 'Kumar', 'ravi@gmail.com', '9565435514', '2026-06-06 16:15:11', '2026-06-06 16:16:47'),
(12, 'Lalkar', 'Chawda', 'leoba@gmail.com', '2165789754', '2026-06-06 17:03:53', '2026-06-06 17:04:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_username` (`username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_email` (`email`),
  ADD KEY `idx_name_to_use` (`name_to_use`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
