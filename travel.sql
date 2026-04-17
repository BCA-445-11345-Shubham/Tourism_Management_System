-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2026 at 08:25 AM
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
-- Database: `travel`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Approved','Rejected','Cancelled') DEFAULT 'Pending',
  `payment_mode` varchar(50) DEFAULT 'Cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `tour_id`, `booking_date`, `status`, `payment_mode`) VALUES
(9, 33, 4, '2026-04-09 16:17:35', 'Approved', 'Cash'),
(10, 33, 3, '2026-04-09 17:09:29', 'Pending', 'Cash'),
(11, 33, 2, '2026-04-10 02:20:17', 'Pending', 'Cash'),
(12, 41, 5, '2026-04-10 07:10:18', 'Approved', 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `complaint_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Open','Resolved') DEFAULT 'Open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`complaint_id`, `user_id`, `message`, `status`, `created_at`) VALUES
(2, 33, 'Pls Provide more details of the tour', 'Resolved', '2026-04-10 02:20:53');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Pending','Confirmed') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `amount`, `payment_status`) VALUES
(3, 9, 50000.00, 'Confirmed'),
(4, 12, 26000.00, 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `generated_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`ticket_id`, `booking_id`, `generated_date`) VALUES
(2, 9, '2026-04-09 16:18:06'),
(3, 12, '2026-04-10 07:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `tours`
--

CREATE TABLE `tours` (
  `tour_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `tours`
--

INSERT INTO `tours` (`tour_id`, `title`, `description`, `location`, `price`, `duration`, `image`, `created_at`) VALUES
(2, 'Winter', 'Manli Exploration', 'Manali', 40000.00, '4 Days', 'tour2.jpg', '2026-02-12 08:58:02'),
(3, 'Adventerous', 'Various Adventurous Activity \r\n', 'Kashmir', 80000.00, '6 Days', 'tour4.jpg', '2026-02-12 09:19:56'),
(4, 'Vaccations', 'Enjoyable Journy', 'leh', 50000.00, '3 Days', 'img2.webp', '2026-03-24 01:59:01'),
(5, 'Divine City ', 'Exploring Ghats and Temples ', 'Banaras ', 26000.00, '4  Days', 'tour3.jpg', '2026-04-10 02:23:19'),
(6, 'Summer Vacation', 'Manali ', 'manali', 5000.00, '3 days', 'tour1.jpg', '2026-04-10 07:12:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `verification_token` varchar(255) DEFAULT NULL,
  `is_verified` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `role`, `created_at`, `verification_token`, `is_verified`) VALUES
(4, 'Admin', 'admin1@gmail.com', 'admin123', NULL, 'admin', '2026-02-12 07:16:20', NULL, 0),
(6, 'Admin', 'admin@gmail.com', '$2y$10$Z02UnXAyoihw30CcPNe2v.0ktN39CoYYmyVy8P.CKXG/BnDBbUuzu', NULL, 'admin', '2026-02-12 07:24:24', NULL, 0),
(23, 'Shubham', 'kumarshubham@gmail.com', '$2y$10$6ejnN4grwiV8HSUJt3cDbudq9Ztqg/3yQztIPr0C/2t8tY6RouDLm', NULL, 'user', '2026-04-09 13:13:16', '5dc615db21de1a9e049b96b56168f023edcff67b16e36a915ba50587e1d3e33b', 0),
(33, 'shubham', 'shubham7600234@gmail.com', '$2y$10$kAgooN04UGXsGfzc2Qb//uCDQKFKlSSJZI5QcOkTTdq6D1bjKvRyW', NULL, 'user', '2026-04-09 13:56:34', '456a7a2cf5ddc7bcf0d639c4dc95b2d2129ce0b38df20e851549f7e31fd2fb5a', 1),
(34, 'sah', 'sah.subham2000@gmail.com', '$2y$10$/bhGO88CDnQUVEtGuCHO5uQa5T1yJMDmML/T4zd0.BGPHcv0E27sW', NULL, 'user', '2026-04-09 14:33:47', '88bf0e8d1be6950e9e08543b771c8893a91c2b77bb4511b3146ee84ff79968cf', 0),
(37, 'Piyush', 'piyush@gmail.com', 'piyush123', NULL, 'admin', '2026-04-10 03:05:19', NULL, 0),
(39, 'N_Admin', 'newadmin@gmail.com', '$2y$10$aZE4DVsnxkvjk6XtBHV4/OMDIEB27MCek0sHCuMmNfcM/8N05dqEq', NULL, 'admin', '2026-04-10 03:12:09', NULL, 0),
(41, 'Shubham', 'kumarshubham96310@gmail.com', '$2y$10$lDsix1C7hq6QXLyE2ejNg.s8MUKotmDCyxasxdmLoI1wrSoCAMooW', NULL, 'user', '2026-04-10 07:09:17', '8d8b1fe3aa31a71d451d302872f433939a5848ceee9f47d2f2bde52985ab4634', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `tour_id` (`tour_id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`complaint_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`ticket_id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`tour_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tours`
--
ALTER TABLE `tours`
  MODIFY `tour_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`tour_id`) ON DELETE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
