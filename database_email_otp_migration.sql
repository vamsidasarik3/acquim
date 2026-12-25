-- =============================================================================
-- AcquiMerge Centralized Email Settings & Registration OTP Migration
-- 1. Adds otp_hash, expires_at, attempts, last_sent_at to `temp_customer_signup`
-- 2. Reuses `site_content` (`page_key='settings'`, `section_key='email'`)
-- Safe & idempotent: can be run multiple times without errors or data loss.
-- =============================================================================

-- UP: temp_customer_signup.otp_hash
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'temp_customer_signup' AND COLUMN_NAME = 'otp_hash');
SET @sql := IF(@c = 0, 'ALTER TABLE `temp_customer_signup` ADD COLUMN `otp_hash` VARCHAR(255) NULL DEFAULT NULL AFTER `otp`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- UP: temp_customer_signup.expires_at
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'temp_customer_signup' AND COLUMN_NAME = 'expires_at');
SET @sql := IF(@c = 0, 'ALTER TABLE `temp_customer_signup` ADD COLUMN `expires_at` DATETIME NULL DEFAULT NULL AFTER `otp_hash`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- UP: temp_customer_signup.attempts
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'temp_customer_signup' AND COLUMN_NAME = 'attempts');
SET @sql := IF(@c = 0, 'ALTER TABLE `temp_customer_signup` ADD COLUMN `attempts` INT(11) NOT NULL DEFAULT 0 AFTER `expires_at`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- UP: temp_customer_signup.last_sent_at
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'temp_customer_signup' AND COLUMN_NAME = 'last_sent_at');
SET @sql := IF(@c = 0, 'ALTER TABLE `temp_customer_signup` ADD COLUMN `last_sent_at` DATETIME NULL DEFAULT NULL AFTER `attempts`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- Seed initial centralized SMTP settings into `site_content` (if not already present)
INSERT IGNORE INTO `site_content` (`page_key`, `section_key`, `content_json`)
VALUES (
  'settings',
  'email',
  '{"enabled":1,"smtp_host":"mail.acquimer.com","smtp_port":465,"smtp_crypto":"ssl","smtp_user":"vamsi@acquimer.com","smtp_pass_enc":"","from_name":"AcquiMerge","from_email":"vamsi@acquimer.com"}'
);
