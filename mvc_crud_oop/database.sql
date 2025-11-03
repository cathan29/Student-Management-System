-- MariaDB dump for student_mgmt
CREATE DATABASE IF NOT EXISTS `student_mgmt` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `student_mgmt`;
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_id` VARCHAR(50) UNIQUE,
  `fullname` VARCHAR(255),
  `phone` VARCHAR(50),
  `course_code` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `students` (`student_id`,`fullname`,`phone`,`course_code`,`created_at`) VALUES ('ABC-2025-001','Juan Dela Cruz','09171234567','BSIT','2025-11-03 03:14:10');
INSERT INTO `students` (`student_id`,`fullname`,`phone`,`course_code`,`created_at`) VALUES ('DEF-2025-002','Maria Clara','09181234567','BSCS','2025-11-03 03:14:10');
INSERT INTO `students` (`student_id`,`fullname`,`phone`,`course_code`,`created_at`) VALUES ('GHI-2025-003','Pedro Penduko','09191234567','BSIS','2025-11-03 03:14:10');
INSERT INTO `students` (`student_id`,`fullname`,`phone`,`course_code`,`created_at`) VALUES ('JKL-2025-004','Jose Rizal','09991234567','BSIT','2025-11-03 03:14:10');
