-- ============================================================================
-- Department of History, University of Chittagong
-- 60th Diamond Jubilee & Reunion (1966 - 2026) — Final Lean & Secure Schema v8
-- PHP 7.4+ / 8.x & MySQL (PDO) | Zero SMS API Hassle | Full Financial Audit Trail
-- Developed by: Rasel Kanti Rony (https://raselkantirony-coder.github.io/my-portfolio/)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `cu_history_jubilee`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cu_history_jubilee`;

-- 1. Admins Table (NO Public Sign-up — Backend Provisioned Only)
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_email` (`email`),
  UNIQUE KEY `uq_admins_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Event Registrations Table
--    * `phone` is STRICTLY UNIQUE (1 mobile number = 1 registration form)
--    * `trx_id` is STRICTLY UNIQUE (1 TrxID = 1 claim; zero double-claim risk)
--    * `sender_number` is NOT unique (husband/wife/family can pay from same bKash)
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reg_id` VARCHAR(32) NOT NULL,
  `full_name` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(160) NULL DEFAULT NULL,
  `category` ENUM('alumni', 'student', 'faculty') NOT NULL DEFAULT 'alumni',
  `session_year` VARCHAR(30) NULL DEFAULT NULL,
  `batch` VARCHAR(60) NULL DEFAULT NULL,
  `roll_number` VARCHAR(40) NULL DEFAULT NULL,
  `hall` VARCHAR(120) NULL DEFAULT NULL,
  `blood_group` VARCHAR(10) NOT NULL DEFAULT 'O+',
  `tshirt_size` VARCHAR(10) NOT NULL DEFAULT 'L',
  `occupation` VARCHAR(200) NULL DEFAULT NULL,
  `has_spouse` TINYINT(1) NOT NULL DEFAULT 0,
  `spouse_name` VARCHAR(150) NULL DEFAULT NULL,
  `children_count` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `children_names` TEXT NULL DEFAULT NULL,
  `base_fee` INT UNSIGNED NOT NULL DEFAULT 1000,
  `spouse_fee` INT UNSIGNED NOT NULL DEFAULT 0,
  `children_fee` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_amount` INT UNSIGNED NOT NULL DEFAULT 1000,
  `payment_method` ENUM('bKash', 'Bank') NOT NULL,
  `sender_number` VARCHAR(80) NOT NULL,
  `trx_id` VARCHAR(80) NOT NULL,
  `receipt_path` VARCHAR(255) NOT NULL,
  `photo_path` VARCHAR(255) NOT NULL,
  `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  `verification_mode` ENUM('pending', 'auto_csv', 'manual_trx') NOT NULL DEFAULT 'pending',
  `matched_ref_digits` VARCHAR(40) NULL DEFAULT NULL,
  `admin_note` VARCHAR(255) NULL DEFAULT NULL,
  `reviewed_by` INT UNSIGNED NULL DEFAULT NULL,
  `reviewed_at` DATETIME NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reg_id` (`reg_id`),
  UNIQUE KEY `uq_reg_phone` (`phone`),
  UNIQUE KEY `uq_trx_id` (`trx_id`),
  KEY `idx_status` (`status`),
  KEY `idx_payment_method` (`payment_method`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Immutable Financial & Status Audit Log (Complete Accountability Trail)
CREATE TABLE IF NOT EXISTS `payment_audit_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `registration_id` INT UNSIGNED NULL DEFAULT NULL,
  `reg_id` VARCHAR(32) NOT NULL,
  `action_type` VARCHAR(40) NOT NULL,
  `old_status` VARCHAR(20) NULL DEFAULT NULL,
  `new_status` VARCHAR(20) NULL DEFAULT NULL,
  `amount` INT UNSIGNED NOT NULL DEFAULT 0,
  `trx_id` VARCHAR(80) NULL DEFAULT NULL,
  `actor_name` VARCHAR(120) NOT NULL,
  `actor_admin_id` INT UNSIGNED NULL DEFAULT NULL,
  `details` VARCHAR(255) NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_reg` (`reg_id`),
  KEY `idx_audit_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Admin Login Brute-Force Protection Table
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `identifier` VARCHAR(160) NOT NULL,
  `attempted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ip_time` (`ip_address`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. API Rate Limits Table (Protects Status/Admit Card Lookup from Brute-Force)
CREATE TABLE IF NOT EXISTS `api_rate_limits` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `action_key` VARCHAR(40) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_rate_ip_action_time` (`ip_address`, `action_key`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
