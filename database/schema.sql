-- ============================================
-- ShopFlow E-Commerce Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('customer','admin') DEFAULT 'customer',
    avatar      VARCHAR(255) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    slug        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id   INT UNSIGNED DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id  INT UNSIGNED,
    name         VARCHAR(200) NOT NULL,
    slug         VARCHAR(200) NOT NULL UNIQUE,
    description  TEXT,
    price        DECIMAL(10,2) NOT NULL,
    stock        INT UNSIGNED DEFAULT 0,
    image        VARCHAR(255) DEFAULT NULL,
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_category (category_id)
) ENGINE=InnoDB;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status       ENUM('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending',
    address      TEXT NOT NULL,
    note         TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id    INT UNSIGNED NOT NULL,
    product_id  INT UNSIGNED NOT NULL,
    quantity    INT UNSIGNED NOT NULL,
    unit_price  DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    product_id  INT UNSIGNED NOT NULL,
    quantity    INT UNSIGNED NOT NULL DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Seed Data
-- ============================================

INSERT INTO categories (name, slug, description) VALUES
('Electronics', 'electronics', 'Gadgets and electronic devices'),
('Clothing',    'clothing',    'Fashion and apparel'),
('Books',       'books',       'Books and educational materials'),
('Home & Living','home-living','Furniture and home decor');

INSERT INTO products (category_id, name, slug, description, price, stock, image) VALUES
(1, 'Wireless Bluetooth Headphones', 'wireless-bluetooth-headphones',
 'Premium noise-cancelling headphones with 30-hour battery life.', 299.00, 50,
 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400'),
(1, 'Smart Watch Pro X', 'smart-watch-pro-x',
 'Health tracking, GPS, and 7-day battery. Water resistant to 50m.', 599.00, 30,
 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400'),
(1, 'USB-C Hub 7-in-1', 'usb-c-hub-7in1',
 'Expand your laptop connectivity with HDMI 4K, USB 3.0, SD card reader.', 89.00, 100,
 'https://images.unsplash.com/photo-1588599376442-3cbf9c67a8f2?w=400'),
(2, 'Classic Denim Jacket', 'classic-denim-jacket',
 'Timeless style with modern fit. Available in S/M/L/XL.', 159.00, 80,
 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=400'),
(2, 'Running Shoes Ultra', 'running-shoes-ultra',
 'Lightweight and responsive for long-distance runs.', 219.00, 60,
 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400'),
(3, 'Clean Code: A Handbook', 'clean-code-handbook',
 'A definitive guide to writing maintainable, scalable software.', 49.00, 200,
 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400'),
(3, 'System Design Interview', 'system-design-interview',
 'Crack any system design interview with real-world examples.', 55.00, 150,
 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400'),
(4, 'Minimalist Desk Lamp', 'minimalist-desk-lamp',
 'Adjustable arm, warm/cool light modes, USB charging port.', 129.00, 70,
 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400');

-- Admin user (password: Admin@123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@shopflow.dev',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
