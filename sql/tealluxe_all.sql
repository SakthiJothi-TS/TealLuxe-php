-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 07, 2025 at 09:50 AM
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
-- Database: `tealluxe`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `email` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`email`, `name`, `password`) VALUES
('admin@gmail.com', 'admin', 'admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `submitted_at`) VALUES
(1, 'krsna', 'krsna@gmail.com', 'products are very budget friendly', '2025-07-30 13:47:38'),
(2, 'SakthiJothi T S', 'sakthijothi893@gmail.com', 'testing new', '2025-08-04 07:47:41'),
(3, 'text', 'text@gmail.cpom', 'text new  testing\r\n', '2025-08-05 12:04:35');

-- --------------------------------------------------------

--
-- Table structure for table `home_products`
--

CREATE TABLE `home_products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_products`
--

INSERT INTO `home_products` (`id`, `name`, `description`, `price`, `image_path`) VALUES
(1, 'Simple Skin Facial Wash', 'Gently cleanses and hydrates your skin, leaving it feeling fresh, soft, and naturally glowing.', 450.00, './src/images/card1_imgge.png'),
(2, 'Himalaya Neem FaceWash', 'Infused with neem and turmeric to fight acne, cleanse deeply, and keep your skin healthy.', 350.00, './src/images/card2_img (1).png'),
(3, 'NIVEA Soft Moisturizer', 'Perfect for everyday use, it leaves your skin soft, smooth, and moisturized without feeling greasy.', 299.00, './src/images/card3_img.png');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`, `subscribed_at`) VALUES
(1, 'sakthijothi893@gmail.com', '2025-07-30 01:54:56'),
(2, 'krsna@gmail.com', '2025-07-31 04:59:28'),
(3, 'radha@gmail.com', '2025-07-31 11:18:29'),
(5, 'hari@gmail.com', '2025-08-05 12:17:37'),
(7, 'new@gmail.com', '2025-08-05 12:20:36'),
(9, 'narahari@gmail.com', '2025-08-05 12:23:11'),
(11, 'text@gmail.cpom', '2025-08-05 12:36:58'),
(12, 'sakthi@gmail.com', '2025-08-06 10:26:47');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment_mode` varchar(50) DEFAULT NULL,
  `order_date` date NOT NULL DEFAULT curdate(),
  `estimated_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product_id`, `product_name`, `customer_name`, `address`, `payment_mode`, `order_date`, `estimated_date`, `created_at`) VALUES
(1, 1, 'Mantra lipbalm', 'krsna', '37, bakyam street teppakulam.', 'GPay', '2025-08-04', '2025-08-09', NULL),
(2, 3, 'LTK Pink Nail Polish', 'Radha', '07, kk nagar , Madurai , Tamil Nadu.', 'GPay', '2025-08-05', '2025-08-10', NULL),
(3, 3, 'Carslan Eyeliner', 'Sakthi', '22, krishnapuram colony , madurai', 'COD', '2025-08-06', '2025-08-11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `skin_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `rating` float DEFAULT NULL,
  `rating_count` int(11) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'active',
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `makeup_type` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `image`, `name`, `skin_type`, `price`, `rating`, `rating_count`, `status`, `image2`, `image3`, `makeup_type`, `color`) VALUES
(1, 'shop_card_9.png', 'Mantra lipbalm', 'Dry', 190.00, 3.3, 122, 'active', NULL, NULL, 'Lips', 'Red'),
(2, 'shop_card_10.png', 'Lameila Foundation', 'Oily', 299.00, 4.5, 244, 'active', NULL, NULL, 'Face', 'Pink'),
(3, 'shop_card_12.png', 'LTK Pink Nail Polish', 'Normal', 125.00, 2.9, 294, 'active', NULL, NULL, 'Nails', 'Pink'),
(4, 'shop_card_1.png', 'Sunscreen', 'dry', 235.00, 3.4, 323, 'inactive', NULL, NULL, NULL, NULL),
(5, 'shop_card_2.png', 'Mantra lipbalm', 'Dry', 324.00, 3.4, 565, 'inactive', NULL, NULL, NULL, NULL),
(6, 'our_story_img.png', 'lipstick', 'dry', 235.00, 3.4, 35, 'inactive', NULL, NULL, NULL, NULL),
(7, 'shop_card_11.png', 'Plum Lipstick', 'Dry', 289.00, 3.4, 112, 'active', NULL, NULL, 'Lips', 'Brown'),
(8, 'shop_card_6.png', 'lipstick', 'dry', 676.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(9, 'shop_card_6.png', 'lipstick', 'dry', 676.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(10, 'rose_water.png', 'Organic Rose Water', 'Oily', 130.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(11, 'rose_water.png', 'Organic Rose Water', 'Oily', 130.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(12, 'rose_water.png', 'Organic Rose Water', 'Oily', 190.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(13, 'rose_water.png', 'Organic Rose Water', 'Oily', 190.00, NULL, NULL, 'active', NULL, NULL, 'Face', 'Pink'),
(14, 'red_lipstick_1.png', 'TF Red Lipstick', 'Dry', 299.00, NULL, NULL, 'active', NULL, NULL, 'Lips', 'Red'),
(16, 'red_lipbalm_1.png', 'e.l.f Red lipbalm', 'Dry', 190.00, NULL, NULL, 'active', NULL, NULL, 'Lips', 'Red'),
(18, 'eyeliner.png', 'Carslan Eyeliner', 'Normal', 220.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Black'),
(19, 'red_nailpolish_1.png', 'ZOYA Red Nail Polish', 'Dry', 189.00, NULL, NULL, 'active', NULL, NULL, 'Nails', 'Red'),
(20, 'rosegold_1.png', 'Colorbar Lipstick', 'Normal', 249.00, NULL, NULL, 'active', NULL, NULL, 'Lips', 'Coral'),
(21, 'pink_lipstick_1.png', 'Colorbar Lipstick', 'Dry', 123.00, NULL, NULL, 'active', NULL, NULL, 'Lips', 'Pink'),
(26, 'coral_eyeshadow.png', 'Shedella Eyeshadow', 'Oily', 499.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Coral'),
(28, 'pink_eyeShadow.png', 'Plum Eye Shadow', 'Normal', 300.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Pink'),
(30, 'rosegold_2.png', 'Mac Lipstick', 'Dry', 199.00, NULL, NULL, 'active', NULL, NULL, 'Lips', 'Coral'),
(32, 'eyeliner_2.png', 'Farmasi Eye pencil', 'Normal', 199.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Black'),
(34, 'shop_card_1.png', 'NYX Face Wash', 'Normal', 310.00, NULL, NULL, 'active', NULL, NULL, 'Face', 'Coral'),
(36, 'shop_card_2.png', 'Vilvah Moisturizer', 'Oily', 450.00, NULL, NULL, 'active', NULL, NULL, 'Face', NULL),
(37, 'shop_card_2.png', 'Vilvah Moisturizer', 'Oily', 450.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(38, 'shop_card_3.png', 'Pure Cleanser', 'Dry', 150.00, NULL, NULL, 'active', NULL, NULL, 'Face', NULL),
(40, 'shop_card_7.png', 'Nivea Sunscreen', 'Normal', 600.00, NULL, NULL, 'active', NULL, NULL, 'Face', NULL),
(42, 'brown_haircolor.png', 'Nisha Hair Color', 'Normal', 600.00, NULL, NULL, 'active', NULL, NULL, 'Hair', 'Brown'),
(44, 'shop_card_5.png', 'Organic Sunscreen', 'Normal', 650.00, NULL, NULL, 'active', NULL, NULL, 'Face', 'Coral'),
(46, 'Nail_Art_set.png', 'Nail Art Kit', 'Normal', 499.00, NULL, NULL, 'active', NULL, NULL, 'Nails', 'Pink'),
(48, 'shop_card_8.png', 'Lorel Sunscreen', 'Normal', 666.00, NULL, NULL, 'active', NULL, NULL, 'Face', NULL),
(50, 'Nail_Set.png', 'Nail Sets', 'Normal', 450.00, NULL, NULL, 'active', NULL, NULL, 'Nails', 'Purple'),
(52, 'shop_card_6.png', 'Lotus Sunscreen', 'Normal', 433.00, NULL, NULL, 'active', NULL, NULL, 'Face', 'Brown'),
(54, 'black_nailpolish.png', 'Maybeline Nailpolish', 'Oily', 243.00, NULL, NULL, 'active', NULL, NULL, 'Nails', 'Black'),
(56, 'eyeconic_kajal.png', 'Lakme EyeConic Kajal', 'Normal', 299.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Black'),
(58, 'nail_remover.png', 'Latex Nail Remover', 'Dry', 180.00, NULL, NULL, 'active', NULL, NULL, 'Nails', NULL),
(60, 'eyelash_kit.png', 'EyeLash kit', 'Normal', 899.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Black'),
(62, 'facial_scrub.png', 'VitaminC Facial Scrub', 'Normal', 500.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(63, 'facial_scrub.png', 'VitaminC Facial Scrub', 'Normal', 500.00, NULL, NULL, 'active', NULL, NULL, NULL, NULL),
(64, 'rosegold_2.png', 'lipstick', 'Dry', 233.00, NULL, NULL, 'active', NULL, NULL, NULL, NULL),
(65, 'rosegold_2.png', 'lipstick', 'Dry', 233.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(66, 'coral_cream.png', 'Medicube Jelly Cream', 'Normal', 600.00, NULL, NULL, 'active', NULL, NULL, NULL, NULL),
(67, 'coral_cream.png', 'lipstick', 'Dry', 344.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(68, 'coral_NailPolish.png', 'Mantra lipbalm', 'Dry', 543.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(69, 'coral_NailPolish.png', 'Mantra lipbalm', 'Dry', 543.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(70, 'Hair_Seruml.png', 'Wepink Hair Serum', 'Dry', 1200.00, NULL, NULL, 'active', NULL, NULL, NULL, NULL),
(71, 'coral_cream.png', 'lipstick', 'Dry', 322.00, NULL, NULL, 'inactive', NULL, NULL, NULL, NULL),
(72, 'eyebrow_pencil.png', 'Eyebrow Pencil', 'Dry', 433.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Black'),
(73, 'purple_eyeshadow.png', 'Lilac Purple EyeShadow', 'Dry', 444.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Purple'),
(74, 'lip_liner.png', 'NYX Lip Liner', 'Normal', 450.00, NULL, NULL, 'active', NULL, NULL, 'Lips', 'Coral'),
(75, 'Maskara.png', 'Maybeline Maskara', 'Normal', 600.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Purple'),
(76, 'red_eyeshadow.png', 'Colorpop Eyeshadow', 'Normal', 600.00, NULL, NULL, 'active', NULL, NULL, 'Eyes', 'Red');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `registered_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `mobile`, `country`, `state`, `city`, `gender`, `registered_at`) VALUES
(1, 'Radha', 'radha@gmail.com', 'radha@123', '6380070672', 'India', 'Tamil Nadu', 'Madurai', 'Female', '2025-08-04 23:08:39'),
(2, 'Sakthi', 'sakthi@gmail.com', 'sakthi@123', '6380070672', 'India', 'Tamil Nadu', 'Madurai', 'Female', '2025-08-06 15:33:21'),
(3, 'tester', 'tester@gmail.com', 'tester@123', '6380070672', 'India', 'Tamil Nadu', 'Madurai', 'Male', '2025-08-06 16:54:31');

-- --------------------------------------------------------

--
-- Table structure for table `users_data`
--

CREATE TABLE `users_data` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_data`
--

INSERT INTO `users_data` (`id`, `email`, `password`, `role`) VALUES
(1, 'admin@gmail.com', 'admin123', 'admin'),
(2, 'user@gmail.com', 'user123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_products`
--
ALTER TABLE `home_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `users_data`
--
ALTER TABLE `users_data`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `home_products`
--
ALTER TABLE `home_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users_data`
--
ALTER TABLE `users_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
