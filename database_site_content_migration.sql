-- =============================================================================
-- AcquiMerge Reusable Site Content Table Migration
-- Single structured table for Home Page, Contact Us, and Footer CMS content.
-- Safe & idempotent: can be run multiple times without errors or data loss.
-- Database: `aqua` (or your LIVE database name)
-- =============================================================================

CREATE TABLE IF NOT EXISTS `site_content` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `page_key` VARCHAR(50) NOT NULL COMMENT 'home | contact | global',
  `section_key` VARCHAR(80) NOT NULL COMMENT 'e.g. hero, search, stats, referral, faqs',
  `content_json` LONGTEXT NOT NULL COMMENT 'Structured JSON payload for the section',
  `updated_by` INT(11) NULL DEFAULT NULL COMMENT 'admin.id',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_page_section` (`page_key`, `section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Note: Default Home Page sections are auto-seeded idempotently via
-- `database_site_content_auto.php` using `INSERT IGNORE` so edited records
-- are never overwritten.

-- DOWN (manual rollback only - uncomment if you ever need to revert)
-- DROP TABLE IF EXISTS `site_content`;
