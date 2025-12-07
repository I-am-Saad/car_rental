-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 10:16 AM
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
-- Database: `car_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `discount_applied` tinyint(1) DEFAULT 0,
  `status` enum('pending','approved','cancelled','completed') DEFAULT 'pending',
  `refunded_amount` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `car_id`, `start_datetime`, `end_datetime`, `total_price`, `discount_applied`, `status`, `refunded_amount`, `created_at`) VALUES
(1, 2, 1, '2025-12-08 09:26:00', '2025-12-10 09:26:00', 240.00, 0, 'approved', 0.00, '2025-12-07 03:26:47'),
(2, 1, 2, '2025-12-08 09:27:00', '2025-12-09 09:27:00', 132.00, 0, 'pending', 0.00, '2025-12-07 03:27:41'),
(3, 2, 5, '2025-12-04 12:28:00', '2025-12-07 12:28:00', 108.00, 0, 'cancelled', 102.60, '2025-12-07 06:28:43'),
(4, 2, 4, '2025-12-07 13:11:00', '2025-12-08 13:11:00', 540.00, 0, 'pending', 0.00, '2025-12-07 07:11:30');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `seats` int(11) DEFAULT 4,
  `car_condition` varchar(80) DEFAULT 'Good',
  `image` varchar(255) DEFAULT 'uploads/default.jpg',
  `price_modifier` decimal(5,2) DEFAULT 1.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `type_id`, `name`, `seats`, `car_condition`, `image`, `price_modifier`, `created_at`) VALUES
(1, 1, 'Toyota Axio - A001', 4, 'Good', 'uploads/car1.jpg', 1.00, '2025-12-06 05:48:04'),
(2, 1, 'Honda Civic - A002', 4, 'Excellent', 'uploads/car2.jpg', 1.10, '2025-12-06 05:48:04'),
(3, 2, 'Toyota Coaster - B001', 16, 'Good', 'uploads/coaster.jpg', 1.30, '2025-12-06 05:48:04'),
(4, 3, 'Isuzu Truck - T001', 2, 'Fair', 'uploads/truck.jpg', 1.25, '2025-12-06 05:48:04'),
(5, 4, 'Yamaha Bike - M001', 2, 'Excellent', 'uploads/bike.jpg', 0.60, '2025-12-06 05:48:04');

-- --------------------------------------------------------

--
-- Table structure for table `car_types`
--

CREATE TABLE `car_types` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `base_price_per_hour` decimal(8,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_types`
--

INSERT INTO `car_types` (`id`, `name`, `base_price_per_hour`, `description`) VALUES
(1, 'Private Car', 5.00, 'Small private car per hour'),
(2, 'Mini Bus', 12.00, 'Mini bus per hour'),
(3, 'Truck', 18.00, 'Goods truck per hour'),
(4, 'Bike', 2.50, 'Motorbike per hour'),
(5, 'Private Car', 5.00, 'Small private car per hour'),
(6, 'Mini Bus', 12.00, 'Mini bus per hour'),
(7, 'Truck', 18.00, 'Goods truck per hour'),
(8, 'Bike', 2.50, 'Motorbike per hour');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `is_admin`, `created_at`) VALUES
(1, 'Saad', 'admin@gmail.com', '$2y$10$KXFLHJ6thOkdxIVzozFeWeovEufht6CCKx2OGrTyPNa9Ao4dH8co.', '01787870758', 1, '2025-12-06 05:11:27'),
(2, 'Fardin', 'fardin@gmail.com', '$2y$10$xMrXTBGEmQ.A9ob5N6JsN.vsAzmhBepnWYaxyAxkMTjkVNgUBXRqG', '01787870759', 0, '2025-12-06 05:13:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type_id` (`type_id`);

--
-- Indexes for table `car_types`
--
ALTER TABLE `car_types`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `car_types`
--
ALTER TABLE `car_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `car_types` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
