-- Run this on a database you already use (such as your localhost shop_db).
-- It only creates missing tables. Back up your database first.

CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `price` int NOT NULL,
  `discount` int NOT NULL DEFAULT 0,
  `image` varchar(100) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `added_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(128) NOT NULL PRIMARY KEY,
  `data` mediumtext NOT NULL,
  `expires_at` int unsigned NOT NULL,
  KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add these only if the `products` table does not already have them
-- (running a line for an existing column gives a "Duplicate column" error):
-- ALTER TABLE `products` ADD `discount` int NOT NULL DEFAULT 0;
-- ALTER TABLE `products` ADD `description` text DEFAULT NULL;
-- ALTER TABLE `products` ADD `stock` int NOT NULL DEFAULT 0;
