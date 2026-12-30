<?php
/**
 * Migration: 2026_12_29_000001_user_integrity_and_indexes
 *
 * Non-destructive hardening:
 *  - Ensures customerlist.created_at does not auto-overwrite on profile updates.
 *  - Ensures customerlist.updated_at allows NULL instead of invalid zero-date default.
 *  - Adds index on temp_customer_signup(email) for fast OTP lookups.
 *  - Creates non-destructive customerlist_review_queue for manual Admin review of
 *    blank-type and duplicate-email rows (never modifies or deletes customer rows).
 */
return array(
    'up' => function (mysqli $db) {
        $c = $db->query("SHOW COLUMNS FROM `customerlist` LIKE 'created_at'")->fetch_assoc();
        if (!empty($c['Extra']) && stripos((string)$c['Extra'], 'on update') !== false) {
            if (!$db->query("ALTER TABLE `customerlist` MODIFY COLUMN `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP")) {
                return false;
            }
        }

        $u = $db->query("SHOW COLUMNS FROM `customerlist` LIKE 'updated_at'")->fetch_assoc();
        if (!empty($u) && (string)($u['Default'] ?? '') === '0000-00-00 00:00:00') {
            if (!$db->query("ALTER TABLE `customerlist` MODIFY COLUMN `updated_at` DATETIME NULL DEFAULT NULL")) {
                return false;
            }
        }

        $idx = $db->query("SHOW INDEX FROM `temp_customer_signup` WHERE Key_name = 'idx_temp_signup_email'");
        if ($idx && $idx->num_rows === 0) {
            if (!$db->query("ALTER TABLE `temp_customer_signup` ADD INDEX `idx_temp_signup_email` (`email`)")) {
                return false;
            }
        }

        $qSql = "
        CREATE TABLE IF NOT EXISTS `customerlist_review_queue` (
          `id` INT(11) NOT NULL AUTO_INCREMENT,
          `customer_id` INT(11) NOT NULL,
          `issue_code` VARCHAR(50) NOT NULL,
          `details` VARCHAR(255) NOT NULL,
          `review_status` ENUM('pending','resolved','ignored') NOT NULL DEFAULT 'pending',
          `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uq_review_cust_issue` (`customer_id`, `issue_code`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        if (!$db->query($qSql)) {
            return false;
        }

        // Flag blank/invalid type rows for Admin review (non-destructive)
        $db->query("
            INSERT IGNORE INTO `customerlist_review_queue` (`customer_id`, `issue_code`, `details`)
            SELECT `id`, 'BLANK_OR_INVALID_TYPE', CONCAT('Current type=', COALESCE(`type`, 'NULL'), ', email=', COALESCE(`email`, ''))
            FROM `customerlist`
            WHERE `type` IS NULL OR LOWER(TRIM(`type`)) NOT IN ('buyer', 'seller')
        ");

        // Flag duplicate email rows for Admin review (non-destructive)
        $db->query("
            INSERT IGNORE INTO `customerlist_review_queue` (`customer_id`, `issue_code`, `details`)
            SELECT c.`id`, 'DUPLICATE_EMAIL', CONCAT('Duplicate email=', LOWER(TRIM(c.`email`)))
            FROM `customerlist` c
            INNER JOIN (
                SELECT LOWER(TRIM(`email`)) AS em
                FROM `customerlist`
                WHERE TRIM(`email`) != ''
                GROUP BY em
                HAVING COUNT(*) > 1
            ) d ON d.em = LOWER(TRIM(c.`email`))
        ");

        return true;
    },

    'down' => function (mysqli $db) {
        $db->query("DROP TABLE IF EXISTS `customerlist_review_queue`");
        return true;
    },
);
