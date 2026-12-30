<?php
/**
 * AcquiMerge Phase 5 & Phase 6 Non-Destructive Data Audit & Repair Script
 *
 * Usage:
 *   php database/repair_phase5_6.php --dry-run
 *   php database/repair_phase5_6.php --confirm=YES
 *
 * Never deletes customer, business, or opportunity records.
 * Never guesses Buyer vs Seller for blank-type accounts.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI access only.\n");
}

$args = $argv;
$apply = in_array('--confirm=YES', $args, true);
$dryRun = !$apply;

$rootDir = dirname(__DIR__);
$dbConfigPath = $rootDir . '/application/config/database.php';
if (!is_file($dbConfigPath)) {
    fwrite(STDERR, "ERROR: Missing $dbConfigPath\n");
    exit(1);
}

define('BASEPATH', $rootDir . '/system/');
define('ENVIRONMENT', getenv('CI_ENV') ?: 'development');
$db = array();
$active_group = 'default';
require $dbConfigPath;

$cfg = $db[$active_group];
$mysqli = @new mysqli(
    (string)$cfg['hostname'],
    (string)$cfg['username'],
    (string)$cfg['password'],
    (string)$cfg['database'],
    !empty($cfg['port']) ? (int)$cfg['port'] : 3306
);
if ($mysqli->connect_error) {
    fwrite(STDERR, "ERROR: DB connection failed: " . $mysqli->connect_error . "\n");
    exit(1);
}
$mysqli->set_charset('utf8mb4');

echo "=== AcquiMerge Phase 5 & 6 Audit/Repair (" . ($dryRun ? 'DRY-RUN' : 'APPLY MODE') . ") ===\n";

$channelsDir = $rootDir . '/upload/channels/';

// 1. IMG-01: Shared profile_image / company_logo filenames
echo "\n[1] IMG-01: Shared Image / Logo Filenames\n";
foreach (array('profile_image', 'company_logo') as $col) {
    $res = $mysqli->query("SELECT `$col` AS fname, COUNT(*) AS cnt, GROUP_CONCAT(id ORDER BY id ASC) AS ids FROM customerlist WHERE `$col` IS NOT NULL AND TRIM(`$col`) != '' GROUP BY `$col` HAVING cnt > 1");
    $found = 0;
    while ($row = $res->fetch_assoc()) {
        $found++;
        $fname = basename(trim((string)$row['fname']));
        $ids = array_map('intval', explode(',', $row['ids']));
        $ownerId = array_shift($ids);
        $srcPath = $channelsDir . $fname;
        echo "  SHARED {$col}: '{$fname}' owner_id={$ownerId}, other_ids=" . implode(',', $ids) . " (exists=" . (is_file($srcPath) ? 'Y' : 'N') . ")\n";
        if ($apply && is_file($srcPath)) {
            $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
            $prefix = ($col === 'company_logo') ? 'logo_' : 'user_';
            foreach ($ids as $cid) {
                $newName = $prefix . $cid . '_' . bin2hex(random_bytes(8)) . ($ext ? '.' . $ext : '');
                if (@copy($srcPath, $channelsDir . $newName)) {
                    $stmt = $mysqli->prepare("UPDATE customerlist SET `$col` = ? WHERE id = ?");
                    $stmt->bind_param('si', $newName, $cid);
                    $stmt->execute();
                    $stmt->close();
                    echo "    COPIED -> customer_id={$cid} {$col}='{$newName}'\n";
                }
            }
        }
    }
    if ($found === 0) echo "  None found for {$col}.\n";
}

// 2. IMG-02: Missing or non-image (PDF/etc.) files in profile_image / company_logo
echo "\n[2] IMG-02: Missing or Non-Image Profile/Logo References (Admin Review)\n";
$res = $mysqli->query("SELECT id, email, type, profile_image, company_logo FROM customerlist ORDER BY id ASC");
$imgIssues = 0;
while ($row = $res->fetch_assoc()) {
    $cid = (int)$row['id'];
    foreach (array('profile_image', 'company_logo') as $col) {
        $val = trim((string)$row[$col]);
        if ($val === '') continue;
        $safe = basename($val);
        $ext = strtolower(pathinfo($safe, PATHINFO_EXTENSION));
        $full = $channelsDir . $safe;
        $exists = is_file($full);
        $mime = $exists ? (string)@mime_content_type($full) : '';
        $isImgExt = in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true);
        $isImgMime = ($mime === '' || strpos($mime, 'image/') === 0);
        if (!$exists || !$isImgExt || !$isImgMime) {
            $imgIssues++;
            $reason = !$exists ? 'FILE_MISSING' : (!$isImgExt ? "INVALID_EXT({$ext})" : "INVALID_MIME({$mime})");
            echo "  [REVIEW] customer_id={$cid} email={$row['email']} col={$col} val='{$safe}' reason={$reason}\n";
            if ($apply) {
                $issueCode = 'INVALID_IMAGE_' . strtoupper($col);
                $detail = "{$col}={$safe} ({$reason})";
                $stmt = $mysqli->prepare("INSERT IGNORE INTO customerlist_review_queue (customer_id, issue_code, details) VALUES (?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param('iss', $cid, $issueCode, $detail);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }
    }
}
if ($imgIssues === 0) echo "  None found.\n";

// 3. UI-04: Blank/NULL type & Blank/NULL user_id
echo "\n[3] UI-04: Blank/Invalid Type & Blank user_id\n";
$res = $mysqli->query("SELECT id, full_name, email, user_id, type, status, verify_otp FROM customerlist WHERE type IS NULL OR TRIM(type)='' OR LOWER(TRIM(type)) NOT IN ('buyer','seller') OR user_id IS NULL OR TRIM(user_id)='' ORDER BY id ASC");
$ui04Count = 0;
while ($row = $res->fetch_assoc()) {
    $ui04Count++;
    $cid = (int)$row['id'];
    $bCnt = (int)$mysqli->query("SELECT COUNT(*) c FROM business WHERE user_id={$cid}")->fetch_assoc()['c'];
    $oCnt = (int)$mysqli->query("SELECT COUNT(*) c FROM oppounity WHERE user_id={$cid}")->fetch_assoc()['c'];
    $cat = ($bCnt > 0 || $oCnt > 0) ? 'REQUIRES_ADMIN_REVIEW (has business/opp evidence)' : 'CANNOT_CLASSIFY_CONFIDENTLY';
    echo "  [{$cat}] id={$cid} email={$row['email']} type='" . ($row['type'] ?? 'NULL') . "' user_id='" . ($row['user_id'] ?? 'NULL') . "' biz={$bCnt} opp={$oCnt}\n";
    if ($apply && isset($row['user_id']) && trim((string)$row['user_id']) === '') {
        $mysqli->query("UPDATE customerlist SET user_id = NULL WHERE id = {$cid} AND TRIM(COALESCE(user_id, '')) = ''");
        echo "    SAFE_FIX -> normalized empty user_id='' to NULL for id={$cid}\n";
    }
}
if ($ui04Count === 0) echo "  None found.\n";

// 4. DB-01: Duplicate Emails & Duplicate user_id
echo "\n[4] DB-01: Duplicate Emails & user_id (Requires Admin Review)\n";
$res = $mysqli->query("SELECT LOWER(TRIM(email)) AS em, COUNT(*) AS c, GROUP_CONCAT(id ORDER BY id) AS ids FROM customerlist GROUP BY em HAVING c > 1 OR em = '' OR em IS NULL");
$dupEmails = 0;
while ($row = $res->fetch_assoc()) {
    $dupEmails++;
    echo "  [REVIEW] duplicate_email='{$row['em']}' count={$row['c']} ids={$row['ids']}\n";
}
if ($dupEmails === 0) echo "  No duplicate emails.\n";

$res = $mysqli->query("SELECT TRIM(user_id) AS uid, COUNT(*) AS c, GROUP_CONCAT(id ORDER BY id) AS ids FROM customerlist WHERE user_id IS NOT NULL AND TRIM(user_id) != '' GROUP BY uid HAVING c > 1");
$dupUids = 0;
while ($row = $res->fetch_assoc()) {
    $dupUids++;
    echo "  [REVIEW] duplicate_user_id='{$row['uid']}' count={$row['c']} ids={$row['ids']}\n";
}
if ($dupUids === 0) echo "  No duplicate user_id values.\n";

// 5. DB-02: Orphaned business & oppounity records
echo "\n[5] DB-02: Orphaned Business & Opportunity Records (Admin Review)\n";
$res = $mysqli->query("SELECT b.id, b.user_id, b.company_name, b.status FROM business b LEFT JOIN customerlist c ON c.id = b.user_id WHERE c.id IS NULL ORDER BY b.id ASC");
$orphanBiz = 0;
while ($row = $res->fetch_assoc()) {
    $orphanBiz++;
    echo "  [ORPHAN] table=business id={$row['id']} user_id={$row['user_id']} company='{$row['company_name']}' status='{$row['status']}' -> RETAIN_FOR_ADMIN_REVIEW\n";
    if ($apply) {
        $stmt = $mysqli->prepare("INSERT IGNORE INTO customerlist_orphan_report (source_table, record_id, missing_user_id, details, recommended_action) VALUES ('business', ?, ?, ?, 'Verify original seller or archive orphaned business record')");
        if ($stmt) {
            $rid = (int)$row['id'];
            $uid = (int)$row['user_id'];
            $det = 'company_name=' . (string)$row['company_name'] . ', status=' . (string)$row['status'];
            $stmt->bind_param('iis', $rid, $uid, $det);
            $stmt->execute();
            $stmt->close();
        }
    }
}
if ($orphanBiz === 0) echo "  No orphaned business records.\n";

$res = $mysqli->query("SELECT o.id, o.user_id, o.status FROM oppounity o LEFT JOIN customerlist c ON c.id = o.user_id WHERE c.id IS NULL ORDER BY o.id ASC");
$orphanOpp = 0;
while ($row = $res->fetch_assoc()) {
    $orphanOpp++;
    echo "  [ORPHAN] table=oppounity id={$row['id']} user_id={$row['user_id']} status='{$row['status']}' -> RETAIN_FOR_ADMIN_REVIEW\n";
    if ($apply) {
        $stmt = $mysqli->prepare("INSERT IGNORE INTO customerlist_orphan_report (source_table, record_id, missing_user_id, details, recommended_action) VALUES ('oppounity', ?, ?, ?, 'Verify original seller or archive orphaned proposal record')");
        if ($stmt) {
            $rid = (int)$row['id'];
            $uid = (int)$row['user_id'];
            $det = 'status=' . (string)$row['status'];
            $stmt->bind_param('iis', $rid, $uid, $det);
            $stmt->execute();
            $stmt->close();
        }
    }
}
if ($orphanOpp === 0) echo "  No orphaned oppounity records.\n";

echo "\nSummary: dryRun=" . ($dryRun ? 'Y' : 'N') . ", imgIssues={$imgIssues}, ui04={$ui04Count}, dupEmails={$dupEmails}, dupUids={$dupUids}, orphanBiz={$orphanBiz}, orphanOpp={$orphanOpp}\n";
$mysqli->close();
