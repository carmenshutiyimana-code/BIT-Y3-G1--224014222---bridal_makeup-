CREATE DATABASE IF NOT EXISTS bridal_makeup_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bridal_makeup_booking;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS artists;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
 username VARCHAR(80) NOT NULL,
 email VARCHAR(190) NOT NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('client','artist','admin') NOT NULL DEFAULT 'client',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(user_id), UNIQUE KEY uq_users_email(email)
) ENGINE=InnoDB;

CREATE TABLE artists (
 artist_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
 full_name VARCHAR(120) NOT NULL,
 phone VARCHAR(20) NOT NULL,
 portfolio_url VARCHAR(255) NULL,
 rate DECIMAL(12,2) NOT NULL DEFAULT 0,
 PRIMARY KEY(artist_id), CONSTRAINT chk_artist_rate CHECK(rate>=0)
) ENGINE=InnoDB;

CREATE TABLE services (
 service_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
 name VARCHAR(120) NOT NULL,
 price DECIMAL(12,2) NOT NULL,
 duration_minutes SMALLINT UNSIGNED NOT NULL,
 PRIMARY KEY(service_id), UNIQUE KEY uq_service_name(name),
 CONSTRAINT chk_service_price CHECK(price>=0),
 CONSTRAINT chk_service_duration CHECK(duration_minutes>0)
) ENGINE=InnoDB;

CREATE TABLE bookings (
 booking_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
 user_id INT UNSIGNED NOT NULL,
 client_name VARCHAR(100) NOT NULL,
 client_phone VARCHAR(20) NOT NULL,
 artist_id INT UNSIGNED NOT NULL,
 service_id INT UNSIGNED NOT NULL,
 event_date DATE NOT NULL,
 status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(booking_id),
 CONSTRAINT fk_booking_user FOREIGN KEY(user_id) REFERENCES users(user_id),
 CONSTRAINT fk_booking_artist FOREIGN KEY(artist_id) REFERENCES artists(artist_id),
 CONSTRAINT fk_booking_service FOREIGN KEY(service_id) REFERENCES services(service_id),
 KEY idx_booking_date(event_date)
) ENGINE=InnoDB;
