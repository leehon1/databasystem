-- Enrollment System Database
-- Based on Sahagun.Zabala.Enrollment schema

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `enrollment` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `enrollment`;

CREATE TABLE `student` (
  `student_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_number` varchar(20) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `sex` enum('Male','Female') DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `program` varchar(100) DEFAULT NULL,
  `year_level` tinyint(4) NOT NULL DEFAULT 1,
  `student_status` enum('New','Old','Transferee','Irregular','Returnee') NOT NULL DEFAULT 'New',
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`student_id`),
  UNIQUE KEY `student_number` (`student_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `accounting` (
  `accounting_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `term` varchar(20) DEFAULT NULL,
  `total_fees` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('Unpaid','Fully Paid') NOT NULL DEFAULT 'Unpaid',
  `last_payment_date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`accounting_id`),
  KEY `fk_acct_student` (`student_id`),
  CONSTRAINT `fk_acct_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `clearance` (
  `clearance_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `term` varchar(20) DEFAULT NULL,
  `library_status` enum('Pending','Cleared','Blocked') DEFAULT 'Pending',
  `department_status` enum('Pending','Cleared','Blocked') DEFAULT 'Pending',
  `registrar_status` enum('Pending','Cleared','Blocked') DEFAULT 'Pending',
  `overall_status` enum('Pending','Cleared','Blocked') NOT NULL DEFAULT 'Pending',
  `date_completed` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`clearance_id`),
  KEY `fk_clear_student` (`student_id`),
  CONSTRAINT `fk_clear_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `evaluation` (
  `evaluation_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `term` varchar(20) DEFAULT NULL,
  `evaluated_by` varchar(100) DEFAULT NULL,
  `evaluation_date` timestamp NULL DEFAULT NULL,
  `status` enum('Pending','Approved','For Revision') NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`evaluation_id`),
  KEY `fk_eval_student` (`student_id`),
  CONSTRAINT `fk_eval_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `registrar` (
  `registrar_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `term` varchar(20) DEFAULT NULL,
  `registered_by` varchar(100) DEFAULT NULL,
  `date_registered` timestamp NULL DEFAULT NULL,
  `final_status` enum('Pending','Officially Enrolled','Denied') NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`registrar_id`),
  KEY `fk_reg_student` (`student_id`),
  CONSTRAINT `fk_reg_student` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample students
INSERT INTO `student` (`student_number`, `first_name`, `middle_name`, `last_name`, `birth_date`, `sex`, `contact_number`, `email`, `address`, `program`, `year_level`, `student_status`) VALUES
('2024-00001', 'Maria', 'Santos', 'Reyes', '2005-03-15', 'Female', '09171234567', 'maria.reyes@email.com', 'Quezon City', 'BS Computer Science', 2, 'Old'),
('2024-00002', 'Juan', 'Dela', 'Cruz', '2004-07-22', 'Male', '09181234567', 'juan.cruz@email.com', 'Manila', 'BS Information Technology', 3, 'Old'),
('2024-00003', 'Ana', 'Lopez', 'Garcia', '2006-01-10', 'Female', '09191234567', 'ana.garcia@email.com', 'Makati', 'BS Business Administration', 1, 'New');

COMMIT;
