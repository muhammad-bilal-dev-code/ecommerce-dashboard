CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock INT NOT NULL
);

INSERT INTO products (name, price, category, stock) VALUES
('Premium Wireless Headphones', 89.99, 'Electronics', 15),
('Ergonomic Gaming Mouse', 45.00, 'Accessories', 32),
('Mechanical Keyboard RGB', 120.50, 'Electronics', 8),
('Ultra-Wide Gaming Monitor', 299.99, 'Electronics', 5);