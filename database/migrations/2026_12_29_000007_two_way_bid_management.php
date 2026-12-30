<?php
/**
 * Migration: 2026_12_29_000007_two_way_bid_management
 *
 * Reversible migration adding immutable audit fields to bid_history
 * and optimistic concurrency/last_offer_by tracking to deals_interest.
 */
return array(
    'up' => function (mysqli $db) {
        $bh_cols = array(
            'prev_status' => "VARCHAR(40) NULL DEFAULT NULL AFTER event_type",
            'new_status'  => "VARCHAR(40) NULL DEFAULT NULL AFTER prev_status",
            'prev_amount' => "VARCHAR(100) NULL DEFAULT NULL AFTER new_status",
        );
        foreach ($bh_cols as $name => $ddl) {
            $res = $db->query("SHOW COLUMNS FROM `bid_history` LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows === 0) {
                if (!$db->query("ALTER TABLE `bid_history` ADD COLUMN `$name` $ddl")) {
                    return false;
                }
            }
        }

        $di_cols = array(
            'last_offer_by' => "VARCHAR(20) NULL DEFAULT NULL AFTER deal_created_at",
            'version'       => "INT(11) NOT NULL DEFAULT 1 AFTER last_offer_by",
            'updated_at'    => "DATETIME NULL DEFAULT NULL AFTER version",
        );
        foreach ($di_cols as $name => $ddl) {
            $res = $db->query("SHOW COLUMNS FROM `deals_interest` LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows === 0) {
                if (!$db->query("ALTER TABLE `deals_interest` ADD COLUMN `$name` $ddl")) {
                    return false;
                }
            }
        }
        return true;
    },
    'down' => function (mysqli $db) {
        foreach (array('updated_at', 'version', 'last_offer_by') as $name) {
            $res = $db->query("SHOW COLUMNS FROM `deals_interest` LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows > 0) {
                if (!$db->query("ALTER TABLE `deals_interest` DROP COLUMN `$name`")) {
                    return false;
                }
            }
        }
        foreach (array('prev_amount', 'new_status', 'prev_status') as $name) {
            $res = $db->query("SHOW COLUMNS FROM `bid_history` LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows > 0) {
                if (!$db->query("ALTER TABLE `bid_history` DROP COLUMN `$name`")) {
                    return false;
                }
            }
        }
        return true;
    },
);
