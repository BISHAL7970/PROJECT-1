CREATE DATABASE IF NOT EXISTS payment_gateway;
USE payment_gateway;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) UNIQUE NOT NULL,
 phone VARCHAR(20),
 password VARCHAR(255) NOT NULL DEFAULT '',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transactions (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id VARCHAR(50) UNIQUE NOT NULL,
 customer_name VARCHAR(100) NOT NULL,
 customer_email VARCHAR(150) NOT NULL,
 amount DECIMAL(10,2) NOT NULL,
 payment_method VARCHAR(50) NOT NULL,
 status ENUM('SUCCESS','PENDING','FAILED','REFUNDED') DEFAULT 'PENDING',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE payments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 transaction_id INT NOT NULL,
 payment_reference VARCHAR(100) UNIQUE NOT NULL,
 gateway VARCHAR(50) DEFAULT 'Demo Gateway',
 currency VARCHAR(10) DEFAULT 'INR',
 payment_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(transaction_id) REFERENCES transactions(id) ON DELETE CASCADE
);

CREATE TABLE refunds (
 id INT AUTO_INCREMENT PRIMARY KEY,
 transaction_id INT NOT NULL,
 amount DECIMAL(10,2) NOT NULL,
 reason VARCHAR(255),
 status VARCHAR(30) DEFAULT 'PROCESSING',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(transaction_id) REFERENCES transactions(id) ON DELETE CASCADE
);

INSERT INTO users(name,email,password) VALUES
('Admin','admin@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCz8xZgqH5v8G9Zx3K2K');

-- Password for the demo account above is: admin123
-- If login fails because a PHP version/hash differs, create the admin with the PHP snippet in README.txt.
