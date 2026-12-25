-- CampusFind: Lost Items module
-- Run this in phpMyAdmin or the MySQL CLI

CREATE DATABASE IF NOT EXISTS campusfind
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE campusfind;

CREATE TABLE IF NOT EXISTS lost_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(120) NOT NULL,
    category VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    location_lost VARCHAR(150) NOT NULL,
    date_lost DATE NOT NULL,
    reporter_name VARCHAR(100) NOT NULL,
    reporter_email VARCHAR(120) NOT NULL,
    reporter_phone VARCHAR(30) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    status ENUM('Pending', 'Found', 'Returned') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample data (optional)
INSERT INTO lost_items (item_name, category, description, location_lost, date_lost, reporter_name, reporter_email, reporter_phone, status) VALUES
('Black Backpack', 'Bags', 'Black Jansport backpack with a laptop sleeve and a blue keychain.', 'Main Library, 2nd Floor', '2026-04-20', 'Ama Mensah', 'ama.mensah@example.com', '0240000001', 'Pending'),
('Student ID Card', 'IDs/Cards', 'University ID card in a clear holder. Name partially visible.', 'Science Block, Room 204', '2026-04-22', 'Kwame Owusu', 'kwame.owusu@example.com', '0240000002', 'Found'),
('Silver Water Bottle', 'Personal Items', 'Stainless steel bottle with a dent on the side and stickers.', 'Cafeteria', '2026-04-24', 'Efua Asante', 'efua.asante@example.com', NULL, 'Pending');
