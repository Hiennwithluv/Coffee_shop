-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 02:42 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coffee_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`) VALUES
(1, 2, '2026-12-06 23:39:51'),
(2, 3, '2026-12-17 12:16:46');

-- --------------------------------------------------------

--
-- Table structure for table `cart_details`
--

CREATE TABLE `cart_details` (
  `id` int NOT NULL,
  `cart_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Cà phê hạt rang', 'Các sản phẩm cà phê hạt rang', '2026-12-06 22:27:21'),
(2, 'Cà phê phin', 'Các sản phẩm cà phê dành cho pha phin', '2026-12-06 22:27:21'),
(3, 'Coldbrew & Espresso', 'Các sản phẩm cà phê dành cho Coldbrew và Espresso', '2026-12-06 22:27:21'),
(4, 'Dụng cụ và túi lọc', 'Các dụng cụ pha chế và túi lọc cà phê', '2026-12-06 22:27:21');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `receiver_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `payment_method` varchar(100) DEFAULT 'COD',
  `order_status` enum('pending','confirmed','shipping','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `image`, `description`, `created_at`) VALUES
(10, 4, 'Giấy lọc cà phê', 100000.00, 'products/1797515910-gi_y_l_c_c_ph.jpeg', 'Giấy lọc cà phê', '2026-12-17 13:58:30'),
(11, 4, 'Túi lọc cà phê treo tai Drip Bag', 100000.00, 'products/1797515944-t_i_l_c_c_ph_treo_tai_drip_bag.jpeg', 'Túi lọc cà phê treo tai Drip Bag', '2026-12-17 13:59:04'),
(12, 4, 'Phin pha cà phê nhôm truyền thống', 100000.00, 'products/1797515969-phin_pha_c_ph_nh_m_truy_n_th_ng_c_nh.jpeg', 'Phin pha cà phê nhôm truyền thống', '2026-12-17 13:59:29'),
(13, 4, 'Ấm rót cổ ngỗng Inox 600ml có nhiệt kế', 100000.00, 'products/1797515992-m_r_t_c_ng_ng_inox_600ml_c_nhi_t_k.jpeg', 'Ấm rót cổ ngỗng Inox 600ml có nhiệt kế', '2026-12-17 13:59:52'),
(14, 4, 'Cối xay cà phê cầm tay lưỡi thép không gỉ', 100000.00, 'products/1797516020-c_i_xay_c_ph_c_m_tay_l_i_th_p_kh_ng_g.jpeg', 'Cối xay cà phê cầm tay lưỡi thép không gỉ', '2026-12-17 14:00:20'),
(15, 3, 'Cà phê Cold Brew ủ lạnh hương cam đào', 100000.00, 'products/1797516304-c_ph_cold_brew_l_nh_h_ng_cam_o.jpeg', 'Cà phê Cold Brew ủ lạnh hương cam đào', '2026-12-17 14:05:04'),
(16, 3, 'Túi lọc ủ lạnh Cold Brew vị truyền thống', 100000.00, 'products/1797516331-t_i_l_c_l_nh_cold_brew_v_truy_n_th_ng.jpeg', 'Túi lọc ủ lạnh Cold Brew vị truyền thống', '2026-12-17 14:05:31'),
(17, 3, 'Cà phê Espresso Blend đậm đà', 100000.00, 'products/1797516357-c_ph_espresso_blend_m.jpeg', 'Cà phê Espresso Blend đậm đà', '2026-12-17 14:05:57'),
(18, 3, 'Cà phê Cold Brew nguyên bản 100% Arabica', 100000.00, 'products/1797516380-c_ph_cold_brew_nguy_n_b_n_100_arabica.jpeg', 'Cà phê Cold Brew nguyên bản 100% Arabica', '2026-12-17 14:06:20'),
(19, 3, 'Viên nén cà phê Espresso tương thích máy Nespresso', 100000.00, 'products/1797516400-vi_n_n_n_c_ph_espresso_t_ng_th_ch_m_y_nespresso.jpeg', 'Viên nén cà phê Espresso tương thích máy Nespresso', '2026-12-17 14:06:40'),
(20, 2, 'Cà phê phin truyền thống Robusta Đắk Lắk', 100000.00, 'products/1797516525-c_ph_phin_truy_n_th_ng_robusta_k_l_k.jpeg', 'Cà phê phin truyền thống Robusta Đắk Lắk', '2026-12-17 14:08:45'),
(21, 2, 'Cà phê phin phối trộn (70% Robusta - 30% Arabica)', 100000.00, 'products/1797516545-c_ph_phin_ph_i_tr_n_70_robusta_30_arabica.jpeg', 'Cà phê phin phối trộn (70% Robusta - 30% Arabica)', '2026-12-17 14:09:05'),
(22, 2, 'Cà phê phin đậm đặc vị sô cô la đen', 100000.00, 'products/1797516586-c_ph_phin_m_c_v_s_c_la_en.jpeg', 'Cà phê phin đậm đặc vị sô cô la đen', '2026-12-17 14:09:46'),
(23, 2, 'Cà phê phin rang mộc Culi thượng hạng', 100000.00, 'products/1797516608-c_ph_phin_rang_m_c_culi_th_ng_h_ng.jpeg', 'Cà phê phin rang mộc Culi thượng hạng', '2026-12-17 14:10:08'),
(24, 2, 'Cà phê phin hương bơ Pháp truyền thống', 100000.00, 'products/1797516634-c_ph_phin_h_ng_b_ph_p_truy_n_th_ng.jpeg', 'Cà phê phin hương bơ Pháp truyền thống', '2026-12-17 14:10:34'),
(25, 1, 'Hạt cà phê Arabica Cầu Đất rang vừa', 100000.00, 'products/1797516732-h_t_c_ph_arabica_c_u_t_rang_v_a.jpeg', 'Hạt cà phê Arabica Cầu Đất rang vừa', '2026-12-17 14:12:12'),
(26, 1, 'Hạt cà phê Robusta Honey rang đậm', 100000.00, 'products/1797516753-h_t_c_ph_robusta_honey_rang_m.jpeg', 'Hạt cà phê Robusta Honey rang đậm', '2026-12-17 14:12:33'),
(27, 1, 'Hạt cà phê Specialty Ethiopia Yirgacheffe', 100000.00, 'products/1797516772-h_t_c_ph_specialty_ethiopia_yirgacheffe.jpeg', 'Hạt cà phê Specialty Ethiopia Yirgacheffe', '2026-12-17 14:12:52'),
(28, 1, 'Hạt cà phê Blend Gu Đậm cho máy pha', 100000.00, 'products/1797516788-h_t_c_ph_blend_gu_m_cho_m_y_pha.jpeg', 'Hạt cà phê Blend Gu Đậm cho máy pha', '2026-12-17 14:13:08'),
(29, 1, 'Hạt cà phê Liberica (Cà phê Mít) rang mộc', 100000.00, 'products/1797516812-h_t_c_ph_liberica_c_ph_m_t_rang_m_c.jpeg', 'Hạt cà phê Liberica (Cà phê Mít) rang mộc', '2026-12-17 14:13:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(2, 'Hiển Đỗ Thanh', 'hienizbetter@gmail.com', '$2y$10$HSfkDHMrHn568DL4L1o1POcnG43SCSMEDDoOo45eGZRRarGiXdQFK', '0345130973', '', 'admin', '2026-12-06 23:18:11'),
(3, 'Hiển Đỗ', 'hienizbett@gmail.com', '$2y$10$AreqshxaZ7m24vQtZFMgkO5a7OaSK5wAtSsJkZBUUl4pljAy6h.tq', '0345130973', '', 'customer', '2026-12-07 00:14:27'),
(4, 'Hiển Đỗ Customer', 'hiendo248@gmail.com', '$2y$10$AXpiEWvGBW0rVlRIVL4iDeFUWIS51G28OO9FSYGs2P1o6UkMWy3tK', '034532432', '', 'customer', '2026-12-17 13:31:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_details`
--
ALTER TABLE `cart_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cart_id` (`cart_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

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
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_details`
--
ALTER TABLE `cart_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart_details`
--
ALTER TABLE `cart_details`
  ADD CONSTRAINT `cart_details_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
