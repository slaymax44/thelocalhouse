-- The Local House Restaurant Database
-- Created for premium restaurant website with admin panel

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Database: `thelocalhouse`
CREATE DATABASE IF NOT EXISTS `thelocalhouse` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `thelocalhouse`;

-- Table structure for admin users
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for menu categories
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for menu items
CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for gallery images
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for contact messages
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for website settings
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO `admin_users` (`username`, `password`) VALUES
('admin', '0192023a7bbd73250516f069df18b500');

-- Insert default categories
INSERT INTO `categories` (`name`, `description`, `display_order`) VALUES
('Beverages', 'Refreshing drinks and beverages', 1),
('Coffee', 'Premium coffee selections', 2),
('Shakes', 'Delicious milkshakes and smoothies', 3),
('Pizza', 'Wood-fired pizzas', 4),
('Main Course', 'Signature main dishes', 5),
('Breads', 'Fresh baked breads', 6),
('Rice & Biryani', 'Aromatic rice dishes and biryanis', 7),
('South Indian', 'Authentic South Indian cuisine', 8),
('Desserts', 'Sweet endings', 9),
('Waffles', 'Belgian waffles and toppings', 10),
('No Onion No Garlic', 'Jain-friendly dishes', 11),
('Combo Meals', 'Value combo offers', 12),
('Chaat Corner', 'Indian street food', 13),
('All Day Dining', 'Available throughout the day', 14);

-- Insert sample menu items
INSERT INTO `menu_items` (`category_id`, `name`, `description`, `price`) VALUES
(1, 'Fresh Lime Soda', 'Refreshing lime soda with mint', 80.00),
(1, 'Mojito', 'Classic mint mojito', 120.00),
(1, 'Iced Tea', 'Chilled iced tea with lemon', 90.00),
(2, 'Cappuccino', 'Italian-style cappuccino', 110.00),
(2, 'Latte', 'Smooth and creamy latte', 120.00),
(2, 'Espresso', 'Strong Italian espresso', 80.00),
(3, 'Chocolate Shake', 'Rich chocolate milkshake', 150.00),
(3, 'Vanilla Shake', 'Classic vanilla milkshake', 140.00),
(3, 'Mango Shake', 'Fresh mango shake', 160.00),
(4, 'Margherita Pizza', 'Classic margherita with fresh basil', 250.00),
(4, 'Pepperoni Pizza', 'Spicy pepperoni pizza', 320.00),
(4, 'Veggie Delight', 'Loaded with fresh vegetables', 280.00),
(5, 'Butter Chicken', 'Creamy butter chicken curry', 350.00),
(5, 'Paneer Tikka Masala', 'Soft paneer in rich gravy', 320.00),
(5, 'Dal Makhani', 'Creamy black lentils', 280.00),
(6, 'Garlic Naan', 'Soft naan with garlic butter', 60.00),
(6, 'Butter Naan', 'Classic butter naan', 50.00),
(6, 'Laccha Paratha', 'Layered flaky paratha', 70.00),
(7, 'Vegetable Biryani', 'Aromatic vegetable biryani', 280.00),
(7, 'Chicken Biryani', 'Spicy chicken biryani', 320.00),
(7, 'Jeera Rice', 'Basmati rice with cumin', 180.00),
(8, 'Masala Dosa', 'Crispy dosa with potato filling', 120.00),
(8, 'Idli Sambar', 'Soft steamed rice cakes', 100.00),
(8, 'Uttapam', 'Thick pancake with toppings', 140.00),
(9, 'Gulab Jamun', 'Sweet milk dumplings in syrup', 120.00),
(9, 'Rasmalai', 'Soft cottage cheese in cream', 140.00),
(9, 'Ice Cream Scoop', 'Premium ice cream', 100.00),
(10, 'Classic Waffle', 'Belgian waffle with maple syrup', 180.00),
(10, 'Chocolate Waffle', 'Waffle with chocolate sauce', 200.00),
(10, 'Berry Waffle', 'Fresh berries and cream', 220.00),
(11, 'Jain Dal', 'Dal without onion and garlic', 250.00),
(11, 'Jain Sabzi', 'Mixed vegetables without onion garlic', 280.00),
(11, 'Jain Rice', 'Plain steamed rice', 150.00),
(12, 'Executive Lunch', 'Complete meal with dessert', 450.00),
(12, 'Family Combo', 'Meal for 4 people', 1200.00),
(12, 'Couple Special', 'Meal for 2 with drinks', 650.00),
(13, 'Pani Puri', 'Crispy puri with spicy water', 80.00),
(13, 'Bhel Puri', 'Puffed rice with chutneys', 90.00),
(13, 'Sev Puri', 'Crispy puri with sev and chutney', 100.00),
(14, 'Sandwich', 'Club sandwich with fries', 180.00),
(14, 'Pasta', 'Creamy pasta with herbs', 220.00),
(14, 'Burger', 'Grilled burger with sides', 200.00);

-- Insert default settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('restaurant_name', 'The Local House'),
('restaurant_address', 'Ground Floor, SCO 54, Sector 5, Budanpur, Panchkula, Haryana 134114'),
('restaurant_phone', '083800 29800'),
('restaurant_email', 'info@thelocalhouse.com'),
('about_text', 'Welcome to The Local House, where culinary excellence meets warm hospitality. We take pride in serving authentic flavors with a modern twist, creating memorable dining experiences for our guests.'),
('reservation_info', 'Reservations are recommended to ensure the best dining experience. Call us to book your table.'),
('opening_hours', 'Monday to Sunday: 11:00 AM - 11:00 PM');

COMMIT;
