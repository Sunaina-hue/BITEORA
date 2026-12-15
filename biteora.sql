-- BITEORA Database Dump
-- Updated on 2026-10-28 12:03:41
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
START TRANSACTION;
SET time_zone = '+00:00';

-- --------------------------------------------------------
-- Table structure for `categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `emoji` varchar(20) DEFAULT '?',
  `image` varchar(500) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `categories`

INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('1', 'Biryani', '🍛', 'https://images.unsplash.com/photo-1512058564366-18510be2db19', '1', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('2', 'Karahi', '🥘', 'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398', '2', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('3', 'Pasta', '🍝', 'https://images.unsplash.com/photo-1551183053-bf91a1d81141', '3', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('4', 'Pizza', '🍕', 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002', '4', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('5', 'Lasagna', '🧀', 'https://images.unsplash.com/photo-1551183053-bf91a1d81141', '5', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('6', 'Shish Kebab', '🍢', 'https://images.unsplash.com/photo-1544025162-d76694265947', '6', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('7', 'Burgers', '🍔', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd', '7', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('8', 'BBQ', '🔥', 'https://images.unsplash.com/photo-1544025162-d76694265947', '8', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('9', 'Drinks', '🥤', 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd', '9', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('10', 'Desserts', '🍰', 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9', '10', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('11', 'Chinese Noodles', '🥡', 'https://images.unsplash.com/photo-1585032226651-759b368d7246', '11', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('12', 'Tacos', '🌮', 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b', '12', '1', '2026-10-28 15:37:46');
INSERT INTO `categories` (`id`, `name`, `emoji`, `image`, `display_order`, `is_active`, `created_at`) VALUES ('13', 'Sushi', '🍣', 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c', '13', '1', '2026-10-28 15:37:46');

-- --------------------------------------------------------
-- Table structure for `contact_messages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','resolved') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `contact_messages`

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES ('1', 'Ayesha QA', 'ayesha.qa@example.com', '03009998877', 'Table Booking Inquiry', 'Looking forward to dining with you tomorrow!', 'resolved', '2026-10-28 16:00:05');
INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES ('2', 'Ayesha QA', 'ayesha.qa@example.com', '03009998877', 'Table Booking Inquiry', 'Looking forward to dining with you tomorrow!', 'resolved', '2026-10-28 16:02:06');
INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES ('3', 'Ayesha QA', 'ayesha.qa@example.com', '03009998877', 'Table Booking Inquiry', 'Looking forward to dining with you tomorrow!', 'resolved', '2026-10-28 16:03:00');

-- --------------------------------------------------------
-- Table structure for `coupons`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percent','fixed') DEFAULT 'percent',
  `discount_value` decimal(10,2) NOT NULL,
  `min_spend` decimal(10,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `coupons`

INSERT INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `min_spend`, `is_active`, `created_at`) VALUES ('1', 'BITEORA10', 'percent', '10.00', '500.00', '1', '2026-10-28 15:37:46');
INSERT INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `min_spend`, `is_active`, `created_at`) VALUES ('2', 'WELCOME200', 'fixed', '200.00', '1000.00', '1', '2026-10-28 15:37:46');
INSERT INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `min_spend`, `is_active`, `created_at`) VALUES ('3', 'FEAST15', 'percent', '15.00', '2500.00', '1', '2026-10-28 15:37:46');

-- --------------------------------------------------------
-- Table structure for `order_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `customizations` text DEFAULT NULL,
  `item_total` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `order_items`

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `customizations`, `item_total`) VALUES ('8', '8', '74', 'Vegetable Chow Mein', '8', '850.00', NULL, '6800.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `customizations`, `item_total`) VALUES ('9', '9', '78', 'Special Chinese Noodles', '2', '1850.00', '{\"spice\":\"Spicy\",\"size\":\"Large\",\"extras\":[\"Extra Cheese\",\"Garlic Sauce\"],\"special_instructions\":\"Extra crispy please\"}', '3700.00');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `customizations`, `item_total`) VALUES ('10', '10', '78', 'Special Chinese Noodles', '2', '1850.00', '{\"spice\":\"Spicy\",\"size\":\"Large\",\"extras\":[\"Extra Cheese\",\"Garlic Sauce\"],\"special_instructions\":\"Extra crispy please\"}', '3700.00');

-- --------------------------------------------------------
-- Table structure for `orders`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `customer_email` varchar(150) DEFAULT NULL,
  `address` text NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `delivery_preference` enum('Delivery','Pickup') DEFAULT 'Delivery',
  `payment_method` varchar(50) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `order_notes` text DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Failed','Refunded') DEFAULT 'Pending',
  `status` enum('Pending','Confirmed','Preparing','Ready','Dispatched','Delivered','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `orders`

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `phone`, `customer_email`, `address`, `city`, `delivery_preference`, `payment_method`, `subtotal`, `delivery_fee`, `discount_amount`, `tax_amount`, `total_amount`, `order_notes`, `payment_status`, `status`, `created_at`) VALUES ('8', 'BO-20261020-0008', NULL, 'Sunaina Sibra', '030000000', NULL, 'sahiwal', 'Sahiwal', 'Delivery', 'Cash on Delivery', '0.00', '0.00', '0.00', '0.00', '6800.00', NULL, 'Pending', 'Pending', '2026-10-20 19:52:23');
INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `phone`, `customer_email`, `address`, `city`, `delivery_preference`, `payment_method`, `subtotal`, `delivery_fee`, `discount_amount`, `tax_amount`, `total_amount`, `order_notes`, `payment_status`, `status`, `created_at`) VALUES ('9', 'BO-20261028-44ED', NULL, 'Hamza QA Tester', '03211234567', 'hamza.tester@example.com', 'House 45, Street 10, Sector G, DHA Phase 6', 'Lahore', 'Delivery', 'Cash on Delivery', '3700.00', '0.00', '370.00', '0.00', '3330.00', 'Ring bell twice, leave at front door', 'Pending', 'Delivered', '2026-10-28 16:02:06');
INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `phone`, `customer_email`, `address`, `city`, `delivery_preference`, `payment_method`, `subtotal`, `delivery_fee`, `discount_amount`, `tax_amount`, `total_amount`, `order_notes`, `payment_status`, `status`, `created_at`) VALUES ('10', 'BO-20261028-4158', NULL, 'Hamza QA Tester', '03211234567', 'hamza.tester@example.com', 'House 45, Street 10, Sector G, DHA Phase 6', 'Lahore', 'Delivery', 'Cash on Delivery', '3700.00', '0.00', '370.00', '0.00', '3330.00', 'Ring bell twice, leave at front door', 'Pending', 'Delivered', '2026-10-28 16:03:00');

-- --------------------------------------------------------
-- Table structure for `products`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `country` varchar(50) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image` varchar(500) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `products`

INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('1', 'Spaghetti Bolognese', 'Italian', 'Pasta', 'Italian cuisine - Pasta', '650.00', 'https://images.unsplash.com/photo-1551183053-bf91a1d81141', '100', '1', '2026-10-14 10:29:14');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('2', 'Fettuccine Alfredo', 'Italian', 'Pasta', 'Italian cuisine - Pasta', '850.00', 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601', '100', '1', '2026-10-14 10:29:14');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('3', 'Penne Arrabbiata', 'Italian', 'Pasta', 'Italian cuisine - Pasta', '950.00', 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9', '100', '1', '2026-10-14 10:29:14');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('4', 'Pasta Carbonara', 'Italian', 'Pasta', 'Italian cuisine - Pasta', '1100.00', 'https://images.unsplash.com/photo-1551183053-bf91a1d81141', '100', '1', '2026-10-14 10:29:14');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('5', 'Pesto Pasta', 'Italian', 'Pasta', 'Italian cuisine - Pasta', '1250.00', 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601', '100', '1', '2026-10-14 10:29:14');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('6', 'Chef Special Pasta', 'Italian', 'Pasta', 'Italian cuisine - Pasta', '1450.00', 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9', '100', '1', '2026-10-14 10:29:14');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('7', 'Chicken Shish Kebab', 'Turkish', 'Shish Kebab', 'Turkish cuisine - Shish Kebab', '650.00', 'https://images.unsplash.com/photo-1544025162-d76694265947', '100', '1', '2026-10-14 10:31:49');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('8', 'Beef Shish Kebab', 'Turkish', 'Shish Kebab', 'Turkish cuisine - Shish Kebab', '850.00', 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0', '96', '1', '2026-10-14 10:31:49');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('9', 'Mixed Shish Kebab', 'Turkish', 'Shish Kebab', 'Turkish cuisine - Shish Kebab', '950.00', 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba', '100', '1', '2026-10-14 10:31:49');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('10', 'Garlic Chicken Shish', 'Turkish', 'Shish Kebab', 'Turkish cuisine - Shish Kebab', '1100.00', 'https://images.unsplash.com/photo-1544025162-d76694265947', '100', '1', '2026-10-14 10:31:49');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('11', 'Grilled Shish Plate', 'Turkish', 'Shish Kebab', 'Turkish cuisine - Shish Kebab', '1250.00', 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0', '100', '1', '2026-10-14 10:31:49');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('12', 'Special Shish', 'Turkish', 'Shish Kebab', 'Turkish cuisine - Shish Kebab', '1450.00', 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba', '100', '1', '2026-10-14 10:31:49');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('13', 'Fresh Lemonade', 'Italian', 'Drinks', 'Italian cuisine - Drinks', '650.00', 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd', '100', '1', '2026-10-14 10:55:07');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('14', 'Strawberry Shake', 'Italian', 'Drinks', 'Italian cuisine - Drinks', '850.00', 'https://images.unsplash.com/photo-1544145945-f90425340c7e', '96', '1', '2026-10-14 10:55:07');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('15', 'Mango Smoothie', 'Italian', 'Drinks', 'Italian cuisine - Drinks', '950.00', 'https://images.unsplash.com/photo-1572490122747-3968b75cc699', '100', '1', '2026-10-14 10:55:07');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('16', 'Iced Tea', 'Italian', 'Drinks', 'Italian cuisine - Drinks', '1100.00', 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd', '100', '1', '2026-10-14 10:55:07');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('17', 'Cappuccino', 'Italian', 'Drinks', 'Italian cuisine - Drinks', '1250.00', 'https://images.unsplash.com/photo-1544145945-f90425340c7e', '100', '1', '2026-10-14 10:55:07');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('18', 'Berry Cooler', 'Italian', 'Drinks', 'Italian cuisine - Drinks', '1450.00', 'https://images.unsplash.com/photo-1572490122747-3968b75cc699', '100', '1', '2026-10-14 10:55:07');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('19', 'Classic Lasagna', 'Italian', 'Lasagna', 'Italian cuisine - Lasagna', '650.00', 'https://images.unsplash.com/photo-1551183053-bf91a1d81141', '100', '1', '2026-10-14 11:07:42');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('20', 'Beef Lasagna', 'Italian', 'Lasagna', 'Italian cuisine - Lasagna', '850.00', 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601', '95', '1', '2026-10-14 11:07:42');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('21', 'Chicken Lasagna', 'Italian', 'Lasagna', 'Italian cuisine - Lasagna', '950.00', 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9', '100', '1', '2026-10-14 11:07:42');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('22', 'Cheese Lasagna', 'Italian', 'Lasagna', 'Italian cuisine - Lasagna', '1100.00', 'https://images.unsplash.com/photo-1551183053-bf91a1d81141', '100', '1', '2026-10-14 11:07:42');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('23', 'Spinach Lasagna', 'Italian', 'Lasagna', 'Italian cuisine - Lasagna', '1250.00', 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601', '100', '1', '2026-10-14 11:07:42');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('24', 'Chef Special Lasagna', 'Italian', 'Lasagna', 'Italian cuisine - Lasagna', '1450.00', 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9', '100', '1', '2026-10-14 11:07:42');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('25', 'Chicken Karahi', 'Pakistani', 'Karahi', 'Pakistani cuisine - Karahi', '650.00', 'https://images.unsplash.com/photo-1512058564366-18510be2db19', '100', '1', '2026-10-15 17:01:15');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('26', 'Mutton Karahi', 'Pakistani', 'Karahi', 'Pakistani cuisine - Karahi', '850.00', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b', '100', '1', '2026-10-15 17:01:15');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('27', 'Lahori Karahi', 'Pakistani', 'Karahi', 'Pakistani cuisine - Karahi', '950.00', 'https://images.unsplash.com/photo-1563379091339-03246963d96c', '100', '1', '2026-10-15 17:01:15');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('28', 'Green Karahi', 'Pakistani', 'Karahi', 'Pakistani cuisine - Karahi', '1100.00', 'https://images.unsplash.com/photo-1512058564366-18510be2db19', '100', '1', '2026-10-15 17:01:15');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('29', 'Spicy Karahi', 'Pakistani', 'Karahi', 'Pakistani cuisine - Karahi', '1250.00', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b', '100', '1', '2026-10-15 17:01:15');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('30', 'Chef Special Karahi', 'Pakistani', 'Karahi', 'Pakistani cuisine - Karahi', '1450.00', 'https://images.unsplash.com/photo-1563379091339-03246963d96c', '100', '1', '2026-10-15 17:01:15');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('31', 'Royal Biryani', 'Pakistani', 'Biryani', 'Pakistani cuisine - Biryani', '650.00', 'https://images.unsplash.com/photo-1512058564366-18510be2db19', '100', '1', '2026-10-19 10:48:11');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('32', 'Chicken Biryani', 'Pakistani', 'Biryani', 'Pakistani cuisine - Biryani', '850.00', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b', '97', '1', '2026-10-19 10:48:11');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('33', 'Mutton Biryani', 'Pakistani', 'Biryani', 'Pakistani cuisine - Biryani', '950.00', 'https://images.unsplash.com/photo-1563379091339-03246963d96c', '98', '1', '2026-10-19 10:48:11');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('34', 'Spicy Biryani', 'Pakistani', 'Biryani', 'Pakistani cuisine - Biryani', '1100.00', 'https://images.unsplash.com/photo-1512058564366-18510be2db19', '100', '1', '2026-10-19 10:48:11');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('35', 'Saffron Biryani', 'Pakistani', 'Biryani', 'Pakistani cuisine - Biryani', '1250.00', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b', '100', '1', '2026-10-19 10:48:11');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('36', 'Chef Special Biryani', 'Pakistani', 'Biryani', 'Pakistani cuisine - Biryani', '1450.00', 'https://images.unsplash.com/photo-1563379091339-03246963d96c', '100', '1', '2026-10-19 10:48:11');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('37', 'Baklava', 'Turkish', 'Turkish Desserts', 'Turkish cuisine - Turkish Desserts', '650.00', 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9', '100', '1', '2026-10-19 11:12:57');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('38', 'Pistachio Baklava', 'Turkish', 'Turkish Desserts', 'Turkish cuisine - Turkish Desserts', '850.00', 'https://images.unsplash.com/photo-1488477181946-6428a0291777', '100', '1', '2026-10-19 11:12:57');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('39', 'Turkish Delight', 'Turkish', 'Turkish Desserts', 'Turkish cuisine - Turkish Desserts', '950.00', 'https://images.unsplash.com/photo-1551024506-0bccd828d307', '100', '1', '2026-10-19 11:12:57');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('40', 'Kunafa', 'Turkish', 'Turkish Desserts', 'Turkish cuisine - Turkish Desserts', '1100.00', 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9', '100', '1', '2026-10-19 11:12:57');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('41', 'Turkish Pudding', 'Turkish', 'Turkish Desserts', 'Turkish cuisine - Turkish Desserts', '1250.00', 'https://images.unsplash.com/photo-1488477181946-6428a0291777', '100', '1', '2026-10-19 11:12:57');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('42', 'Chef Special Dessert', 'Turkish', 'Turkish Desserts', 'Turkish cuisine - Turkish Desserts', '1450.00', 'https://images.unsplash.com/photo-1551024506-0bccd828d307', '100', '1', '2026-10-19 11:12:57');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('43', 'Classic French Toast', 'French', 'French Toast', 'French cuisine - French Toast', '650.00', 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9', '100', '1', '2026-10-19 12:29:24');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('44', 'Berry French Toast', 'French', 'French Toast', 'French cuisine - French Toast', '850.00', 'https://images.unsplash.com/photo-1488477181946-6428a0291777', '100', '1', '2026-10-19 12:29:24');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('45', 'Chocolate French Toast', 'French', 'French Toast', 'French cuisine - French Toast', '950.00', 'https://images.unsplash.com/photo-1551024506-0bccd828d307', '100', '1', '2026-10-19 12:29:24');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('46', 'Honey Toast', 'French', 'French Toast', 'French cuisine - French Toast', '1100.00', 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9', '100', '1', '2026-10-19 12:29:24');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('47', 'Cream French Toast', 'French', 'French Toast', 'French cuisine - French Toast', '1250.00', 'https://images.unsplash.com/photo-1488477181946-6428a0291777', '100', '1', '2026-10-19 12:29:24');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('48', 'Chef Special Toast', 'French', 'French Toast', 'French cuisine - French Toast', '1450.00', 'https://images.unsplash.com/photo-1551024506-0bccd828d307', '100', '1', '2026-10-19 12:29:24');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('49', 'Fresh Lemonade', 'French', 'Drinks', 'French cuisine - Drinks', '650.00', 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd', '100', '1', '2026-10-19 12:29:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('50', 'Strawberry Shake', 'French', 'Drinks', 'French cuisine - Drinks', '850.00', 'https://images.unsplash.com/photo-1544145945-f90425340c7e', '100', '1', '2026-10-19 12:29:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('51', 'Mango Smoothie', 'French', 'Drinks', 'French cuisine - Drinks', '950.00', 'https://images.unsplash.com/photo-1572490122747-3968b75cc699', '100', '1', '2026-10-19 12:29:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('52', 'Iced Tea', 'French', 'Drinks', 'French cuisine - Drinks', '1100.00', 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd', '100', '1', '2026-10-19 12:29:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('53', 'Cappuccino', 'French', 'Drinks', 'French cuisine - Drinks', '1250.00', 'https://images.unsplash.com/photo-1544145945-f90425340c7e', '100', '1', '2026-10-19 12:29:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('54', 'Berry Cooler', 'French', 'Drinks', 'French cuisine - Drinks', '1450.00', 'https://images.unsplash.com/photo-1572490122747-3968b75cc699', '100', '1', '2026-10-19 12:29:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('55', 'Classic Butter Chicken', 'Indian', 'Butter Chicken', 'Indian cuisine - Butter Chicken', '650.00', 'https://images.unsplash.com/photo-1512058564366-18510be2db19', '100', '1', '2026-10-20 10:01:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('56', 'Creamy Butter Chicken', 'Indian', 'Butter Chicken', 'Indian cuisine - Butter Chicken', '850.00', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b', '100', '1', '2026-10-20 10:01:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('57', 'Spicy Butter Chicken', 'Indian', 'Butter Chicken', 'Indian cuisine - Butter Chicken', '950.00', 'https://images.unsplash.com/photo-1563379091339-03246963d96c', '100', '1', '2026-10-20 10:01:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('58', 'Garlic Butter Chicken', 'Indian', 'Butter Chicken', 'Indian cuisine - Butter Chicken', '1100.00', 'https://images.unsplash.com/photo-1512058564366-18510be2db19', '100', '1', '2026-10-20 10:01:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('59', 'Makhni Chicken', 'Indian', 'Butter Chicken', 'Indian cuisine - Butter Chicken', '1250.00', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b', '100', '1', '2026-10-20 10:01:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('60', 'Chef Special Butter Chicken', 'Indian', 'Butter Chicken', 'Indian cuisine - Butter Chicken', '1450.00', 'https://images.unsplash.com/photo-1563379091339-03246963d96c', '100', '1', '2026-10-20 10:01:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('61', 'Shrimp Tempura', 'Japanese', 'Tempura', 'Japanese cuisine - Tempura', '650.00', 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe', '100', '1', '2026-10-20 10:17:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('62', 'Vegetable Tempura', 'Japanese', 'Tempura', 'Japanese cuisine - Tempura', '850.00', 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f', '100', '1', '2026-10-20 10:17:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('63', 'Chicken Tempura', 'Japanese', 'Tempura', 'Japanese cuisine - Tempura', '950.00', 'https://images.unsplash.com/photo-1547592180-85f173990554', '100', '1', '2026-10-20 10:17:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('64', 'Mixed Tempura', 'Japanese', 'Tempura', 'Japanese cuisine - Tempura', '1100.00', 'https://images.unsplash.com/photo-1544025162-d76694265947', '100', '1', '2026-10-20 10:17:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('65', 'Spicy Tempura', 'Japanese', 'Tempura', 'Japanese cuisine - Tempura', '1250.00', 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe', '99', '1', '2026-10-20 10:17:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('66', 'Chef Special Tempura', 'Japanese', 'Tempura', 'Japanese cuisine - Tempura', '1450.00', 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f', '100', '1', '2026-10-20 10:17:34');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('67', 'Classic Bruschetta', 'Italian', 'Bruschetta', 'Italian cuisine - Bruschetta', '650.00', 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002', '100', '1', '2026-10-20 14:45:25');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('68', 'Tomato Bruschetta', 'Italian', 'Bruschetta', 'Italian cuisine - Bruschetta', '850.00', 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38', '100', '1', '2026-10-20 14:45:25');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('69', 'Garlic Bruschetta', 'Italian', 'Bruschetta', 'Italian cuisine - Bruschetta', '950.00', 'https://images.unsplash.com/photo-1579751626657-72bc17010498', '100', '1', '2026-10-20 14:45:25');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('70', 'Cheese Bruschetta', 'Italian', 'Bruschetta', 'Italian cuisine - Bruschetta', '1100.00', 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002', '100', '1', '2026-10-20 14:45:25');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('71', 'Mushroom Bruschetta', 'Italian', 'Bruschetta', 'Italian cuisine - Bruschetta', '1250.00', 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38', '100', '1', '2026-10-20 14:45:25');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('72', 'Chef Special Bruschetta', 'Italian', 'Bruschetta', 'Italian cuisine - Bruschetta', '1450.00', 'https://images.unsplash.com/photo-1579751626657-72bc17010498', '100', '1', '2026-10-20 14:45:25');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('73', 'Chicken Chow Mein', 'Chinese', 'Noodles', 'Chinese cuisine - Noodles', '650.00', 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841', '100', '1', '2026-10-20 19:50:33');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('74', 'Vegetable Chow Mein', 'Chinese', 'Noodles', 'Chinese cuisine - Noodles', '850.00', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624', '92', '1', '2026-10-20 19:50:33');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('75', 'Egg Noodles', 'Chinese', 'Noodles', 'Chinese cuisine - Noodles', '950.00', 'https://images.unsplash.com/photo-1552611052-33e04de081de', '100', '1', '2026-10-20 19:50:33');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('76', 'Garlic Noodles', 'Chinese', 'Noodles', 'Chinese cuisine - Noodles', '1100.00', 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841', '100', '1', '2026-10-20 19:50:33');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('77', 'Hakka Noodles', 'Chinese', 'Noodles', 'Chinese cuisine - Noodles', '1250.00', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624', '100', '1', '2026-10-20 19:50:33');
INSERT INTO `products` (`id`, `name`, `country`, `category`, `description`, `price`, `image`, `stock`, `is_available`, `created_at`) VALUES ('78', 'Special Chinese Noodles', 'Chinese', 'Noodles', 'Chinese cuisine - Noodles', '1450.00', 'https://images.unsplash.com/photo-1552611052-33e04de081de', '96', '1', '2026-10-20 19:50:33');

-- --------------------------------------------------------
-- Table structure for `reservations`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `guests` int(11) NOT NULL DEFAULT 2,
  `message` text DEFAULT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `reservations`

INSERT INTO `reservations` (`id`, `customer_name`, `phone`, `reservation_date`, `reservation_time`, `guests`, `message`, `status`, `created_at`) VALUES ('1', 'Dr. Salman', '03331122334', '2026-10-30', '20:00:00', '4', 'Anniversary dinner', 'Pending', '2026-10-28 16:00:05');
INSERT INTO `reservations` (`id`, `customer_name`, `phone`, `reservation_date`, `reservation_time`, `guests`, `message`, `status`, `created_at`) VALUES ('2', 'Dr. Salman', '03331122334', '2026-10-30', '20:00:00', '4', 'Anniversary dinner', 'Pending', '2026-10-28 16:02:06');
INSERT INTO `reservations` (`id`, `customer_name`, `phone`, `reservation_date`, `reservation_time`, `guests`, `message`, `status`, `created_at`) VALUES ('3', 'Dr. Salman', '03331122334', '2026-10-30', '20:00:00', '4', 'Anniversary dinner', 'Pending', '2026-10-28 16:03:00');

-- --------------------------------------------------------
-- Table structure for `store_settings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `store_settings`;
CREATE TABLE `store_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `store_settings`

INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('1', 'store_name', 'BITEORA Restaurant', '2026-10-28 16:03:00');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('2', 'store_tagline', 'Exceptional Food, Beautifully Served', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('3', 'store_email', 'info@biteora.com', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('4', 'store_phone', '+92 300 1234567', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('5', 'store_address', 'Plot 42, Block B, Commercial Area, Gulberg III, Lahore, Pakistan', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('6', 'store_latitude', '31.5204', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('7', 'store_longitude', '74.3587', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('8', 'delivery_fee', '150', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('9', 'free_delivery_min', '3000', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('10', 'tax_percent', '0', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('11', 'currency_symbol', 'Rs ', '2026-10-28 15:37:46');
INSERT INTO `store_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES ('12', 'opening_hours', 'Mon - Sun: 11:00 AM - 12:00 AM', '2026-10-28 15:37:46');

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `users`

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES ('1', 'Mariam', 'mariam1@gmail.com', '', '$2y$10$0lHx3LPS/XNPWrgfYsjZ.OCg0uG4DJfK1j1pKTEUMruP0kuOssvQa', 'customer', '2026-10-14 14:53:14');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES ('2', 'Kashish', 'kashish2@gmail.com', '', '$2y$10$p0bLe1/Y5S.jKO1BSY1//erMc4wXJucKHhndt3TKYJ9wu/IfeBIOW', 'customer', '2026-10-19 10:59:00');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES ('3', 'Hina', 'hina3@gmail.com', '', '$2y$10$a.NDhjqQOOfMVY3TCUsbEu.Nsj7Q2OmNHZ5k7yT15LCBbgBvr4s0y', 'customer', '2026-10-19 11:00:35');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES ('4', 'user123', 'user123@gmail.com', '', '$2y$10$qkZhh7PCkcp1xVhHBqU96ukWLQZgGAtXbGXqsMUQcvIYt8RXZh.fS', 'customer', '2026-10-20 09:54:13');
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES ('5', 'BITEORA Admin', 'admin@biteora.com', '+92 300 1234567', '$2y$10$IyCOGRQfQ9rObzlULOI8C.A.Hh3d41UOldl4JtoA7qXEelV0qJEuC', 'admin', '2026-10-28 15:37:46');

COMMIT;
