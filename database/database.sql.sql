-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 03:43 PM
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
-- Database: `bittech`
--

-- --------------------------------------------------------

--
-- Table structure for table `mobilereseller`
--

CREATE TABLE `mobilereseller` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `mobile_img` varchar(255) DEFAULT NULL,
  `mobile_type` varchar(100) DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `date_sold` date DEFAULT NULL,
  `date_returned` date DEFAULT NULL,
  `market_price` decimal(10,2) DEFAULT NULL,
  `owner_price` decimal(10,2) DEFAULT NULL,
  `commission` decimal(10,2) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `profit` decimal(10,2) GENERATED ALWAYS AS (`total_price` - `owner_price` - `commission`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mobiles`
--

CREATE TABLE `mobiles` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `mobile_name` varchar(100) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `status` varchar(50) DEFAULT 'Available',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobiles`
--

INSERT INTO `mobiles` (`id`, `image`, `mobile_name`, `brand`, `price`, `status`, `description`, `created_at`) VALUES
(1, 'uploads/1776782732_img.png', 'Samsung', '3', 100.00, 'Sold', 'hh', '2026-04-21 14:45:32'),
(2, 'uploads/1776782764_img.png', 'Samsung', '6', 666.00, 'Sold', 'h', '2026-04-21 14:46:04');

-- --------------------------------------------------------

--
-- Table structure for table `mobile_sales`
--

CREATE TABLE `mobile_sales` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `mobile_name` varchar(100) DEFAULT NULL,
  `mobile_img` varchar(255) DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Available',
  `registered_by` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `front_image` varchar(255) DEFAULT NULL,
  `back_image` varchar(255) DEFAULT NULL,
  `owner_photo` varchar(255) DEFAULT NULL,
  `owner_address` text DEFAULT NULL,
  `buy_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobile_sales`
--

INSERT INTO `mobile_sales` (`id`, `image`, `fullname`, `gender`, `phone`, `mobile_name`, `mobile_img`, `date_received`, `description`, `status`, `registered_by`, `created_at`, `front_image`, `back_image`, `owner_photo`, `owner_address`, `buy_price`) VALUES
(11, 'uploads/1776782134_img.png', 'guuled', '', '787890', 'Samsung A02', 'uploads/1776782134_img.png', '0000-00-00', 'HOOO', 'sold', 'cali', '2026-04-21 14:35:34', NULL, NULL, NULL, NULL, 10.00),
(12, NULL, 'abdi mahdi', 'Male', '87437834', '87437834', NULL, '0000-00-00', 'euowuoeul', 'available', '', '2026-04-26 08:34:09', 'uploads/1777192448_front_wryaa.bmp', 'uploads/1777192448_back_wryaa.bmp', 'uploads/1777192448_owner_img.png', 'jarka', 200.00),
(13, NULL, 'maxamed ciise', 'Male', '574939', 'Samsung A02', NULL, '2026-04-15', 'sidegdeagayuu', 'sold', 'Admin', '2026-04-26 11:19:32', 'uploads/1777202372_front_cases.GIF', 'uploads/1777202372_back_writing.GIF', 'uploads/1777202372_owner_writing.GIF', 'kuwait ', 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `mobile_transactions`
--

CREATE TABLE `mobile_transactions` (
  `id` int(11) NOT NULL,
  `mobile_id` int(11) NOT NULL,
  `buyer_name` varchar(100) DEFAULT NULL,
  `buyer_phone` varchar(50) DEFAULT NULL,
  `buyer_gender` varchar(10) DEFAULT NULL,
  `buyer_address` text DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `date_sold` date DEFAULT NULL,
  `testing_until` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'testing',
  `sold_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobile_transactions`
--

INSERT INTO `mobile_transactions` (`id`, `mobile_id`, `buyer_name`, `buyer_phone`, `buyer_gender`, `buyer_address`, `amount_paid`, `payment_method`, `date_sold`, `testing_until`, `status`, `sold_by`, `created_at`) VALUES
(4, 11, 'abdikarim Mahdi', '382585', 'Male', 'Sh ali', 250.00, 'Zaad', '2026-04-01', '2026-04-24', 'completed', '', '2026-04-26 08:43:18'),
(5, 13, 'Muse', '4638393', 'Female', 'sh.axmed salan', 100.00, 'Zaad', '2026-04-14', '2026-04-15', 'completed', 'Admin', '2026-04-26 11:21:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(4, 'Admin', '$2y$10$U1Oih3.Ncv16pdo37FtLP..dbbi8VAaezHP4YICjNVQ3T1rC6lNkG', 'Admin', '2026-04-26 09:02:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mobilereseller`
--
ALTER TABLE `mobilereseller`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mobiles`
--
ALTER TABLE `mobiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mobile_sales`
--
ALTER TABLE `mobile_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mobile_transactions`
--
ALTER TABLE `mobile_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mobile_id` (`mobile_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mobilereseller`
--
ALTER TABLE `mobilereseller`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mobiles`
--
ALTER TABLE `mobiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mobile_sales`
--
ALTER TABLE `mobile_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mobile_transactions`
--
ALTER TABLE `mobile_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mobile_transactions`
--
ALTER TABLE `mobile_transactions`
  ADD CONSTRAINT `mobile_transactions_ibfk_1` FOREIGN KEY (`mobile_id`) REFERENCES `mobile_sales` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
