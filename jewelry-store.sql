-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 27, 2026 at 04:49 PM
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
-- Database: `jewelry-store`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'hour', 'hourahmed080@gmail.com', 'thanks', '2026-03-27 09:41:14'),
(2, 'ahmed', 'ahmed@gmail.com', 'nice', '2026-03-27 09:56:53'),
(3, 'mohamed', 'mohamed088@gmail.com', 'thanks for this nice ring', '2026-03-27 12:00:31');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`) VALUES
(2, 'Silver Necklace', 350.00, 'silver_necklace.jpg'),
(3, 'Pearl Earrings', 150.00, 'pearl_earrings.jpg'),
(4, 'Diamond Bracelet', 500.00, 'diamond_bracelet.jpg'),
(5, 'Emerald Ring', 400.00, 'emerald_ring.jpg'),
(6, 'Ruby Necklace', 450.00, 'ruby_necklace.jpg'),
(7, 'Sapphire Earrings', 380.00, 'sapphire_earrings.jpg'),
(8, 'Charm Bracelet', 220.00, 'charm_bracelet.jpg'),
(9, 'Luxury Watch', 1000.00, 'luxury_watch.jpg'),
(10, 'Gold Hoop Earrings', 180.00, 'gold_hoop_earrings.jpg'),
(11, 'Gold Ring', 1200.00, 'golden_ring.jpg'),
(12, 'Celeste Ring', 1500.00, 'celeste_ring.jpg'),
(13, 'Aurora Necklace', 2100.00, 'aurora_necklace.jpg'),
(14, 'Luna Earrings', 1800.00, 'luna_earrings.jpg'),
(15, 'Stella Bracelet', 2000.00, 'stella_bracelet.jpg'),
(16, 'Nova Pendant', 2300.00, 'nova_pendant.jpg'),
(17, 'Orion Ring', 2500.00, 'orion_ring.jpg'),
(18, 'Eclipse Earrings', 2700.00, 'eclipse_earrings.jpg'),
(19, 'Solace Necklace', 1900.00, 'solace_necklace.jpg'),
(20, 'Radiance Bracelet', 2200.00, 'radiance_bracelet.jpg'),
(21, 'Twilight Pendant', 2400.00, 'twilight_pendant.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
