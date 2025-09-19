-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 10:55 AM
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
-- Database: `track_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `bid` varchar(100) NOT NULL,
  `uemail` varchar(100) NOT NULL,
  `uphone` varchar(111) NOT NULL,
  `pickupCity` varchar(100) NOT NULL,
  `deliveryCity` varchar(100) NOT NULL,
  `pickupDate` date NOT NULL,
  `pickupTime` time NOT NULL,
  `cargoType` varchar(100) NOT NULL,
  `cargoWeight` varchar(50) NOT NULL,
  `truckType` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `createdAt` datetime NOT NULL,
  `da` varchar(111) NOT NULL,
  `latitude` varchar(100) NOT NULL,
  `longitude` varchar(255) NOT NULL,
  `gid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `bid`, `uemail`, `uphone`, `pickupCity`, `deliveryCity`, `pickupDate`, `pickupTime`, `cargoType`, `cargoWeight`, `truckType`, `price`, `status`, `createdAt`, `da`, `latitude`, `longitude`, `gid`) VALUES
(12, 'TRK-LYRS8U-6TZ', 'user@gmail.com', '0750831359', 'Arusha', 'Morogoro', '2025-05-21', '09:00:00', 'General', '21', 'Secure Transport', 10100000.00, 'pending', '2025-05-20 13:20:18', 'none', '', '', 0),
(13, 'TRK-Q42TO8-GS3', 'user@gmail.com', '0750831367', 'Arusha', 'Morogoro', '2025-05-24', '08:00:00', 'Perishable', '34', 'Refrigerated Truck', 8080000.00, 'pending', '2025-05-20 13:24:31', 'none', '', '', 0),
(14, 'TRK-O39DSX-085', 'user@gmail.com', '0750831399', 'Arusha', 'Morogoro', '2025-06-07', '09:00:00', 'Fragile', '23', 'Small Van', 3030050.00, 'arrived', '2025-06-02 18:29:52', 'driver1@gmail.com', '-3.3663743', '36.6773504', 21);

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `km` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `km`) VALUES
(2, 'Morogoro', '202'),
(3, 'Dodoma', '106');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(111) NOT NULL,
  `email` varchar(222) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `mobile` varchar(40) NOT NULL,
  `onjob` varchar(30) NOT NULL,
  `latitude` varchar(100) NOT NULL,
  `longitude` varchar(100) NOT NULL,
  `gid` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `email`, `password`, `firstname`, `lastname`, `mobile`, `onjob`, `latitude`, `longitude`, `gid`) VALUES
(17, 'driver1@gmail.com', '12345', 'mox', 'driver', '0746831395', '1', '-3.3663743', '36.6773504', 21),
(21, 'driver2@gmail.com', '12345', 'jack', 'driver', '0746831388', '0', '-6.7924', '39.2083', 22);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(111) NOT NULL,
  `email` varchar(222) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `mobile` varchar(40) NOT NULL,
  `role` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `firstname`, `lastname`, `mobile`, `role`) VALUES
(1, 'admin@gmail.com', '12345', 'admin1', 'mox', '0712345876', '1'),
(2, 'user@gmail.com', '12345', 'user1', 'mox', '0712345678', '2'),
(12, 'user2@gmail.com', '12345', 'Mary', 'Kuba', '0750831359', '2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
