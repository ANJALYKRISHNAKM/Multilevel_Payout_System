-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 07:33 PM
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
-- Database: `payout_system1`
--

-- --------------------------------------------------------

--
-- Table structure for table `commision_details`
--

CREATE TABLE `commision_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `amount` float(15,5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commision_details`
--

INSERT INTO `commision_details` (`id`, `user_id`, `sale_id`, `amount`) VALUES
(1, 1, 1, 10.00000),
(2, 0, 1, 5.00000),
(3, 1, 2, 20.00000),
(4, 0, 2, 10.00000),
(19, 1, 21, 30.00000),
(20, 1, 22, 50.00000);

-- --------------------------------------------------------

--
-- Table structure for table `payout_system`
--

CREATE TABLE `payout_system` (
  `id` int(11) NOT NULL,
  `percentage` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payout_system`
--

INSERT INTO `payout_system` (`id`, `percentage`) VALUES
(1, 10),
(2, 5),
(3, 3),
(4, 2),
(5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sales_details`
--

CREATE TABLE `sales_details` (
  `sale_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` float(15,5) NOT NULL,
  `created_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_details`
--

INSERT INTO `sales_details` (`sale_id`, `user_id`, `amount`, `created_date`) VALUES
(1, 2, 100.00000, '2026-01-11 13:14:58'),
(2, 3, 200.00000, '2026-01-11 13:17:15'),
(21, 4, 300.00000, '2026-01-14 23:12:25'),
(22, 5, 500.00000, '2026-01-14 23:13:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `user_id` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` char(1) NOT NULL DEFAULT 'Y',
  `type` char(1) NOT NULL DEFAULT 'U',
  `ref_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `user_id`, `email`, `status`, `type`, `ref_id`) VALUES
(1, 'admin', 'AFPS1', 'admin@affiliate.com', 'Y', 'A', 0),
(2, 'Anjaly krishna KM', 'AFPS2', 'anjalykrishna1997@gmail.com', 'Y', 'U', 1),
(3, 'Anjaly krishna KM', 'AFPS3', 'anjalykrishna1997@gmail.com', 'Y', 'U', 1),
(4, 'Anjaly krishna KM', 'AFPS4', 'anjalykrishna1997@gmail.com', 'Y', 'U', 1),
(5, 'Manu', 'AFPS5', 'manu@gmail.com', 'Y', 'U', 1),
(6, 'Rinu', 'AFPS6', 'rinu@gmail.com', 'Y', 'U', 1),
(7, 'Raja', 'AFPS7', 'raja@gmail.com', 'Y', 'U', 4),
(10, 'mani', 'AFPS8', 'mani@gmail.com', 'Y', 'U', 3),
(11, 'renu', 'AFPS9', 'renu@gmail.com', 'Y', 'U', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `commision_details`
--
ALTER TABLE `commision_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payout_system`
--
ALTER TABLE `payout_system`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_details`
--
ALTER TABLE `sales_details`
  ADD PRIMARY KEY (`sale_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `commision_details`
--
ALTER TABLE `commision_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `payout_system`
--
ALTER TABLE `payout_system`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sales_details`
--
ALTER TABLE `sales_details`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
