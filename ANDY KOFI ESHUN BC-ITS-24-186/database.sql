CREATE DATABASE IF NOT EXISTS campusfind
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE campusfind;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS found_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    category VARCHAR(60) NOT NULL,
    location VARCHAR(160) NOT NULL,
    found_date DATE NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Available', 'Claimed', 'Returned') DEFAULT 'Available',
    image_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_found_reporter FOREIGN KEY (reporter_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (full_name, email, password_hash)
VALUES ('Demo Reporter', 'reporter@campusfind.edu', '$2y$10$example')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

INSERT INTO found_items (reporter_id, title, category, location, found_date, description, status)
SELECT id, 'Silver Laptop Charger', 'Electronics', 'Engineering Library', '2026-12-18',
       'A 65W silver USB-C laptop charger found near the third-floor study area.', 'Available'
FROM users WHERE email = 'reporter@campusfind.edu'
AND NOT EXISTS (SELECT 1 FROM found_items WHERE title = 'Silver Laptop Charger');

INSERT INTO found_items (reporter_id, title, category, location, found_date, description, status)
SELECT id, 'Blue University Hoodie', 'Clothing', 'Sports Complex', '2026-12-17',
       'Blue hoodie with a small Campus Athletics logo on the left sleeve.', 'Claimed'
FROM users WHERE email = 'reporter@campusfind.edu'
AND NOT EXISTS (SELECT 1 FROM found_items WHERE title = 'Blue University Hoodie');
