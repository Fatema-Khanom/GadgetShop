-- GadgetShop minimal schema (MySQL)
CREATE DATABASE IF NOT EXISTS gadgetshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gadgetshop;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(200) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) DEFAULT 'editor',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  sku VARCHAR(100),
  stock INT DEFAULT 0,
  image VARCHAR(255) DEFAULT 'placeholder.png',
  category_id INT,
  brand_id INT,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS variants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  name VARCHAR(100),
  sku VARCHAR(100),
  price DECIMAL(10,2),
  stock INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  total DECIMAL(10,2),
  status VARCHAR(50) DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  qty INT,
  price DECIMAL(10,2)
);

-- Sample data
INSERT INTO categories (name) VALUES ('Smartphones'),('Laptops'),('Accessories');
INSERT INTO brands (name) VALUES ('BrandA'),('BrandB');

INSERT INTO products (title, description, price, sku, stock, image, category_id, brand_id)
VALUES
('UltraPhone X', 'Flagship phone with great camera', 49999.00, 'UPX-64', 25, 'phone1.jpg', 1, 1),
('Laptop Pro 15', 'Thin and powerful laptop', 89999.00, 'LP15-256', 10, 'laptop1.jpg', 2, 2);

-- Note: create admin user via registration or replace password with password_hash output
INSERT INTO admin_users (name, email, password, role) VALUES ('Admin','admin@example.com','admin123','superadmin');
