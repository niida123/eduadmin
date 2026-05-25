\-- ============================================================
--  EduAdmin Student Management System — SQL Schema
--  Compatible with MySQL 8.0+ / MariaDB 10.5+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `eduadmin_db`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `eduadmin_db`;

-- ── Users (admin accounts) ──────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name`              VARCHAR(255)    NOT NULL,
    `email`             VARCHAR(255)    NOT NULL UNIQUE,
    `email_verified_at` TIMESTAMP       NULL DEFAULT NULL,
    `password`          VARCHAR(255)    NOT NULL,
    `remember_token`    VARCHAR(100)    NULL DEFAULT NULL,
    `created_at`        TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`        TIMESTAMP       NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Sessions ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `sessions` (
    `id`            VARCHAR(255)    NOT NULL PRIMARY KEY,
    `user_id`       BIGINT UNSIGNED NULL,
    `ip_address`    VARCHAR(45)     NULL,
    `user_agent`    TEXT            NULL,
    `payload`       LONGTEXT        NOT NULL,
    `last_activity` INT             NOT NULL,
    INDEX sessions_user_id_index (`user_id`),
    INDEX sessions_last_activity_index (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Password Reset Tokens ───────────────────────────────────
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email`      VARCHAR(255) NOT NULL PRIMARY KEY,
    `token`      VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP    NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Students ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `students` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `student_id`    VARCHAR(255)    NOT NULL UNIQUE COMMENT 'Format: STU-YYYY-NNNN',
    `full_name`     VARCHAR(255)    NOT NULL,
    `gender`        ENUM('male','female','other') NOT NULL,
    `date_of_birth` DATE            NOT NULL,
    `address`       TEXT            NOT NULL,
    `phone_number`  VARCHAR(20)     NOT NULL,
    `email`         VARCHAR(255)    NOT NULL UNIQUE,
    `admission_date`DATE            NOT NULL,
    `status`        ENUM('active','inactive','graduated','suspended') NOT NULL DEFAULT 'active',
    `profile_photo` VARCHAR(255)    NULL DEFAULT NULL COMMENT 'Relative path under storage/app/public',
    `created_at`    TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`    TIMESTAMP       NULL DEFAULT NULL,
    INDEX students_gender_index      (`gender`),
    INDEX students_status_index      (`status`),
    INDEX students_admission_index   (`admission_date`),
    INDEX students_full_name_index   (`full_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Default Admin User (password = "password") ──────────────
INSERT INTO `users` (`name`, `email`, `password`, `created_at`, `updated_at`) VALUES
('Admin User', 'admin@school.com',
 '$2y$12$szauIxAhRVzrFWl/QHiQ/.FY9ycgMMvJtIrYGJJJz7mKNjcPsq5fK',
 NOW(), NOW());

-- ============================================================
--  Sample Students Data
-- ============================================================
INSERT INTO `students`
    (`student_id`,`full_name`,`gender`,`date_of_birth`,`address`,`phone_number`,`email`,`admission_date`,`status`,`created_at`,`updated_at`)
VALUES
('STU-2024-0001','Emma Johnson','female','2002-03-15','123 Maple Street, Springfield, IL 62701','+1 (555) 234-5678','emma.johnson@student.edu','2021-09-01','active',NOW(),NOW()),
('STU-2024-0002','Liam Williams','male','2001-07-22','456 Oak Avenue, Portland, OR 97201','+1 (555) 345-6789','liam.williams@student.edu','2020-09-01','active',NOW(),NOW()),
('STU-2024-0003','Olivia Brown','female','2003-11-08','789 Pine Road, Austin, TX 78701','+1 (555) 456-7890','olivia.brown@student.edu','2022-09-01','active',NOW(),NOW()),
('STU-2024-0004','Noah Davis','male','2002-05-30','321 Elm Street, Seattle, WA 98101','+1 (555) 567-8901','noah.davis@student.edu','2021-09-01','inactive',NOW(),NOW()),
('STU-2024-0005','Ava Martinez','female','2001-01-14','654 Cedar Blvd, Miami, FL 33101','+1 (555) 678-9012','ava.martinez@student.edu','2019-09-01','graduated',NOW(),NOW()),
('STU-2024-0006','Elijah Wilson','male','2003-09-19','987 Birch Lane, Denver, CO 80201','+1 (555) 789-0123','elijah.wilson@student.edu','2022-09-01','active',NOW(),NOW()),
('STU-2024-0007','Sophia Anderson','female','2002-12-25','147 Walnut Drive, Chicago, IL 60601','+1 (555) 890-1234','sophia.anderson@student.edu','2021-09-01','active',NOW(),NOW()),
('STU-2024-0008','James Taylor','male','2001-04-07','258 Chestnut Way, Boston, MA 02101','+1 (555) 901-2345','james.taylor@student.edu','2020-09-01','suspended',NOW(),NOW()),
('STU-2024-0009','Isabella Thomas','female','2004-06-18','369 Spruce Court, Phoenix, AZ 85001','+1 (555) 012-3456','isabella.thomas@student.edu','2023-09-01','active',NOW(),NOW()),
('STU-2024-0010','Benjamin Jackson','male','2003-02-11','741 Aspen Circle, Nashville, TN 37201','+1 (555) 123-4567','benjamin.jackson@student.edu','2022-09-01','active',NOW(),NOW()),
('STU-2024-0011','Mia White','female','2002-08-03','852 Poplar Place, Atlanta, GA 30301','+1 (555) 234-5678','mia.white@student.edu','2021-09-01','active',NOW(),NOW()),
('STU-2024-0012','Lucas Harris','male','2001-10-27','963 Willow Walk, San Diego, CA 92101','+1 (555) 345-6789','lucas.harris@student.edu','2019-09-01','graduated',NOW(),NOW()),
('STU-2024-0013','Charlotte Martin','female','2003-03-09','174 Magnolia Blvd, Houston, TX 77001','+1 (555) 456-7890','charlotte.martin@student.edu','2022-09-01','active',NOW(),NOW()),
('STU-2024-0014','Henry Thompson','male','2004-07-31','285 Dogwood Ave, Las Vegas, NV 89101','+1 (555) 567-8901','henry.thompson@student.edu','2023-09-01','active',NOW(),NOW()),
('STU-2024-0015','Amelia Garcia','female','2002-01-20','396 Sycamore Rd, Minneapolis, MN 55401','+1 (555) 678-9012','amelia.garcia@student.edu','2021-09-01','inactive',NOW(),NOW());
