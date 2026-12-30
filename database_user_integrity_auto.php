<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Safe, non-destructive, idempotent auto-migrator for customerlist timestamps
 * and temp_customer_signup lookup index.
 *
 * Does NOT delete rows, modify user roles, or alter existing customer data.
 */
if (!function_exists('acquimer_ensure_user_integrity_schema')) {
    function acquimer_ensure_user_integrity_schema($db)
    {
        static $checked = false;
        if ($checked || !$db) {
            return;
        }
        $checked = true;

        if ($db->table_exists('customerlist')) {
            // Remove ON UPDATE current_timestamp() from created_at so profile edits
            // never overwrite original registration timestamps.
            $col = $db->query("SHOW COLUMNS FROM `customerlist` LIKE 'created_at'")->row_array();
            if (!empty($col['Extra']) && stripos((string)$col['Extra'], 'on update') !== false) {
                $db->query("ALTER TABLE `customerlist` MODIFY COLUMN `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
            }

            // Replace invalid zero-date default on updated_at with NULL default.
            $ucol = $db->query("SHOW COLUMNS FROM `customerlist` LIKE 'updated_at'")->row_array();
            if (!empty($ucol) && (string)($ucol['Default'] ?? '') === '0000-00-00 00:00:00') {
                $db->query("ALTER TABLE `customerlist` MODIFY COLUMN `updated_at` DATETIME NULL DEFAULT NULL");
            }
        }

        if ($db->table_exists('temp_customer_signup')) {
            $idx = $db->query("SHOW INDEX FROM `temp_customer_signup` WHERE Key_name = 'idx_temp_signup_email'")->row_array();
            if (empty($idx)) {
                $db->query("ALTER TABLE `temp_customer_signup` ADD INDEX `idx_temp_signup_email` (`email`)");
            }
        }
    }
}
