-- ArcusCAD Database Setup
-- Create Database
CREATE DATABASE IF NOT EXISTS `arcuscad_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `arcuscad_db`;

-- Create Leads Table (Supports both General Contacts and Quote Estimations)
CREATE TABLE IF NOT EXISTS `leads` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `company_name` VARCHAR(150) DEFAULT NULL,
  `service_required` VARCHAR(100) NOT NULL,
  `message` TEXT DEFAULT NULL,
  `lead_type` ENUM('contact', 'quote_calculator') DEFAULT 'contact',
  `calculator_json` TEXT DEFAULT NULL COMMENT 'Stores raw estimator parameters like acreage, turnaround, etc.',
  `created_at` DATETIME NOT NULL,
  INDEX `idx_lead_type` (`lead_type`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
