-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 02:34 PM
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
-- Database: `magazin2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `quantity`, `image_url`) VALUES
(1, 'Rochie midi din satin', 'femei', 249.00, 12, 'https://placehold.co/400x500?text=Rochie+midi'),
(2, 'Bluza din in', 'femei', 129.00, 20, 'https://placehold.co/400x500?text=Bluza+in'),
(3, 'Blugi mom fit', 'femei', 179.00, 15, 'https://placehold.co/400x500?text=Blugi+mom+fit'),
(4, 'Pulover tricotat', 'femei', 159.00, 18, 'https://placehold.co/400x500?text=Pulover'),
(5, 'Fusta plisata', 'femei', 139.00, 10, 'https://placehold.co/400x500?text=Fusta+plisata'),
(6, 'Camasa din bumbac', 'barbati', 149.00, 25, 'https://placehold.co/400x500?text=Camasa'),
(7, 'Blugi slim fit', 'barbati', 189.00, 14, 'https://placehold.co/400x500?text=Blugi+slim+fit'),
(8, 'Hanorac cu gluga', 'barbati', 169.00, 22, 'https://placehold.co/400x500?text=Hanorac'),
(9, 'Tricou basic', 'barbati', 59.00, 40, 'https://placehold.co/400x500?text=Tricou'),
(10, 'Geaca din denim', 'barbati', 279.00, 8, 'https://placehold.co/400x500?text=Geaca+denim'),
(11, 'Geanta din piele ecologica', 'accesorii', 199.00, 10, 'https://placehold.co/400x500?text=Geanta'),
(12, 'Esarfa din lana', 'accesorii', 89.00, 30, 'https://placehold.co/400x500?text=Esarfa'),
(13, 'Curea din piele', 'accesorii', 99.00, 25, 'https://placehold.co/400x500?text=Curea'),
(14, 'Sapca din bumbac', 'accesorii', 49.00, 35, 'https://placehold.co/400x500?text=Sapca'),
(15, 'Ochelari de soare', 'accesorii', 79.00, 20, 'https://placehold.co/400x500?text=Ochelari'),
(16, 'Adidasi albi din piele', 'incaltaminte', 299.00, 16, 'https://placehold.co/400x500?text=Adidasi'),
(17, 'Botine cu toc', 'incaltaminte', 349.00, 9, 'https://placehold.co/400x500?text=Botine'),
(18, 'Sandale cu bareta', 'incaltaminte', 159.00, 12, 'https://placehold.co/400x500?text=Sandale'),
(19, 'Mocasini din piele', 'incaltaminte', 259.00, 11, 'https://placehold.co/400x500?text=Mocasini'),
(20, 'Ghete de iarna', 'incaltaminte', 389.00, 7, 'https://placehold.co/400x500?text=Ghete');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD CONSTRAINT `tbl_cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
