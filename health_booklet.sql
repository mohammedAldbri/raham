-- =============================================
-- نظام الكتيب الصحي الإلكتروني
-- قاعدة البيانات: health_booklet
-- =============================================

CREATE DATABASE IF NOT EXISTS `health_booklet` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `health_booklet`;

-- جدول المستشفيات
CREATE TABLE `hospitals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(200) NOT NULL,
  `address` TEXT,
  `phone` VARCHAR(20),
  `email` VARCHAR(100),
  `logo` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول المستخدمين (الأدمن + الأطباء)
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hospital_id` INT NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `username` VARCHAR(80) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','doctor') NOT NULL DEFAULT 'doctor',
  `specialty` VARCHAR(100),
  `phone` VARCHAR(20),
  `email` VARCHAR(100),
  `avatar` VARCHAR(255),
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hospital_id`) REFERENCES `hospitals`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول المرضى
CREATE TABLE `patients` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `hospital_id` INT NOT NULL,
  `file_number` VARCHAR(50) UNIQUE,
  `full_name` VARCHAR(150) NOT NULL,
  `national_id` VARCHAR(30) UNIQUE,
  `dob` DATE,
  `gender` ENUM('male','female') NOT NULL,
  `blood_type` ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-','unknown') DEFAULT 'unknown',
  `phone` VARCHAR(20),
  `emergency_phone` VARCHAR(20),
  `address` TEXT,
  `allergies` TEXT,
  `chronic_diseases` TEXT,
  `notes` TEXT,
  `created_by` INT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`hospital_id`) REFERENCES `hospitals`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول الزيارات الطبية
CREATE TABLE `visits` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `visit_date` DATETIME NOT NULL,
  `chief_complaint` TEXT,
  `diagnosis` TEXT,
  `treatment_plan` TEXT,
  `notes` TEXT,
  `follow_up_date` DATE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول الوصفات الطبية
CREATE TABLE `prescriptions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `visit_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `medication_name` VARCHAR(200) NOT NULL,
  `dosage` VARCHAR(100),
  `frequency` VARCHAR(100),
  `duration` VARCHAR(100),
  `instructions` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`visit_id`) REFERENCES `visits`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول نتائج التحاليل
CREATE TABLE `lab_results` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `visit_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `test_name` VARCHAR(200) NOT NULL,
  `result_value` TEXT,
  `normal_range` VARCHAR(100),
  `result_date` DATE,
  `notes` TEXT,
  `file_attachment` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`visit_id`) REFERENCES `visits`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول نتائج الأشعة
CREATE TABLE `radiology` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `visit_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `type` VARCHAR(100),
  `body_part` VARCHAR(100),
  `result` TEXT,
  `image_file` VARCHAR(255),
  `result_date` DATE,
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`visit_id`) REFERENCES `visits`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول سجل النشاطات
CREATE TABLE `activity_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT,
  `action` VARCHAR(200),
  `details` TEXT,
  `ip_address` VARCHAR(45),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- بيانات افتراضية للتجربة
-- =============================================

INSERT INTO `hospitals` (`name`, `address`, `phone`, `email`) VALUES
('مستشفى الجمهورية العام', 'بنغازي - شارع الجمهورية', '0913000001', 'info@hospital.ly');

-- كلمة مرور الأدمن: Admin@1234
-- كلمة مرور الدكتور: Doctor@1234
INSERT INTO `users` (`hospital_id`, `full_name`, `username`, `password`, `role`, `specialty`, `phone`) VALUES
(1, 'مدير النظام', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, '0913000002'),
(1, 'د. أحمد محمد الفيتوري', 'dr.ahmed', '$2y$10$TKh8H1.PkJZit0oX0DrEoOdNPOmfSQ0E9Pb1Ac5SgXfPqLOtRD8C2', 'doctor', 'طب عام', '0913000003'),
(1, 'د. سالم علي الزوي', 'dr.salem', '$2y$10$TKh8H1.PkJZit0oX0DrEoOdNPOmfSQ0E9Pb1Ac5SgXfPqLOtRD8C2', 'doctor', 'طب باطني', '0913000004');

-- بيانات مرضى تجريبية
INSERT INTO `patients` (`hospital_id`, `file_number`, `full_name`, `national_id`, `dob`, `gender`, `blood_type`, `phone`, `address`, `chronic_diseases`, `created_by`) VALUES
(1, 'BEN-2024-001', 'محمد عبدالله الورفلي', '112233445566', '1975-03-15', 'male', 'O+', '0912345678', 'بنغازي - قاريونس', 'ضغط دم مرتفع، سكري', 2),
(1, 'BEN-2024-002', 'فاطمة علي الدرسي', '998877665544', '1990-07-22', 'female', 'A+', '0923456789', 'بنغازي - الصابري', NULL, 2);
