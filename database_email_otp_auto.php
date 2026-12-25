<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Idempotent auto-migration for centralized Email Settings & Registration OTP.
 * Ensures `temp_customer_signup` has `otp_hash`, `expires_at`, `attempts`, `last_sent_at`
 * and seeds `site_content` (`settings` / `email`) with initial SMTP defaults.
 */
if (!function_exists('acquimer_ensure_email_otp_schema')) {
    function acquimer_ensure_email_otp_schema($db)
    {
        if (!is_object($db)) {
            return false;
        }

        $db_key = md5(
            (string)($db->hostname ?? '') . '|' .
            (string)($db->database ?? '') . '|email_otp_v1'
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
            $tbl_q = $db->query("SHOW TABLES LIKE 'temp_customer_signup'");
            if ($tbl_q && $tbl_q->num_rows() > 0) {
                $cols = array(
                    'otp_hash'     => "ALTER TABLE `temp_customer_signup` ADD COLUMN `otp_hash` VARCHAR(255) NULL DEFAULT NULL AFTER `otp`",
                    'expires_at'   => "ALTER TABLE `temp_customer_signup` ADD COLUMN `expires_at` DATETIME NULL DEFAULT NULL AFTER `otp_hash`",
                    'attempts'     => "ALTER TABLE `temp_customer_signup` ADD COLUMN `attempts` INT(11) NOT NULL DEFAULT 0 AFTER `expires_at`",
                    'last_sent_at' => "ALTER TABLE `temp_customer_signup` ADD COLUMN `last_sent_at` DATETIME NULL DEFAULT NULL AFTER `attempts`",
                );
                foreach ($cols as $col => $sql) {
                    $cq = $db->query("SHOW COLUMNS FROM `temp_customer_signup` LIKE '" . $db->escape_str($col) . "'");
                    if ($cq && $cq->num_rows() === 0) {
                        if (!$db->query($sql)) {
                            $err = $db->error();
                            if ((int)($err['code'] ?? 0) !== 1060) {
                                $all_ok = false;
                                log_message('error', "Auto-migration failed adding temp_customer_signup.{$col}: " . json_encode($err));
                            }
                        }
                    }
                }
            }

            $sc_q = $db->query("SHOW TABLES LIKE 'site_content'");
            if ($sc_q && $sc_q->num_rows() > 0) {
                $default_email = json_encode(array(
                    'enabled'       => 1,
                    'smtp_host'     => 'mail.acquimer.com',
                    'smtp_port'     => 465,
                    'smtp_crypto'   => 'ssl',
                    'smtp_user'     => 'vamsi@acquimer.com',
                    'smtp_pass_enc' => '',
                    'from_name'     => 'AcquiMerge',
                    'from_email'    => 'vamsi@acquimer.com',
                ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

                $db->query(
                    "INSERT IGNORE INTO `site_content` (`page_key`, `section_key`, `content_json`) VALUES (?, ?, ?)",
                    array('settings', 'email', $default_email)
                );
            }

            if ($all_ok) {
                @file_put_contents($sentinel, date('c') . "\n");
            }
        } catch (Exception $e) {
            $all_ok = false;
            log_message('error', 'Auto-migration exception (email_otp): ' . $e->getMessage());
        } finally {
            $db->db_debug = $prev_debug;
        }

        return $all_ok;
    }
}
