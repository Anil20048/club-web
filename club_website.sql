-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 08, 2025 at 01:18 PM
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
-- Database: `club_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `booking_type` varchar(100) NOT NULL,
  `booking_datetime` datetime NOT NULL,
  `people_count` int(11) NOT NULL,
  `special_requests` text DEFAULT NULL,
  `payment_id` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `mobile`, `email`, `booking_type`, `booking_datetime`, `people_count`, `special_requests`, `payment_id`, `amount`, `created_at`) VALUES
(1, 'abc', '900564444', 'kattysatty035@gmail.com', 'Theme Night Entry', '2025-07-30 15:36:00', 2, 'dd', 'pay_QqviF5aUYKzzwJ', 1000.00, '2025-07-09 10:06:34'),
(2, 'anil', '900564444', 'kattysatty035@gmail.com', 'Award Night Table', '2025-07-31 15:41:00', 12, 'fzc', 'pay_QqvoBFmRDS6AM7', 8000.00, '2025-07-09 10:12:15'),
(3, 'saytam', '900564444', 'saytamkashyap035@gmail.com', 'Private Lounge Booking', '2025-07-15 17:28:00', 37, 'pss', 'pay_QqxccoUWnAVyYJ', 7000.00, '2025-07-09 11:58:41'),
(42, 'anil', '900564444', 'ay7838872@gmail.com', 'Private Lounge Booking', '2025-07-29 16:36:00', 12, 'fghjhhijiklolololololololololoo', 'pay_QyrR5vzH5piQsy', 7000.00, '2025-07-29 11:07:37'),
(43, 'pankaj', '900564444', 'pankaj.cse.2005@gmail.com', 'DJ Night Booking', '2025-08-07 14:47:00', 6, 'driking', 'pay_R1zqA8ZlX0O4ib', 3000.00, '2025-08-06 09:17:52');

-- --------------------------------------------------------

--
-- Table structure for table `club-user`
--

CREATE TABLE `club-user` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `verification_token` varchar(255) DEFAULT NULL,
  `is_verified` enum('pending','verified') DEFAULT 'pending',
  `session_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `club-user`
--

INSERT INTO `club-user` (`id`, `fullname`, `email`, `password`, `phone`, `verification_token`, `is_verified`, `session_token`, `created_at`) VALUES
(1, 'gulab', 'yadav962140@gmail.com', '$2y$10$xrJRf.Txs9tiIyWz5OJehu9cUz2MpLl8Vij7cyV8MSVewWmqsy6am', '9569511612', NULL, 'verified', NULL, '2025-07-16 10:50:26'),
(10, 'akash', 'ay7838872@gmail.com', '$2y$10$gJa7L/OFZVK5d4ga2l1LKOfVCYZnEIIxryaBjTRzGywQUMWnFPK5O', '9569511613', NULL, 'verified', NULL, '2025-07-17 09:57:35');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `email`, `phone`, `address`, `created_at`) VALUES
(1, 'Anil', 'anil@gmail.com', '9569511612', 'ww', '2025-07-19 06:11:04'),
(26, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 06:49:06'),
(27, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 06:52:33'),
(28, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 06:57:52'),
(29, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:00:39'),
(30, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:03:27'),
(31, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:04:33'),
(32, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:10:17'),
(33, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:14:12'),
(34, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:17:33'),
(35, 'alok', 'alok7878@gmail.com', '5464324123413', 'sbjxSAJX', '2025-07-29 07:26:28'),
(36, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:42:03'),
(37, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 07:44:45'),
(38, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 09:18:39'),
(39, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 09:19:49'),
(40, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 09:41:48'),
(41, 'Anil', 'anil@gmail.com', '9569511612', 'noida', '2025-07-29 09:51:29'),
(42, 'Rohan', 'Rahon@gmail.com', '9569511612', 'noida', '2025-07-31 06:18:39'),
(43, 'Anil', 'alok7878@gmail.com', '9569511618', 'cfDSFdf', '2025-08-06 09:14:47'),
(44, 'Anil', 'anil@gmail.com', '9569511618', 'noida', '2025-08-22 11:00:41');

-- --------------------------------------------------------

--
-- Table structure for table `membership_payments`
--

CREATE TABLE `membership_payments` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `plan` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_id` varchar(100) DEFAULT NULL,
  `payment_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership_payments`
--

INSERT INTO `membership_payments` (`id`, `email`, `plan`, `amount`, `payment_id`, `payment_date`) VALUES
(8, 'yadav962140@gmail.com', 'Premium', 5000.00, 'pay_QthLribfQyNPIy', '2025-07-16 15:30:46'),
(56, 'ay7838872@gmail.com', 'Luxury', 12000.00, 'pay_QypaOZD4J6AXB0', '2025-07-29 14:49:01'),
(57, 'ay7838872@gmail.com', 'Basic', 2000.00, 'pay_Qypbd29Di3WVFm', '2025-07-29 14:50:13'),
(58, 'ay7838872@gmail.com', 'Basic', 2000.00, 'pay_QypytOZ0bj6TJn', '2025-07-29 15:12:14'),
(59, 'ay7838872@gmail.com', 'Basic', 2000.00, 'pay_Qyq970clpydFtQ', '2025-07-29 15:21:55'),
(60, 'yadav962140@gmail.com', 'Luxury', 12000.00, 'pay_QzZaaQnUZMHlyW', '2025-07-31 11:49:09'),
(61, 'yadav962140@gmail.com', 'Luxury', 12000.00, 'pay_R1znQ8awevvNpp', '2025-08-06 14:45:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `club-user`
--
ALTER TABLE `club-user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `membership_payments`
--
ALTER TABLE `membership_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `club-user`
--
ALTER TABLE `club-user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `membership_payments`
--
ALTER TABLE `membership_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
