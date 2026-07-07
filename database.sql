-- ============================================
-- ELECTROSTORE DATABASE SCHEMA
-- ============================================
CREATE DATABASE IF NOT EXISTS electrostore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE electrostore;

-- ---------- USERS ----------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- "Remember me" tokens — this is how the user is recognized
-- automatically on return visits, BEFORE any JS runs.
CREATE TABLE auth_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    selector VARCHAR(64) NOT NULL UNIQUE,   -- stored in cookie, looked up
    validator_hash VARCHAR(255) NOT NULL,    -- hashed secret, never stored plain
    expires_at DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- CATEGORIES ----------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------- PRODUCTS ----------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) DEFAULT NULL,
    image_url VARCHAR(500) NOT NULL,
    stock INT DEFAULT 100,
    rating DECIMAL(2,1) DEFAULT 4.5,
    featured TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- CART (persisted server-side per user) ----------
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
) ENGINE=InnoDB;

-- ---------- ORDERS ----------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- ---------- SEED DATA ----------
INSERT INTO categories (name, slug) VALUES
('Smartphones', 'smartphones'),
('Laptops', 'laptops'),
('Audio', 'audio'),
('Wearables', 'wearables'),
('Accessories', 'accessories');

INSERT INTO products (category_id, name, slug, description, price, old_price, image_url, stock, rating, featured) VALUES
(1, 'Nova X12 Smartphone', 'nova-x12-smartphone', 'Flagship smartphone with 6.7" AMOLED display, triple camera system, and all-day battery life.', 699.99, 799.99, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600', 45, 4.7, 1),
(1, 'Pixelite P5 Lite', 'pixelite-p5-lite', 'Affordable smartphone with clean software, 5G connectivity, and a 48MP camera.', 349.99, NULL, 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=600', 80, 4.3, 0),
(2, 'AirBook Pro 14', 'airbook-pro-14', 'Ultra-light laptop with 14" Retina-style display, all-day battery, and fast SSD storage.', 1199.00, 1349.00, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600', 25, 4.8, 1),
(2, 'DevBook 15 Ryzen', 'devbook-15-ryzen', 'Powerful laptop for developers, 16GB RAM, Ryzen 7 processor, backlit keyboard.', 999.50, NULL, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600', 30, 4.5, 0),
(3, 'BassPods Wireless Earbuds', 'basspods-wireless-earbuds', 'True wireless earbuds with deep bass, active noise cancellation, and 30hr battery case.', 79.99, 99.99, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=600', 150, 4.4, 1),
(3, 'SoundWave Studio Headphones', 'soundwave-studio-headphones', 'Over-ear studio headphones with rich, balanced sound and plush comfort padding.', 149.00, NULL, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600', 60, 4.6, 0),
(4, 'PulseFit Smartwatch', 'pulsefit-smartwatch', 'Fitness smartwatch with heart-rate tracking, GPS, and 7-day battery life.', 199.99, 249.99, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600', 70, 4.5, 1),
(5, 'PowerCore 20K Power Bank', 'powercore-20k-power-bank', '20,000mAh fast-charging power bank with dual USB-C ports.', 39.99, NULL, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=600', 200, 4.2, 0),
(5, 'GripCase Pro Phone Case', 'gripcase-pro-phone-case', 'Shockproof phone case with built-in grip stand, military-grade drop protection.', 19.99, NULL, 'https://images.unsplash.com/photo-1601593346740-925612772716?w=600', 300, 4.1, 0),
(2, 'UltraSlim 13 Chromebook', 'ultraslim-13-chromebook', 'Lightweight Chromebook perfect for browsing, study, and everyday productivity.', 329.00, 399.00, 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=600', 40, 4.0, 0);
