<?php
/**
 * AcquiMerge CodeIgniter 3 Versioned Database Migration Runner
 *
 * Usage:
 *   php database/migrate.php status
 *   php database/migrate.php up
 *   php database/migrate.php rollback
 *
 * Reads DB connection from application/config/database.php (no hardcoded credentials).
 * Halts immediately with non-zero exit code if any migration fails.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI access only.\n");
}

$rootDir = dirname(__DIR__);
$dbConfigPath = $rootDir . '/application/config/database.php';
$migrationsDir = __DIR__ . '/migrations';
$logFile = $rootDir . '/application/logs/migrations.log';

if (!is_file($dbConfigPath)) {
    fwrite(STDERR, "ERROR: Database config not found at $dbConfigPath\n");
    exit(1);
}

define('BASEPATH', $rootDir . '/system/');
define('ENVIRONMENT', getenv('CI_ENV') ?: 'development');
$db = array();
$active_group = 'default';
require $dbConfigPath;

if (empty($db[$active_group])) {
    fwrite(STDERR, "ERROR: Active DB group '$active_group' missing in database.php\n");
    exit(1);
}

$cfg = $db[$active_group];
$mysqli = @new mysqli(
    (string)$cfg['hostname'],
    (string)$cfg['username'],
    (string)$cfg['password'],
    (string)$cfg['database'],
    !empty($cfg['port']) ? (int)$cfg['port'] : 3306
);

if ($mysqli->connect_error) {
    fwrite(STDERR, "ERROR: MySQL connection failed: " . $mysqli->connect_error . "\n");
    exit(1);
}
$mysqli->set_charset('utf8mb4');

function mig_log($logFile, $level, $msg)
{
    $line = sprintf("[%s] [%s] %s\n", date('Y-m-d H:i:s'), $level, $msg);
    echo $line;
    $dir = dirname($logFile);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
}

// Ensure schema_migrations history table exists
$createHistorySql = "
CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `version` VARCHAR(150) NOT NULL,
  `filename` VARCHAR(255) NOT NULL,
  `checksum` CHAR(64) NOT NULL,
  `batch` INT(11) NOT NULL DEFAULT 1,
  `status` ENUM('applied','failed','rolled_back') NOT NULL DEFAULT 'applied',
  `error_message` TEXT NULL,
  `executed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `rolled_back_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_schema_migrations_version` (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";
if (!$mysqli->query($createHistorySql)) {
    fwrite(STDERR, "ERROR: Could not create schema_migrations table: " . $mysqli->error . "\n");
    exit(1);
}

$cmd = $argv[1] ?? 'status';
if (!in_array($cmd, array('status', 'up', 'rollback'), true)) {
    fwrite(STDERR, "Usage: php database/migrate.php [status|up|rollback]\n");
    exit(1);
}

$files = glob($migrationsDir . '/*.php') ?: array();
sort($files, SORT_STRING);

$applied = array();
$maxBatch = 0;
$res = $mysqli->query("SELECT version, filename, checksum, batch, status, executed_at FROM schema_migrations");
while ($row = $res->fetch_assoc()) {
    $applied[$row['version']] = $row;
    if ($row['status'] === 'applied' && (int)$row['batch'] > $maxBatch) {
        $maxBatch = (int)$row['batch'];
    }
}

if ($cmd === 'status') {
    echo "=== AcquiMerge Migration Status ===\n";
    if (empty($files)) {
        echo "No migration files found in $migrationsDir\n";
        exit(0);
    }
    foreach ($files as $file) {
        $base = basename($file, '.php');
        $st = isset($applied[$base]) ? strtoupper($applied[$base]['status']) . " (batch {$applied[$base]['batch']})" : 'PENDING';
        echo sprintf("  %-55s %s\n", $base, $st);
    }
    exit(0);
}

if ($cmd === 'up') {
    $nextBatch = $maxBatch + 1;
    $ran = 0;
    foreach ($files as $file) {
        $version = basename($file, '.php');
        $filename = basename($file);
        if (isset($applied[$version]) && $applied[$version]['status'] === 'applied') {
            continue;
        }

        $migration = require $file;
        if (!is_array($migration) || empty($migration['up']) || !is_callable($migration['up'])) {
            mig_log($logFile, 'ERROR', "Invalid migration format: $filename");
            exit(1);
        }

        $checksum = hash_file('sha256', $file);
        mig_log($logFile, 'INFO', "Running migration: $version (batch $nextBatch)");

        try {
            $ok = $migration['up']($mysqli);
            if ($ok === false) {
                throw new RuntimeException($mysqli->error ?: 'Migration up() returned false.');
            }
            $stmt = $mysqli->prepare("
                INSERT INTO schema_migrations (version, filename, checksum, batch, status, error_message, executed_at, rolled_back_at)
                VALUES (?, ?, ?, ?, 'applied', NULL, NOW(), NULL)
                ON DUPLICATE KEY UPDATE checksum=VALUES(checksum), batch=VALUES(batch), status='applied', error_message=NULL, executed_at=NOW(), rolled_back_at=NULL
            ");
            $stmt->bind_param('sssi', $version, $filename, $checksum, $nextBatch);
            $stmt->execute();
            $stmt->close();
            mig_log($logFile, 'OK', "Applied: $version");
            $ran++;
        } catch (\Throwable $e) {
            $err = $e->getMessage();
            $stmt = $mysqli->prepare("
                INSERT INTO schema_migrations (version, filename, checksum, batch, status, error_message, executed_at)
                VALUES (?, ?, ?, ?, 'failed', ?, NOW())
                ON DUPLICATE KEY UPDATE status='failed', error_message=VALUES(error_message), executed_at=NOW()
            ");
            $stmt->bind_param('sssis', $version, $filename, $checksum, $nextBatch, $err);
            $stmt->execute();
            $stmt->close();
            mig_log($logFile, 'FATAL', "Migration FAILED ($version): $err");
            exit(1);
        }
    }
    mig_log($logFile, 'INFO', $ran > 0 ? "Completed $ran migration(s)." : "No pending migrations.");
    exit(0);
}

if ($cmd === 'rollback') {
    if ($maxBatch <= 0) {
        mig_log($logFile, 'INFO', "Nothing to roll back.");
        exit(0);
    }
    $stmt = $mysqli->prepare("SELECT version, filename FROM schema_migrations WHERE batch = ? AND status = 'applied' ORDER BY id DESC");
    $stmt->bind_param('i', $maxBatch);
    $stmt->execute();
    $res = $stmt->get_result();
    $toRollback = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($toRollback as $row) {
        $file = $migrationsDir . '/' . $row['filename'];
        if (!is_file($file)) {
            mig_log($logFile, 'ERROR', "Missing migration file for rollback: {$row['filename']}");
            exit(1);
        }
        $migration = require $file;
        if (!is_array($migration) || empty($migration['down']) || !is_callable($migration['down'])) {
            mig_log($logFile, 'ERROR', "No down() handler in {$row['filename']}");
            exit(1);
        }
        mig_log($logFile, 'INFO', "Rolling back: {$row['version']} (batch $maxBatch)");
        try {
            $ok = $migration['down']($mysqli);
            if ($ok === false) {
                throw new RuntimeException($mysqli->error ?: 'Migration down() returned false.');
            }
            $uStmt = $mysqli->prepare("UPDATE schema_migrations SET status='rolled_back', rolled_back_at=NOW() WHERE version=?");
            $uStmt->bind_param('s', $row['version']);
            $uStmt->execute();
            $uStmt->close();
            mig_log($logFile, 'OK', "Rolled back: {$row['version']}");
        } catch (\Throwable $e) {
            mig_log($logFile, 'FATAL', "Rollback FAILED ({$row['version']}): " . $e->getMessage());
            exit(1);
        }
    }
    exit(0);
}
