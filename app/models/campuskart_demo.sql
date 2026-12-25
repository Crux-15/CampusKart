-- CampusKart demo database
--
-- Everyone in this file is made up. Every account uses the password 123456.
--   Admin    admin@campuskart.aiub     (ID 00-00000-0)
--   Student  student@campuskart.aiub   (ID 25-10001-1)
--
-- Import it from the phpMyAdmin start page: it creates the campuskart_db database.
-- It never deletes anything. If campuskart_db already has tables, the import stops.

SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS `campuskart_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `campuskart_db`;

CREATE TABLE `interests` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` enum('pending','completed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `condition_type` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','available','sold') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `department` varchar(50) NOT NULL,
  `batch` varchar(20) DEFAULT NULL,
  `gender` varchar(10) NOT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` datetime DEFAULT current_timestamp(),
  `secondary_email` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved') DEFAULT 'pending',
  `security_answer` varchar(255) NOT NULL DEFAULT 'admin',
  `reset_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `reset_locked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `interests`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buyer_id` (`buyer_id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `product_id` (`product_id`);

ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_id` (`student_id`);

ALTER TABLE `interests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `student_id`, `mobile`, `department`, `batch`, `gender`, `role`, `status`, `security_answer`, `created_at`) VALUES
(1, 'Campus Admin', 'admin@campuskart.aiub', '$2y$10$fQ.fP9F6WIk7sDucwZPL0OkeHUbdbWxOaxCV4r0SlO38GeOWqDfie', '00-00000-0', '01700000000', 'CSE', '20-1', 'Female', 'admin', 'approved', 'demo', NOW() - INTERVAL 90 DAY),
(2, 'Nadia Rahman', 'student@campuskart.aiub', '$2y$10$fQ.fP9F6WIk7sDucwZPL0OkeHUbdbWxOaxCV4r0SlO38GeOWqDfie', '25-10001-1', '01700000001', 'CSE', '25-1', 'Female', 'student', 'approved', 'demo', NOW() - INTERVAL 60 DAY),
(3, 'Tanvir Ahmed', 'tanvir@campuskart.aiub', '$2y$10$fQ.fP9F6WIk7sDucwZPL0OkeHUbdbWxOaxCV4r0SlO38GeOWqDfie', '24-10002-2', '01700000002', 'EEE', '24-2', 'Male', 'student', 'approved', 'demo', NOW() - INTERVAL 55 DAY),
(4, 'Mim Akter', 'mim@campuskart.aiub', '$2y$10$fQ.fP9F6WIk7sDucwZPL0OkeHUbdbWxOaxCV4r0SlO38GeOWqDfie', '24-10003-1', '01700000003', 'BBA', '24-1', 'Female', 'student', 'approved', 'demo', NOW() - INTERVAL 40 DAY),
(5, 'Farhan Kabir', 'farhan@campuskart.aiub', '$2y$10$fQ.fP9F6WIk7sDucwZPL0OkeHUbdbWxOaxCV4r0SlO38GeOWqDfie', '23-10004-3', '01700000004', 'English', '23-3', 'Male', 'student', 'approved', 'demo', NOW() - INTERVAL 30 DAY),
(6, 'Rafi Islam', 'rafi@campuskart.aiub', '$2y$10$fQ.fP9F6WIk7sDucwZPL0OkeHUbdbWxOaxCV4r0SlO38GeOWqDfie', '25-10005-2', '01700000005', 'Arch', '25-2', 'Male', 'student', 'pending', 'demo', NOW() - INTERVAL 5 HOUR),
(7, 'Sadia Noor', 'sadia@campuskart.aiub', '$2y$10$fQ.fP9F6WIk7sDucwZPL0OkeHUbdbWxOaxCV4r0SlO38GeOWqDfie', '25-10006-2', '01700000006', 'Law', '25-2', 'Female', 'student', 'pending', 'demo', NOW() - INTERVAL 2 HOUR);

INSERT INTO `products` (`id`, `user_id`, `title`, `price`, `category`, `condition_type`, `description`, `image`, `status`, `created_at`) VALUES
(1, 5, 'Hardcover Notebook', '250.00', 'Books', 'New', 'Plain red hardcover, 300 pages. Never written in.', '1768987301_images.jpeg', 'approved', NOW() - INTERVAL 20 DAY),
(2, 4, 'A4 Paper, 2 Boxes', '900.00', 'Stationery', 'New', 'Two sealed boxes left over from my thesis printing.', '1773781808_A4 Page.jpeg', 'approved', NOW() - INTERVAL 16 DAY),
(3, 2, 'Fountain Pen', '450.00', 'Stationery', 'Used', 'Black with gold trim. Writes smoothly.', '1773781401_pen.jpg', 'approved', NOW() - INTERVAL 14 DAY),
(4, 3, '64 GB Pen Drive', '550.00', 'Electronics', 'Used', 'USB 3.2, formatted and ready to use.', '1773780899_Pendrive.jpg', 'approved', NOW() - INTERVAL 12 DAY),
(5, 4, 'Leather Strap Watch', '3200.00', 'Accessories', 'Used', 'Chronograph with a brown leather strap. New battery last month.', '1773780987_Fossil Watch.jpeg', 'approved', NOW() - INTERVAL 9 DAY),
(6, 2, 'Smart Watch', '4500.00', 'Accessories', 'Used', 'Six months old. Comes with the charger and one spare strap.', '1773781454_Smart Watch.jpeg', 'approved', NOW() - INTERVAL 7 DAY),
(7, 5, 'Scientific Calculator', '1450.00', 'Electronics', 'Used', 'Used for two semesters of maths. Every key works, cover included.', '1773781630_Calculator.jpeg', 'approved', NOW() - INTERVAL 4 DAY),
(8, 3, 'Raspberry Pi 5', '9500.00', 'Electronics', 'Used', 'The board from my robotics project. 8 GB model, tested last week. Power supply included.', '1773783468_raspberry pi 5.jpg', 'approved', NOW() - INTERVAL 3 DAY),
(9, 4, 'HP EliteBook Laptop', '42000.00', 'Electronics', 'Used', 'Light, clean and fast enough for coding. Battery lasts about five hours.', '1775535470_hp_elitebook_mobile.jpg', 'approved', NOW() - INTERVAL 2 DAY),
(10, 3, 'Redmi Turbo 4 Pro', '35000.00', 'Electronics', 'Used', 'Black, no scratches. Box and charger included.', '1779950269_xiaomi-redmi-turbo-4-pro-black-official-image_1.jpg', 'approved', NOW() - INTERVAL 1 DAY),
(11, 5, 'Desk Calculator', '380.00', 'Stationery', 'New', 'Pastel keys, large display. Unused gift.', '1769070777_download.png', 'pending', NOW() - INTERVAL 6 HOUR),
(12, 2, 'Black Mesh Watch', '1800.00', 'Accessories', 'Used', 'Slim, with a mesh strap and blue hands.', '1768913275_download.jpeg', 'pending', NOW() - INTERVAL 1 HOUR);

INSERT INTO `interests` (`product_id`, `user_id`, `created_at`) VALUES
(6, 3, NOW() - INTERVAL 2 DAY),
(6, 5, NOW() - INTERVAL 1 DAY),
(8, 2, NOW() - INTERVAL 1 DAY);

INSERT INTO `messages` (`sender_id`, `receiver_id`, `product_id`, `message`, `created_at`) VALUES
(5, 2, 6, 'Hi! Is the smart watch still available?', NOW() - INTERVAL 27 HOUR),
(2, 5, 6, 'Yes it is. You can try it on at the library today.', NOW() - INTERVAL 26 HOUR),
(2, 3, 8, 'Hi, is the Raspberry Pi the 8 GB model?', NOW() - INTERVAL 190 MINUTE),
(3, 2, 8, 'Yes, 8 GB. I can show it running before you pay.', NOW() - INTERVAL 175 MINUTE),
(2, 3, 8, 'Great. Would you take 9,000 Tk?', NOW() - INTERVAL 160 MINUTE),
(3, 2, 8, '9,200 and I will add the case. Meet at the cafeteria at 2?', NOW() - INTERVAL 150 MINUTE);
