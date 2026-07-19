-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2026 at 08:00 PM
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
-- Database: `kopi_kuylah`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` enum('minuman','makanan') NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `image_url`) VALUES
('p1', 'Kopi Susu Gula Aren', 'minuman', 15000, 43, 'assets/images/products/kopi-aren.jpg'),
('p2', 'Americano STRONG', 'minuman', 12000, 30, 'assets/images/products/americano.jpg'),
('p3', 'Es Kopi Latte', 'minuman', 16000, 28, 'assets/images/products/kopi-kampus.jpg'),
('p7', 'Roti Bakar Coklat Keju', 'makanan', 12000, 19, 'assets/images/products/roti-bakar.jpg'),
('p8', 'Pisang Goreng Crispy', 'makanan', 10000, 25, 'assets/images/products/pisang-goreng.jpg'),
('p_6a5b890c7cea9', 'Mie Goreng', 'makanan', 12000, 18, 'assets/images/products/prod_6a5b890c7c975.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `meta_key` varchar(50) NOT NULL,
  `meta_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`meta_key`, `meta_value`) VALUES
('account_no', '4910644195'),
('owner_name', 'Ahmad Faqih Mudhohi'),
('qris_image', 'assets/images/qris.png'),
('shop_name', 'Kopi Kuylah NIH');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` varchar(50) NOT NULL,
  `time` bigint(20) NOT NULL,
  `total` int(11) NOT NULL,
  `payment` enum('tunai','qris') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `time`, `total`, `payment`) VALUES
('tx_6a5b881b38b49', 1784383515000, 12000, 'qris'),
('tx_6a5b896873c01', 1784383848000, 16000, 'qris'),
('tx_6a5b8a145f363', 1784384020000, 60000, 'qris'),
('tx_6a5d086e323e1', 1784481902000, 15000, 'tunai'),
('tx_6a5d0b56a6dd5', 1784482646000, 40000, 'qris');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(50) DEFAULT NULL,
  `product_id` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `category` varchar(20) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `product_id`, `name`, `category`, `qty`, `price`) VALUES
(1, 'tx_6a5b881b38b49', 'p7', 'Roti Bakar Coklat Keju', 'makanan', 1, 12000),
(2, 'tx_6a5b896873c01', 'p3', 'Es Kopi Kampus', 'minuman', 1, 16000),
(3, 'tx_6a5b8a145f363', 'p2', 'Americano', 'minuman', 5, 12000),
(4, 'tx_6a5d086e323e1', 'p1', 'Kopi Susu Gula Aren', 'minuman', 1, 15000),
(5, 'tx_6a5d0b56a6dd5', 'p_6a5b890c7cea9', 'Mie Goreng', 'makanan', 2, 12000),
(6, 'tx_6a5d0b56a6dd5', 'p3', 'Es Kopi Latte', 'minuman', 1, 16000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`meta_key`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
