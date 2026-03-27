-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2025 at 12:48 PM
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
-- Database: `estore`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zipcode` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `first_name`, `last_name`, `address`, `city`, `state`, `zipcode`, `email`, `password`, `created_at`) VALUES
(3, 'Shweta', 'Babar', 'Madhanvnagar', 'Sangli', 'Maharashtra', '416416', 'shweta@gmail.com', '$2y$10$eBxoBwAAnoAaWlSBZH/dg.bV4gbDloat4AI9BFY3jBjbZNQPfQ9cS', '2025-08-04 07:28:37'),
(4, 'Admin', '', 'Sangli', 'sangli', 'Maharashtra', '416416', 'admin@gmail.com', '$2y$10$9lU1TIbHiYYiiYI2ev.EZ.hR3qfl0wdapF57x4ciruS0dikTvQ75O', '2025-08-04 08:17:21'),
(5, 'Sakshi', 'Devkar', 'Sangli', 'Sangli', 'Maharashtra', '416416', 'sakshi@gmail.com', '$2y$10$dE95NhMVNCLwtpG0PyRk0OFdd3qhv3atInkpJ4yGYGrnUU4unDBQW', '2025-08-08 10:26:09');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category` varchar(45) DEFAULT NULL,
  `parent_category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category`, `parent_category_id`) VALUES
(1, 'Men', NULL),
(2, 'Women', NULL),
(3, 'Accessories', NULL),
(4, 'Casual Wear', 1),
(5, 'Party Wear', 2),
(6, 'Foot Wear', 2),
(7, 'Accessories', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `orderId` int(11) NOT NULL,
  `productId` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  `amount` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`orderId`, `productId`, `qty`, `price`, `amount`) VALUES
(1, 3, 1, 600, 600),
(1, 2, 1, 500, 500),
(2, 1, 1, 999, 999),
(2, 2, 1, 500, 500),
(3, 1, 1, 999, 999),
(3, 2, 1, 500, 500),
(5, 1, 1, 999, 999),
(5, 2, 1, 500, 500),
(6, 1, 1, 999, 999),
(6, 2, 1, 500, 500),
(6, 3, 1, 600, 600),
(6, 4, 1, 450, 450),
(6, 5, 1, 700, 700),
(7, 7, 1, 100, 100),
(7, 11, 1, 250, 250),
(7, 8, 1, 100, 100),
(7, 1, 1, 999, 999);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderId` int(11) NOT NULL,
  `orderDate` datetime DEFAULT current_timestamp(),
  `userName` varchar(100) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `city` varchar(45) DEFAULT NULL,
  `state` varchar(45) DEFAULT NULL,
  `pin` varchar(10) DEFAULT NULL,
  `total` decimal(10,0) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderId`, `orderDate`, `userName`, `address`, `city`, `state`, `pin`, `total`, `userId`) VALUES
(1, '2025-07-31 09:37:38', 'Sachin Khot', 'Khanbhag', 'Sangli', 'Maharashtra', '416416', 1100, 1),
(2, '2025-08-01 13:24:28', 'Sachin Khot', 'Khanbhag', 'Sangli', 'Maharashtra', '416416', 1499, 1),
(3, '2025-08-01 13:25:03', 'Sachin Khot', 'Khanbhag', 'Sangli', 'Maharashtra', '416416', 1499, 1),
(5, '2025-08-04 12:11:35', 'Sachin Khot', 'Khanbhag', 'Sangli', 'Maharashtra', '416416', 1499, 1),
(6, '2025-08-04 12:15:03', 'Sakshi Devkar', 'Madhavnagar', 'Sangli', 'Maharashtra', '416406', 3249, 3),
(7, '2025-08-04 12:17:47', 'Pooja  Vasekar', 'Junoni', 'Sangola', 'Maharashtra', '411411', 1449, 4),
(8, '2025-08-08 15:35:12', 'Prachi Patil', 'Near Star Mall,Pune', 'Pune', 'Maharashtra', '410408', 600, 6),
(9, '2025-08-08 15:30:05', 'Nirav Desai', 'Gurgaon', 'Pune', 'Maharashtra', '410410', 450, 9),
(10, '2025-08-08 15:35:12', 'Manava Raje', 'Mumbai', 'Mumbai', 'Maharashtra', '409409', 1300, 10);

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `product_description`, `price`, `ratings`, `category_id`, `product_img`, `keywords`) VALUES
(1, 'Jacket', 'Black Jacket with fur', 999, 5, 5, 'shop-1.jpg', 'jacket,woolen,black'),
(2, 'Purse', 'Very nice Purse', 500, 3, 7, 'shop-2.jpg', 'bag,purse,leather,black'),
(3, 'Dress', 'Nice party dress', 600, 4, 5, 'shop-3.jpg', 'dress,party,frock'),
(4, 'Denim Jeans', 'Jeans made of Denim', 450, 4, 4, 'shop-4.jpg', 'denim,jeans,casual,pant'),
(5, 'Laced Boots', 'Premimum leather boots', 700, 4, 6, 'shop-5.jpg', 'boots,laced,yellow'),
(6, 'Back Pack', 'Spacious backpack', 200, 5, 7, 'shop-6.jpg', 'leather,black,bag'),
(7, 'Ear rings', 'Beautiful Earrings', 100, 4, 7, 'shop-7.jpg', 'ear,rings,blue,golden'),
(8, 'Scarf', 'Matching Scarf', 100, 4, 7, 'shop-8.jpg', 'scarf,chocolate,party'),
(9, 'Boots', 'Black Leather boots', 1200, 4, 6, 'shop-9.jpg', 'leather,black,boots'),
(11, 'Necklace', 'Stylish Necklace', 250, 3, 7, 'shop-12.jpg', 'Necklace'),
(12, 'SmartWatch', 'SmartWatch, Blutooth connected', 2500, 4, 7, 'shop-11.jpg', 'watch,smart');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `firstName`, `lastName`, `address`, `city`, `state`, `pin`, `PASSWORD`) VALUES
(1, 'sk@gmail.com', 'Sachin', 'Khot', 'Khanbhag', 'Sangli', 'Maharashtra', '416416', '$2b$10$fvjGJppND6wT16D2NvyiWeyve5ZNeC1Aeq.sZdHGLSa8o465P0GLW'),
(2, 'sa@sasa.com', 'sa', 'sa', 'sa', 'sa', 'sa', '123456', '$2b$10$UPscoZ7wTW49tb6i5uvws.jURmcE4g79Ppb9HldjnWrIZFsR1Y8I2'),
(3, 'devkarsakshi@gmail.com', 'Sakshi', 'Devkar', 'Madhavnagar', 'Sangli', 'Maharashtra', '416406', '$2b$10$ElleWcLwZthxnFAUSGHSJe7Dn4ov60f6FJ/lWdFK2UuDpv9JM.WXS'),
(4, 'pooja@gmail.com', 'Pooja ', 'Vasekar', 'Junoni', 'Sangola', 'Maharashtra', '411411', '$2b$10$/BG/HIXApo1WQNImNfNmKuxCXulJueSL/f0PHFS6qtk7AoIyve/Zi'),
(5, 'vaishu@gmail.com', 'Vaishnavi', 'Bendugade', 'Laxmi Mandir Kupwad', 'Sangli', 'Maharashtra', '416410', '$2b$10$fAA6ZQREqqYb5QyhCZqz6OuEQ1YanRz9a6deg.IyNSP.LO3lDUgRK'),
(6, 'prachi@gmail.com', 'Prachi', 'Patil', 'Near Star Mall, Pune', 'Pune', 'Maharashtra', '410408', '$2b$10$ChF.zwZzyvbmpRbnwCCwx.L966a7Af0VjT/a7U2uSJcavFhE98.Mm'),
(7, 'tulsi@gmail.com', 'Tulsi', 'Naik', 'Kurundwad', 'Kolhapur', 'Maharashtra', '411411', '$2b$10$Wpbiv3hZtthy/sI/hqlwkumFW3K1Clkpq/j/AnMi2VWEn4Czcqh.i'),
(8, 'sanika@gmail.com', 'Sanika', 'Mane', 'Kolhapur', 'Kolhapur', 'Maharashtra', '406406', '$2b$10$zW8Rw.5U2mmuefujF9b89.M8WsQzyMQUYZyrzH3QgZBMl0b4uR0EC'),
(9, 'nirav@gmail.com', 'Nirav', 'Desai', 'Gurgaon', 'Pune', 'Maharashtra', '410410', '$2b$10$b1r4AJynK4WAJps9mTlCy.QyUcXtfUPlIEaw6pXPAPRYWK6HoLNp6'),
(10, 'manava@gmail.com', 'Manava', 'Raje', 'Mumbai', 'Mumbai', 'Maharashtra', '409409', '$2b$10$B3GaIyoUHdmiGDMAYREMZeDAEerQ3/3wKtL8Sql3VeAa.hlWe9SV2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD KEY `FK_orderId_idx` (`orderId`),
  ADD KEY `FK_productId_idx` (`productId`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderId`),
  ADD KEY `FK_User_idx` (`userId`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `FK_orderId` FOREIGN KEY (`orderId`) REFERENCES `orders` (`orderId`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `FK_User` FOREIGN KEY (`userId`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `FK_Products_Categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
