-- 1. Create and Use Database
CREATE DATABASE IF NOT EXISTS takoyummy_db;
USE takoyummy_db;

-- 2. Drop existing tables to start fresh
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_details, orders, menu_items, categories, customers;
SET FOREIGN_KEY_CHECKS = 1;

-- 3. Create Tables [cite: 12]
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2),
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    menu_item_id INT,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- 4. Insert Fresh Linked Data [cite: 64]
INSERT INTO categories (id, category_name) VALUES (1, 'Classic Takoyaki');
INSERT INTO menu_items (id, name, price, category_id) VALUES (1, 'Octopus Takoyaki', 120.00, 1);
INSERT INTO customers (id, first_name, last_name, email) VALUES (1, 'James', 'Robles', 'james@example.com');
INSERT INTO orders (id, customer_id, total_amount) VALUES (1, 120.00);
INSERT INTO order_details (order_id, menu_item_id, quantity) VALUES (1, 1, 1);