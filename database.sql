CREATE DATABASE IF NOT EXISTS `food_waste`;
USE `food_waste`;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('restaurant', 'ngo', 'admin') NOT NULL,
  `contact_number` VARCHAR(50) NOT NULL,
  `address` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `donations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `food_name` VARCHAR(255) NOT NULL,
  `quantity` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `location` VARCHAR(255) NOT NULL,
  `expiry_time` DATETIME NOT NULL,
  `status` ENUM('Pending', 'Accepted', 'Completed') DEFAULT 'Pending',
  `created_by` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

CREATE TABLE `requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `donation_id` INT NOT NULL,
  `ngo_id` INT NOT NULL,
  `request_status` ENUM('Pending', 'Accepted', 'Rejected') DEFAULT 'Pending',
  `request_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`donation_id`) REFERENCES `donations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`ngo_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Default admin user: password is 'admin123'
INSERT INTO `users` (`name`, `email`, `password`, `role`, `contact_number`, `address`) VALUES 
('System Admin', 'admin@foodrescue.com', '$2y$10$iI.f1.tZp8fH8.qH.E6P.OrQJ7R.VZbI8tYn8N9B1lZ1rA.Y./7.e', 'admin', '1234567890', 'Admin HQ');
