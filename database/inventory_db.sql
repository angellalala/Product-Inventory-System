-- Database: inventory_db

-- Create database
CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- Table structure for table
DROP TABLE IF EXISTS products;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Dumping data for table 
INSERT INTO products (id, name, category, price, quantity, description, created_at) VALUES
(2, 'Harry Potter', 'Book', 799.00, 5, 'Harry Potter Seriess', '2026-01-30 17:06:25'),
(3, 'blush', 'Makeup', 300.00, 4, 'for everyday wear', '2026-01-31 23:10:17'),
(4, 'LV Senorita Heel', 'FootWear', 175999.00, 1, 'The new version of LV Heel', '2026-01-31 23:39:27');
