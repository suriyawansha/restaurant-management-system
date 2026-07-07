-- ============================================================
-- Smart Restaurant — phpMyAdmin Import File
-- ============================================================
-- HOW TO IMPORT:
-- 1. phpMyAdmin open කරන්න
-- 2. "restaurant_system" database එක create කරන්න (නැත්නම් drop කරලා නැවත create)
-- 3. restaurant_system database එක SELECT කරන්න
-- 4. Import tab → මේ file එක choose කරන්න → Go
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

DROP TABLE IF EXISTS `customer_order_items`;
DROP TABLE IF EXISTS `customer_orders`;
DROP TABLE IF EXISTS `table_departure_notifications`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `popular_foods`;
DROP TABLE IF EXISTS `vip_customers`;
DROP TABLE IF EXISTS `restaurant_tables`;
DROP TABLE IF EXISTS `menu_items`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `queue_log`;
DROP TABLE IF EXISTS `settings`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'staff', 'cashier') NOT NULL DEFAULT 'staff',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `customers` (
    `customer_id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NULL,
    `customer_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `restaurant_tables` (
    `table_id` INT AUTO_INCREMENT PRIMARY KEY,
    `table_number` VARCHAR(20) NOT NULL UNIQUE,
    `capacity` INT NOT NULL DEFAULT 4,
    `status` ENUM('Available', 'Occupied', 'Reserved') NOT NULL DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `menu_items` (
    `item_id` INT AUTO_INCREMENT PRIMARY KEY,
    `item_name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `category` VARCHAR(50) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `image` VARCHAR(255) DEFAULT 'default-food.jpg',
    `is_available` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `orders` (
    `order_id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_ref` VARCHAR(20) NULL,
    `customer_id` INT NOT NULL,
    `table_id` INT NULL,
    `cashier_id` INT NULL,
    `total_amount` DECIMAL(10,2) NOT NULL,
    `order_status` ENUM('pending', 'preparing', 'ready', 'completed', 'cancelled') DEFAULT 'pending',
    `payment_status` ENUM('pending', 'paid') DEFAULT 'pending',
    `payment_method` VARCHAR(50) NULL,
    `is_vip` TINYINT(1) DEFAULT 0,
    `queue_position` INT DEFAULT 0,
    `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `completed_at` TIMESTAMP NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`),
    FOREIGN KEY (`table_id`) REFERENCES `restaurant_tables`(`table_id`) ON DELETE SET NULL,
    FOREIGN KEY (`cashier_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `order_items` (
    `order_item_id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `item_id` INT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`order_id`) ON DELETE CASCADE,
    FOREIGN KEY (`item_id`) REFERENCES `menu_items`(`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `vip_customers` (
    `vip_id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL UNIQUE,
    `assigned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `popular_foods` (
    `item_id` INT PRIMARY KEY,
    `total_orders` INT DEFAULT 0,
    FOREIGN KEY (`item_id`) REFERENCES `menu_items`(`item_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `queue_log` (
    `log_id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `action` ENUM('enqueue', 'dequeue') NOT NULL,
    `logged_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `table_departure_notifications` (
    `notification_id` INT AUTO_INCREMENT PRIMARY KEY,
    `table_id` INT NOT NULL,
    `staff_id` INT NOT NULL,
    `status` ENUM('pending', 'acknowledged') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`table_id`) REFERENCES `restaurant_tables`(`table_id`) ON DELETE CASCADE,
    FOREIGN KEY (`staff_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `customer_orders` (
    `order_id` INT AUTO_INCREMENT PRIMARY KEY,
    `table_id` INT NOT NULL,
    `customer_phone` VARCHAR(20) NULL,
    `customer_name` VARCHAR(100) NULL,
    `total_amount` DECIMAL(10,2) NOT NULL,
    `estimated_time` INT NOT NULL DEFAULT 0,
    `payment_status` ENUM('pending', 'paid', 'cancelled') DEFAULT 'pending',
    `order_status` ENUM('awaiting_cashier', 'reviewing', 'confirmed', 'cancelled') DEFAULT 'awaiting_cashier',
    `final_order_id` INT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`table_id`) REFERENCES `restaurant_tables`(`table_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `customer_order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `item_id` INT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`order_id`) REFERENCES `customer_orders`(`order_id`) ON DELETE CASCADE,
    FOREIGN KEY (`item_id`) REFERENCES `menu_items`(`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `settings` (
    `setting_key` VARCHAR(50) PRIMARY KEY,
    `setting_value` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('avg_prep_time_minutes', '8'),
('vip_discount_percent', '20');

-- Password for all accounts: password
INSERT INTO `users` (`full_name`, `email`, `password`, `role`) VALUES
('System Admin', 'admin@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Kitchen Staff', 'staff@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff'),
('Main Cashier', 'cashier@restaurant.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier');

INSERT INTO `restaurant_tables` (`table_number`, `capacity`, `status`) VALUES
('Table 01', 2, 'Available'),
('Table 02', 4, 'Available'),
('Table 03', 4, 'Available'),
('Table 04', 6, 'Available'),
('Table 05', 2, 'Available'),
('Table 06', 8, 'Available'),
('Table 07', 4, 'Reserved'),
('Table 08', 4, 'Available');

INSERT INTO `customers` (`user_id`, `customer_name`, `phone`) VALUES
(NULL, 'Walk-in Guest', '0770000000'),
(NULL, 'VIP Member', '0771234567');

INSERT INTO `vip_customers` (`customer_id`) VALUES (2);

INSERT INTO `menu_items` (`item_name`, `description`, `category`, `price`, `image`) VALUES
('Margherita Pizza', 'Classic tomato, mozzarella and basil', 'Pizza', 12.99, 'pizza.jpg'),
('Chicken Burger', 'Grilled chicken with lettuce and mayo', 'Burger', 9.50, 'burger.jpg'),
('Caesar Salad', 'Romaine lettuce, parmesan, croutons', 'Salad', 8.25, 'salad.jpg'),
('Spaghetti Carbonara', 'Creamy pasta with bacon and egg', 'Pasta', 11.75, 'pasta.jpg'),
('Chocolate Lava Cake', 'Warm chocolate cake with molten center', 'Dessert', 6.50, 'cake.jpg'),
('Iced Latte', 'Espresso with cold milk and ice', 'Beverage', 4.25, 'latte.jpg'),
('Fish and Chips', 'Beer-battered fish with crispy fries', 'Main', 14.50, 'fish.jpg'),
('Vegetable Stir Fry', 'Mixed vegetables in soy ginger sauce', 'Main', 10.99, 'stirfry.jpg');

INSERT INTO `popular_foods` (`item_id`, `total_orders`) VALUES
(1, 45), (2, 38), (4, 32), (5, 28), (6, 22), (3, 15), (7, 12), (8, 8);

INSERT INTO `orders` (`customer_id`, `table_id`, `cashier_id`, `total_amount`, `order_status`, `payment_status`, `is_vip`, `order_ref`) VALUES
(1, 1, 3, 22.49, 'completed', 'paid', 0, 'ORD-1001');

INSERT INTO `order_items` (`order_id`, `item_id`, `quantity`, `unit_price`) VALUES
(1, 1, 1, 12.99), (1, 6, 2, 4.25);
