-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2026 at 12:50 PM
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
-- Database: `inventory_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(11, 11, 20, 1, '2026-07-28 11:20:02');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Electronics', '2026-07-21 09:37:12', '2026-07-21 09:37:12'),
(2, 'Accessories', '2026-07-21 10:48:31', '2026-07-21 10:48:31'),
(3, 'Components', '2026-07-21 10:48:31', '2026-07-21 10:48:31');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT 'general',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 1, 'New Order', 'Medina Ismaili placed an order worth $899.99', 'order', 1, '2026-07-27 17:24:23'),
(2, 1, 'New Order', 'Costumer placed an order worth $139.98', 'order', 1, '2026-07-27 17:45:11'),
(3, 1, 'New Order', 'test9 placed an order worth $219.99', 'order', 1, '2026-07-28 08:18:32'),
(4, 1, 'New Order', 'testing placed an order worth $349.99', 'order', 1, '2026-07-28 08:41:42'),
(5, 1, 'New Order', 'test21 placed an order worth $1,849.98', 'order', 1, '2026-07-28 11:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(20) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `brand`, `description`, `specifications`, `price`, `stock`, `created_at`, `updated_at`, `image`, `slug`) VALUES
(10, 1, 'Lenovo Laptop', 'Lenovo', 'A dependable laptop designed for everyday productivity, studying and professional work. It provides smooth performance, a clear display and reliable hardware for multitasking.', 'Display: 15.6 inch Full HD\r\nProcessor: Intel Core i5\r\nRAM: 8GB DDR4\r\nStorage: 512GB SSD\r\nGraphics: Integrated Graphics\r\nBattery: Long lasting battery life', 999.99, 12, '2026-07-19 14:54:11', '2026-07-28 11:23:37', 'prd1.jpg', 'lenovo-laptop'),
(17, 1, 'Gaming Laptop', 'ASUS ROG', 'A high performance gaming laptop built for demanding games and creative workloads. It combines powerful hardware with fast response and immersive visuals.', 'Display: 15.6 inch Gaming Display\nProcessor: Intel Core i7\nRAM: 16GB DDR5\nStorage: 1TB SSD\nGraphics: NVIDIA RTX Series\nCooling: Advanced Gaming Cooling', 1499.99, 8, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'gaming-laptop.jpg', 'gaming-laptop'),
(18, 1, 'Office Laptop', 'Dell', 'A professional office laptop designed for productivity, meetings and everyday business tasks. Lightweight construction makes it ideal for working anywhere.', 'Display: 15.6 inch Full HD\nProcessor: Intel Core i5\nRAM: 8GB\nStorage: 512GB SSD\nOperating System: Windows 11\nWeight: Lightweight Design', 899.99, 12, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'office-laptop.jpg', 'office-laptop'),
(19, 1, 'Gaming Monitor 27\"', 'ASUS', 'A fast gaming monitor created for competitive gaming with smooth visuals, accurate colors and a large viewing area.', 'Display: 27 inch\nResolution: Full HD 1080p\nRefresh Rate: 144Hz\nPanel: IPS\nResponse Time: 1ms\nFeatures: Adaptive Sync', 349.99, 15, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'gaming-monitor.jpg', 'gaming-monitor-27'),
(20, 1, 'Mini PC', 'Intel', 'A compact desktop computer perfect for offices, home setups and everyday computing. Small size with efficient performance.', 'Processor: Intel Core i5\nRAM: 16GB\nStorage: 512GB SSD\nForm Factor: Mini PC\nConnectivity: USB, HDMI, WiFi\nUsage: Office and Home', 699.99, 7, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'mini-pc.jpg', 'mini-pc'),
(21, 1, 'All-in-One PC', 'HP', 'An all-in-one computer combining the display and PC hardware into a clean modern design. Perfect for home offices and professional environments.', 'Display: 24 inch Full HD\nProcessor: Intel Core i5\nRAM: 16GB\nStorage: 512GB SSD\nCamera: Integrated Webcam\nDesign: All-in-One', 999.99, 5, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'all-in-one-pc.jpg', 'all-in-one-pc'),
(22, 2, 'Mechanical Keyboard', 'Mechanical Pro', 'A mechanical keyboard designed for gamers and creators with fast response keys and customizable lighting effects.', 'Switch Type: Mechanical\nLighting: RGB Backlight\nLayout: Full Size\nConnection: USB\nKeys: 104 Keys\nFeatures: Anti-Ghosting', 89.99, 25, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'mechanical-keyboard.jpg', 'mechanical-keyboard'),
(23, 2, 'Wireless Mouse', 'Logitech', 'A comfortable wireless mouse offering precise control and smooth navigation for work, gaming and everyday use.', 'Connection: Wireless 2.4GHz\nBattery: Long Battery Life\nSensor: Optical Sensor\nButtons: Programmable Buttons\nDesign: Ergonomic\nCompatibility: Windows/Mac', 39.99, 40, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'wireless-mouse.jpg', 'wireless-mouse'),
(24, 2, 'RGB Headset', 'Gaming Pro', 'An RGB gaming headset with immersive audio and clear communication. Designed for long gaming sessions with comfortable ear cushions.', 'Audio: Stereo Sound\nLighting: RGB\nMicrophone: Noise Reduction\nConnection: USB\nDrivers: 50mm\nCompatibility: PC/Console', 69.99, 18, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'rgb-headset.jpg', 'rgb-headset'),
(25, 2, 'HD Webcam', 'Logitech', 'A high quality webcam designed for video calls, streaming and online meetings with clear image quality.', 'Resolution: Full HD 1080p\nFrame Rate: 30FPS\nMicrophone: Built-in\nLens: Wide Angle\nConnection: USB\nUsage: Streaming and Meetings', 59.99, 20, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'webcam.jpg', 'hd-webcam'),
(26, 2, 'XL Mouse Pad', 'Gaming Pro', 'An extra large mouse pad providing smooth tracking and enough space for gaming setups with keyboard and mouse.', 'Size: XL\nSurface: Smooth Fabric\nBase: Anti-Slip Rubber\nDesign: Gaming Style\nWater Resistant: Yes\nCompatible: All Mouse Types', 19.99, 50, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'mouse-pad.jpg', 'xl-mouse-pad'),
(27, 3, 'NVIDIA RTX 4070', 'NVIDIA', 'A powerful graphics card built for high quality gaming, 3D rendering and demanding creative applications.', 'GPU: RTX 4070\nMemory: 12GB GDDR6X\nRay Tracing: Supported\nDLSS: DLSS 3\nInterface: PCI Express\nCooling: Dual Fan', 649.99, 6, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'rtx4070.jpg', 'nvidia-rtx-4070'),
(28, 3, 'AMD Ryzen 7 7800X3D', 'AMD', 'A high performance gaming processor optimized for smooth gameplay and advanced multitasking.', 'CPU: Ryzen 7 7800X3D\nCores: 8\nThreads: 16\nSocket: AM5\nArchitecture: Zen 4\nCache: 3D V-Cache', 429.99, 10, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'ryzen7.jpg', 'amd-ryzen-7-7800x3d'),
(29, 3, 'Kingston Fury 32GB DDR5', 'Kingston', 'High speed DDR5 memory designed to improve gaming performance, multitasking and system responsiveness.', 'Capacity: 32GB\nMemory Type: DDR5\nSpeed: 6000MHz\nLatency: CL36\nVoltage: 1.35V\nCompatibility: Desktop PC', 139.99, 22, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'ddr5-ram.jpg', 'kingston-fury-32gb-ddr5'),
(30, 3, 'Samsung 990 Pro 1TB SSD', 'Samsung', 'A premium NVMe SSD offering extremely fast loading times and improved system performance for gaming and professional work.', 'Capacity: 1TB\nInterface: NVMe PCIe 4.0\nRead Speed: Up to 7450MB/s\nWrite Speed: Up to 6900MB/s\nForm Factor: M.2\nTechnology: V-NAND', 129.99, 30, '2026-07-21 16:44:58', '2026-07-21 16:44:58', '990pro-ssd.jpg', 'samsung-990-pro-1tb-ssd'),
(31, 3, 'ASUS B650 Motherboard', 'ASUS', 'A modern motherboard designed for powerful AMD processors with excellent connectivity and upgrade options.', 'Chipset: AMD B650\nSocket: AM5\nMemory Support: DDR5\nExpansion: PCIe 5.0\nNetwork: WiFi Support\nForm Factor: ATX', 219.99, 9, '2026-07-21 16:44:58', '2026-07-21 16:44:58', 'asus-b650.jpg', 'asus-b650-motherboard');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(20) NOT NULL,
  `user_id` int(20) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `user_id`, `total_amount`, `created_at`, `updated_at`) VALUES
(1, 4, 899.99, '2026-07-27 17:24:23', '2026-07-27 17:24:23'),
(2, 4, 139.98, '2026-07-27 17:45:11', '2026-07-27 17:45:11'),
(3, 10, 219.99, '2026-07-28 08:18:32', '2026-07-28 08:18:32'),
(4, 4, 349.99, '2026-07-28 08:41:42', '2026-07-28 08:41:42'),
(5, 11, 1849.98, '2026-07-28 11:20:56', '2026-07-28 11:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(20) NOT NULL,
  `sale_id` int(20) NOT NULL,
  `product_id` int(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `created_at`, `updated_at`, `quantity`, `price`) VALUES
(1, 1, 18, '2026-07-27 17:24:23', '2026-07-27 17:24:23', 1, 899.99),
(2, 2, 24, '2026-07-27 17:45:11', '2026-07-27 17:45:11', 2, 69.99),
(3, 3, 31, '2026-07-28 08:18:32', '2026-07-28 08:18:32', 1, 219.99),
(4, 4, 19, '2026-07-28 08:41:42', '2026-07-28 08:41:42', 1, 349.99),
(5, 5, 17, '2026-07-28 11:20:56', '2026-07-28 11:20:56', 1, 1499.99),
(6, 5, 19, '2026-07-28 11:20:56', '2026-07-28 11:20:56', 1, 349.99);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', '123456', 'admin', '2026-07-22 12:29:02', '2026-07-22 12:29:13'),
(2, 'Medina', 'test@gmail.com', '$2y$10$3de9vTxqL2hlo.wSuldBUueZneh6T94Xyq6CCioJA.UoioOGe7/kS', 'admin', '2026-06-29 17:27:41', '2026-06-29 17:27:41'),
(3, 'Medina', 'test1@gmail.com', '$2y$10$jEVUoTkLf/PfPMPLNW/0UOzNak4hiiIJXg0uY4cYhiQjer9uLnmta', 'admin', '2026-07-14 10:43:55', '2026-07-14 10:43:55'),
(4, 'Test Client', 'client@gmail.com', '$2y$10$hYzUGnbkP5GctR1QhzjYZOrjit8mI/xQ7bHRnrbO9vAdYfcCyqke2', 'client', '2026-07-22 13:04:04', '2026-07-22 13:04:04'),
(5, 'Client', 'testclient@info.com', '$2y$10$oREUcXsbNBj39aBEqwuwA..7L.gfOXXJeJXBeOkjX8DOGHDoFCze2', 'client', '2026-07-22 13:14:10', '2026-07-22 13:14:10'),
(6, 'admin', 'admin1@gmail.com', '$2y$10$8N25nEq0vqW5v4MLd7FQLeEnRX8qEnVkYZ0ExVox9bbBby0m4Tmjy', 'client', '2026-07-26 17:22:45', '2026-07-26 17:22:45'),
(7, 'test', 'test@info.com', '$2y$10$5p9jdLBwvh7NwtDhGUe2t.UjGo94o8CldpTIDHr5UzsshHOqEZKK6', 'client', '2026-07-28 07:58:52', '2026-07-28 07:58:52'),
(8, 'testt2', 'testt2@gmail.com', '$2y$10$U/yYH7b/.7rq0YJsm4NX5OA1kiqZC1Hu/LMDp.Hdalwz/qax2N3YK', 'client', '2026-07-28 08:10:13', '2026-07-28 08:10:13'),
(9, 'test33', 'test33@gmail.com', '$2y$10$swEC6ZjGpMGDN5T.FmdSLOMA6QTfvNFL2umectLNwUldK8vPopAca', 'client', '2026-07-28 08:12:45', '2026-07-28 08:12:45'),
(10, 'test9', 'test9@gmail.com', '$2y$10$c6mAij6KP8a2f2YAQoZUd.sFQx6GWBv4.mPjYeV9GB1k8ydHb5.Jm', 'client', '2026-07-28 08:17:16', '2026-07-28 08:17:16'),
(11, 'testclient2', 'testclient2@gmail.com', '$2y$10$PlaoEA3uhv8bFDnqZ8wfbOlM9ob.gSlNQMEhMMPab6UDgXxyXtz1q', 'client', '2026-07-28 11:18:18', '2026-07-28 11:18:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_favorite_user` (`user_id`),
  ADD KEY `fk_favorite_product` (`product_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug_unique` (`slug`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sale_id` (`sale_id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_favorite_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_favorite_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
