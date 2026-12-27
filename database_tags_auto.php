<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Idempotent auto-migrator for Proposal Tags tables (`tags`, `proposal_tags`).
 * Safe to invoke on every request; uses a static guard and schema checks.
 */
if (!function_exists('acquimer_ensure_tags_schema')) {
    function acquimer_ensure_tags_schema($db)
    {
        static $checked = false;
        if ($checked || !$db) {
            return;
        }
        $checked = true;

        $has_tags = $db->table_exists('tags');
        $has_pivot = $db->table_exists('proposal_tags');
        if ($has_tags && $has_pivot) {
            return;
        }

        if (!$has_tags) {
            $db->query("
                CREATE TABLE IF NOT EXISTS `tags` (
                  `id` INT(11) NOT NULL AUTO_INCREMENT,
                  `name` VARCHAR(100) NOT NULL,
                  `slug` VARCHAR(120) NOT NULL,
                  `description` TEXT NULL,
                  `status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uq_tags_name` (`name`),
                  UNIQUE KEY `uq_tags_slug` (`slug`),
                  KEY `idx_tags_status` (`status`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }

        if (!$has_pivot) {
            $db->query("
                CREATE TABLE IF NOT EXISTS `proposal_tags` (
                  `id` INT(11) NOT NULL AUTO_INCREMENT,
                  `proposal_id` INT(11) NOT NULL,
                  `tag_id` INT(11) NOT NULL,
                  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `uq_proposal_tag` (`proposal_id`, `tag_id`),
                  KEY `idx_proposal_tags_proposal` (`proposal_id`),
                  KEY `idx_proposal_tags_tag` (`tag_id`),
                  CONSTRAINT `fk_proposal_tags_proposal`
                    FOREIGN KEY (`proposal_id`) REFERENCES `oppounity` (`id`)
                    ON DELETE CASCADE ON UPDATE CASCADE,
                  CONSTRAINT `fk_proposal_tags_tag`
                    FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`)
                    ON DELETE RESTRICT ON UPDATE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }
    }
}
