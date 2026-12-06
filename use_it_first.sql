-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 07:08 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.3.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `use_it_first`
--

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `quantity` varchar(80) NOT NULL,
  `purchase_date` date DEFAULT NULL,
  `expiry_date` date NOT NULL,
  `status` enum('active','used','discarded') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `category`, `quantity`, `purchase_date`, `expiry_date`, `status`, `created_at`, `image`) VALUES
(1, 'Fresh Milk', 'Dairy', '1', '2026-11-29', '2026-12-02', 'used', '2026-12-01 11:12:10', ''),
(2, 'Strawberries', 'fruit', '1', '2026-11-29', '2026-12-03', '', '2026-12-01 11:12:10', ''),
(4, 'Orange Juice', 'Drinks', '1', '2026-11-30', '2026-12-15', 'used', '2026-12-01 11:12:10', ''),
(5, 'Yogurt', 'Dairy', '2', '2026-11-25', '2026-11-29', 'used', '2026-12-01 11:12:10', ''),
(6, 'หมู', 'meet', '2', '2026-12-01', '2026-12-07', 'used', '2026-12-06 13:06:47', '1796562407_227.jpg'),
(7, 'ไอติมแท่งใหญ่ๆ', 'dairy', '69', '2026-12-06', '2026-12-25', 'used', '2026-12-06 13:23:38', '1796563418_515.jpg'),
(8, 'จิ๋ม', 'meet', '50', '2026-12-06', '2026-12-31', '', '2026-12-06 13:25:29', '1796563529_985.jpg'),
(9, 'นม', 'dairy', '0 ชิ้น', '2026-12-06', '2026-12-07', 'used', '2026-12-06 13:57:57', '1796565477_618.jpg'),
(10, 'กุ้ง', 'meet', '2 ชิ้น', '2026-12-05', '2026-12-09', 'active', '2026-12-06 14:00:25', '1796565625_398.jpg'),
(11, 'โยเกิร์ต', 'dairy', '1แพ็ก', '2026-12-06', '2026-12-13', 'active', '2026-12-06 14:09:37', '1796566177_917.jpg'),
(12, 'พริกสด', 'vagatable', '1แพ็ก', '2026-12-06', '2026-12-07', 'active', '2026-12-06 14:30:05', '1796567405_385.jpg'),
(13, 'ปลา', 'meet', '1 แพ็ก', '2026-12-06', '2026-12-08', 'active', '2026-12-06 14:38:10', '1796567890_244.jpg'),
(14, 'ปิ๊', 'dairy', '65 ถุง', '2026-12-06', '2026-12-25', 'active', '2026-12-06 15:33:08', '');

-- --------------------------------------------------------

--
-- Table structure for table `food_history`
--

CREATE TABLE `food_history` (
  `id` int(11) NOT NULL,
  `food_id` int(11) DEFAULT NULL,
  `food_name` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `quantity` varchar(80) NOT NULL,
  `action` enum('Used','Discard') NOT NULL,
  `action_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_history`
--

INSERT INTO `food_history` (`id`, `food_id`, `food_name`, `category`, `quantity`, `action`, `action_date`) VALUES
(1, 4, 'Orange Juice', '', '', 'Used', '2026-12-04 17:00:00'),
(2, 1, 'Fresh Milk', '', '', 'Used', '2026-12-04 17:00:00'),
(3, 5, 'Yogurt', '', '', 'Used', '2026-12-05 17:00:00'),
(4, 6, 'หมู', '', '', 'Used', '2026-12-05 17:00:00'),
(5, 6, 'หมู', '', '', 'Used', '2026-12-05 17:00:00'),
(8, 2, 'Strawberries', '', '', '', '2026-12-05 17:00:00'),
(9, 9, 'นม', '', '', 'Used', '2026-12-05 17:00:00'),
(10, 9, 'นม', '', '', 'Used', '2026-12-05 17:00:00'),
(11, 9, 'นม', '', '', 'Used', '2026-12-05 17:00:00'),
(13, 10, 'กุ้ง', '', '', 'Used', '2026-12-05 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'เบญญทิพย์', '1234', '2026-12-06 15:19:25'),
(2, 'จีจี้', '0000', '2026-12-06 15:30:52'),
(3, 'น้ำฟ้า', '55555', '2026-12-06 17:40:31'),
(5, 'พีพี', '111', '2026-12-06 17:50:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_history`
--
ALTER TABLE `food_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `food_history`
--
ALTER TABLE `food_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
