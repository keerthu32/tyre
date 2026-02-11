CREATE DATABASE IF NOT EXISTS tyre CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tyre;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS service_centers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    vehicle_type ENUM('car', 'bike', 'both') NOT NULL DEFAULT 'both',
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_center_id INT NULL,
    subject VARCHAR(150) NOT NULL,
    details TEXT NOT NULL,
    status ENUM('open', 'in_progress', 'resolved') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_center_id) REFERENCES service_centers(id) ON DELETE SET NULL
);

INSERT INTO users (name, email, password_hash, is_admin)
VALUES
('Admin', 'admin@tyre.local', '$2y$12$3Ya.QwBRbw.shuz7aqbbu.BrrvwJ6XQRKMdJl9GXeXkkJsR73cDZ.', 1)
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO service_centers (name, vehicle_type, phone, address, latitude, longitude)
VALUES
('Rapid Auto Care', 'car', '9876543210', 'MG Road, Bengaluru', 12.9716000, 77.5946000),
('Bike Rescue Point', 'bike', '9876501234', 'Indiranagar, Bengaluru', 12.9784000, 77.6408000),
('City Wheels Service Hub', 'both', '9898989898', 'Jayanagar, Bengaluru', 12.9250000, 77.5938000)
ON DUPLICATE KEY UPDATE phone = VALUES(phone);
