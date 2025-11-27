-- 1. Clean Slate

-- 2. Users Table (Roles for Admin Dashboard vs Customer)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL, -- Storing plain text for exam simplicity; use password_hash() in real apps
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 3. Products Table (Enhanced for Sorting & Analytics)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    views INT DEFAULT 0, -- For "Sort by Popularity"
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 4. Cart Table (For temporary storage before checkout)
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT, -- Nullable for guest checkout
    product_id INT,
    quantity INT DEFAULT 1,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- 5. Orders Table (For "Sales Trends" Analytics)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP -- Crucial for "Sales over Time" charts
);

-- 6. Order Items Table (For "Best Seller" Analytics)
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price_at_purchase DECIMAL(10, 2), -- snapshot of price in case product price changes later
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ==========================================
-- DUMMY DATA SEEDING
-- ==========================================

-- A. Users
INSERT INTO users (username, password, role) VALUES 
('admin', 'admin123', 'admin'),
('john_doe', 'user123', 'customer');

-- B. Products (Includes Case Study items + extra for sorting demo)
INSERT INTO products (name, description, price, category, views) VALUES 
('Laptop', 'High performance laptop', 1000.00, 'Electronics', 150), -- From Source 4
('Smartphone', 'Latest model smartphone', 500.00, 'Electronics', 300), -- From Source 4
('Wireless Headphones', 'Noise cancelling', 150.00, 'Accessories', 120),
('Gaming Mouse', 'RGB lighting', 45.00, 'Accessories', 80),
('4K Monitor', '27 inch display', 300.00, 'Electronics', 200);

-- C. Orders (Backdated to show "Trends" in charts)
-- Order 1: Today
INSERT INTO orders (user_id, total_amount, created_at) VALUES (2, 1500.00, NOW());
INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES 
(1, 1, 1, 1000.00), (1, 2, 1, 500.00);

-- Order 2: Yesterday (for trend comparison)
INSERT INTO orders (user_id, total_amount, created_at) VALUES (2, 500.00, NOW() - INTERVAL 1 DAY);
INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES 
(2, 2, 1, 500.00);

-- Order 3: 2 Days ago
INSERT INTO orders (user_id, total_amount, created_at) VALUES (2, 300.00, NOW() - INTERVAL 2 DAY);
INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES 
(3, 5, 1, 300.00);