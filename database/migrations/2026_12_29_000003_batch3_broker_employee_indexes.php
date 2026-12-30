<?php
/**
 * Migration: 2026_12_29_000003_batch3_broker_employee_indexes
 *
 * Reversible schema hardening for Broker & Employee assignments:
 *  - Preserves all existing records.
 *  - Normalizes blank/non-numeric oppounity.employee_id to '0' and converts to INT(11) NOT NULL DEFAULT 0.
 *  - Idempotently adds indexes on oppounity(broker_id), oppounity(employee_id),
 *    and broker_interest(broker_id, deal_id).
 */
return array(
    'up' => function (mysqli $db) {
        $db->query("UPDATE `oppounity` SET `employee_id` = '0' WHERE `employee_id` IS NULL OR TRIM(`employee_id`) = '' OR `employee_id` NOT REGEXP '^[0-9]+$'");

        $col = $db->query("SHOW COLUMNS FROM `oppounity` LIKE 'employee_id'")->fetch_assoc();
        if (!empty($col) && stripos((string)($col['Type'] ?? ''), 'int') === false) {
            if (!$db->query("ALTER TABLE `oppounity` MODIFY COLUMN `employee_id` INT(11) NOT NULL DEFAULT 0")) {
                return false;
            }
        }

        $idx1 = $db->query("SHOW INDEX FROM `oppounity` WHERE Key_name = 'idx_oppounity_broker_id'");
        if ($idx1 && $idx1->num_rows === 0) {
            if (!$db->query("ALTER TABLE `oppounity` ADD INDEX `idx_oppounity_broker_id` (`broker_id`)")) {
                return false;
            }
        }

        $idx2 = $db->query("SHOW INDEX FROM `oppounity` WHERE Key_name = 'idx_oppounity_employee_id'");
        if ($idx2 && $idx2->num_rows === 0) {
            if (!$db->query("ALTER TABLE `oppounity` ADD INDEX `idx_oppounity_employee_id` (`employee_id`)")) {
                return false;
            }
        }

        $idx3 = $db->query("SHOW INDEX FROM `broker_interest` WHERE Key_name = 'idx_broker_interest_broker_deal'");
        if ($idx3 && $idx3->num_rows === 0) {
            if (!$db->query("ALTER TABLE `broker_interest` ADD INDEX `idx_broker_interest_broker_deal` (`broker_id`, `deal_id`)")) {
                return false;
            }
        }

        return true;
    },

    'down' => function (mysqli $db) {
        $idx3 = $db->query("SHOW INDEX FROM `broker_interest` WHERE Key_name = 'idx_broker_interest_broker_deal'");
        if ($idx3 && $idx3->num_rows > 0) {
            $db->query("ALTER TABLE `broker_interest` DROP INDEX `idx_broker_interest_broker_deal`");
        }
        $idx2 = $db->query("SHOW INDEX FROM `oppounity` WHERE Key_name = 'idx_oppounity_employee_id'");
        if ($idx2 && $idx2->num_rows > 0) {
            $db->query("ALTER TABLE `oppounity` DROP INDEX `idx_oppounity_employee_id`");
        }
        $idx1 = $db->query("SHOW INDEX FROM `oppounity` WHERE Key_name = 'idx_oppounity_broker_id'");
        if ($idx1 && $idx1->num_rows > 0) {
            $db->query("ALTER TABLE `oppounity` DROP INDEX `idx_oppounity_broker_id`");
        }
        $db->query("ALTER TABLE `oppounity` MODIFY COLUMN `employee_id` VARCHAR(355) NOT NULL");
        return true;
    },
);
