<?php
/**
 * Migration: 2026_12_29_000002_phase6_integrity_and_indexes
 *
 * Schema-only integrity & index migration (compatible with MySQL 5.7+ / MariaDB 10.4):
 *  - Ensures customerlist.user_id is nullable and normalizes empty strings ('') to NULL.
 *  - Adds UNIQUE KEY uq_customerlist_user_id (user_id) if no duplicate non-null user_ids exist.
 *  - Adds idx_customerlist_email (email) and promotes to UNIQUE KEY uq_customerlist_email (email)
 *    once zero duplicate case-insensitive emails remain.
 *  - Creates customerlist_orphan_report table for non-destructive orphan tracking.
 */
return array(
    'up' => function (mysqli $db) {
        // 1. Ensure user_id allows NULL and normalize empty string '' -> NULL
        $col = $db->query("SHOW COLUMNS FROM `customerlist` LIKE 'user_id'")->fetch_assoc();
        if (!empty($col) && strtoupper((string)($col['Null'] ?? 'NO')) !== 'YES') {
            if (!$db->query("ALTER TABLE `customerlist` MODIFY COLUMN `user_id` VARCHAR(150) NULL DEFAULT NULL")) {
                return false;
            }
        }
        $db->query("UPDATE `customerlist` SET `user_id` = NULL WHERE TRIM(COALESCE(`user_id`, '')) = ''");

        // 2. Add UNIQUE index on customerlist.user_id if zero duplicates exist
        $dupUid = $db->query("SELECT COUNT(*) c FROM (SELECT TRIM(`user_id`) u FROM `customerlist` WHERE `user_id` IS NOT NULL AND TRIM(`user_id`) != '' GROUP BY u HAVING COUNT(*) > 1) t")->fetch_assoc();
        $hasUqUid = $db->query("SHOW INDEX FROM `customerlist` WHERE Key_name = 'uq_customerlist_user_id'");
        if ((int)($dupUid['c'] ?? 0) === 0 && $hasUqUid && $hasUqUid->num_rows === 0) {
            if (!$db->query("ALTER TABLE `customerlist` ADD UNIQUE KEY `uq_customerlist_user_id` (`user_id`)")) {
                return false;
            }
        }

        // 3. Check duplicate case-insensitive emails before adding UNIQUE index on email
        $dupEm = $db->query("SELECT COUNT(*) c FROM (SELECT LOWER(TRIM(`email`)) e FROM `customerlist` GROUP BY e HAVING COUNT(*) > 1 OR e = '' OR e IS NULL) t")->fetch_assoc();
        $hasUqEm = $db->query("SHOW INDEX FROM `customerlist` WHERE Key_name = 'uq_customerlist_email'");
        $hasIdxEm = $db->query("SHOW INDEX FROM `customerlist` WHERE Key_name = 'idx_customerlist_email'");
        if ((int)($dupEm['c'] ?? 0) === 0) {
            if ($hasUqEm && $hasUqEm->num_rows === 0) {
                if (!$db->query("ALTER TABLE `customerlist` ADD UNIQUE KEY `uq_customerlist_email` (`email`)")) {
                    return false;
                }
            }
        } else {
            // Keep non-unique index for fast lookups until Admin merges the flagged duplicate emails
            if ($hasIdxEm && $hasIdxEm->num_rows === 0) {
                if (!$db->query("ALTER TABLE `customerlist` ADD INDEX `idx_customerlist_email` (`email`)")) {
                    return false;
                }
            }
        }

        // 4. Create non-destructive orphan report table
        $orphanSql = "
        CREATE TABLE IF NOT EXISTS `customerlist_orphan_report` (
          `id` INT(11) NOT NULL AUTO_INCREMENT,
          `source_table` VARCHAR(64) NOT NULL,
          `record_id` INT(11) NOT NULL,
          `missing_user_id` INT(11) NOT NULL,
          `details` VARCHAR(255) NOT NULL DEFAULT '',
          `recommended_action` VARCHAR(255) NOT NULL DEFAULT '',
          `review_status` ENUM('pending','resolved','ignored') NOT NULL DEFAULT 'pending',
          `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `uq_orphan_src_rec` (`source_table`, `record_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        if (!$db->query($orphanSql)) {
            return false;
        }

        return true;
    },

    'down' => function (mysqli $db) {
        $hasUqUid = $db->query("SHOW INDEX FROM `customerlist` WHERE Key_name = 'uq_customerlist_user_id'");
        if ($hasUqUid && $hasUqUid->num_rows > 0) {
            $db->query("ALTER TABLE `customerlist` DROP INDEX `uq_customerlist_user_id`");
        }
        $hasUqEm = $db->query("SHOW INDEX FROM `customerlist` WHERE Key_name = 'uq_customerlist_email'");
        if ($hasUqEm && $hasUqEm->num_rows > 0) {
            $db->query("ALTER TABLE `customerlist` DROP INDEX `uq_customerlist_email`");
        }
        $hasIdxEm = $db->query("SHOW INDEX FROM `customerlist` WHERE Key_name = 'idx_customerlist_email'");
        if ($hasIdxEm && $hasIdxEm->num_rows > 0) {
            $db->query("ALTER TABLE `customerlist` DROP INDEX `idx_customerlist_email`");
        }
        $db->query("DROP TABLE IF EXISTS `customerlist_orphan_report`");
        return true;
    },
);
