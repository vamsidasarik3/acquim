-- =============================================================================
-- AcquiMerge Category & Subcategory Migration
-- Adds nullable `subcategory_id` + index to `oppounity` and `business`
-- Safe & idempotent: can be run multiple times without errors or data loss.
-- Database: `aqua` (or your LIVE database name)
-- =============================================================================

-- UP: oppounity.subcategory_id
SET @col_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'oppounity'
    AND COLUMN_NAME = 'subcategory_id'
);
SET @sql := IF(
  @col_exists = 0,
  'ALTER TABLE `oppounity` ADD COLUMN `subcategory_id` INT(11) NULL DEFAULT NULL AFTER `category`',
  'SELECT ''oppounity.subcategory_id already exists'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- UP: oppounity index
SET @idx_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'oppounity'
    AND INDEX_NAME = 'idx_oppounity_subcategory_id'
);
SET @sql := IF(
  @idx_exists = 0,
  'ALTER TABLE `oppounity` ADD INDEX `idx_oppounity_subcategory_id` (`subcategory_id`)',
  'SELECT ''idx_oppounity_subcategory_id already exists'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- UP: business.subcategory_id
SET @col_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'business'
    AND COLUMN_NAME = 'subcategory_id'
);
SET @sql := IF(
  @col_exists = 0,
  'ALTER TABLE `business` ADD COLUMN `subcategory_id` INT(11) NULL DEFAULT NULL AFTER `category`',
  'SELECT ''business.subcategory_id already exists'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- UP: business index
SET @idx_exists := (
  SELECT COUNT(*)
  FROM INFORMATION_SCHEMA.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'business'
    AND INDEX_NAME = 'idx_business_subcategory_id'
);
SET @sql := IF(
  @idx_exists = 0,
  'ALTER TABLE `business` ADD INDEX `idx_business_subcategory_id` (`subcategory_id`)',
  'SELECT ''idx_business_subcategory_id already exists'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =============================================================================
-- DOWN (manual rollback only - uncomment if you ever need to revert)
-- =============================================================================
-- ALTER TABLE `oppounity` DROP INDEX `idx_oppounity_subcategory_id`, DROP COLUMN `subcategory_id`;
-- ALTER TABLE `business` DROP INDEX `idx_business_subcategory_id`, DROP COLUMN `subcategory_id`;
