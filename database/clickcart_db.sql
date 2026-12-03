-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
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
-- Database: `clickcart_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`) VALUES
(1, 'Watches', NULL),
(2, 'Jewelry', NULL),
(3, 'Accessories', NULL),
(4, 'Electronics', NULL),
(5, 'Fashion', NULL),
(6, 'Footwear', NULL),
(7, 'Home & Living', NULL),
(8, 'Beauty', NULL),
(9, 'Sports', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `created_at`) VALUES
(1, 'user1', 'user1@gmail.com', '', 'Product details', 'is availble gold smart watch', '2026-12-03 10:05:27');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `image`, `category_id`) VALUES
(1, 'Royal Oak Gold', 'A stunning gold timepiece with intricate detailing.', 12400.00, 10, 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=900&q=80&fit=crop', 1),
(2, 'Midnight Series', 'Sleek black design for the modern professional.', 8200.00, 15, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=900&q=80&fit=crop', 1),
(3, 'The Chrono Luxe', 'High-performance chronograph with premium materials.', 15000.00, 5, 'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?w=900&q=80&fit=crop', 1),
(4, 'Wireless Headphones', 'Sample marketplace product.', 49.99, 20, 'assets/img/product-placeholder.svg', 4),
(5, 'Portable Speaker', 'Sample marketplace product.', 34.99, 20, 'assets/img/product-placeholder.svg', 4),
(6, 'Everyday Cotton T-Shirt', 'Sample marketplace product.', 19.99, 20, 'assets/img/product-placeholder.svg', 5),
(7, 'Casual Backpack', 'Sample marketplace product.', 29.99, 20, 'assets/img/product-placeholder.svg', 5),
(8, 'Everyday Sneakers', 'Sample marketplace product.', 44.99, 20, 'assets/img/product-placeholder.svg', 6),
(9, 'Ceramic Table Lamp', 'Sample marketplace product.', 39.99, 20, 'assets/img/product-placeholder.svg', 7),
(10, 'Insulated Water Bottle', 'Sample marketplace product.', 15.99, 20, 'assets/img/product-placeholder.svg', 7),
(11, 'Daily Skincare Set', 'Sample marketplace product.', 24.99, 20, 'assets/img/product-placeholder.svg', 8),
(12, 'Exercise Mat', 'Sample marketplace product.', 22.99, 20, 'assets/img/product-placeholder.svg', 9),
(13, 'Wireless Mouse', 'Compact wireless mouse for everyday computing.', 24.99, 20, 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=900&q=80&fit=crop', 4),
(14, 'Mechanical Keyboard', 'Comfortable keyboard for work and gaming.', 69.99, 20, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=900&q=80&fit=crop', 4),
(15, 'Digital Camera', 'A compact camera for everyday photography.', 199.99, 20, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=900&q=80&fit=crop', 4),
(16, 'Laptop', 'Portable computer for study and work.', 599.99, 20, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=900&q=80&fit=crop', 4),
(17, 'Classic Denim Jacket', 'Casual denim outerwear.', 49.99, 20, 'https://images.unsplash.com/photo-1543076447-215ad9ba6923?w=900&q=80&fit=crop', 5),
(18, 'Classic Sunglasses', 'Everyday sunglasses with a classic frame.', 19.99, 20, 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=900&q=80&fit=crop', 3),
(19, 'Leather Handbag', 'A practical everyday handbag.', 54.99, 20, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=900&q=80&fit=crop', 3),
(20, 'Running Shoes', 'Lightweight shoes for active days.', 59.99, 20, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=900&q=80&fit=crop', 6),
(21, 'Indoor Plant', 'A decorative indoor plant for your space.', 18.99, 20, 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=900&q=80&fit=crop', 7),
(22, 'Coffee Mug', 'Ceramic mug for hot drinks.', 12.99, 20, 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=900&q=80&fit=crop', 7),
(23, 'Everyday Perfume', 'A fragrance for everyday wear.', 39.99, 20, 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=900&q=80&fit=crop', 8),
(24, 'Classic Wristwatch', 'A classic watch with a simple dial.', 89.99, 20, 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=900&q=80&fit=crop', 1),
(25, 'Minimal Wristwatch', 'A minimalist timepiece for daily wear.', 79.99, 20, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=900&q=80&fit=crop', 1),
(26, 'Silver Necklace', 'A simple necklace for everyday styling.', 29.99, 20, 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=900&q=80&fit=crop', 2),
(27, 'Basketball', 'A ball for recreational basketball.', 25.99, 20, 'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=900&q=80&fit=crop', 9);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'user1', 'user1@gmail.com', '$2y$10$0.9ilR3QLcrpjrLorKOTlOzKl1UppNCPZrLKyfLXZZwF7aRc4QtO6', 'user', '2026-12-03 10:06:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
