-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 28, 2026 at 03:34 PM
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
-- Database: `store`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` float NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`) VALUES
(1, 'PS5 Controller', 1500, 'images/ps5-controller.jpg', 'High quality controller'),
(2, 'Gaming Headset', 800, 'images/gaming-headset.jpg', 'Clear sound for gamers'),
(3, 'Gaming Keyboard\r\n', 1200, 'images/keyboard.jpg\r\n', 'Mechanical keyboard'),
(4, 'Gaming Mouse', 700, 'images/mouse.jpg\r\n', 'High precision mouse'),
(5, 'Console', 7500, 'images/console.jpg', 'Next-gen gaming console'),
(6, 'Xbox Controller', 1400, 'images/xBox-Controller.jpg', 'High quality controller'),
(7, 'Gaming Chair', 2500, 'images/Gaming Chair.jpg', 'Comfortable chair for long sessions'),
(8, 'VR Headset', 3500, 'images/VR Headset.jpg', 'Virtual reality headset'),
(9, 'RGB Keyboard', 1200, 'images/RGB Keyboard.jpg', 'Mechanical keyboard with RGB'),
(10, 'Gaming Mousepad', 300, 'images/GamingMousepad.jpg', 'Large and smooth surface');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
