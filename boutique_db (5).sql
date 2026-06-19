-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 20, 2023 at 06:27 PM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


--
-- Database: `boutique_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `13_cart`
--

DROP TABLE IF EXISTS `13_cart`;
CREATE TABLE IF NOT EXISTS `13_cart` (
  `cart_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `quantity` int DEFAULT '1',
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `SizeSelected` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`cart_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `13_cart`
--

INSERT INTO `13_cart` (`cart_id`, `product_id`, `product_name`, `product_price`, `photo_path`, `quantity`, `total_amount`, `SizeSelected`) VALUES
(2, 6, 'Off-White Soft Net Bridal Saree', '45000.00', './img/wedding saree.webp', 2, '45000.00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

DROP TABLE IF EXISTS `billing`;
CREATE TABLE IF NOT EXISTS `billing` (
  `billing_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int DEFAULT NULL,
  `billing_full_name` varchar(255) DEFAULT NULL,
  `billing_address` varchar(255) DEFAULT NULL,
  `billing_city` varchar(255) DEFAULT NULL,
  `billing_state` varchar(255) DEFAULT NULL,
  `billing_zip` varchar(20) DEFAULT NULL,
  `billing_country` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`billing_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `cart_name` varchar(255) DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `booking_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'sucess',
  PRIMARY KEY (`booking_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_details`
--

DROP TABLE IF EXISTS `booking_details`;
CREATE TABLE IF NOT EXISTS `booking_details` (
  `booking_detail_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `selected_size` varchar(20) DEFAULT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`booking_detail_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `booking_details`
--

INSERT INTO `booking_details` (`booking_detail_id`, `booking_id`, `product_id`, `product_name`, `product_price`, `photo_path`, `quantity`, `total_amount`, `selected_size`, `user_id`) VALUES
(1, 1, 5, 'Pink Organza Saree', '23890.00', './img/saree.webp', 2, '23890.00', 'S', 10),
(2, 2, 5, 'Pink Organza Saree', '23890.00', './img/saree.webp', 3, '23890.00', 'S', 10),
(6, 5, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'S', 3),
(7, 6, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'S', 3),
(8, 7, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'S', 3),
(9, 8, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'S', 3),
(10, 9, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'S', 3),
(11, 14, 6, 'Off-White Soft Net Bridal Saree', '45000.00', './img/wedding saree.webp', 1, '45000.00', 'S', 3),
(12, 14, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'S', 3),
(13, 15, 6, 'Off-White Soft Net Bridal Saree', '45000.00', './img/wedding saree.webp', 2, '45000.00', 'XXL', 3),
(14, 15, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'XL', 3),
(15, 16, 6, 'Off-White Soft Net Bridal Saree', '45000.00', './img/wedding saree.webp', 2, '45000.00', 'S', 3),
(16, 16, 7, ' Beige Pink Wedding Lehenga', '78500.00', './img/lehenga.webp', 2, '78500.00', 'S', 3),
(17, 17, 6, 'Off-White Soft Net Bridal Saree', '45000.00', './img/wedding saree.webp', 1, '45000.00', 'S', 11),
(18, 18, 8, 'Black Organza Anarkali', '25600.00', './img/anarkali.webp', 2, '25600.00', 'S', 12);

-- --------------------------------------------------------

--
-- Table structure for table `login_tb`
--

DROP TABLE IF EXISTS `login_tb`;
CREATE TABLE IF NOT EXISTS `login_tb` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `role` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_tb`
--

INSERT INTO `login_tb` (`user_id`, `role`, `username`, `email`, `password`) VALUES
(1, 'admin', 'aswathi', 'aswathi@gmail.com', '12345'),
(2, 'admin', 'poornima', 'poornima@gmail.com', '1234'),
(13, '', 'aswathi', 'aswathigovind460@gmail.com', '1234567'),
(8, '', 'poornima', 'poornimarajeev2003@gmail.com', 'poornima'),
(12, '', 'poornima', 'poornimas2703@gmail.com', 'poornima');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int DEFAULT NULL,
  `payment_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` int NOT NULL,
  PRIMARY KEY (`payment_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `payment_amount`, `payment_status`, `payment_date`, `user_id`) VALUES
(1, 1, '47780.00', 'Pending', '2023-11-20 08:19:55', 10),
(2, 2, '71670.00', 'Pending', '2023-11-20 08:29:17', 10),
(3, 3, '95560.00', 'Pending', '2023-11-20 08:47:02', 10),
(5, 5, '157000.00', 'Pending', '2023-11-20 10:07:35', 3),
(6, 6, '157000.00', 'Pending', '2023-11-20 10:08:10', 3),
(7, 7, '157000.00', 'Pending', '2023-11-20 10:09:06', 3),
(8, 8, '157000.00', 'Pending', '2023-11-20 10:09:26', 3),
(9, 9, '157000.00', 'Pending', '2023-11-20 10:10:52', 3),
(10, 14, '202000.00', 'Pending', '2023-11-20 10:19:31', 3),
(11, 15, '247000.00', 'Pending', '2023-11-20 12:29:14', 3),
(12, 16, '247000.00', 'Pending', '2023-11-20 12:29:56', 3),
(13, 17, '45000.00', 'Pending', '2023-11-20 12:35:22', 11),
(14, 18, '51200.00', 'Pending', '2023-11-20 12:53:17', 12);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_type` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text NOT NULL,
  `photo_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `SizeOptions` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_type`, `name`, `price`, `description`, `photo_path`, `quantity`, `SizeOptions`) VALUES
(6, 'WEDDING', 'Off-White Soft Net Bridal Saree', '45000.00', ' Off-white soft net bridal saree with floral bunches of cutbeads and stones blouse', './img/wedding saree.webp', 994, 'S,M,L,XL,XXL'),
(5, 'WEDDING', 'Pink Organza Saree', '23890.00', 'Pink Pure Organza Saree And Silk Blouse With Floral Prints', './img/saree.webp', -132, 'S,M,L,XL,XXL'),
(7, 'WEDDING', ' Beige Pink Wedding Lehenga', '78500.00', 'Luxe Embillished Beige Pink Wedding Lehenga', './img/lehenga.webp', -47, 'S,M,L,XL'),
(8, 'WEDDING', 'Black Organza Anarkali', '25600.00', 'Black Brocade Organza Anarkali', './img/anarkali.webp', 8, 'S,M,L,XL,XXL'),
(9, 'CASUALS', 'Lavender Cotton Kurti', '2500.00', 'Handloom cotton lavender kurti with cut bead work on neck', './img/violetkurti.webp', 25, NULL),
(10, 'CASUALS', 'Yellow Cotton Printed Kurti', '1200.00', 'Yellow cotton printed kurti with bead work on neckline', './img/yellow kurti.webp', 25, NULL),
(11, 'CASUALS', 'Cream Printed Cotton Kurti', '1999.00', 'Cream printed cotton kurti with simple border', './img/white kurti.webp', 25, NULL),
(12, 'CASUALS', 'Printed Comfy Pink Kurti', '999.00', 'Printed Comfy Pink Kurti with collar and sleeve', './img/pink kurti.webp', 25, NULL),
(13, 'WESTERN', 'Maroon Handloom Tunic', '2600.00', 'Maroon Handloom Tunic with puff sleeves', './img/western4.webp', 25, NULL),
(14, 'WESTERN', 'Blue Handloom Cotton Tunic', '2750.00', 'Blue Handloom Cotton Tunic with cut sleeves', './img/western3.webp', 25, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `selected_items`
--

DROP TABLE IF EXISTS `selected_items`;
CREATE TABLE IF NOT EXISTS `selected_items` (
  `selected_items_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int DEFAULT NULL,
  `selected_items` text,
  `selected_sizes` text,
  `user_id` int NOT NULL,
  PRIMARY KEY (`selected_items_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `selected_items`
--

INSERT INTO `selected_items` (`selected_items_id`, `booking_id`, `selected_items`, `selected_sizes`, `user_id`) VALUES
(1, 1, 'Pink Organza Saree', 'S', 10),
(2, 2, 'Pink Organza Saree', 'S', 10),
(3, 3, 'Pink Organza Saree', 'S', 10),
(5, 5, ' Beige Pink Wedding Lehenga', 'S', 3),
(6, 6, ' Beige Pink Wedding Lehenga', 'S', 3),
(7, 7, ' Beige Pink Wedding Lehenga', 'S', 3),
(8, 8, ' Beige Pink Wedding Lehenga', 'S', 3),
(9, 9, ' Beige Pink Wedding Lehenga', 'S', 3),
(10, 14, 'Off-White Soft Net Bridal Saree,  Beige Pink Wedding Lehenga', 'S, S', 3),
(11, 15, 'Off-White Soft Net Bridal Saree,  Beige Pink Wedding Lehenga', 'XXL, XL', 3),
(12, 16, 'Off-White Soft Net Bridal Saree,  Beige Pink Wedding Lehenga', 'S, S', 3),
(13, 17, 'Off-White Soft Net Bridal Saree', 'S', 11),
(14, 18, 'Black Organza Anarkali', 'S', 12);
COMMIT;

