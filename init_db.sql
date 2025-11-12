-- init_db.sql
-- Creates database and bookings table for Adventure Trips

CREATE DATABASE IF NOT EXISTS `adventure_trips`
  DEFAULT CHARACTER SET = utf8mb4
  DEFAULT COLLATE = utf8mb4_unicode_ci;

USE `adventure_trips`;

CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `travelers` INT NOT NULL DEFAULT 1,
  `travel_dates` VARCHAR(100) NOT NULL,
  `accommodation` VARCHAR(100) DEFAULT 'standard',
  `special_requests` TEXT,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
