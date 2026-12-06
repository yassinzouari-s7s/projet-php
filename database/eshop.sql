CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;
SET NAMES utf8mb4;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(10) NOT NULL DEFAULT 'client',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  description TEXT
) ENGINE=InnoDB;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  reference VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  stock INT NOT NULL DEFAULT 0,
  price DECIMAL(10,3) NOT NULL,
  old_price DECIMAL(10,3) NULL,
  photo VARCHAR(100) NOT NULL DEFAULT 'default.svg',
  is_available TINYINT NOT NULL DEFAULT 1,
  is_promo TINYINT NOT NULL DEFAULT 0,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,3) NOT NULL,
  address VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'en_attente',
  delivery_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(150) NOT NULL,
  price DECIMAL(10,3) NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (id, code, name, description) VALUES
 (1, 'INFO', 'Informatique', 'Ordinateurs et accessoires'),
 (2, 'TEL', 'Téléphonie', 'Smartphones et accessoires'),
 (3, 'MAIS', 'Maison', 'Électroménager');
INSERT INTO products (category_id, reference, name, description, stock, price, photo, is_available, is_promo) VALUES
 (1, 'PC-001', 'Ordinateur portable 15"', 'Core i5, 8 Go RAM, SSD 512 Go', 10, 1899.000, 'laptop.svg', 1, 0),
 (1, 'SO-002', 'Souris sans fil', 'Souris optique ergonomique', 50, 35.900, 'mouse.svg', 1, 1),
 (2, 'SM-003', 'Smartphone 128 Go', 'Écran 6,5 pouces, double SIM', 15, 749.000, 'phone.svg', 1, 1),
 (2, 'EC-004', 'Écouteurs Bluetooth', 'Autonomie 20 heures', 30, 89.500, 'earbuds.svg', 1, 0),
 (3, 'CF-005', 'Machine à café', 'Pression 15 bars', 8, 329.000, 'coffee.svg', 1, 0),
 (3, 'MX-006', 'Mixeur 600 W', 'Bol en verre 1,5 L', 12, 119.000, 'blender.svg', 1, 1);

-- Comptes de démonstration : admin@eshop.tn / Admin@2026  et  client@eshop.tn / Client@2026
INSERT INTO users (name, email, password, role) VALUES
 ('Administrateur', 'admin@eshop.tn', '$2y$10$LePXv5wCEJQz1HvGdF9ya.FV6AMOJCMZR5gdev6WiTP/heY6fWdmm', 'admin'),
 ('Client Démo', 'client@eshop.tn', '$2y$10$sA3cyPFMmsnBrT3rLlzRgeEJGpnQWGq3bjtHl7AVkyvbhzdjEKCL.', 'client');

CREATE TABLE login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  attempt_key CHAR(64) NOT NULL,
  attempted_at INT NOT NULL,
  INDEX (attempt_key, attempted_at)
) ENGINE=InnoDB;
