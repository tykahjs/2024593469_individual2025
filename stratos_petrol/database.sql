-- ====================================
-- STRATOS Database - OFFICIAL FINAL VERSION
-- ====================================

-- Drop the entire database and recreate
DROP DATABASE IF EXISTS stratos_db;
CREATE DATABASE stratos_db;
USE stratos_db;

-- ====================================
-- CREATE TABLES
-- ====================================

-- Table: users (With ENUM Role)
CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer', 
  points INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY email (email)
);

-- Table: login_attempts
CREATE TABLE login_attempts (
  id INT NOT NULL AUTO_INCREMENT,
  ip_address VARCHAR(45) NOT NULL,
  attempt_count INT NOT NULL DEFAULT 1,
  last_attempt TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY ip_address (ip_address)
);

-- Table: info_fuel
CREATE TABLE info_fuel (
  id INT NOT NULL AUTO_INCREMENT,
  region VARCHAR(50) NOT NULL,
  ron95 DECIMAL(10,2) NOT NULL,
  ron95_budi DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  ron97 DECIMAL(10,2) NOT NULL,
  diesel DECIMAL(10,2) NOT NULL,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

-- Table: products
CREATE TABLE products (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  category VARCHAR(50) NOT NULL,
  stock INT NOT NULL DEFAULT 100,
  image VARCHAR(255) DEFAULT 'placeholder.jpg',
  description TEXT,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

-- Table: rewards
CREATE TABLE rewards (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  points_cost INT NOT NULL,
  description TEXT,
  image VARCHAR(255) DEFAULT 'reward_placeholder.jpg',
  active TINYINT NOT NULL DEFAULT 1,
  PRIMARY KEY (id)
);

-- Table: orders (Includes Delivery Columns)
CREATE TABLE orders (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  order_ref VARCHAR(20) NOT NULL,
  type VARCHAR(20) NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  payment_method VARCHAR(50) NOT NULL DEFAULT 'Card',
  delivery_method VARCHAR(50) NOT NULL DEFAULT 'None',
  status VARCHAR(50) NOT NULL DEFAULT 'Pending',
  points_earned INT NOT NULL DEFAULT 0,
  
  -- Delivery Details
  contact_phone VARCHAR(50) DEFAULT NULL,
  receiver_name VARCHAR(100) DEFAULT NULL,
  delivery_address TEXT DEFAULT NULL,
  
  order_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY order_ref (order_ref),
  KEY user_id (user_id),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table: order_items
CREATE TABLE order_items (
  id INT NOT NULL AUTO_INCREMENT,
  order_id INT NOT NULL,
  product_id INT DEFAULT NULL,
  product_name VARCHAR(100) NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  KEY order_id (order_id),
  KEY product_id (product_id),
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Table: redemptions
CREATE TABLE redemptions (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  reward_id INT DEFAULT NULL,
  reward_name VARCHAR(100) NOT NULL,
  points_spent INT NOT NULL,
  redeemed_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  KEY reward_id (reward_id),
  CONSTRAINT fk_redemptions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_redemptions_reward FOREIGN KEY (reward_id) REFERENCES rewards(id) ON DELETE SET NULL
);

-- Table: contact_messages 
CREATE TABLE contact_messages (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  reply TEXT,
  status ENUM('New', 'Replied') DEFAULT 'New',
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ====================================
-- INSERT DATA
-- ====================================

-- Insert users (Password: password)
INSERT INTO users (email, password, name, role, points) VALUES
('admin@stratos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin', 0),
('user@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'customer', 350),
('jane@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', 'customer', 520);

-- Insert fuel pricing
INSERT INTO info_fuel (region, ron95, ron95_budi, ron97, diesel) VALUES
('Malaysia', 2.64, 1.99, 3.27, 3.06);

-- Insert products
INSERT INTO products (name, price, category, stock, image, description) VALUES
('Synthetic Engine Oil 4L', 150.00, 'oil', 45, '1.jpg', 'High quality full synthetic engine oil'),
('Semi-Synthetic Oil 5L', 85.00, 'oil', 60, '2.jpg', 'Premium semi-synthetic engine oil'),
('Mineral Engine Oil 3L', 45.00, 'oil', 80, '3.jpg', 'Standard mineral engine oil'),
('STRATOS T-Shirt', 35.00, 'merch', 100, '4.jpg', 'Cotton branded t-shirt with logo'),
('STRATOS Cap', 25.00, 'merch', 75, '5.jpg', 'Adjustable cap with embroidered logo'),
('STRATOS Keychain', 15.00, 'merch', 150, '6.jpg', 'Metal keychain with branding'),
('Mineral Water 500ml', 2.50, 'food', 200, '7.jpg', 'Fresh mineral water'),
('Energy Drink 330ml', 5.50, 'food', 120, '8.jpg', 'Boost energy drink'),
('Potato Chips', 4.50, 'food', 100, '9.jpg', 'Salted potato chips'),
('Chocolate Bar', 3.50, 'food', 150, '10.jpg', 'Milk chocolate bar'),
('Car Wash Shampoo 1L', 25.00, 'oil', 50, '11.jpg', 'Foaming car wash solution'),
('Microfiber Cloth Set', 18.00, 'oil', 40, '12.jpg', 'Pack of 3 cleaning cloths'),
('Air Freshener', 12.00, 'oil', 90, '13.jpg', 'Long-lasting air freshener'),
('Windshield Cleaner', 15.00, 'oil', 65, '14.jpg', 'Streak-free cleaner');

-- Insert rewards
INSERT INTO rewards (name, points_cost, description, image, active) VALUES
('Free Drink Voucher', 150, 'Redeem any drink from our store (up to RM5)', 'assets/images/reward_drink.jpg', 1),
('RM10 Cash Voucher', 300, 'RM10 discount on your next purchase', 'assets/images/reward_10.jpg', 1),
('RM20 Cash Voucher', 450, 'RM20 discount on your next purchase', 'assets/images/reward_20.jpg', 1),
('10% Merchandise Discount', 600, 'Get 10% off on all STRATOS merchandise', 'assets/images/reward_merch.jpg', 1);

-- Insert orders
INSERT INTO orders (user_id, order_ref, type, total_amount, payment_method, delivery_method, status, points_earned, order_date) VALUES
(2, 'ORD20250101001', 'fuel', 79.20, 'Card', 'None', 'Completed', 7, '2025-01-05 10:30:00'),
(2, 'ORD20250102002', 'shop', 185.00, 'QR', 'Pickup', 'Completed', 18, '2025-01-08 14:20:00'),
(2, 'ORD20250103003', 'fuel', 65.40, 'Card', 'None', 'Completed', 6, '2025-01-12 09:15:00'),
(3, 'ORD20250104004', 'shop', 95.50, 'Card', 'Delivery', 'Pending', 9, '2025-01-15 16:45:00');

-- Insert order items
INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES
(2, 1, 'Synthetic Engine Oil 4L', 1, 150.00),
(2, 4, 'STRATOS T-Shirt', 1, 35.00),
(4, 3, 'Mineral Engine Oil 3L', 1, 45.00),
(4, 7, 'Mineral Water 500ml', 10, 2.50),
(4, 9, 'Potato Chips', 5, 4.50);

-- Insert redemptions
INSERT INTO redemptions (user_id, reward_id, reward_name, points_spent, redeemed_at) VALUES
(2, 1, 'Free Drink Voucher', 150, '2025-01-10 11:30:00'),
(3, 2, 'RM10 Cash Voucher', 300, '2025-01-14 15:20:00');

-- Insert contact messages
INSERT INTO contact_messages (user_id, name, email, subject, message, status, created_at) VALUES
(2, 'John Doe', 'user@demo.com', 'Fuel Issue', 'I purchased fuel yesterday but points were not added.', 'New', '2025-01-18 09:30:00');

-- END OF FILE
