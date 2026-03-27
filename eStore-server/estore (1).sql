-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 06:43 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `estore`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category` varchar(45) DEFAULT NULL,
  `parent_category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category`, `parent_category_id`) VALUES
(1, 'Men', NULL),
(2, 'Women', NULL),
(3, 'Kids', NULL),
(4, 'Casual Wear', 1),
(5, 'Party Wear', 2),
(6, 'Foot Wear', 2),
(7, 'Accessories', 3);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(45) DEFAULT NULL,
  `product_description` varchar(100) DEFAULT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  `ratings` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_img` varchar(45) DEFAULT NULL,
  `keywords` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `product_description`, `price`, `ratings`, `category_id`, `product_img`, `keywords`) VALUES
(1, 'Jacket', 'Black Jacket with fur', '999', 5, 5, 'shop-1.jpg', 'jacket,woolen,black'),
(2, 'Purse', 'Very nice Purse', '500', 3, 7, 'shop-2.jpg', 'bag,purse,leather,black'),
(3, 'Dress', 'Nice party dress', '600', 4, 5, 'shop-3.jpg', 'dress,party,frock'),
(4, 'Denim Jeans', 'Jeans made of Denim', '450', 4, 4, 'shop-4.jpg', 'denim,jeans,casual,pant'),
(5, 'Laced Boots', 'Premimum leather boots', '700', 4, 6, 'shop-5.jpg', 'boots,laced,yellow'),
(6, 'Back Pack', 'Spacious backpack', '200', 5, 7, 'shop-6.jpg', 'leather,black,bag'),
(7, 'Ear rings', 'Beautiful Earrings', '100', 4, 7, 'shop-7.jpg', 'ear,rings,blue,golden'),
(8, 'Scarf', 'Matching Scarf', '100', 4, 7, 'shop-8.jpg', 'scarf,chocolate,party'),
(9, 'Boots', 'Black Leather boots', '1200', 4, 6, 'shop-9.jpg', 'leather,black,boots');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(45) NOT NULL,
  `firstName` varchar(45) DEFAULT NULL,
  `lastName` varchar(45) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `city` varchar(45) DEFAULT NULL,
  `state` varchar(45) DEFAULT NULL,
  `pin` varchar(10) DEFAULT NULL,
  `PASSWORD` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `firstName`, `lastName`, `address`, `city`, `state`, `pin`, `PASSWORD`) VALUES
(1, 'sk@gmail.com', 'Sachin', 'Khot', 'Khanbhag', 'Sangli', 'Maharashtra', '416416', '$2b$10$fvjGJppND6wT16D2NvyiWeyve5ZNeC1Aeq.sZdHGLSa8o465P0GLW');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_Products_Categories_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `FK_Products_Categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
