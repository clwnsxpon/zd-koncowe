CREATE DATABASE IF NOT EXISTS `pcstore` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pcstore`;

CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `manufacturer` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `image` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`title`, `category`, `manufacturer`, `price`, `image`) VALUES
('Ryzen 5 5600X', 'Procesory', 'AMD', 649.00, 'cpu.jpg'),
('Intel Core i5-12400F', 'Procesory', 'Intel', 599.00, 'cpu.jpg'),
('MSI MAG B550 TOMAHAWK', 'Płyty główne', 'MSI', 619.00, 'mobo.jpg'),
('ASUS ROG STRIX B650-A', 'Płyty główne', 'ASUS', 899.00, 'mobo.jpg'),
('Corsair Vengeance LPX 16GB DDR4', 'Pamięć RAM', 'Corsair', 179.00, 'ram.jpg'),
('Kingston FURY Beast 32GB DDR5', 'Pamięć RAM', 'Kingston', 449.00, 'ram.jpg'),
('RTX 4060 Ti GAMING X', 'Karty graficzne', 'MSI', 1749.00, 'gpu.jpg'),
('Radeon RX 7600 XT', 'Karty graficzne', 'AMD', 1499.00, 'gpu.jpg');

CREATE TABLE IF NOT EXISTS `newsletter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `total_price` DECIMAL(10,2) NOT NULL,
  `discount_code` VARCHAR(50) DEFAULT NULL,
  `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;