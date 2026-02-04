-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 03:58 AM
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
-- Database: `blush_bloom_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `service` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `phone`, `service`, `date`, `message`, `status`, `created_at`) VALUES
(2, 'zainab malkan', 'malkanzainab@gmail.com', '09913052353', 'Hand', '2026-01-05', '', 'Confirmed', '2026-01-04 06:53:18'),
(3, 'insiya', 'insiya@gmail.com', '8654712369', 'Padicure', '2026-01-05', '', 'Pending', '2026-01-04 06:54:08'),
(4, 'Mirani Krishna', 'krishnam@gmail.com', '2233445566', 'Hair Styling', '2026-01-28', '', 'Cancelled', '2026-01-21 04:07:06'),
(5, 'Test User 2', 'test2@example.com', '9876543210', 'Skincare', '2026-02-01', 'Retry Test', 'Completed', '2026-01-21 04:16:54'),
(6, 'Vora Yashvi', 'y@gmail.com', '7788994455', 'Hair Styling', '2026-01-22', '', 'Confirmed', '2026-01-21 06:31:36'),
(7, 'Test User 2', 'test2@example.com', '2233445566', 'Hair Styling', '2026-01-05', 'sdfghjk,l./', 'Pending', '2026-01-21 06:51:54'),
(8, 'Krishna Mirani', 'krishnamirani@gmail.com', '9988779988', 'Makeup', '2026-01-31', 'qsdfvgbqdwadszcx ', 'Confirmed', '2026-01-22 12:55:52'),
(9, 'Vora Yashvi', 'y@gmail.com', '7788994455', 'Hair Styling', '2026-01-31', 'qwersdtyu', 'Confirmed', '2026-01-23 04:31:43'),
(10, 'Shruti', 's@gmail.com', '7788996655', 'Nails', '2026-01-29', '34t5whyejhntgrefd', 'Pending', '2026-01-23 04:32:55'),
(11, 'Gopi', 'g@gmail.com', '1234567891', 'Waxing', '2026-01-31', 'wderawtyujhngbdf', 'Pending', '2026-01-28 02:54:01');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Nails'),
(2, 'Skincare'),
(3, 'Haircare');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Processing'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `email`, `address`, `city`, `pincode`, `payment_method`, `total_price`, `order_date`, `status`) VALUES
(1, 'zainab malkan', 'malkanzainab@gmail.com', 'bhagwati para', 'rajkot', '360001', 'UPI', 398.00, '2026-01-11 11:41:15', 'Processing'),
(2, 'zainab malkan', 'malkanzainab@gmail.com', 'bhagwati para', 'rajkot', '360001', 'UPI', 199.00, '2026-01-12 04:29:57', 'Processing'),
(3, 'Krishna Mirani', 'krishnamirani@gmail.com', 'edfgvbetgadvc', 'Rajkot', '360001', 'UPI', 1197.00, '2026-01-22 12:58:17', 'Processing');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `volume` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `product_name`, `price`, `volume`, `image_url`) VALUES
(13, 1, 'NAKED AMBITION', 199.00, '12ml', 'naked_ambition.jpg'),
(14, 1, 'DESERT ROSE', 199.00, '12ml', 'desert_rose.jpg'),
(15, 1, 'SUNSET BY THE LAKE', 199.00, '12ml', 'sunset_lake.jpg'),
(16, 2, 'HYDRATING FACIAL MASK', 149.00, '25ml', 'facial_mask.webp'),
(17, 3, '19 SILVER HAIR OIL', 849.00, '50ml', 'hair_oil.jpeg'),
(18, 1, 'BITTER WITHOUT GLITER', 299.00, '12ml', 'bitter_without_gliter.jpg'),
(19, 1, ' BUNNT NOSE', 199.00, '12ml', 'bunny_nose.jpg'),
(20, 1, 'COME BLACK TO ME!', 199.00, '12ml', 'come_black.jpg'),
(21, 1, 'GOLDEN GATEWAY', 299.00, '12ml', 'golden_gateway.jpg'),
(22, 1, 'GATE COMPLIMINT', 199.00, '12ml', 'gate_complimint.jpg'),
(23, 1, 'PURPLE PLEASER', 199.00, '12ml', 'purple_pleaser.jpg'),
(24, 2, 'VITAMIN C MIST', 899.00, '50ml', 'vitaminc.webp'),
(25, 2, '24K LUXURY GOLD SERUM', 999.00, '25ml', 'gold_serum.webp'),
(26, 2, 'HERBAL BODY SCRUB', 499.00, '50g', 'body_scrub.jpg'),
(27, 2, 'LUXE FACE CREAM', 599.00, '50ml', 'face_cream.webp'),
(28, 2, 'NIGH CLEANSING', 1299.00, '100ml', 'face_wash.jpg'),
(29, 2, 'ACNE CLEANSING BALM', 499.00, '25g', 'cleansing_balm.webp'),
(30, 2, 'FLAWLESS FOUNDATION', 899.00, '80ml', 'foundation.jpg'),
(31, 2, 'LOOSE POWDER ', 649.00, '20g', 'powder.jpg'),
(32, 2, 'PRO MAKEUP PRIMER', 849.00, '80ml', 'primer.avif'),
(33, 2, 'HYDRATING LIP GLOSS', 949.00, '10ml', 'lipgloss.jpg'),
(34, 2, 'HYDRA GEL EYE PATCHES', 999.00, '30Pairs', 'eye.webp'),
(35, 2, 'BEAUTY ESSENTIAL SET', 4999.00, '10Products', 'set.webp'),
(36, 2, 'LUXURY LIPCARE KIT', 1499.00, '3Products', 'lipkit.avif'),
(37, 3, 'ANTI FRIZZ SPRAY', 599.00, '100ml', 'anti_frizz_spray.jpg'),
(38, 3, 'HAIR GROWTH SHAMPOO', 1299.00, '100ml', 'shampoo.jpg'),
(39, 3, 'HAIR MASK', 849.00, '150ml', 'hair_mask.jpeg'),
(40, 3, 'SCALP OLI', 699.00, '25ml', 'scalp_oil.jpg'),
(41, 3, 'HAIR CONDITIONER', 1499.00, '500ml', 'conditioner.jpg'),
(42, 3, '19 SILVER SHAMPOO', 849.00, '100ml', 'silver_shampoo.jpeg'),
(43, 3, 'STYLEMAKE HAIR SPRAY', 899.00, '50ml', 'hair_spray.jpg'),
(44, 3, 'HAIR CARE RANGE', 1999.00, '450ml', 'hair_range.webp'),
(45, 3, 'Styling Test Serum', 499.00, '30ml', 'serum.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
