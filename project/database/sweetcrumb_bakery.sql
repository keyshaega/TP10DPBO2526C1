CREATE DATABASE IF NOT EXISTS sweetcrumb_bakery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sweetcrumb_bakery;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    description TEXT DEFAULT NULL,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    address TEXT DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    order_date DATE NOT NULL,
    status ENUM('Pending','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Pending',
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_orders_product FOREIGN KEY (product_id) REFERENCES products(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO categories (name, description) VALUES
('Bread', 'Roti fresh from the oven'),
('Pastry', 'Pastry lembut dan flaky'),
('Cake', 'Cake untuk berbagai momen');

INSERT INTO products (category_id, name, price, stock, description) VALUES
(1, 'Milk Bun', 18000, 25, 'Roti susu lembut dengan aroma butter.'),
(2, 'Butter Croissant', 22000, 18, 'Croissant berlapis dengan butter.'),
(3, 'Strawberry Shortcake', 35000, 10, 'Cake vanilla dengan krim dan stroberi.');

INSERT INTO customers (name, phone, email, address) VALUES
('Alya Putri', '081234567890', 'alya@example.com', 'Cimahi'),
('Raka Pratama', '082233445566', 'raka@example.com', 'Bandung');

INSERT INTO orders (customer_id, product_id, quantity, order_date, status) VALUES
(1, 1, 2, CURDATE(), 'Diproses'),
(2, 2, 1, CURDATE(), 'Pending');
