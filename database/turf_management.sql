CREATE DATABASE IF NOT EXISTS turf_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE turf_management;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 mobile VARCHAR(20) NOT NULL,
 password VARCHAR(255) NOT NULL,
 address VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE turfs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 location VARCHAR(180) NOT NULL,
 description TEXT,
 price_per_hour DECIMAL(10,2) NOT NULL,
 image VARCHAR(255) DEFAULT 'default-turf.jpg.svg',
 amenities VARCHAR(500) DEFAULT '',
 status ENUM('active','inactive') DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_code VARCHAR(30) NOT NULL UNIQUE,
 user_id INT UNSIGNED NOT NULL,
 turf_id INT UNSIGNED NOT NULL,
 booking_date DATE NOT NULL,
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 hours DECIMAL(4,2) NOT NULL,
 amount DECIMAL(10,2) NOT NULL,
 customer_name VARCHAR(100) NOT NULL,
 customer_mobile VARCHAR(20) NOT NULL,
 customer_address VARCHAR(255) NOT NULL,
 status ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (turf_id) REFERENCES turfs(id) ON DELETE CASCADE,
 INDEX idx_turf_date (turf_id, booking_date, start_time, end_time)
);

CREATE TABLE payments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id INT UNSIGNED NOT NULL,
 user_id INT UNSIGNED NOT NULL,
 amount DECIMAL(10,2) NOT NULL,
 method ENUM('UPI','Card','QR Code','Cash on Delivery') NOT NULL,
 transaction_id VARCHAR(100) NULL,
 status ENUM('pending','paid','failed') DEFAULT 'pending',
 paid_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO admins (username,password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC1zYv3vL2J7X4d6Kj7W');

INSERT INTO turfs (name,location,description,price_per_hour,image,amenities) VALUES
('Aman Cricket Turf','Pune, Maharashtra','Premium cricket turf suitable for practice and matches.',800,'turf1.jpg.svg','Floodlights, Parking, Washroom, Drinking Water'),
('Champions Box Cricket','Pimpri, Pune','Modern box cricket turf with excellent playing surface.',1000,'turf2.jpg.svg','Floodlights, Parking, Changing Room, Canteen'),
('Elite Sports Arena','Wakad, Pune','Spacious sports arena for cricket and team events.',1200,'turf3.jpg.svg','Floodlights, Parking, Seating, Washroom');
