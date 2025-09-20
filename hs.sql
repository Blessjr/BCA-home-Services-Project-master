-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2023 at 06:50 PM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 8.0.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hs`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(5) NOT NULL,
  `category_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(84, 'Cleaning'),
(85, 'Hair Services for Women'),
(86, 'Salon for Men'),
(87, 'Electricians'),
(88, 'Plumbers'),
(89, 'Carpenters');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `city_id` int(5) NOT NULL,
  `city_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`city_id`, `city_name`) VALUES
(1, 'Ahmedabad'),
(2, 'Surat'),
(3, 'Vadodara'),
(4, 'Rajkot'),
(5, 'Bhavnagar'),
(6, 'Jamnagar'),
(7, 'Gandhinagar'),
(8, 'Junagadh'),
(9, 'Anand'),
(10, 'Navsari'),
(11, 'Morbi'),
(12, 'Nadiad'),
(13, 'Surendranagar'),
(14, 'Bharuch'),
(15, 'Bhuj'),
(16, 'Mehsana'),
(17, 'Porbandar'),
(18, 'Palanpur'),
(19, 'Valsad'),
(20, 'Vapi'),
(21, 'Gondal'),
(22, 'Veraval'),
(23, 'Godhra'),
(24, 'Patan'),
(25, 'Kalol'),
(26, 'Dahod'),
(27, 'Botad'),
(28, 'Amreli'),
(29, 'Deesa'),
(30, 'Jetpur'),
(31, 'Gandhidham');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(5) NOT NULL,
  `login_id` int(5) DEFAULT NULL,
  `first_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(300) DEFAULT NULL,
  `city_id` int(5) DEFAULT NULL,
  `pincode` varchar(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `login_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `city_id`, `pincode`) VALUES
(6, 355, 'Shivam', 'Gabani', 'gabanishivam77@gmail.com', '8574587458', 'c-503, Ila society, India Colony, Bapunagar, Ahmedabad', 1, '589658'),
(7, 359, 'Messanga', 'Bill', 'messangabill8@gmail.com', '9658741524', 'D-303, Blackberry apart, Adajan, surat', 2, '395225');

-- --------------------------------------------------------

--
-- Table structure for table `demo`
--

CREATE TABLE `demo` (
  `id` int(5) NOT NULL,
  `name` varchar(50) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `demo`
--

INSERT INTO `demo` (`id`, `name`, `date`) VALUES
(1, 'deep', '0000-00-00 00:00:00'),
(2, 'deep', '2023-02-26 03:33:40'),
(3, 'deep', '2023-02-26 03:33:54');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `login_id` int(5) NOT NULL,
  `role_id` int(5) DEFAULT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`login_id`, `role_id`, `username`, `password`) VALUES
(333, 3, 'sahil', '$2y$10$hZDAvmYRcGnL48FWoHH37O0Ey99EnX..Ce9ETd2yWxAum30Knb9o.'),
(335, 1, 'admin', '$2y$10$cN3ZSgu544VbF0U/Xk/96eEHlf.txlokPij7Qn5oe/dBAh2DrUwvO'),
(344, 2, 'smit', '$2y$10$KDhIPRf5qIYTmFJY2pVfYe/XF.DX8Cypctp4Q.qJeXgNwiamfaNAm'),
(345, 2, 'karan', '$2y$10$V7DsxOd9.mDjp9AEkGEtteL3QLojStmFFwmqo.l1RmSDbRuph8Amq'),
(347, 2, 'abessolo', '$2y$10$Mu7fItaeU.Q1aMWek1LvjOEEL1Q/rFXnjkTL//uXMoreKFXJoExSi'),
(351, 2, 'jay gabani', '$2y$10$Se74K2TO57ZGEN79HFNy4e7qUJ/v1ePImeRLj9/E5sgPSQs7uwG6m'),
(352, 3, 'amit', '$2y$10$LImF6t3d5pQMRTE8a3kyX.0XPqTK9L.8FTDIS4Z9BUwX75Hzss0DW'),
(354, 2, 'deep', '$2y$10$nQCTknPw7Y0ViSMNuWdwHORpdNcm5a9iLsIUyHDwGofxUG2p6.8mG'),
(355, 3, 'jay_gabani', '$2y$10$wXEeA6MNy13EsgQlF8G3w.fhZC4NCH2kEi0amMj9CdtTvU.ZiUsMO'),
(358, 2, 'jeel', '$2y$10$40EBg/w9DlFItbzn9X5a3uj44gZg8Xf2BTSeZD2YENvdRkeHzGxMO'),
(359, 3, 'messanga', '$2y$10$DWwYtA3iYk.aOGW2z9oVEOp6XNJXWLWQ2fUvHKYtfAwKzWmzAVkJO');

-- --------------------------------------------------------

--
-- Table structure for table `order_master`
--

CREATE TABLE `order_master` (
  `order_id` int(5) NOT NULL,
  `customer_id` int(5) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` varchar(300) NOT NULL,
  `pincode` varchar(6) NOT NULL,
  `pay_mode` varchar(20) NOT NULL,
  `payment_reference` VARCHAR(100) DEFAULT NULL,
  `total` int(20) NOT NULL,
  `status` ENUM('pending', 'paid', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `due_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_master`
--

INSERT INTO `order_master` (`order_id`, `customer_id`, `full_name`, `phone`, `address`, `pincode`, `pay_mode`, `payment_reference`, `total`, `status`, `order_date`, `due_date`) VALUES
(8, 6, 'Raj gabani', '1234567890', '23, swetapartk , pasodra, surat', '123468', 'COD', NULL, 1851, 'pending', '2023-02-26 06:01:05', '2023-03-08 18:01:00'),
(23, 6, 'JAY GABANI', '1234567890', 'C, 393, SHIVADHARA SOCIETY, MOTAVARACHHA, SURAT, GUJARAT', '123456', 'COD', NULL, 7276, 'pending', '2023-03-01 11:44:12', '2023-04-07 11:44:00'),
(24, 6, 'jay gabani', '8798767656', 'fndm', '123456', 'COD', NULL, 13604, 'pending', '2023-03-01 01:32:50', '2023-03-03 13:32:00'),
(25, 6, 'Jay gabani', '8767675654', 'C-304, shivdhara camput, mahidharpura, ahmedabad.', '123456', 'COD', NULL, 748, 'pending', '2023-03-28 12:25:02', '2023-04-07 12:25:00'),
(26, 7, 'Messanga bill', '9685748574', 'D-303, blackberry, apart. adajan, surat', '852741', 'COD', NULL, 5000, 'pending', '2023-03-30 08:31:33', '2023-04-01 20:31:00'),
(27, 7, 'Messanga bill', '1234567890', 'd-303, blackberry ,aprt, surat', '123456', 'COD', NULL, 5000, 'pending', '2023-03-30 08:33:29', '2023-04-07 20:33:00'),
(28, 7, 'Messanga bill', '1234567890', 'D-blackberry, apart, surat', '123456', 'COD', NULL, 5000, 'pending', '2023-03-30 08:36:49', '2023-04-08 20:36:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` VARCHAR(20) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `address` TEXT NOT NULL,
    `pincode` VARCHAR(10) NOT NULL,
    `due_date` DATETIME NOT NULL,
    `total_amount` DECIMAL(10, 2) NOT NULL,
    `payment_method` ENUM('COD', 'Mobile') NOT NULL DEFAULT 'COD',
    `payment_reference` VARCHAR(100) DEFAULT NULL,
    `status` ENUM('pending', 'paid', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (user_id),
    INDEX (order_id),
    INDEX (status)
);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` VARCHAR(20) NOT NULL,
    `service_title` VARCHAR(255) NOT NULL,
    `service_provider` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    INDEX (order_id)
);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `role_id` int(5) NOT NULL,
  `role_name` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `role_name`) VALUES
(1, 'admin'),
(2, 'serviceprovider'),
(3, 'customer');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `service_id` int(5) NOT NULL,
  `category_id` int(5) DEFAULT NULL,
  `service_name` varchar(50) DEFAULT NULL,
  `service_availibility` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`service_id`, `category_id`, `service_name`, `service_availibility`) VALUES
(9, 87, 'Nal', 0),
(10, 86, 'Spice', 1),
(12, 84, 'Full Home Cleaning', 1),
(13, 84, 'Sofa & Carpet Cleaning', 1),
(14, 85, 'Trim & Style', 1),
(15, 85, 'Blowdry & Styling', 1),
(16, 85, 'Fashion Color', 1),
(18, 85, 'Cut & Style', 1),
(20, 86, 'Hair colour', 0),
(21, 86, 'Relaxing Head Massage', 1),
(22, 86, 'Beard Shaping & Styling', 0),
(23, 87, 'Switch & Socket', 0),
(25, 87, 'Fan repairing', 1),
(26, 89, 'Furniture', 1),
(27, 84, 'sofa cleaning', 1),
(28, 88, 'Basin & sink', 1),
(29, 88, 'Grouting', 1),
(30, 88, 'Bath fitting', 1),
(31, 88, 'Drainage pipes', 1),
(32, 88, 'Tap & Mixer', 1),
(33, 88, 'Water tank', 1),
(34, 88, 'Toilet', 1),
(35, 84, 'Funished apartment', 1),
(36, 84, 'Unfunished apartment', 1),
(37, 84, 'Mini Services', 1),
(38, 89, 'Table design', 1),
(39, 84, 'Room cleaning', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sp`
--

CREATE TABLE `sp` (
  `sp_id` int(5) NOT NULL,
  `login_id` int(5) NOT NULL,
  `sp_name` varchar(50) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `phone` varchar(15) NOT NULL,
  `city_id` int(5) NOT NULL,
  `pincode` varchar(6) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sp`
--

INSERT INTO `sp` (`sp_id`, `login_id`, `sp_name`, `email`, `phone`, `city_id`, `pincode`, `status`) VALUES
(49, 344, 'Smit Dudhat', 'smit@gmail.com', '8574857474', 16, '857485', 'active'),
(50, 345, 'Karan Parmar', 'karan@gmail.com', '8574859655', 10, '523652', 'active'),
(52, 347, 'Abessolo Victor', 'abessolo@gmail.com', '9685741425', 15, '541254', 'active'),
(56, 351, 'jay', 'gabanishivam77@gmail.com', '9023964267', 1, '382350', 'deactive'),
(57, 354, 'deep korat', 'deepkorat13@gmail.com', '9685741425', 1, '382350', 'active'),
(59, 358, 'jeel', 'jeel@gmail.com', '9685741425', 1, '382350', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `sp_service`
--

CREATE TABLE `sp_service` (
  `id` int(5) NOT NULL,
  `sp_id` int(5) NOT NULL,
  `service_id` int(5) NOT NULL,
  `price` int(5) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sp_service`
--

INSERT INTO `sp_service` (`id`, `sp_id`, `service_id`, `price`, `status`) VALUES
(1, 49, 12, 500, 'active'),
(2, 49, 13, 300, 'active'),
(3, 49, 14, 200, 'active'),
(4, 49, 15, 100, 'active'),
(5, 49, 16, 400, 'active'),
(6, 49, 18, 500, 'active'),
(7, 49, 21, 200, 'active'),
(8, 49, 25, 300, 'active'),
(9, 49, 26, 400, 'active'),
(10, 49, 27, 500, 'active'),
(11, 49, 28, 600, 'active'),
(12, 49, 29, 700, 'active'),
(13, 49, 30, 800, 'active'),
(14, 49, 31, 900, 'active'),
(15, 49, 32, 1000, 'active'),
(16, 49, 33, 1100, 'active'),
(17, 49, 34, 1200, 'active'),
(18, 49, 35, 1300, 'active'),
(19, 49, 36, 1400, 'active'),
(20, 49, 37, 1500, 'active'),
(21, 49, 38, 1600, 'active'),
(22, 49, 39, 1700, 'active'),
(23, 50, 12, 500, 'active'),
(24, 50, 13, 300, 'active'),
(25, 50, 14, 200, 'active'),
(26, 50, 15, 100, 'active'),
(27, 50, 16, 400, 'active'),
(28, 50, 18, 500, 'active'),
(29, 50, 21, 200, 'active'),
(30, 50, 25, 300, 'active'),
(31, 50, 26, 400, 'active'),
(32, 50, 27, 500, 'active'),
(33, 50, 28, 600, 'active'),
(34, 50, 29, 700, 'active'),
(35, 50, 30, 800, 'active'),
(36, 50, 31, 900, 'active'),
(37, 50, 32, 1000, 'active'),
(38, 50, 33, 1100, 'active'),
(39, 50, 34, 1200, 'active'),
(40, 50, 35, 1300, 'active'),
(41, 50, 36, 1400, 'active'),
(42, 50, 37, 1500, 'active'),
(43, 50, 38, 1600, 'active'),
(44, 50, 39, 1700, 'active'),
(45, 52, 12, 500, 'active'),
(46, 52, 13, 300, 'active'),
(47, 52, 14, 200, 'active'),
(48, 52, 15, 100, 'active'),
(49, 52, 16, 400, 'active'),
(50, 52, 18, 500, 'active'),
(51, 52, 21, 200, 'active'),
(52, 52, 25, 300, 'active'),
(53, 52, 26, 400, 'active'),
(54, 52, 27, 500, 'active'),
(55, 52, 28, 600, 'active'),
(56, 52, 29, 700, 'active'),
(57, 52, 30, 800, 'active'),
(58, 52, 31, 900, 'active'),
(59, 52, 32, 1000, 'active'),
(60, 52, 33, 1100, 'active'),
(61, 52, 34, 1200, 'active'),
(62, 52, 35, 1300, 'active'),
(63, 52, 36, 1400, 'active'),
(64, 52, 37, 1500, 'active'),
(65, 52, 38, 1600, 'active'),
(66, 52, 39, 1700, 'active'),
(67, 56, 12, 500, 'active'),
(68, 56, 13, 300, 'active'),
(69, 56, 14, 200, 'active'),
(70, 56, 15, 100, 'active'),
(71, 56, 16, 400, 'active'),
(72, 56, 18, 500, 'active'),
(73, 56, 21, 200, 'active'),
(74, 56, 25, 300, 'active'),
(75, 56, 26, 400, 'active'),
(76, 56, 27, 500, 'active'),
(77, 56, 28, 600, 'active'),
(78, 56, 29, 700, 'active'),
(79, 56, 30, 800, 'active'),
(80, 56, 31, 900, 'active'),
(81, 56, 32, 1000, 'active'),
(82, 56, 33, 1100, 'active'),
(83, 56, 34, 1200, 'active'),
(84, 56, 35, 1300, 'active'),
(85, 56, 36, 1400, 'active'),
(86, 56, 37, 1500, 'active'),
(87, 56, 38, 1600, 'active'),
(88, 56, 39, 1700, 'active'),
(89, 57, 12, 500, 'active'),
(90, 57, 13, 300, 'active'),
(91, 57, 14, 200, 'active'),
(92, 57, 15, 100, 'active'),
(93, 57, 16, 400, 'active'),
(94, 57, 18, 500, 'active'),
(95, 57, 21, 200, 'active'),
(96, 57, 25, 300, 'active'),
(97, 57, 26, 400, 'active'),
(98, 57, 27, 500, 'active'),
(99, 57, 28, 600, 'active'),
(100, 57, 29, 700, 'active'),
(101, 57, 30, 800, 'active'),
(102, 57, 31, 900, 'active'),
(103, 57, 32, 1000, 'active'),
(104, 57, 33, 1100, 'active'),
(105, 57, 34, 1200, 'active'),
(106, 57, 35, 1300, 'active'),
(107, 57, 36, 1400, 'active'),
(108, 57, 37, 1500, 'active'),
(109, 57, 38, 1600, 'active'),
(110, 57, 39, 1700, 'active'),
(111, 59, 12, 500, 'active'),
(112, 59, 13, 300, 'active'),
(113, 59, 14, 200, 'active'),
(114, 59, 15, 100, 'active'),
(115, 59, 16, 400, 'active'),
(116, 59, 18, 500, 'active'),
(117, 59, 21, 200, 'active'),
(118, 59, 25, 300, 'active'),
(119, 59, 26, 400, 'active'),
(120, 59, 27, 500, 'active'),
(121, 59, 28, 600, 'active'),
(122, 59, 29, 700, 'active'),
(123, 59, 30, 800, 'active'),
(124, 59, 31, 900, 'active'),
(125, 59, 32, 1000, 'active'),
(126, 59, 33, 1100, 'active'),
(127, 59, 34, 1200, 'active'),
(128, 59, 35, 1300, 'active'),
(129, 59, 36, 1400, 'active'),
(130, 59, 37, 1500, 'active'),
(131, 59, 38, 1600, 'active'),
(132, 59, 39, 1700, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `temp_cart`
--

CREATE TABLE `temp_cart` (
  `id` int(5) NOT NULL,
  `customer_id` int(5) NOT NULL,
  `sp_id` int(5) NOT NULL,
  `service_id` int(5) NOT NULL,
  `price` int(5) NOT NULL,
  `qty` int(5) NOT NULL,
  `total` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD KEY `login_id` (`login_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `demo`
--
ALTER TABLE `demo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`login_id`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `order_master`
--
ALTER TABLE `order_master`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD UNIQUE KEY `unique_order_id` (`order_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`);

--

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`service_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `sp`
--
ALTER TABLE `sp`
  ADD PRIMARY KEY (`sp_id`),
  ADD KEY `login_id` (`login_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `sp_service`
--
ALTER TABLE `sp_service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sp_id` (`sp_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `temp_cart`
--
ALTER TABLE `temp_cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `sp_id` (`sp_id`),
  ADD KEY `service_id` (`service_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `city_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `demo`
--
ALTER TABLE `demo`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `login_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=360;

--
-- AUTO_INCREMENT for table `order_master`
--
ALTER TABLE `order_master`
  MODIFY `order_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `role_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `service_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `sp`
--
ALTER TABLE `sp`
  MODIFY `sp_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `sp_service`
--
ALTER TABLE `sp_service`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `temp_cart`
--
ALTER TABLE `temp_cart`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `customer_ibfk_1` FOREIGN KEY (`login_id`) REFERENCES `login` (`login_id`),
  ADD CONSTRAINT `customer_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `city` (`city_id`);

--
-- Constraints for table `login`
--
ALTER TABLE `login`
  ADD CONSTRAINT `login_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`role_id`);

--
-- Constraints for table `order_master`
--
ALTER TABLE `order_master`
  ADD CONSTRAINT `order_master_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`);

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`);

--
-- Constraints for table `sp`
--
ALTER TABLE `sp`
  ADD CONSTRAINT `sp_ibfk_1` FOREIGN KEY (`login_id`) REFERENCES `login` (`login_id`),
  ADD CONSTRAINT `sp_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `city` (`city_id`);

--
-- Constraints for table `sp_service`
--
ALTER TABLE `sp_service`
  ADD CONSTRAINT `sp_service_ibfk_1` FOREIGN KEY (`sp_id`) REFERENCES `sp` (`sp_id`),
  ADD CONSTRAINT `sp_service_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`);

--
-- Constraints for table `temp_cart`
--
ALTER TABLE `temp_cart`
  ADD CONSTRAINT `temp_cart_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`),
  ADD CONSTRAINT `temp_cart_ibfk_2` FOREIGN KEY (`sp_id`) REFERENCES `sp` (`sp_id`),
  ADD CONSTRAINT `temp_cart_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;