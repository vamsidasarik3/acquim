<?php
/**
 * Migration: 2026_12_29_000005_bid_to_deal_workflow
 *
 * Adds non-destructive, reversible bid-to-deal workflow columns to deals_interest
 * so Deal IDs are only generated after document verification and Deal creation.
 * Preserves all existing rows and integer status/accept_status values.
 */
return array(
    'up' => function (mysqli $db) {
        $cols = array(
            'workflow_stage'     => "VARCHAR(40) NULL DEFAULT NULL AFTER counter_updated_at",
            'seller_docs_status' => "TINYINT(1) NOT NULL DEFAULT 0 AFTER workflow_stage",
            'buyer_docs_status'  => "TINYINT(1) NOT NULL DEFAULT 0 AFTER seller_docs_status",
            'deal_code'          => "VARCHAR(32) NULL DEFAULT NULL AFTER buyer_docs_status",
            'deal_created_at'    => "DATETIME NULL DEFAULT NULL AFTER deal_code",
        );

        foreach ($cols as $name => $ddl) {
            $res = $db->query("SHOW COLUMNS FROM `deals_interest` LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows === 0) {
                if (!$db->query("ALTER TABLE `deals_interest` ADD COLUMN `$name` $ddl")) {
                    return false;
                }
            }
        }

        // Backfill workflow_stage on existing rows only where NULL (non-destructive)
        $db->query("UPDATE `deals_interest` SET `workflow_stage` = 'counter_offered' WHERE `workflow_stage` IS NULL AND `status` = 2 AND `counter_amount` IS NOT NULL AND `counter_amount` != ''");
        $db->query("UPDATE `deals_interest` SET `workflow_stage` = 'rejected' WHERE `workflow_stage` IS NULL AND `status` = 2");
        $db->query("UPDATE `deals_interest` SET `workflow_stage` = 'completed' WHERE `workflow_stage` IS NULL AND `status` = 3");
        $db->query("UPDATE `deals_interest` SET `workflow_stage` = 'bid_accepted' WHERE `workflow_stage` IS NULL AND `accept_status` = 1");
        $db->query("UPDATE `deals_interest` SET `workflow_stage` = 'pending_review' WHERE `workflow_stage` IS NULL");

        $idx = $db->query("SHOW INDEX FROM `deals_interest` WHERE Key_name = 'idx_deals_interest_deal_code'");
        if ($idx && $idx->num_rows === 0) {
            $db->query("ALTER TABLE `deals_interest` ADD UNIQUE INDEX `idx_deals_interest_deal_code` (`deal_code`)");
        }

        return true;
    },
    'down' => function (mysqli $db) {
        $idx = $db->query("SHOW INDEX FROM `deals_interest` WHERE Key_name = 'idx_deals_interest_deal_code'");
        if ($idx && $idx->num_rows > 0) {
            if (!$db->query("ALTER TABLE `deals_interest` DROP INDEX `idx_deals_interest_deal_code`")) {
                return false;
            }
        }
        foreach (array('deal_created_at', 'deal_code', 'buyer_docs_status', 'seller_docs_status', 'workflow_stage') as $name) {
            $res = $db->query("SHOW COLUMNS FROM `deals_interest` LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows > 0) {
                if (!$db->query("ALTER TABLE `deals_interest` DROP COLUMN `$name`")) {
                    return false;
                }
            }
        }
        return true;
    },
);
