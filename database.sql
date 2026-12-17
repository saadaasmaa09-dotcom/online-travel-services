-- Create Database
CREATE DATABASE IF NOT EXISTS travel_services_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE travel_services_db;

-- 1. Users Table (Maps to User, Traveler, and Admin entities)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    role ENUM('traveler', 'admin') NOT NULL DEFAULT 'traveler',
    passport_number VARCHAR(50) DEFAULT NULL,
    loyalty_points INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 2. Travel Services Table (Maps to TravelService, Flight, and Hotel entities)
CREATE TABLE IF NOT EXISTS travel_services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category ENUM('flight', 'hotel', 'package') NOT NULL,
    destination VARCHAR(100) NOT NULL,
    base_price DECIMAL(10, 2) NOT NULL,
    capacity INT NOT NULL DEFAULT 10
);

-- 3. Bookings Table (Maps to Booking entity)
CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_type ENUM('flight', 'hotel', 'package') NOT NULL,
    service_id INT NOT NULL,
    booking_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'confirmed',
    total_amount DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES travel_services(id) ON DELETE CASCADE
);

-- Sample Travel Services for Dashboard Preview
INSERT INTO travel_services (title, category, destination, base_price, capacity) VALUES
('Direct Flight - Cairo to Istanbul', 'flight', 'Istanbul, Turkey', 320.00, 45),
('Grand Marina 5-Star Hotel (3 Nights)', 'hotel', 'Dubai, UAE', 540.00, 12),
('Mediterranean Summer Holiday Package', 'package', 'Antalya, Turkey', 890.00, 8),
('Royal Amman Express Flight', 'flight', 'Amman, Jordan', 195.00, 30);