<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Idempotent auto-migration helper for Category & Subcategory schema changes.
 *
 * Automatically ensures `oppounity.subcategory_id` and `business.subcategory_id`
 * (plus their indexes) exist on the connected database when new code is deployed
 * via `git pull`, without requiring manual phpMyAdmin intervention.
 *
 * Uses a per-database sentinel file in the system temp directory so subsequent
 * requests incur zero database queries.
 */
if (!function_exists('acquimer_ensure_category_subcategory_schema')) {
    function acquimer_ensure_category_subcategory_schema($db)
    {
        if (!is_object($db)) {
            return false;
        }

        $db_key = md5(
            (string)($db->hostname ?? '') . '|' .
            (string)($db->database ?? '') . '|cat_subcat_v1'
        );
        $sentinel = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . 'acquimer_schema_' . $db_key . '.ok';

        if (@is_file($sentinel)) {
            return true;
        }

        $prev_debug = isset($db->db_debug) ? $db->db_debug : false;
        $db->db_debug = false;
        $all_ok = true;

        try {
            $targets = array(
                'oppounity' => 'idx_oppounity_subcategory_id',
                'business'  => 'idx_business_subcategory_id',
            );

            foreach ($targets as $table => $index_name) {
                $tbl_q = $db->query("SHOW TABLES LIKE '" . $db->escape_str($table) . "'");
                if (!$tbl_q || $tbl_q->num_rows() === 0) {
                    continue;
                }

                $col_q = $db->query("SHOW COLUMNS FROM `{$table}` LIKE 'subcategory_id'");
                if ($col_q && $col_q->num_rows() === 0) {
                    $altered = $db->query(
                        "ALTER TABLE `{$table}` ADD COLUMN `subcategory_id` INT(11) NULL DEFAULT NULL AFTER `category`"
                    );
                    if (!$altered) {
                        $err = $db->error();
                        $code = isset($err['code']) ? (int)$err['code'] : 0;
                        // 1060 = Duplicate column name (safe race condition)
                        if ($code !== 1060) {
                            $all_ok = false;
                            log_message('error', "Auto-migration failed adding {$table}.subcategory_id: " . json_encode($err));
                        }
                    }
                }

                $idx_q = $db->query(
                    "SHOW INDEX FROM `{$table}` WHERE Key_name = '" . $db->escape_str($index_name) . "'"
                );
                if ($idx_q && $idx_q->num_rows() === 0) {
                    $indexed = $db->query(
                        "ALTER TABLE `{$table}` ADD INDEX `{$index_name}` (`subcategory_id`)"
                    );
                    if (!$indexed) {
                        $err = $db->error();
                        $code = isset($err['code']) ? (int)$err['code'] : 0;
                        // 1061 = Duplicate key name (safe race condition)
                        if ($code !== 1061) {
                            $all_ok = false;
                            log_message('error', "Auto-migration failed adding {$index_name}: " . json_encode($err));
                        }
                    }
                }
            }

            if ($all_ok) {
                @file_put_contents($sentinel, date('c') . "\n");
            }
        } catch (Exception $e) {
            $all_ok = false;
            log_message('error', 'Auto-migration exception (cat/subcat): ' . $e->getMessage());
        } finally {
            $db->db_debug = $prev_debug;
        }

        return $all_ok;
    }
}
