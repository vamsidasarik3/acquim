<?php
/**
 * Migration: 2026_12_29_000006_bid_history
 *
 * Reversible migration creating bid_history table to track full chronological
 * negotiation history (bids, counter offers, accepts, rejects) for both Buyer and Seller.
 */
return array(
    'up' => function (mysqli $db) {
        $sql = "CREATE TABLE IF NOT EXISTS `bid_history` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `bid_id` INT(11) NOT NULL,
            `deal_id` INT(11) NOT NULL,
            `actor_role` VARCHAR(20) NOT NULL,
            `actor_id` INT(11) NOT NULL,
            `event_type` VARCHAR(40) NOT NULL,
            `amount` VARCHAR(100) NULL DEFAULT NULL,
            `note` VARCHAR(500) NULL DEFAULT NULL,
            `created_at` DATETIME NOT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_bid_history_bid` (`bid_id`, `id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if (!$db->query($sql)) {
            return false;
        }

        // Backfill existing deals_interest rows only if bid_history is empty
        $cnt = (int)$db->query("SELECT COUNT(*) AS c FROM `bid_history`")->fetch_assoc()['c'];
        if ($cnt === 0) {
            $db->query("INSERT INTO `bid_history` (`bid_id`, `deal_id`, `actor_role`, `actor_id`, `event_type`, `amount`, `note`, `created_at`)
                SELECT `id`, `deal_id`, 'buyer', `user_id`, 'bid_submitted', `comment`, NULL,
                       COALESCE(NULLIF(CONCAT(`created_date`, ' 00:00:00'), '0000-00-00 00:00:00'), UTC_TIMESTAMP())
                FROM `deals_interest`");
            $db->query("INSERT INTO `bid_history` (`bid_id`, `deal_id`, `actor_role`, `actor_id`, `event_type`, `amount`, `note`, `created_at`)
                SELECT `id`, `deal_id`, 'seller', `seller_id`, 'counter_offered', `counter_amount`, `counter_note`,
                       COALESCE(`counter_updated_at`, UTC_TIMESTAMP())
                FROM `deals_interest`
                WHERE `counter_amount` IS NOT NULL AND `counter_amount` != ''");
        }
        return true;
    },
    'down' => function (mysqli $db) {
        return (bool)$db->query("DROP TABLE IF EXISTS `bid_history`");
    },
);
