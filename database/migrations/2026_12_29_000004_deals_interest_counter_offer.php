<?php
/**
 * Reversible migration: add counter-offer columns to deals_interest.
 */
return [
    'up' => function (mysqli $db) {
        $cols = [
            'counter_amount'     => "VARCHAR(100) NULL DEFAULT NULL AFTER accept_status",
            'counter_note'       => "VARCHAR(500) NULL DEFAULT NULL AFTER counter_amount",
            'counter_updated_at' => "DATETIME NULL DEFAULT NULL AFTER counter_note",
        ];
        foreach ($cols as $name => $ddl) {
            $res = $db->query("SHOW COLUMNS FROM deals_interest LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows === 0) {
                if (!$db->query("ALTER TABLE deals_interest ADD COLUMN `$name` $ddl")) {
                    return false;
                }
            }
        }
        return true;
    },
    'down' => function (mysqli $db) {
        foreach (['counter_updated_at', 'counter_note', 'counter_amount'] as $name) {
            $res = $db->query("SHOW COLUMNS FROM deals_interest LIKE '" . $db->real_escape_string($name) . "'");
            if ($res && $res->num_rows > 0) {
                if (!$db->query("ALTER TABLE deals_interest DROP COLUMN `$name`")) {
                    return false;
                }
            }
        }
        return true;
    },
];
