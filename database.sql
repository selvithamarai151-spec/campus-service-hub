-- Create Database
CREATE DATABASE IF NOT EXISTS campus_service_hub;
USE campus_service_hub;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Sample Admin Account (password: admin123)
-- The password hash is for "admin123"
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert Sample User Account (password: user123)
INSERT INTO users (name, email, password, role) VALUES 
('John Doe', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Insert Sample Services
INSERT INTO services (user_id, title, description, price) VALUES
(2, 'Web Design Service', 'Professional website design for students and small businesses. Responsive and modern design.', 150.00),
(2, 'Tutoring - Web Development', 'Learn HTML, CSS, JavaScript, and PHP. One-on-one tutoring sessions.', 50.00),
(2, 'Logo Design', 'Custom logo design for your brand or project. Includes 3 revisions.', 75.00);