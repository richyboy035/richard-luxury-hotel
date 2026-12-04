CREATE DATABASE IF NOT EXISTS richard_luxury_hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE richard_luxury_hotel;

CREATE TABLE admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE rooms (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 description TEXT,
 price_per_night DECIMAL(12,2) NOT NULL DEFAULT 0,
 capacity TINYINT UNSIGNED NOT NULL DEFAULT 2,
 image VARCHAR(500),
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE spaces (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 description TEXT,
 price_per_hour DECIMAL(12,2) NOT NULL DEFAULT 0,
 capacity SMALLINT UNSIGNED NOT NULL DEFAULT 10,
 image VARCHAR(500),
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE services (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 description TEXT,
 price DECIMAL(12,2) NOT NULL DEFAULT 0,
 pricing_type ENUM('fixed','hourly','per_person','on_request') NOT NULL DEFAULT 'on_request',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE bookings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_type ENUM('room','space','whole_hotel','service') NOT NULL,
 room_id INT UNSIGNED NULL,
 space_id INT UNSIGNED NULL,
 service_id INT UNSIGNED NULL,
 guest_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL,
 phone VARCHAR(40) NOT NULL,
 country VARCHAR(100) NULL,
 guests TINYINT UNSIGNED NOT NULL,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 notes TEXT NULL,
 status ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_booking_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL,
 CONSTRAINT fk_booking_space FOREIGN KEY (space_id) REFERENCES spaces(id) ON DELETE SET NULL,
 CONSTRAINT fk_booking_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
 INDEX idx_booking_dates (start_date,end_date),
 INDEX idx_booking_status (status)
) ENGINE=InnoDB;

INSERT INTO rooms (name,description,price_per_night,capacity,image,sort_order) VALUES
('Deluxe City Room','A calm, beautifully appointed retreat with thoughtful modern comforts.',185000,2,'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900',1),
('Executive Suite','Extra space, elevated details and a separate lounge for longer stays.',320000,2,'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900',2),
('Presidential Suite','An exceptional private residence for your most memorable Lagos stay.',650000,4,'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900',3);

INSERT INTO spaces (name,description,price_per_hour,capacity,sort_order) VALUES
('Private Event Hall','An elegant setting for celebrations, receptions and private events.',150000,120,1),
('Executive Meeting Room','A focused and comfortable space for business meetings.',45000,12,2),
('Private Dining Room','An intimate dining setting for special occasions.',80000,16,3);

INSERT INTO services (name,description,price,pricing_type,sort_order) VALUES
('Airport Pickup','Pre-arranged airport transfer to the hotel.',0,'on_request',1),
('In-room Dining','A curated dining experience delivered to your room.',0,'on_request',2),
('Laundry & Concierge','Personal assistance and convenient guest services.',0,'on_request',3);
