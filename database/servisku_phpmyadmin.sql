-- ============================================================================
-- ServisKu — Full MySQL Database Script (phpMyAdmin Ready)
-- Schema: 3NF (10 Tables + All Foreign Keys / ERD Relationships + Seed Data)
-- Compatible with MySQL 8.x & MariaDB (Laragon / XAMPP / WAMP)
-- Default password for all seeded user accounts: password123
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+08:00';
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `servisku_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `servisku_db`;

-- Drop tables in child-to-parent order (safe for re-runs)
DROP TABLE IF EXISTS `reminders`;
DROP TABLE IF EXISTS `service_record_parts`;
DROP TABLE IF EXISTS `service_type_parts`;
DROP TABLE IF EXISTS `service_records`;
DROP TABLE IF EXISTS `parts`;
DROP TABLE IF EXISTS `service_types`;
DROP TABLE IF EXISTS `vehicles`;
DROP TABLE IF EXISTS `vehicle_models`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `workshops`;

-- ============================================================================
-- 1. WORKSHOPS
-- ============================================================================
CREATE TABLE `workshops` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `postcode` CHAR(5) DEFAULT NULL,
  `city` VARCHAR(100) NOT NULL,
  `state` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `is_authorised` TINYINT(1) NOT NULL DEFAULT 0,
  `operating_hours` VARCHAR(120) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. USERS  (FK: workshop_id -> workshops.id)
-- ============================================================================
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `workshop_id` BIGINT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('owner','workshop','admin') NOT NULL DEFAULT 'owner',
  `is_owner` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Staff who is also a vehicle owner',
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `users_workshop_id` (`workshop_id`),
  CONSTRAINT `fk_users_workshop_id`
    FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. VEHICLE MODELS (Lookup table — 3NF, no timestamps)
-- ============================================================================
CREATE TABLE `vehicle_models` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `make` VARCHAR(100) NOT NULL,
  `model` VARCHAR(100) NOT NULL,
  `variant` VARCHAR(100) DEFAULT NULL,
  `vehicle_type` ENUM('car','motorcycle') NOT NULL DEFAULT 'car',
  `engine_cc` SMALLINT UNSIGNED DEFAULT NULL,
  `fuel_type` ENUM('petrol','hybrid','ev') NOT NULL DEFAULT 'petrol',
  `transmission` ENUM('manual','auto','cvt') NOT NULL DEFAULT 'cvt',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. VEHICLES  (FK: user_id -> users.id, vehicle_model_id -> vehicle_models.id)
-- ============================================================================
CREATE TABLE `vehicles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `vehicle_model_id` BIGINT UNSIGNED NOT NULL,
  `plate` VARCHAR(15) NOT NULL,
  `chassis_no` VARCHAR(17) DEFAULT NULL,
  `year` SMALLINT UNSIGNED NOT NULL,
  `colour` VARCHAR(60) DEFAULT NULL,
  `current_mileage` INT UNSIGNED NOT NULL DEFAULT 0,
  `road_tax_expiry` DATE DEFAULT NULL,
  `insurance_expiry` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_vehicles_plate` (`plate`),
  UNIQUE KEY `uk_vehicles_chassis_no` (`chassis_no`),
  KEY `vehicles_user_id` (`user_id`),
  KEY `vehicles_vehicle_model_id` (`vehicle_model_id`),
  CONSTRAINT `fk_vehicles_user_id`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_vehicles_vehicle_model_id`
    FOREIGN KEY (`vehicle_model_id`) REFERENCES `vehicle_models` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. SERVICE TYPES
-- ============================================================================
CREATE TABLE `service_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `category` ENUM('periodic','repair','tyre','other') NOT NULL DEFAULT 'periodic',
  `interval_km` INT UNSIGNED DEFAULT NULL,
  `interval_months` SMALLINT UNSIGNED DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_service_types_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. PARTS (Spare Parts Catalogue)
-- ============================================================================
CREATE TABLE `parts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `part_no` VARCHAR(50) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_parts_part_no` (`part_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. SERVICE RECORDS (FK: vehicle_id, workshop_id, service_type_id)
-- ============================================================================
CREATE TABLE `service_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `workshop_id` BIGINT UNSIGNED DEFAULT NULL,
  `service_type_id` BIGINT UNSIGNED DEFAULT NULL,
  `invoice_no` VARCHAR(50) DEFAULT NULL,
  `service_date` DATE NOT NULL,
  `mileage` INT UNSIGNED NOT NULL,
  `technician_name` VARCHAR(100) DEFAULT NULL,
  `labour_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` ENUM('cash','card','ewallet') DEFAULT NULL,
  `under_warranty` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_service_records_invoice_no` (`invoice_no`),
  KEY `service_records_vehicle_id` (`vehicle_id`),
  KEY `service_records_workshop_id` (`workshop_id`),
  KEY `service_records_service_type_id` (`service_type_id`),
  CONSTRAINT `fk_service_records_vehicle_id`
    FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_service_records_workshop_id`
    FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_service_records_service_type_id`
    FOREIGN KEY (`service_type_id`) REFERENCES `service_types` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. SERVICE RECORD PARTS (M:N Junction with unit_price snapshot)
-- ============================================================================
CREATE TABLE `service_record_parts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_record_id` BIGINT UNSIGNED NOT NULL,
  `part_id` BIGINT UNSIGNED NOT NULL,
  `quantity` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_record_parts_service_record_id` (`service_record_id`),
  KEY `service_record_parts_part_id` (`part_id`),
  CONSTRAINT `fk_service_record_parts_service_record_id`
    FOREIGN KEY (`service_record_id`) REFERENCES `service_records` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_service_record_parts_part_id`
    FOREIGN KEY (`part_id`) REFERENCES `parts` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. REMINDERS (FK: vehicle_id -> vehicles.id, service_record_id -> service_records.id)
-- ============================================================================
CREATE TABLE `reminders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `service_record_id` BIGINT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `reminder_type` ENUM('date','mileage') NOT NULL DEFAULT 'mileage',
  `due_date` DATE DEFAULT NULL,
  `due_mileage` INT UNSIGNED DEFAULT NULL,
  `status` ENUM('open','done') NOT NULL DEFAULT 'open',
  `notified_at` TIMESTAMP NULL DEFAULT NULL,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reminders_vehicle_id` (`vehicle_id`),
  KEY `reminders_service_record_id` (`service_record_id`),
  CONSTRAINT `fk_reminders_vehicle_id`
    FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reminders_service_record_id`
    FOREIGN KEY (`service_record_id`) REFERENCES `service_records` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. SERVICE TYPE PARTS (default parts of each service package)
-- ============================================================================
CREATE TABLE `service_type_parts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `service_type_id` BIGINT UNSIGNED NOT NULL,
  `part_id` BIGINT UNSIGNED NOT NULL,
  `quantity` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_type_parts` (`service_type_id`, `part_id`),
  CONSTRAINT `fk_service_type_parts_type` FOREIGN KEY (`service_type_id`)
    REFERENCES `service_types` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_service_type_parts_part` FOREIGN KEY (`part_id`)
    REFERENCES `parts` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA
-- ============================================================================

-- 1. Workshops
INSERT INTO `workshops`
  (`id`, `name`, `address`, `postcode`, `city`, `state`, `phone`, `email`, `is_authorised`, `operating_hours`, `created_at`, `updated_at`)
VALUES
  (1, 'Honda Authorised Service Centre', 'Jalan Utas 15/7', '40200', 'Shah Alam', 'Selangor', '03-5550 1234', 'service@example.test', 1, 'Mon-Sat 8:30-17:30', NOW(), NOW()),
  (2, 'ServisKu Auto Care Glenmarie', 'No. 12, Jalan Juruaudit U1/37', '40150', 'Shah Alam', 'Selangor', '03-5569 4410', 'glenmarie@servisku.my', 0, 'Mon-Sat 9:00-18:00', NOW(), NOW()),
  (3, 'Honda 3S Centre Petaling Jaya', 'Lot 19, Jalan Kemajuan', '46200', 'Petaling Jaya', 'Selangor', '03-7955 8800', 'pj3s@example.test', 1, 'Mon-Sun 8:30-17:30', NOW(), NOW());

-- 2. Users (All passwords = 'password123' hashed with bcrypt for CakePHP 5 Auth)
INSERT INTO `users`
  (`id`, `workshop_id`, `name`, `email`, `phone`, `password`, `role`, `is_owner`, `remember_token`, `created_at`, `updated_at`)
VALUES
  (1, NULL, 'Muhammadia Bin Muslimin',            '2023674252@student.uitm.edu.my', '013-870 0610', '$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu', 'owner',    0, NULL, NOW(), NOW()),
  (2, NULL, 'System Administrator',               'admin@servisku.my',              '012-888 0001', '$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu', 'admin',    0, NULL, NOW(), NOW()),
  (3, 1,    'Faizal Rosli',                       'faizal@servisku.my',             '013-555 1020', '$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu', 'workshop', 1, NULL, NOW(), NOW()),
  (4, 2,    'Hafizuddin Kamarul',                 'hafiz@servisku.my',              '017-443 9921', '$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu', 'workshop', 0, NULL, NOW(), NOW()),
  (5, NULL, 'Adila Humaira Bt Ahmad Hawardy',     '2023672986@student.uitm.edu.my', '019-223 3445', '$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu', 'owner',    0, NULL, NOW(), NOW()),
  (6, NULL, 'Moh Yassir Bin Bensaudi',            '2023652378@student.uitm.edu.my', '016-334 4556', '$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu', 'owner',    0, NULL, NOW(), NOW()),
  (7, NULL, 'Muhammad Syahkir Bin Mohamad Rosdi', '2023870286@student.uitm.edu.my', '012-345 6789', '$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu', 'owner',    0, NULL, NOW(), NOW());

-- 3. Vehicle Models
INSERT INTO `vehicle_models`
  (`id`, `make`, `model`, `variant`, `vehicle_type`, `engine_cc`, `fuel_type`, `transmission`)
VALUES
  (1, 'Honda',   'City',           '1.5 V',        'car',        1498, 'petrol', 'cvt'),
  (2, 'Honda',   'Civic',          '1.5 RS',       'car',        1498, 'petrol', 'cvt'),
  (3, 'Honda',   'City Hatchback', '1.5 e:HEV RS', 'car',        1498, 'hybrid', 'cvt'),
  (4, 'Honda',   'e:N1',           'Electric SUV', 'car',        NULL, 'ev',     'auto'),
  (5, 'Honda',   'RS-X',           '150 ABS',      'motorcycle', 149,  'petrol', 'manual'),
  (6, 'Perodua', 'Myvi',           '1.5 AV',       'car',        1496, 'petrol', 'cvt');

-- 4. Vehicles
INSERT INTO `vehicles`
  (`id`, `user_id`, `vehicle_model_id`, `plate`, `chassis_no`, `year`, `colour`, `current_mileage`, `road_tax_expiry`, `insurance_expiry`, `created_at`, `updated_at`)
VALUES
  (1, 1, 1, 'VKB 8821', 'MRHGN6880NP000001', 2022, 'Platinum White Pearl', 38450, '2027-03-01', '2027-03-01', NOW(), NOW()),
  (2, 1, 5, 'BQM 4192', 'PMKKC0800NB004192', 2023, 'Trico Edition Red',    12600, '2027-01-15', '2027-01-15', NOW(), NOW()),
  (3, 5, 3, 'WXY 7710', 'MRHGS3880PP007710', 2024, 'Ignite Red Metallic',  21400, '2026-12-28', '2026-12-28', NOW(), NOW()),
  (4, 6, 2, 'BQP 9032', 'MRHFE1880NP009032', 2022, 'Crystal Black Pearl',  54300, '2027-06-15', '2027-06-15', NOW(), NOW()),
  (5, 7, 6, 'VKA 4821', 'PM2M806S002004821', 2021, 'Granite Grey',         62100, '2027-05-10', '2027-05-10', NOW(), NOW());

-- 5. Service Types
INSERT INTO `service_types`
  (`id`, `name`, `category`, `interval_km`, `interval_months`, `description`, `created_at`, `updated_at`)
VALUES
  (1, '10,000 km periodic service',    'periodic', 10000, 6,    'Engine oil, drain washer, 20-point safety inspection',                        NOW(), NOW()),
  (2, '20,000 km periodic service',    'periodic', 10000, 6,    'Engine oil, oil filter, air filter check, brake check',                       NOW(), NOW()),
  (3, '30,000 km periodic service',    'periodic', 10000, 6,    'Oil, filter, 30-point check',                                                 NOW(), NOW()),
  (4, '40,000 km major service',       'periodic', 20000, 12,   'Engine oil, CVT transmission fluid HCF-2, spark plugs, cabin filter',         NOW(), NOW()),
  (5, 'Front brake pad replacement',   'repair',   NULL,  NULL, 'Replace front brake pads, clean calipers, inspect rotor thickness',           NOW(), NOW()),
  (6, '4-wheel alignment & balancing', 'tyre',     10000, 6,    'Computerised wheel alignment, 4-tyre balancing & rotation',                   NOW(), NOW()),
  (7, 'Aircond & cabin care service',  'other',    NULL,  12,   'Aircond blower cleaning, refrigerant check, wiper & cabin filter',            NOW(), NOW());

-- 6. Parts Catalogue
INSERT INTO `parts`
  (`id`, `part_no`, `name`, `unit_price`, `created_at`, `updated_at`)
VALUES
  (1, 'EO-0W20-4L',   'Honda engine oil 0W-20 (4 L)',     180.00, NOW(), NOW()),
  (2, 'OF-HND-15400', 'Honda genuine oil filter',          38.00, NOW(), NOW()),
  (3, 'DW-14MM-AL',   'Aluminium drain plug washer 14mm',   5.00, NOW(), NOW()),
  (4, 'CF-HND-80292', 'Honda cabin air filter',            45.00, NOW(), NOW()),
  (5, 'CVTF-HCF2-4L', 'Honda HCF-2 CVT fluid (4 L)',      148.00, NOW(), NOW()),
  (6, 'BP-FR-GN2',    'Front brake pad kit (City/Civic)', 220.00, NOW(), NOW()),
  (7, 'SP-NGK-DILZ',  'NGK Laser Iridium spark plug',      55.00, NOW(), NOW()),
  (8, 'WB-HND-SET',   'Silicone wiper blade pair',         68.00, NOW(), NOW());

-- 7. Service Records
INSERT INTO `service_records`
  (`id`, `vehicle_id`, `workshop_id`, `service_type_id`, `invoice_no`, `service_date`, `mileage`, `technician_name`, `labour_cost`, `total_cost`, `payment_method`, `under_warranty`, `notes`, `created_at`, `updated_at`)
VALUES
  (1, 1, 1, 3, 'INV-2026-10-0412', '2026-10-04', 30120, 'Faizal',     90.00,  358.00, 'card',    1, 'Check CVT fluid at 40k',                                              NOW(), NOW()),
  (2, 3, 1, 2, 'INV-2026-08-0198', '2026-08-18', 19800, 'Faizal',     80.00,  303.00, 'ewallet', 1, 'Hybrid battery cooling fan inspected and clean.',                      NOW(), NOW()),
  (3, 4, 3, 4, 'INV-2026-09-0305', '2026-09-22', 50200, 'Zulhilmi',   180.00, 771.00, 'card',    0, 'Replaced CVT fluid & 4 iridium spark plugs.',                         NOW(), NOW()),
  (4, 5, 2, 5, 'INV-2026-11-0519', '2026-11-14', 60900, 'Hafizuddin', 75.00,  295.00, 'cash',    0, 'Front brake pads worn to 2mm. Replaced and bedded in.',               NOW(), NOW()),
  (5, 2, 2, 1, 'INV-2026-11-0588', '2026-11-28', 12000, 'Hafizuddin', 35.00,  78.00,  'ewallet', 1, 'Chain tension adjusted and lubricated.',                              NOW(), NOW()),
  (6, 1, 1, 6, 'INV-2026-12-0610', '2026-12-06', 38450, 'Faizal',     95.00,  163.00, 'card',    0, '4-wheel alignment + wiper blade set replaced before monsoon.',         NOW(), NOW());

-- 8. Service Record Parts (M:N Line Items with Snapshotted Prices)
INSERT INTO `service_record_parts`
  (`id`, `service_record_id`, `part_id`, `quantity`, `unit_price`, `created_at`, `updated_at`)
VALUES
  (1,  1, 1, 1, 180.00, NOW(), NOW()),
  (2,  1, 2, 1,  38.00, NOW(), NOW()),
  (3,  1, 3, 1,   5.00, NOW(), NOW()),
  (4,  1, 4, 1,  45.00, NOW(), NOW()),
  (5,  2, 1, 1, 180.00, NOW(), NOW()),
  (6,  2, 2, 1,  38.00, NOW(), NOW()),
  (7,  2, 3, 1,   5.00, NOW(), NOW()),
  (8,  3, 1, 1, 180.00, NOW(), NOW()),
  (9,  3, 2, 1,  38.00, NOW(), NOW()),
  (10, 3, 3, 1,   5.00, NOW(), NOW()),
  (11, 3, 5, 1, 148.00, NOW(), NOW()),
  (12, 3, 7, 4,  55.00, NOW(), NOW()),
  (13, 4, 6, 1, 220.00, NOW(), NOW()),
  (14, 5, 2, 1,  38.00, NOW(), NOW()),
  (15, 5, 3, 1,   5.00, NOW(), NOW()),
  (16, 6, 8, 1,  68.00, NOW(), NOW());

-- 9. Reminders
INSERT INTO `reminders`
  (`id`, `vehicle_id`, `service_record_id`, `title`, `reminder_type`, `due_date`, `due_mileage`, `status`, `notified_at`, `completed_at`, `created_at`, `updated_at`)
VALUES
  (1, 1, 1, '40,000 km periodic service',                  'mileage', '2027-04-04', 40120, 'open', NULL,                  NULL,                  NOW(), NOW()),
  (2, 3, 2, '30,000 km periodic service & road tax check', 'date',    '2026-12-28', 29800, 'open', NULL,                  NULL,                  NOW(), NOW()),
  (3, 4, 3, '60,000 km CVT & brake inspection',            'mileage', '2027-03-22', 60200, 'open', NULL,                  NULL,                  NOW(), NOW()),
  (4, 5, 4, 'Rear brake drum & fluid check (Overdue)',     'mileage', '2026-12-01', 61500, 'open', NULL,                  NULL,                  NOW(), NOW()),
  (5, 2, 5, '10,000 km initial oil change',                'mileage', '2026-11-28', 10000, 'done', '2026-11-25 09:00:00', '2026-11-28 11:30:00', NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
