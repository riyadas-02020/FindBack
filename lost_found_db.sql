-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2026 at 05:24 PM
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
-- Database: `lost_found_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `claims`
--

CREATE TABLE `claims` (
  `claim_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_type` varchar(20) NOT NULL,
  `item_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `proof_of_ownership` text NOT NULL,
  `proof_image` varchar(255) NOT NULL,
  `claim_status` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `claims`
--

INSERT INTO `claims` (`claim_id`, `user_id`, `item_type`, `item_id`, `message`, `proof_of_ownership`, `proof_image`, `claim_status`, `created_at`) VALUES
(5, 9, 'Found', 2, '\r\nI havw lost my black umberlla', '', '', 'Approved', '2026-07-07 04:56:38');

-- --------------------------------------------------------

--
-- Table structure for table `found_item`
--

CREATE TABLE `found_item` (
  `found_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `catagory` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(100) NOT NULL,
  `date_found` date NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `found_item`
--

INSERT INTO `found_item` (`found_id`, `user_id`, `item_name`, `catagory`, `description`, `location`, `date_found`, `image`, `status`) VALUES
(1, 1, 'calculator', 'Electronics', 'Black scientific calculator', 'campus', '2026-06-06', 'No Image', 'Found'),
(2, 8, 'umbrealla', 'Others', 'black umbrella', 'campus', '2026-07-07', 'No Image', 'Claimed');

-- --------------------------------------------------------

--
-- Table structure for table `lost_item`
--

CREATE TABLE `lost_item` (
  `lost_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `catagory` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(100) NOT NULL,
  `date_lost` date NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lost_item`
--

INSERT INTO `lost_item` (`lost_id`, `user_id`, `item_name`, `catagory`, `description`, `location`, `date_lost`, `image`, `status`) VALUES
(2, 1, 'calculator', 'Electronics', 'Black scientific calculator\r\n', 'campus', '2026-06-15', 'No Image', 'Found'),
(3, 1, 'calculator', 'Electronics', 'black scientific calculator', 'campus', '2026-06-15', 'No Image', 'Lost'),
(4, 1, 'calculator', 'Electronics', 'black scientific calculator', 'campus', '2026-06-15', 'No Image', 'Found'),
(6, 1, 'calculator', 'Electronics', 'black scientific calculator\r\n', 'campus', '2026-06-15', 'No Image', 'Lost'),
(7, 7, 'Notebook', 'Books', 'white floral notebook', 'campus', '2026-06-15', 'No Image', 'Lost'),
(8, 6, 'Notebook', 'Electronics', 'white floral notebook', 'campus', '2026-06-15', 'No Image', 'Lost'),
(9, 1, 'Notebook', 'Electronics', 'white ', 'campus', '2026-06-15', 'No Image', 'Lost'),
(10, 8, 'Notebook', 'Electronics', 'white floral notebook ', 'campus', '2026-06-15', '1783351025_Screenshot (1).png', 'Lost');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `created_at`, `role`) VALUES
(2, 'Rudro', 'ridro@gmail.com', '12345678', '011111111111', '2026-06-04 05:55:30', ''),
(6, 'Riya Das', 'riyadas02020@gmail.com', '$2y$10$bLTw7HQ/d.7ypV/WCV5uYuCLwq91ct7Oe/9NpwUUpShMVH3dTsp5a', '01897795003', '2026-07-05 03:06:38', 'Admin'),
(7, 'Rodoshi', 'rodoshi149@gmail.com', '$2y$10$AZDmdqeILfxGv8XSiUE5COHfA46B9XQIWZX63Dc.UONKx1ugWIH.u', '01897795003', '2026-07-05 03:38:17', 'user'),
(8, 'Rudro', 'driya9977@gmail.com', '$2y$10$cizEcl2gQCV7mKfk59j20.TsnkglH.lMfGoB6YnuA0jel98dr0UTS', '01703403926', '2026-07-05 04:13:41', 'user'),
(9, 'lipi ', 'lipidas@gmail.com', '$2y$10$YKOfFhfqL5pqn21dC/JFgOLKE2IcWHQm3Fejt3BMwWob3uiGyqd6W', '01926754123', '2026-07-07 04:54:45', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `claims`
--
ALTER TABLE `claims`
  ADD PRIMARY KEY (`claim_id`);

--
-- Indexes for table `found_item`
--
ALTER TABLE `found_item`
  ADD PRIMARY KEY (`found_id`);

--
-- Indexes for table `lost_item`
--
ALTER TABLE `lost_item`
  ADD PRIMARY KEY (`lost_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `claims`
--
ALTER TABLE `claims`
  MODIFY `claim_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `found_item`
--
ALTER TABLE `found_item`
  MODIFY `found_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lost_item`
--
ALTER TABLE `lost_item`
  MODIFY `lost_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
