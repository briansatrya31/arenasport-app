-- ==========================================================================
-- ARENASPORT - MYSQL DATABASE SCHEMA & DUMP
-- Import this into phpMyAdmin or MySQL Workbench
-- Database: arenasport_db
-- ==========================================================================

CREATE DATABASE IF NOT EXISTS `arenasport_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `arenasport_db`;

-- 1. Table `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'Member',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed default user (password: password123)
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Budi Santoso', 'budi@example.com', '081298765432', '$2y$10$e8wZomVw15R7gLgB39yO7.M9p.f3/Y544m2Z9w7C8e3K1v1Z8zFqq', 'Gold Member', NOW());

-- 2. Table `venues`
DROP TABLE IF EXISTS `venues`;
CREATE TABLE `venues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `location` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `court_type` varchar(100) NOT NULL,
  `base_price` int(11) NOT NULL,
  `rating` decimal(3,1) DEFAULT 4.8,
  `reviews_count` varchar(20) DEFAULT '100+',
  `image_url` text NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed venues matching wireframe mockup
INSERT INTO `venues` (`id`, `slug`, `name`, `category`, `location`, `address`, `court_type`, `base_price`, `rating`, `reviews_count`, `image_url`, `description`) VALUES
(1, 'galaxy-mini-soccer', 'Galaxy Mini Soccer', 'mini-soccer sintetis', 'Kuningan, Jakarta Selatan', 'Jl. HR Rasuna Said Blok B No. 14, Kuningan, Jakarta Selatan', 'Lapangan A (Vinyl & Sintetis)', 250000, 4.9, '240+ Ulasan', 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=900&q=80', 'Galaxy Mini Soccer adalah arena mini soccer premium dengan rumput sintetis standar internasional. Dilengkapi dengan lampu penerangan LED malam berkualitas tinggi dan area penonton yang nyaman.'),
(2, 'arena-hijau-utama', 'Arena Hijau Utama', 'indoor sintetis', 'Grogol, Jakarta Barat', 'Jl. Kyai Tapa No. 12, Grogol, Jakarta Barat', 'Lapangan B (Interlock)', 150000, 4.7, '95+ Ulasan', 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=900&q=80', 'Arena Hijau Utama menyediakan sarana futsal dan mini soccer indoor beratap dengan sirkulasi udara yang sejuk dan lapangan interlock anti-slip standar kompetisi.'),
(3, 'stadion-hijau-pratama', 'Stadion Hijau Pratama', 'rumput-asli mini-soccer', 'Jakarta Pusat, DKI Jakarta', 'Jl. Atletik No. 45, Jakarta Pusat', 'Lapangan Utama (Standar FIFA)', 250000, 4.8, '120+ Ulasan', 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=900&q=80', 'Stadion Hijau Pratama menawarkan pengalaman bermain sepak bola kelas dunia dengan rumput sintetis standar FIFA. Terletak di pusat kota dengan akses mudah, lapangan ini dirancang untuk pertandingan intensitas tinggi maupun latihan santai bersama teman. Keamanan dan kenyamanan Anda adalah prioritas kami.'),
(4, 'arena-futsal-pro-1', 'Arena Futsal Pro-1', 'indoor sintetis', 'Jakarta Selatan, DKI Jakarta', 'Jl. Fatmawati Raya No. 88, Jakarta Selatan', 'Lapangan 1 (Taraflex)', 150000, 4.8, '150+ Ulasan', 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=600&q=80', 'Arena Futsal Pro-1 hadir dengan lantai Taraflex berkualitas internasional, cocok untuk latihan rutin dan turnamen futsal profesional di area Jakarta Selatan.');

-- 3. Table `facilities`
DROP TABLE IF EXISTS `facilities`;
CREATE TABLE `facilities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `venue_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `venue_id` (`venue_id`),
  CONSTRAINT `fk_facilities_venue` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `facilities` (`id`, `venue_id`, `name`, `icon`) VALUES
(1, 3, 'Parkir Luas', 'fa-square-parking'),
(2, 3, 'Ruang Ganti', 'fa-shower'),
(3, 3, 'Lampu Malam', 'fa-lightbulb'),
(4, 3, 'Free WiFi', 'fa-wifi');

-- 4. Table `promo_codes`
DROP TABLE IF EXISTS `promo_codes`;
CREATE TABLE `promo_codes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_amount` int(11) NOT NULL,
  `discount_percent` int(11) DEFAULT 0,
  `min_spend` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `promo_codes` (`id`, `code`, `discount_amount`, `discount_percent`, `min_spend`, `is_active`) VALUES
(1, 'MAINKAN', 15000, 30, 100000, 1),
(2, 'ARENASPORT', 20000, 10, 150000, 1);

-- 5. Table `bookings`
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(150) DEFAULT NULL,
  `customer_phone` varchar(30) DEFAULT NULL,
  `venue_name` varchar(150) NOT NULL,
  `venue_location` varchar(150) NOT NULL,
  `court_name` varchar(100) NOT NULL,
  `booking_date` varchar(100) NOT NULL,
  `time_slots` text NOT NULL,
  `total_hours` int(11) DEFAULT 1,
  `rental_fee` int(11) NOT NULL,
  `service_fee` int(11) DEFAULT 2500,
  `promo_code` varchar(50) DEFAULT NULL,
  `discount_amount` int(11) DEFAULT 0,
  `total_payment` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(50) DEFAULT 'Lunas',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_code_unique` (`booking_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `venue_name`, `venue_location`, `court_name`, `booking_date`, `time_slots`, `total_hours`, `rental_fee`, `service_fee`, `promo_code`, `discount_amount`, `total_payment`, `payment_method`, `payment_status`, `created_at`) VALUES
(1, 'BK-20240520-01', 1, 'Budi Santoso', 'budi@example.com', '081298765432', 'Galaxy Mini Soccer', 'Kuningan, Jakarta Selatan', 'Lapangan Galaxy 1', 'Sabtu, 18 Mei 2024', '18:00 - 20:00 (2 Jam)', 2, 500000, 2500, 'MAINKAN', 15000, 487500, 'E-Wallet (Gopay/OVO)', 'Lunas', NOW());
