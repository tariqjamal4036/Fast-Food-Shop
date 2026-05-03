-- ============================================
-- Fast Food Shop Management System
-- Database: fastfood_db
-- Admin Login: admin / admin123
-- ============================================

CREATE DATABASE IF NOT EXISTS fastfood_db;
USE fastfood_db;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin (username, password, email) VALUES
('admin', 'admin123', 'admin@fastfood.com')
ON DUPLICATE KEY UPDATE username=username;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    profile_image VARCHAR(255) DEFAULT 'default_avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Burger','Pizza','Fries','Drinks') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default_food.png',
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Preparing','Ready','Delivered','Cancelled') DEFAULT 'Pending',
    payment_method VARCHAR(50) DEFAULT 'Cash on Delivery',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu_items (name, category, price, description) VALUES
('Classic Burger',        'Burger', 5.99,  'Juicy beef patty with lettuce, tomato and cheese'),
('Double Cheese Burger',  'Burger', 7.99,  'Double beef patty with extra melted cheese'),
('Crispy Chicken Burger', 'Burger', 6.49,  'Crispy fried chicken with special sauce'),
('Spicy Beef Burger',     'Burger', 6.99,  'Seasoned beef with jalapenos and sriracha'),
('Margherita Pizza',      'Pizza',  8.99,  'Classic tomato sauce with fresh mozzarella'),
('Pepperoni Pizza',       'Pizza',  10.99, 'Loaded with spicy pepperoni slices'),
('BBQ Chicken Pizza',     'Pizza',  11.49, 'Grilled chicken with smoky BBQ sauce'),
('Veggie Pizza',          'Pizza',  9.49,  'Bell peppers, mushrooms, olives and onions'),
('Regular Fries',         'Fries',  2.49,  'Golden crispy classic french fries'),
('Loaded Cheese Fries',   'Fries',  4.49,  'Fries with cheddar cheese sauce'),
('Curly Spicy Fries',     'Fries',  3.49,  'Seasoned curly fries with a kick'),
('Cola',                  'Drinks', 1.49,  'Ice-cold Coca-Cola'),
('Lemonade',              'Drinks', 1.99,  'Freshly squeezed lemonade'),
('Milkshake',             'Drinks', 3.49,  'Thick creamy shake - Chocolate, Vanilla or Strawberry'),
('Iced Tea',              'Drinks', 1.79,  'Refreshing sweetened iced tea');
