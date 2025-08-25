-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2025 at 11:56 AM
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
-- Database: `mobile_market`
--

-- --------------------------------------------------------

--
-- Table structure for table `all_mobile`
--

CREATE TABLE `all_mobile` (
  `id` int(5) NOT NULL,
  `name` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `version` varchar(50) NOT NULL,
  `ram` int(5) NOT NULL,
  `gb` int(5) NOT NULL,
  `price` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `all_mobile`
--

INSERT INTO `all_mobile` (`id`, `name`, `model`, `version`, `ram`, `gb`, `price`) VALUES
(92, 'Iphone', '16', 'Pro Max', 8, 256, 4599),
(93, 'Iphone', '16', 'Pro Max', 8, 256, 4599),
(95, 'Iphone', '16', 'Pro', 8, 128, 3799),
(97, 'Iphone', '16', 'Plus', 8, 512, 4449),
(99, 'Iphone', '15', 'Pro', 6, 512, 4299),
(101, 'Iphone', '15', 'Plus', 6, 512, 4099),
(103, 'Iphone', '14', 'Plus', 6, 128, 3199),
(105, 'Realme', 'GT', '6', 16, 512, 1699),
(107, 'Realme', '12', 'Pro +', 12, 512, 1199),
(109, 'Realme', 'C67', '8', 8, 256, 479),
(111, 'Realme', 'C65', '6', 6, 128, 379),
(113, 'Realme', 'C63', '6', 6, 128, 329),
(115, 'Realme', 'C35', '5', 4, 128, 219),
(116, 'Xiaomi', 'Mix', 'Flip', 12, 512, 3099),
(117, 'Xiaomi', 'Mix', 'Flip', 12, 512, 3099),
(119, 'Xiaomi', 'Dual', '14', 12, 512, 2149),
(121, 'Xiaomi', 'T', '14', 8, 512, 1249),
(123, 'Xiaomi', 'Redmi Note', '13', 12, 512, 1199),
(125, 'Xiaomi', 'Poco', '6', 12, 512, 1099),
(127, 'Xiaomi', 'Redmi', '14', 4, 128, 279),
(128, 'Samsung', 'Galaxy', 'A55', 8, 256, 1119),
(129, 'Samsung', 'Galaxy', 'A55', 8, 256, 1119),
(131, 'Samsung', 'Galaxy', 'S24', 12, 256, 3299),
(133, 'Samsung', 'Galaxy', 'A15', 4, 128, 429),
(135, 'Samsung', 'Galaxy', 'A115', 4, 128, 429),
(137, 'Samsung', 'Galaxy', 'A165', 8, 256, 639),
(139, 'Samsung', 'Galaxy', 'S92', 8, 8, 256);

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `image_id` int(5) NOT NULL,
  `product_id` int(5) NOT NULL,
  `image_url` varchar(50) NOT NULL,
  `image_alt` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`image_id`, `product_id`, `image_url`, `image_alt`) VALUES
(35, 93, '../images/iphone_1.jpg', 'iphone_1.jpg'),
(36, 93, '../images/iphone_2.jpg', 'iphone_2.jpg'),
(37, 93, '../images/iphone_3.jpg', 'iphone_3.jpg'),
(38, 95, '../images/iphone_4.jpg', 'iphone_4.jpg'),
(39, 95, '../images/iphone_5.jpg', 'iphone_5.jpg'),
(40, 95, '../images/iphone_6.jpg', 'iphone_6.jpg'),
(41, 97, '../images/iphone_7.jpg', 'iphone_7.jpg'),
(42, 97, '../images/iphone_8.jpg', 'iphone_8.jpg'),
(43, 97, '../images/iphone_9.jpg', 'iphone_9.jpg'),
(44, 99, '../images/iphone_10.jpg', 'iphone_10.jpg'),
(45, 99, '../images/iphone_11.jpg', 'iphone_11.jpg'),
(46, 99, '../images/iphone_12.jpg', 'iphone_12.jpg'),
(47, 101, '../images/iphone_13.jpg', 'iphone_13.jpg'),
(48, 101, '../images/iphone_14.jpg', 'iphone_14.jpg'),
(49, 101, '../images/iphone_15.jpg', 'iphone_15.jpg'),
(50, 103, '../images/iphone_16.jpg', 'iphone_16.jpg'),
(51, 103, '../images/iphone_17.jpg', 'iphone_17.jpg'),
(52, 103, '../images/iphone_18.jpg', 'iphone_18.jpg'),
(53, 105, '../images/realme_1.jpg', 'realme_1.jpg'),
(54, 105, '../images/realme_2.jpg', 'realme_2.jpg'),
(55, 105, '../images/realme_3.jpg', 'realme_3.jpg'),
(56, 107, '../images/realme_4.jpg', 'realme_4.jpg'),
(57, 107, '../images/realme_5.jpg', 'realme_5.jpg'),
(58, 107, '../images/realme_6.jpg', 'realme_6.jpg'),
(59, 109, '../images/realme_7.jpg', 'realme_7.jpg'),
(60, 109, '../images/realme_8.jpg', 'realme_8.jpg'),
(61, 109, '../images/realme_9.jpg', 'realme_9.jpg'),
(62, 111, '../images/realme_10.jpg', 'realme_10.jpg'),
(63, 111, '../images/realme_11.jpg', 'realme_11.jpg'),
(64, 111, '../images/realme_13.jpg', 'realme_13.jpg'),
(65, 113, '../images/realme_14.jpg', 'realme_14.jpg'),
(66, 113, '../images/realme_15.jpg', 'realme_15.jpg'),
(67, 113, '../images/realme_16.jpg', 'realme_16.jpg'),
(68, 115, '../images/realme_17.jpg', 'realme_17.jpg'),
(69, 115, '../images/realme_18.jpg', 'realme_18.jpg'),
(70, 115, '../images/realme_19.jpg', 'realme_19.jpg'),
(71, 117, '../images/xiaomi_1.jpg', 'xiaomi_1.jpg'),
(72, 117, '../images/xiaomi_2.jpg', 'xiaomi_2.jpg'),
(73, 117, '../images/xiaomi_3.jpg', 'xiaomi_3.jpg'),
(74, 119, '../images/xiaomi_4.jpg', 'xiaomi_4.jpg'),
(75, 119, '../images/xiaomi_5.jpg', 'xiaomi_5.jpg'),
(76, 119, '../images/xiaomi_6.jpg', 'xiaomi_6.jpg'),
(77, 121, '../images/xiaomi_7.jpg', 'xiaomi_7.jpg'),
(78, 121, '../images/xiaomi_8.jpg', 'xiaomi_8.jpg'),
(79, 121, '../images/xiaomi_9.jpg', 'xiaomi_9.jpg'),
(80, 123, '../images/xiaomi_10.jpg', 'xiaomi_10.jpg'),
(81, 123, '../images/xiaomi_11.jpg', 'xiaomi_11.jpg'),
(82, 123, '../images/xiaomi_12.jpg', 'xiaomi_12.jpg'),
(83, 125, '../images/xiaomi_13.jpg', 'xiaomi_13.jpg'),
(84, 125, '../images/xiaomi_14.jpg', 'xiaomi_14.jpg'),
(85, 125, '../images/xiaomi_15.jpg', 'xiaomi_15.jpg'),
(86, 127, '../images/xiaomi_16.jpg', 'xiaomi_16.jpg'),
(87, 127, '../images/xiaomi_17.jpg', 'xiaomi_17.jpg'),
(88, 127, '../images/xiaomi_18.jpg', 'xiaomi_18.jpg'),
(89, 129, '../images/samsung_1.jpg', 'samsung_1.jpg'),
(90, 129, '../images/samsung_2.jpg', 'samsung_2.jpg'),
(91, 129, '../images/samsung_3.jpg', 'samsung_3.jpg'),
(92, 131, '../images/samsung_4.jpg', 'samsung_4.jpg'),
(93, 131, '../images/samsung_5.jpg', 'samsung_5.jpg'),
(94, 131, '../images/samsung_6.jpg', 'samsung_6.jpg'),
(95, 133, '../images/samsung_7.jpg', 'samsung_7.jpg'),
(96, 133, '../images/samsung_8.jpg', 'samsung_8.jpg'),
(97, 133, '../images/samsung_9.jpg', 'samsung_9.jpg'),
(98, 135, '../images/samsung_10.jpg', 'samsung_10.jpg'),
(99, 135, '../images/samsung_11.jpg', 'samsung_11.jpg'),
(100, 135, '../images/samsung_12.jpg', 'samsung_12.jpg'),
(101, 137, '../images/samsung_13.jpg', 'samsung_13.jpg'),
(102, 137, '../images/samsung_14.jpg', 'samsung_14.jpg'),
(103, 137, '../images/samsung_15.jpg', 'samsung_15.jpg'),
(104, 139, '../images/samsung_16.jpg', 'samsung_16.jpg'),
(105, 139, '../images/samsung_17.jpg', 'samsung_17.jpg'),
(106, 139, '../images/samsung_18.jpg', 'samsung_18.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `mobile_gb`
--

CREATE TABLE `mobile_gb` (
  `gb_id` int(5) NOT NULL,
  `mobile_gb` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobile_gb`
--

INSERT INTO `mobile_gb` (`gb_id`, `mobile_gb`) VALUES
(1, 32),
(2, 64),
(3, 128),
(4, 256),
(5, 512);

-- --------------------------------------------------------

--
-- Table structure for table `mobile_nav`
--

CREATE TABLE `mobile_nav` (
  `nav_id` int(3) NOT NULL,
  `nav_title` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobile_nav`
--

INSERT INTO `mobile_nav` (`nav_id`, `nav_title`) VALUES
(1, 'Iphone'),
(2, 'Samsung'),
(3, 'Xiaomi'),
(4, 'Realme ');

-- --------------------------------------------------------

--
-- Table structure for table `mobile_ram`
--

CREATE TABLE `mobile_ram` (
  `ram_id` int(5) NOT NULL,
  `ram_value` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mobile_ram`
--

INSERT INTO `mobile_ram` (`ram_id`, `ram_value`) VALUES
(1, 2),
(2, 4),
(3, 8),
(4, 16);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(5) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `user_lastname` varchar(50) NOT NULL,
  `user_email` varchar(50) NOT NULL,
  `user_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_lastname`, `user_email`, `user_password`) VALUES
(17, 'saxeli', 'gvari', 'ramil@s.com', 'Zxcvbnm123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `all_mobile`
--
ALTER TABLE `all_mobile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `mobile_gb`
--
ALTER TABLE `mobile_gb`
  ADD PRIMARY KEY (`gb_id`);

--
-- Indexes for table `mobile_nav`
--
ALTER TABLE `mobile_nav`
  ADD PRIMARY KEY (`nav_id`);

--
-- Indexes for table `mobile_ram`
--
ALTER TABLE `mobile_ram`
  ADD PRIMARY KEY (`ram_id`),
  ADD KEY `ram_value` (`ram_value`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `all_mobile`
--
ALTER TABLE `all_mobile`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `image_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `mobile_gb`
--
ALTER TABLE `mobile_gb`
  MODIFY `gb_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mobile_nav`
--
ALTER TABLE `mobile_nav`
  MODIFY `nav_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mobile_ram`
--
ALTER TABLE `mobile_ram`
  MODIFY `ram_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `all_mobile` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
