-- Employee Management System (Admin Portal)
-- Course: Web Technology (Fall 2026) — AIUB
-- Import this file into phpMyAdmin or MySQL CLI before running the project.

CREATE DATABASE IF NOT EXISTS `employee_management`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `employee_management`;

-- --------------------------------------------------------
-- Table structure for table `departments`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tasks`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `departments`;

CREATE TABLE `departments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_dept_code` (`code`),
  UNIQUE KEY `uniq_dept_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `emp_id` VARCHAR(30) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `gender` ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Male',
  `role` ENUM('admin', 'manager', 'employee', 'user', 'accountant') NOT NULL DEFAULT 'user',
  `department_id` INT UNSIGNED NULL,
  `designation` VARCHAR(100) NOT NULL DEFAULT '',
  `salary` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
  `join_date` DATE NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `filename` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_emp_id` (`emp_id`),
  UNIQUE KEY `uniq_user_email` (`email`),
  KEY `idx_user_role` (`role`),
  KEY `idx_user_status` (`status`),
  KEY `idx_user_department` (`department_id`),
  CONSTRAINT `fk_users_department`
    FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `activity_logs`
-- --------------------------------------------------------
CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED NULL,
  `action` VARCHAR(100) NOT NULL,
  `details` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_admin` (`admin_id`),
  KEY `idx_logs_created` (`created_at`),
  CONSTRAINT `fk_logs_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed data for `departments`
-- --------------------------------------------------------
INSERT INTO `departments` (`id`, `code`, `name`, `description`) VALUES
(1, 'IT',  'Information Technology', 'Software engineering, infrastructure, and technical support.'),
(2, 'HR',  'Human Resources',        'Recruitment, onboarding, policies, and employee relations.'),
(3, 'FIN', 'Finance & Accounts',     'Payroll processing, budgeting, auditing, and compliance.'),
(4, 'OPS', 'Operations',             'Daily operations, logistics, and service delivery.'),
(5, 'MKT', 'Marketing & Sales',      'Brand strategy, client outreach, and growth initiatives.');

-- --------------------------------------------------------
-- Seed data for `users`
-- Default Admin Login:  admin@ems.com   / Admin@123
-- Default Staff Logins: (any non-admin) / Staff@123
-- --------------------------------------------------------
INSERT INTO `users`
  (`id`, `emp_id`, `name`, `email`, `password`, `phone`, `gender`, `role`, `department_id`, `designation`, `salary`, `join_date`, `status`, `filename`)
VALUES
(1, 'ADM-1001', 'Rayhan Ahmmed',   'admin@ems.com',      '$2y$12$Q4fR9roimqNEJ52UU7bvWeLtJOKMXQKX06yTdoDFBRXtxqYvMCZ4q', '01711000001', 'Male',   'admin',      2, 'System Administrator',     95000.00, '2024-01-15', 'active',   ''),
(2, 'MGR-2001', 'Nusrat Jahan',    'nusrat@ems.com',     '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01711000002', 'Female', 'manager',    1, 'Engineering Manager',      82000.00, '2024-03-01', 'active',   ''),
(3, 'ACC-3001', 'Tanvir Hasan',    'tanvir@ems.com',     '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01811000003', 'Male',   'accountant', 3, 'Senior Accountant',        64000.00, '2024-04-10', 'active',   ''),
(4, 'EMP-4001', 'Farhana Islam',   'farhana@ems.com',    '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01911000004', 'Female', 'employee',   1, 'Software Engineer',        58000.00, '2025-01-20', 'active',   ''),
(5, 'EMP-4002', 'Mahmudul Karim',  'mahmud@ems.com',     '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01611000005', 'Male',   'employee',   4, 'Operations Coordinator',   45000.00, '2025-02-12', 'active',   ''),
(6, 'EMP-4003', 'Sadia Afrin',     'sadia@ems.com',      '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01511000006', 'Female', 'employee',   5, 'Marketing Executive',      48000.00, '2025-03-05', 'active',   ''),
(7, 'EMP-4004', 'Imran Chowdhury', 'imran@ems.com',      '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01711000007', 'Male',   'employee',   2, 'HR Associate',             40000.00, '2025-06-18', 'inactive', ''),
(8, 'MGR-2002', 'Tasnim Rahman',   'tasnim@ems.com',     '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01811000008', 'Female', 'manager',    4, 'Operations Manager',       78000.00, '2024-08-14', 'active',   ''),
(9, 'USR-5001', 'Arif Mahmud',     'user@ems.com',       '$2y$12$IiWeMKb11cJcAAaCGBoape7eVDbjI1LZvG2Wmd6F4CL63aOk/ZHMa', '01711000009', 'Male',   'user',       NULL, 'Registered Visitor',       0.00, '2025-10-01', 'active',   '');

-- --------------------------------------------------------
-- Table structure for table `tasks` (Manager Task Management)
-- --------------------------------------------------------
CREATE TABLE `tasks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `description` VARCHAR(500) NOT NULL DEFAULT '',
  `assigned_to` INT UNSIGNED NULL,
  `assigned_by` INT UNSIGNED NULL,
  `department_id` INT UNSIGNED NULL,
  `priority` ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
  `status` ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
  `due_date` DATE NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tasks_dept` (`department_id`),
  KEY `idx_tasks_assigned_to` (`assigned_to`),
  CONSTRAINT `fk_tasks_assigned_to`
    FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_tasks_assigned_by`
    FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE,
  CONSTRAINT `fk_tasks_department`
    FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed data for `activity_logs`
-- --------------------------------------------------------
INSERT INTO `activity_logs` (`admin_id`, `action`, `details`) VALUES
(1, 'System Initialized', 'Default departments and employee records loaded.'),
(1, 'Employee Added',     'Added Farhana Islam (EMP-4001) to Information Technology.'),
(1, 'Status Updated',     'Marked Imran Chowdhury (EMP-4004) as inactive.');

-- --------------------------------------------------------
-- Seed data for `tasks`
-- --------------------------------------------------------
INSERT INTO `tasks` (`title`, `description`, `assigned_to`, `assigned_by`, `department_id`, `priority`, `status`, `due_date`) VALUES
('Build Employee Search API', 'Implement prepared-statement JSON search endpoint with role filtering.', 4, 2, 1, 'high',   'in_progress', '2026-12-28'),
('UI Accessibility Review',   'Check color contrast and keyboard navigation across dashboard pages.',   4, 2, 1, 'medium', 'pending',     '2027-01-05'),
('Quarterly Ops Checklist',   'Compile Q4 operational readiness report for department review.',         5, 8, 4, 'high',   'in_progress', '2026-12-30'),
('Vendor Contact Audit',      'Verify updated phone numbers and SLAs for active suppliers.',            5, 8, 4, 'low',    'completed',   '2026-12-18');
