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
