-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 07, 2026 at 06:53 AM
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
-- Database: `taxistand`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `passenger_id` int(11) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `pickup_location` varchar(255) NOT NULL,
  `drop_location` varchar(255) NOT NULL,
  `fare` decimal(10,0) DEFAULT NULL,
  `taxi_id` int(11) DEFAULT NULL,
  `taxi_type` varchar(50) NOT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `status` enum('pending','accepted','on_ride','started','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `passenger_id`, `driver_id`, `pickup_location`, `drop_location`, `fare`, `taxi_id`, `taxi_type`, `promo_code`, `status`, `created_at`) VALUES
(1, 2, 4, 'Central ParkLahore', 'DHA-Phase1', NULL, NULL, 'Standard', NULL, '', '2026-02-03 10:18:32'),
(2, 2, 4, 'model town', 'lahore', NULL, NULL, 'Economy', NULL, '', '2026-02-03 11:12:49'),
(3, 2, 5, 'sheikhupra', 'lahore', NULL, 1, 'Standard', NULL, 'accepted', '2026-02-05 07:22:43'),
(4, 2, NULL, 'sheikhupra', 'Engineering Town', 650, NULL, 'Standard', '', 'cancelled', '2026-02-05 07:45:04'),
(5, 2, 4, 'Faisalabad', 'lahore', 1200, NULL, 'Premium', '', 'completed', '2026-02-05 08:09:42'),
(6, 2, 4, 'Islamabad', 'Lahore', 1200, NULL, 'Premium', '', 'completed', '2026-02-05 15:15:53'),
(7, 2, 4, 'Anarkali', 'DHA', 650, NULL, 'Standard', '', 'started', '2026-02-05 15:16:07'),
(8, 2, 4, 'Kahna', 'Al-Haram Garden', 350, NULL, 'Economy', '', 'completed', '2026-02-05 15:16:26');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `driver_id` int(11) NOT NULL,
  `availability_status` enum('available','busy','offline') DEFAULT 'available',
  `current_vehicle` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`driver_id`, `availability_status`, `current_vehicle`) VALUES
(4, 'available', NULL),
(5, 'available', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `passengers`
--

CREATE TABLE `passengers` (
  `passenger_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `dob` date NOT NULL,
  `role` enum('admin','user','driver') DEFAULT 'user',
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passengers`
--

INSERT INTO `passengers` (`passenger_id`, `name`, `email`, `password`, `phone`, `address`, `dob`, `role`, `reg_date`, `created_at`) VALUES
(1, 'System Admin', 'admin@taxi.com', '$2y$10$8S.9YfW5P8MhGkY.S7qY9.N8E6rF.y7mXjR0W5L3Tz9G1q2v3w4e5', '0000000000', 'Office 1, Taxi Stand', '1990-01-01', 'admin', '2026-02-03 08:19:18', '2026-02-03 09:35:59'),
(2, 'Rida Waris', 'rainbowcodex0.5@gmail.com', '$2y$10$jJnTWOc1OvOe05LIfC1ITuKVE2hzvH5XS1jrBpNno5x6rwXHsN4z2', '03374951534', 'Lahore, Al_Haram Garden 163-A', '1995-09-01', 'user', '2026-02-03 08:51:10', '2026-02-03 09:35:59'),
(3, 'Rashid Raza', 'Rashid@gmail.com', '$2y$10$rjXhhqJ8cHKfYuCNbphEmOKJ7X/nH2Q3NaDoFPwPEd.BU6blIQFBC', '03007654321', 'Khariyan', '1998-06-09', 'admin', '2026-02-03 08:53:02', '2026-02-03 09:35:59'),
(4, 'Ali Khan', 'AliKhan@gmail.com', '$2y$10$SO9pCklp7Gb0cMoPWUCHrONs3sbzbTYkILT3lg4MxY.Fpk9QoQRsa', '03211234567', 'Lahore', '1994-07-05', 'driver', '2026-02-03 09:04:56', '2026-02-03 09:35:59'),
(5, 'Hamza Khan', 'HamzaKhan1@gmail.com', '$2y$10$lIrMGDQBanp9.E57wxXRxOP5d2s9ITla9p4hmtaus0AS4njtX9MSq', '03331234567', 'Lahore', '2011-07-11', 'driver', '2026-02-05 07:02:01', '2026-02-05 07:02:01');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `taxis`
--

CREATE TABLE `taxis` (
  `taxi_id` int(11) NOT NULL,
  `vehicle_number` varchar(50) NOT NULL,
  `model` varchar(100) NOT NULL,
  `type` enum('Standard','Premium','Economy') NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `status` enum('Available','Busy','Maintenance') DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `taxis`
--

INSERT INTO `taxis` (`taxi_id`, `vehicle_number`, `model`, `type`, `driver_id`, `status`, `created_at`) VALUES
(1, 'XYZ-123', 'Honda', 'Premium', NULL, 'Busy', '2026-02-05 05:38:52'),
(2, 'ABC-456', 'Toyota', 'Economy', NULL, 'Available', '2026-02-05 05:39:13'),
(3, 'AXZ-098', 'Havali', 'Standard', NULL, 'Available', '2026-02-05 15:56:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','driver','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `role`, `created_at`) VALUES
(1, 'Rida Waris', 'rida@example.com', '12345', NULL, 'user', '2026-02-03 12:14:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `passenger_id` (`passenger_id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`driver_id`);

--
-- Indexes for table `passengers`
--
ALTER TABLE `passengers`
  ADD PRIMARY KEY (`passenger_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_booking_payment` (`booking_id`);

--
-- Indexes for table `taxis`
--
ALTER TABLE `taxis`
  ADD PRIMARY KEY (`taxi_id`),
  ADD UNIQUE KEY `vehicle_number` (`vehicle_number`),
  ADD KEY `driver_id` (`driver_id`);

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
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `passengers`
--
ALTER TABLE `passengers`
  MODIFY `passenger_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `taxis`
--
ALTER TABLE `taxis`
  MODIFY `taxi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`passenger_id`);

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `fk_passenger_driver` FOREIGN KEY (`driver_id`) REFERENCES `passengers` (`passenger_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_booking_payment` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE;

--
-- Constraints for table `taxis`
--
ALTER TABLE `taxis`
  ADD CONSTRAINT `taxis_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `passengers` (`passenger_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
