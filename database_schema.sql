-- TiniTech - database cài mới (dữ liệu minh họa).
-- Chọn database web_ban_hang đang trống trước khi Import.
-- Không dùng file này để ghi đè database đang hoạt động.
SET NAMES utf8mb4;

CREATE TABLE `categories` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `users` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) DEFAULT NULL,
    `password` VARCHAR(255) DEFAULT NULL,
    `fullname` VARCHAR(100) DEFAULT NULL,
    `role` VARCHAR(20) DEFAULT 'customer',
    `email` VARCHAR(100) DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_tini_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `products` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `category` VARCHAR(255) DEFAULT NULL,
    `brand` VARCHAR(255) DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `quantity` INT DEFAULT 100,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `orders` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `total_price` DECIMAL(18,2) NOT NULL DEFAULT 0,
    `status` VARCHAR(50) DEFAULT 'Success',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `transaction_code` VARCHAR(50) DEFAULT NULL,
    `order_group_id` VARCHAR(50) DEFAULT NULL,
    `user_id` INT DEFAULT 0,
    `product_id` INT DEFAULT 0,
    `quantity` INT DEFAULT 1,
    `total_amount` DECIMAL(18,2) DEFAULT 0,
    `shipping_name` VARCHAR(100) DEFAULT NULL,
    `shipping_phone` VARCHAR(20) DEFAULT NULL,
    `shipping_address` VARCHAR(500) DEFAULT NULL,
    `shipping_note` VARCHAR(500) DEFAULT NULL,
    `payment_method` VARCHAR(20) NOT NULL DEFAULT 'LEGACY',
    `product_name` VARCHAR(255) DEFAULT NULL,
    `stock_reserved` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_tini_group` (`order_group_id`),
    KEY `idx_tini_user` (`user_id`),
    KEY `idx_tini_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `posts` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `content` TEXT NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Chỉ có danh mục và sản phẩm minh họa, không có tài khoản hay đơn hàng.
INSERT INTO `categories` (`name`) VALUES
    ('Laptop'), ('PC'), ('Chuột'), ('Bàn phím'), ('Tai nghe');

INSERT INTO `products` (`name`, `category`, `brand`, `price`, `image`, `description`, `quantity`, `is_active`) VALUES
    ('Laptop Dell Inspiron 16 - Demo', 'Laptop', 'Dell', 18990000, 'dell-inspiron-16.jpg', 'Sản phẩm minh họa dùng để kiểm thử website.', 10, 1),
    ('PC Gaming - Demo', 'PC', 'Asus', 22990000, 'pc.jpg', 'Sản phẩm minh họa dùng để kiểm thử website.', 5, 1),
    ('Chuột máy tính - Demo', 'Chuột', 'Logitech', 450000, 'mouse.jpg', 'Sản phẩm minh họa dùng để kiểm thử website.', 20, 1),
    ('Bàn phím Logitech - Demo', 'Bàn phím', 'Logitech', 850000, 'logi_2.jpg', 'Sản phẩm minh họa dùng để kiểm thử website.', 12, 1),
    ('Tai nghe - Demo', 'Tai nghe', 'Demo', 650000, 'headset.jpg', 'Sản phẩm minh họa dùng để kiểm thử website.', 15, 1);
