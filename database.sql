-- =============================================================
-- Allied School Portal — MySQL / MariaDB Schema & Seed Data
-- Developed by Syed Muhammad Tayyab
-- Import once in phpMyAdmin (SQL tab) or: mysql -u root < database.sql
-- Passwords are stored as bcrypt hashes. Older databases that still
-- hold plain-text passwords are upgraded automatically on next login,
-- and missing tables/columns are added by config/db.php.
-- =============================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `allied_portal` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `allied_portal`;

-- 1. Users Table (Admin & Co-Admins)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL, -- bcrypt hash (password_hash)
    `role` VARCHAR(20) NOT NULL DEFAULT 'co_admin', -- 'head_admin', 'co_admin'
    `permissions` TEXT NULL -- Comma-separated permissions list
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin
INSERT INTO `users` (`username`, `password`, `role`, `permissions`)
VALUES ('admin', '$2y$10$g8zpg/huYbR1fJ8vApUOZ.PmgkcPBA1nPMOa1yETAwP2ueE5IXZ2.', 'head_admin', 'all') -- password: admin543 (change it after first login)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 2. Classes Table (Departments)
CREATE TABLE IF NOT EXISTS `classes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `img` TEXT NULL -- Banner path or emoji icon
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Classes
INSERT INTO `classes` (`id`, `name`, `description`, `img`) VALUES
(1, 'Class 1', 'Beginner level — Urdu, English, Mathematics, General Knowledge', '📖'),
(2, 'Class 2', 'Primary level — Urdu, English, Mathematics, Science, Islamiyat', '📚'),
(3, 'Class 3', 'Primary level — Urdu, English, Mathematics, Science, Social Studies', '📒'),
(4, 'Class 4', 'Elementary — Urdu, English, Mathematics, Science, Islamiyat, Computer', '📕'),
(5, 'Class 5', 'Elementary — Urdu, English, Mathematics, Science, Islamiyat, Computer', '📗'),
(6, 'Class 6', 'Middle — English, Mathematics, Science, Urdu, Islamiyat, Computer', '📘'),
(7, 'Class 7', 'Middle — English, Mathematics, Science, Urdu, Islamiyat, Computer', '📙'),
(8, 'Class 8', 'Middle — English, Mathematics, Science, Urdu, Islamiyat, Computer', '📓'),
(9, 'Class 9 (Matric)', 'Matriculation — Biology/Computer, Physics, Chemistry, English, Urdu, Mathematics, Islamiyat', '🎓'),
(10, 'Class 10 (Matric)', 'Matriculation — Biology/Computer, Physics, Chemistry, English, Urdu, Mathematics, Islamiyat', '🎓')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 3. Students Table
CREATE TABLE IF NOT EXISTS `students` (
    `id_number` VARCHAR(30) PRIMARY KEY, -- e.g. 'ALLIED-2025-001'
    `name` VARCHAR(100) NOT NULL,
    `class_id` INT NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `father_name` VARCHAR(100) NULL,
    `phone` VARCHAR(30) NULL,
    `address` TEXT NULL,
    `section` VARCHAR(30) NOT NULL DEFAULT 'All',
    `roll_no` VARCHAR(20) NULL,
    `status` VARCHAR(10) NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Students
-- password for both: student123
INSERT INTO `students` (`id_number`, `name`, `class_id`, `password`, `father_name`, `phone`, `address`, `section`, `roll_no`) VALUES
('ALLIED-2025-001', 'Ahmad Khan', 5, '$2y$10$bRMfG.py/GG.brMk9Rr9i.LXrKaAzrNodVH0/E1EVAGBxfCjELxPG', 'Mr. Khan', '0300-1234567', 'Lahore, Pakistan', 'Boys', '01'),
('ALLIED-2025-002', 'Fatima Ali', 8, '$2y$10$bRMfG.py/GG.brMk9Rr9i.LXrKaAzrNodVH0/E1EVAGBxfCjELxPG', 'Mr. Ali', '0300-7654321', 'Karachi, Pakistan', 'Girls', '01')
ON DUPLICATE KEY UPDATE `id_number`=`id_number`;

-- 4. Announcements Table
CREATE TABLE IF NOT EXISTS `announcements` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `date` DATE NULL,
    `img` TEXT NULL -- Emoji or path
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Announcements
INSERT INTO `announcements` (`id`, `title`, `description`, `date`, `img`) VALUES
(1, 'Midterm Schedule Released', 'Midterm exams begin March 15. Check your schedule on the portal.', '2025-02-20', '📢'),
(2, 'Fee Submission Deadline', 'Last date to submit tuition fee is March 5th.', '2025-02-25', '💰')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 5. News Table
CREATE TABLE IF NOT EXISTS `news` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `date` DATE NULL,
    `img` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed News
INSERT INTO `news` (`id`, `title`, `description`, `date`, `img`) VALUES
(1, 'Science Fair Winners', 'Class 8 students won first place at the Regional Science Fair 2025.', '2025-02-18', '🏆'),
(2, 'School Rankings', 'Allied School ranked #1 in the district for academic performance.', '2025-01-30', '🥇')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 6. Teachers Table
CREATE TABLE IF NOT EXISTS `teachers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `dept` VARCHAR(100) NOT NULL,
    `qualification` VARCHAR(255) NULL,
    `img` TEXT NULL,
    `bio` TEXT NULL,
    `email` VARCHAR(100) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Teachers
INSERT INTO `teachers` (`id`, `name`, `dept`, `qualification`, `img`, `bio`, `email`) VALUES
(1, 'Ms. Sarah Ahmed', 'Mathematics', 'M.Sc. Mathematics', '👩‍🏫', 'Experienced mathematics teacher with 10 years of teaching.', 'sarah@allied.edu'),
(2, 'Mr. Usman Ali', 'Science', 'M.Phil. Physics', '👨‍🏫', 'Physics and General Science specialist.', 'usman@allied.edu'),
(3, 'Ms. Ayesha Noor', 'English', 'MA English Literature', '👩‍🎓', 'English language and literature expert.', 'ayesha@allied.edu')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 7. Subjects Table
CREATE TABLE IF NOT EXISTS `subjects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `class_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `code` VARCHAR(30) NOT NULL,
    `credits` INT NOT NULL DEFAULT 3,
    `overview` TEXT NULL,
    `thumbnail` TEXT NULL,
    `content_file` LONGTEXT NULL, -- Will store file path, or legacy base64 if needed
    `content_file_name` VARCHAR(255) NULL,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Subject Notes Table
CREATE TABLE IF NOT EXISTS `subject_notes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `subject_id` INT NOT NULL,
    `topic` VARCHAR(255) NOT NULL,
    `thumbnail` TEXT NULL,
    `file` LONGTEXT NULL,
    `file_name` VARCHAR(255) NULL,
    FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Subject Weekly Outline Table
CREATE TABLE IF NOT EXISTS `subject_weeks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `subject_id` INT NOT NULL,
    `week_number` INT NOT NULL,
    `title` VARCHAR(255) NULL,
    `description` TEXT NULL,
    FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `sub_week` (`subject_id`, `week_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Past Papers Table
CREATE TABLE IF NOT EXISTS `papers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `dept` VARCHAR(100) NOT NULL, -- Class string entered e.g. "Class 8"
    `semester` INT NOT NULL DEFAULT 1,
    `year` VARCHAR(10) NOT NULL,
    `img` TEXT NULL,
    `file` LONGTEXT NULL,
    `file_name` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Past Papers
INSERT INTO `papers` (`id`, `title`, `dept`, `semester`, `year`, `img`, `file`, `file_name`) VALUES
(1, 'Mathematics Final 2024 Class 8', 'Class 8', 1, '2024', '📄', NULL, NULL),
(2, 'Science Mid 2024 Class 5', 'Class 5', 1, '2024', '📝', NULL, NULL)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 11. Notes Table (General school resources)
CREATE TABLE IF NOT EXISTS `notes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `dept` VARCHAR(100) NOT NULL, -- e.g. Class name
    `description` TEXT NULL,
    `img` TEXT NULL,
    `file` LONGTEXT NULL,
    `file_name` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed General Notes
INSERT INTO `notes` (`id`, `title`, `dept`, `description`, `img`, `file`, `file_name`) VALUES
(1, 'Science Notes Class 8', 'Class 8', 'Comprehensive notes on Physics and Chemistry.', '🔬', NULL, NULL)
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 12. Sports Table
CREATE TABLE IF NOT EXISTS `sports` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `schedule` VARCHAR(100) NULL,
    `img` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Sports
INSERT INTO `sports` (`id`, `name`, `description`, `schedule`, `img`) VALUES
(1, 'Cricket Team', 'School cricket team — inter-school champion 2024.', 'Sat & Sun', '🏏'),
(2, 'Football', 'Co-ed football team, practice every evening.', 'Mon-Wed-Fri', '⚽')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 13. Admissions Table
CREATE TABLE IF NOT EXISTS `admissions` (
    `id` INT PRIMARY KEY DEFAULT 1,
    `text` TEXT NULL,
    `deadline` VARCHAR(100) NULL,
    `eligibility` VARCHAR(255) NULL,
    `fee` VARCHAR(100) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admissions (Single Configuration Row)
INSERT INTO `admissions` (`id`, `text`, `deadline`, `eligibility`, `fee`) VALUES
(1, 'Admissions for Academic Year 2025-26 are now open! Enroll your child today.', '31 July 2025', 'Ages 3+ for Playgroup, 5+ for Class 1', 'PKR 8,500 (Registration)')
ON DUPLICATE KEY UPDATE `id`=1;

-- 14. Campus Facilities Table
CREATE TABLE IF NOT EXISTS `campus` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `img` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Campus
INSERT INTO `campus` (`id`, `name`, `description`, `img`) VALUES
(1, 'Main Library', 'Over 25,000 books and digital resources available.', '📚'),
(2, 'Computer Labs', 'Modern labs with latest computers for students.', '🖥️'),
(3, 'Science Laboratory', 'Fully equipped Physics, Chemistry, and Biology labs.', '🧪')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 15. Buses Table
CREATE TABLE IF NOT EXISTS `buses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `route` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `schedule` VARCHAR(100) NULL,
    `img` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Buses
INSERT INTO `buses` (`id`, `route`, `description`, `schedule`, `img`) VALUES
(1, 'Route 1 – Gulberg', 'Covers Gulberg area.', '7:15 AM & 2:00 PM', '🚌'),
(2, 'Route 2 – Johar Town', 'Covers Johar Town and nearby areas.', '7:30 AM & 2:15 PM', '🚍')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 16. Gaming Table
CREATE TABLE IF NOT EXISTS `gaming` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `schedule` VARCHAR(100) NULL,
    `img` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Gaming
INSERT INTO `gaming` (`id`, `name`, `description`, `schedule`, `img`) VALUES
(1, 'Chess Club', 'Weekly chess sessions, all skill levels welcome.', 'Every Thursday', '♟️'),
(2, 'Quiz Competition', 'Monthly inter-house quiz competition.', 'Last Friday monthly', '🧠')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 17. Settings (key/value — school info, schema version)
CREATE TABLE IF NOT EXISTS `settings` (
    `skey` VARCHAR(60) PRIMARY KEY,
    `svalue` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`skey`, `svalue`) VALUES
('school_info', '{"name":"Allied School","addr":"Lahore, Pakistan","phone":"","principal":"","bank":"","account":"","owner":"Allied School Education Trust"}'),
('schema_version', '2')
ON DUPLICATE KEY UPDATE `skey`=`skey`;

-- 18. Online admission applications (submitted from the Admissions page)
CREATE TABLE IF NOT EXISTS `applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_name` VARCHAR(100) NOT NULL,
    `father_name` VARCHAR(100) NULL,
    `dob` DATE NULL,
    `class_applied` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(30) NOT NULL,
    `email` VARCHAR(120) NULL,
    `address` TEXT NULL,
    `previous_school` VARCHAR(150) NULL,
    `message` TEXT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'pending', -- pending | reviewed | accepted | rejected
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 19. Contact form inbox (landing page)
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(120) NULL,
    `phone` VARCHAR(30) NULL,
    `subject` VARCHAR(150) NULL,
    `body` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 20. Fee challans (one row per student per generated challan)
CREATE TABLE IF NOT EXISTS `challans` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `challan_no` VARCHAR(40) NOT NULL UNIQUE,
    `student_id` VARCHAR(30) NOT NULL,
    `student_name` VARCHAR(100) NOT NULL,
    `class_name` VARCHAR(100) NULL,
    `section` VARCHAR(30) NULL,
    `fee_month` VARCHAR(40) NULL,
    `amount` INT NOT NULL DEFAULT 0,
    `fine` INT NOT NULL DEFAULT 0,
    `due_date` DATE NULL,
    `bank` VARCHAR(100) NULL,
    `account_no` VARCHAR(60) NULL,
    `account_title` VARCHAR(150) NULL,
    `status` VARCHAR(10) NOT NULL DEFAULT 'unpaid', -- unpaid | paid
    `paid_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (`student_id`),
    INDEX (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
