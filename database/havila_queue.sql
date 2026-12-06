CREATE DATABASE IF NOT EXISTS havila_queue CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE havila_queue;
CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('super_admin','staff') NOT NULL DEFAULT 'staff',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS settings (
 id TINYINT UNSIGNED PRIMARY KEY,
 queue_slots SMALLINT UNSIGNED NOT NULL DEFAULT 9,
 updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 updated_by BIGINT UNSIGNED NULL,
 CONSTRAINT fk_settings_user FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
INSERT IGNORE INTO settings(id,queue_slots) VALUES(1,9);
CREATE TABLE IF NOT EXISTS offices (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 office_name VARCHAR(100) NOT NULL,
 announcement_script VARCHAR(255) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL,
 CONSTRAINT fk_offices_creator FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS patient_visits (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 queue_number SMALLINT UNSIGNED NOT NULL,
 patient_name VARCHAR(150) NOT NULL,
 is_yakap TINYINT(1) NOT NULL DEFAULT 0,
 philhealth_number VARCHAR(50) NULL,
 status ENUM('active','completed') NOT NULL DEFAULT 'active',
 time_in DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 time_out DATETIME NULL,
 created_by BIGINT UNSIGNED NULL,
 active_queue_number SMALLINT UNSIGNED GENERATED ALWAYS AS (CASE WHEN status='active' THEN queue_number ELSE NULL END) STORED,
 UNIQUE KEY uq_active_queue_number(active_queue_number),
 KEY idx_visit_time_in(time_in),
 KEY idx_visit_patient_name(patient_name),
 KEY idx_visit_yakap_time(is_yakap,time_in),
 CONSTRAINT fk_visits_creator FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS visit_offices (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 visit_id BIGINT UNSIGNED NOT NULL,
 office_id BIGINT UNSIGNED NULL,
 office_name_snapshot VARCHAR(100) NOT NULL,
 script_snapshot VARCHAR(255) NOT NULL,
 assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_visit_offices_visit FOREIGN KEY(visit_id) REFERENCES patient_visits(id),
 CONSTRAINT fk_visit_offices_office FOREIGN KEY(office_id) REFERENCES offices(id) ON DELETE SET NULL,
 KEY idx_visit_offices_visit(visit_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS announcements (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 visit_id BIGINT UNSIGNED NOT NULL,
 visit_office_id BIGINT UNSIGNED NOT NULL,
 identification_mode ENUM('name','number','both') NOT NULL,
 repeat_count SMALLINT UNSIGNED NOT NULL DEFAULT 2,
 spoken_text VARCHAR(500) NOT NULL,
 announced_by BIGINT UNSIGNED NULL,
 announced_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_announcements_visit FOREIGN KEY(visit_id) REFERENCES patient_visits(id),
 CONSTRAINT fk_announcements_visit_office FOREIGN KEY(visit_office_id) REFERENCES visit_offices(id),
 CONSTRAINT fk_announcements_user FOREIGN KEY(announced_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT chk_repeat_count CHECK(repeat_count BETWEEN 1 AND 10),
 KEY idx_announcements_time(announced_at)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS activity_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 user_name_snapshot VARCHAR(100) NOT NULL,
 action_name VARCHAR(80) NOT NULL,
 description TEXT NOT NULL,
 entity_type VARCHAR(60) NULL,
 entity_id BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_activity_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
 KEY idx_activity_time(created_at),
 KEY idx_activity_user_time(user_id,created_at)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS backup_history (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 file_name VARCHAR(255) NOT NULL,
 operation ENUM('export','import') NOT NULL,
 performed_by BIGINT UNSIGNED NULL,
 performed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 status ENUM('success','failed') NOT NULL,
 details TEXT NULL,
 CONSTRAINT fk_backup_user FOREIGN KEY(performed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
