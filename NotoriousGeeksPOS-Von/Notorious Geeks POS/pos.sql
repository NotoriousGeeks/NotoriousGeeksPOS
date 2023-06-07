-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2023 at 12:26 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `admin_type` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_username`, `password`, `admin_type`) VALUES
('admin', 'password', 'super'),
('Von Andrew Castillo', '$2y$10$pbpgc19jtEh3l9bhmamBouEBb7c9F/yzWBbXJeRxAq3g0QhZsE6.W', 'regular'),
('Von Andrew Moreno', '$2y$10$bM3bt5OBmmFc0ome1Y7UtOdcGrt5GBeMnkbL1tQHXnR3wFqzwvyNa', 'regular');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `admin_username` varchar(30) NOT NULL,
  `time_in` time DEFAULT NULL,
  `time_out` time DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`admin_username`, `time_in`, `time_out`, `date`, `time`) VALUES
('admin', '18:07:29', '18:08:55', '2023-06-07', '18:08:55');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `admin_username` varchar(20) NOT NULL,
  `product_name` varchar(20) NOT NULL,
  `product_quantity` int(30) UNSIGNED NOT NULL,
  `product_price` double UNSIGNED NOT NULL,
  `product_category` varchar(20) NOT NULL,
  `image_url` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `admin_username`, `product_name`, `product_quantity`, `product_price`, `product_category`, `image_url`) VALUES
(120938, 'admin', 'Von', 996, 100, 'Sandwich', 'IMG-647ed04eaa8007.17624651.png'),
(123124, 'admin', 'Jetlog', 0, 20, 'Sandwich', 'IMG-647eef5729ce83.62691811.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `total_sales_id` int(11) NOT NULL,
  `product_name` varchar(20) NOT NULL,
  `product_id` int(11) NOT NULL,
  `total_sales` double UNSIGNED NOT NULL,
  `total_quantity_sold` int(11) UNSIGNED NOT NULL,
  `product_price_per_unit` double UNSIGNED NOT NULL,
  `sales_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`total_sales_id`, `product_name`, `product_id`, `total_sales`, `total_quantity_sold`, `product_price_per_unit`, `sales_date`) VALUES
(11, 'Von', 120938, 400, 4, 100, '2023-06-06'),
(12, 'Jetlog', 123124, 200, 10, 20, '2023-06-07');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `reference_id` varchar(20) NOT NULL,
  `admin_username` varchar(20) NOT NULL,
  `product_name` varchar(20) NOT NULL,
  `product_sales` double UNSIGNED NOT NULL,
  `product_quantity` int(11) UNSIGNED NOT NULL,
  `product_price` double UNSIGNED NOT NULL,
  `purchase_date` date NOT NULL,
  `purchase_time` time NOT NULL,
  `void` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sales_id`, `product_id`, `reference_id`, `admin_username`, `product_name`, `product_sales`, `product_quantity`, `product_price`, `purchase_date`, `purchase_time`, `void`) VALUES
(17, 120938, '335603353505627', 'admin', 'Von', 100, 1, 100, '2023-06-06', '14:21:16', 1),
(18, 120938, '462460340037048', 'admin', 'Von', 100, 1, 100, '2023-06-07', '12:57:06', 1),
(19, 123124, '462460340037048', 'admin', 'Jetlog', 20, 1, 20, '2023-06-07', '12:57:06', 1),
(20, 123124, '336060085137442', 'admin', 'Jetlog', 180, 9, 20, '2023-06-07', '13:04:08', 0),
(21, 120938, '336060085137442', 'admin', 'Von', 200, 2, 100, '2023-06-07', '13:04:08', 0),
(22, 123124, '268146756560314', 'admin', 'Jetlog', 20, 1, 20, '2023-06-07', '13:43:14', 0),
(23, 120938, '846643683786663', 'Von Andrew Castillo', 'Von', 200, 2, 100, '2023-06-07', '13:43:47', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_username`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD KEY `admin_username` (`admin_username`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `admin_username` (`admin_username`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`total_sales_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sales_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `admin_username` (`admin_username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `total_sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `admin_username` FOREIGN KEY (`admin_username`) REFERENCES `admin` (`admin_username`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`admin_username`) REFERENCES `admin` (`admin_username`);

--
-- Constraints for table `report`
--
ALTER TABLE `report`
  ADD CONSTRAINT `report_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`admin_username`) REFERENCES `admin` (`admin_username`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
