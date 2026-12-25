<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Idempotent auto-migration helper for the reusable `site_content` CMS table.
 * Creates the table (if missing) and seeds default Home Page sections using
 * INSERT IGNORE so administrator edits are never overwritten.
 *
 * Uses a per-database sentinel file in sys_get_temp_dir() so subsequent
 * requests incur zero DB overhead.
 */
if (!function_exists('acquimer_ensure_site_content_schema')) {
    function acquimer_ensure_site_content_schema($db)
    {
        if (!is_object($db)) {
            return false;
        }

        $db_key = md5(
            (string)($db->hostname ?? '') . '|' .
            (string)($db->database ?? '') . '|site_content_v2'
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
            $create_sql = "
                CREATE TABLE IF NOT EXISTS `site_content` (
                  `id` INT(11) NOT NULL AUTO_INCREMENT,
                  `page_key` VARCHAR(50) NOT NULL COMMENT 'home | contact | global',
                  `section_key` VARCHAR(80) NOT NULL COMMENT 'e.g. hero, search, stats, referral, faqs',
                  `content_json` LONGTEXT NOT NULL COMMENT 'Structured JSON payload for the section',
                  `updated_by` INT(11) NULL DEFAULT NULL COMMENT 'admin.id',
                  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uq_page_section` (`page_key`, `section_key`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ";
            if (!$db->query($create_sql)) {
                $all_ok = false;
                log_message('error', 'Auto-migration failed creating site_content: ' . json_encode($db->error()));
            } else {
                $defaults_file = __DIR__ . '/site_content_defaults.php';
                if (is_file($defaults_file)) {
                    require_once $defaults_file;
                    if (function_exists('am_sc_home_defaults')) {
                        $defaults = am_sc_home_defaults();
                        foreach ($defaults as $section_key => $payload) {
                            $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                            $ok = $db->query(
                                "INSERT IGNORE INTO `site_content` (`page_key`, `section_key`, `content_json`) VALUES (?, ?, ?)",
                                array('home', $section_key, $json)
                            );
                            if (!$ok) {
                                $all_ok = false;
                                log_message('error', "Auto-seed failed for home/{$section_key}: " . json_encode($db->error()));
                            }
                        }
                    }
                    if (function_exists('am_sc_contact_defaults')) {
                        $cdefaults = am_sc_contact_defaults();
                        foreach ($cdefaults as $section_key => $payload) {
                            $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                            $ok = $db->query(
                                "INSERT IGNORE INTO `site_content` (`page_key`, `section_key`, `content_json`) VALUES (?, ?, ?)",
                                array('contact', $section_key, $json)
                            );
                            if (!$ok) {
                                $all_ok = false;
                                log_message('error', "Auto-seed failed for contact/{$section_key}: " . json_encode($db->error()));
                            }
                        }
                    }
                }
            }

            if ($all_ok) {
                @file_put_contents($sentinel, date('c') . "\n");
            }
        } catch (Exception $e) {
            $all_ok = false;
            log_message('error', 'Auto-migration exception (site_content): ' . $e->getMessage());
        } finally {
            $db->db_debug = $prev_debug;
        }

        return $all_ok;
    }
}
