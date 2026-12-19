-- إنشاء قاعدة البيانات والجداول الأساسية للمشروع
CREATE DATABASE IF NOT EXISTS market_store_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE market_store_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','enduser') NOT NULL DEFAULT 'enduser',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    coupon DECIMAL(10,2) NOT NULL DEFAULT 0,
    remaining DECIMAL(10,2) NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- حسابات أولية: مدير (manager_pro / Admin@2026) ومستخدم عادي (buyer_demo / User@2026)
INSERT INTO users (username, password, role) VALUES
('managerpro', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', 'admin'),
('buyer_demo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enduser')
ON DUPLICATE KEY UPDATE username = username;

-- بيانات أولية للمنتجات بترتيب وأسعار وقيم مختلفة
INSERT INTO products (name, price, coupon, remaining, image) VALUES
('موز', 350, 50, 300, NULL),
('برتقال', 250, 50, 200, NULL),
('فراولة', 600, 150, 450, NULL),
('خوخ', 400, 100, 300, NULL);