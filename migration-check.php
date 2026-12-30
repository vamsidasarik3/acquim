<?php
/**
 * AcquiMerge Standalone Read-Only Migration Verification Tool
 *
 * - Zero framework / Composer dependencies (native PHP + PDO).
 * - Protected by secret access token (env MIGRATION_CHECK_TOKEN or constant below).
 * - Strictly READ-ONLY: executes only SELECT / SHOW / INFORMATION_SCHEMA queries.
 * - Never prints database passwords, credentials, or full server paths.
 *
 * IMPORTANT: Delete this file from the public webroot immediately after verification.
 */

declare(strict_types=1);

// ---------------------------------------------------------------------------
// Configuration (override via server env var MIGRATION_CHECK_TOKEN on LIVE)
// ---------------------------------------------------------------------------
$envToken = getenv('MIGRATION_CHECK_TOKEN');
define('MC_ACCESS_TOKEN', ($envToken !== false && $envToken !== '') ? $envToken : 'AcquiMergeCheck2026');
define('MC_APP_TZ', 'Asia/Kolkata');

date_default_timezone_set('UTC');
ini_set('display_errors', '0');
error_reporting(E_ALL);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    session_set_cookie_params([
        'httponly' => true,
        'secure'   => $isHttps,
        'samesite' => 'Strict',
        'path'     => '/',
    ]);
    session_name('am_migcheck_sess');
    session_start();
}

// Logout handler
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: ' . strtok((string)($_SERVER['REQUEST_URI'] ?? 'migration-check.php'), '?'));
    exit;
}

// Token verification (POST form or ?token=... query)
$authError = '';
$providedToken = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['token'])) {
    $providedToken = (string)$_POST['token'];
} elseif (isset($_GET['token'])) {
    $providedToken = (string)$_GET['token'];
}

if ($providedToken !== '') {
    if (hash_equals(MC_ACCESS_TOKEN, $providedToken)) {
        session_regenerate_id(true);
        $_SESSION['mc_authed'] = true;
    } else {
        http_response_code(403);
        $authError = 'Invalid access token.';
    }
}

$isAuthed = !empty($_SESSION['mc_authed']);
if (!$isAuthed) {
    if ($providedToken === '') {
        http_response_code(403);
    }
    ?><!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="robots" content="noindex, nofollow">
      <title>Migration Check — Access Required</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light d-flex align-items-center min-vh-100">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-5 col-lg-4">
            <div class="card shadow-sm border-0">
              <div class="card-body p-4">
                <h1 class="h5 mb-2">Migration Verification Tool</h1>
                <p class="text-muted small mb-3">Read-only diagnostic dashboard. Enter the access token to continue.</p>
                <?php if ($authError !== ''): ?>
                  <div class="alert alert-danger py-2 small"><?= htmlspecialchars($authError, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <form method="post" autocomplete="off">
                  <div class="mb-3">
                    <label for="token" class="form-label small fw-semibold">Access Token</label>
                    <input type="password" id="token" name="token" class="form-control" required autofocus>
                  </div>
                  <button type="submit" class="btn btn-dark w-100">Unlock Dashboard</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------
function mc_now_ist(): string {
    $dt = new DateTime('now', new DateTimeZone(MC_APP_TZ));
    return $dt->format('j M Y, g:i A') . ' IST';
}

function mc_mask_path(string $text): string {
    $root = rtrim(str_replace('\\', '/', __DIR__), '/');
    return str_replace([$root, str_replace('/', '\\', $root)], '[APP_ROOT]', $text);
}

function mc_load_db_config(): ?array {
    $cfgFile = __DIR__ . '/application/config/database.php';
    if (!is_file($cfgFile) || !is_readable($cfgFile)) {
        return null;
    }
    $loader = static function (string $file): ?array {
        if (!defined('BASEPATH')) {
            define('BASEPATH', __DIR__ . '/system/');
        }
        if (!defined('ENVIRONMENT')) {
            define('ENVIRONMENT', 'production');
        }
        $active_group = 'default';
        $db = [];
        require $file;
        $group = $db[$active_group] ?? ($db['admin'] ?? (reset($db) ?: null));
        if (!is_array($group)) {
            return null;
        }
        return [
            'host' => (string)($group['hostname'] ?? 'localhost'),
            'user' => (string)($group['username'] ?? ''),
            'pass' => (string)($group['password'] ?? ''),
            'name' => (string)($group['database'] ?? ''),
            'port' => (int)($group['port'] ?? 3306),
        ];
    };
    try {
        return $loader($cfgFile);
    } catch (Throwable $e) {
        return null;
    }
}

$checks = [];
function mc_add(string $section, string $name, string $status, string $detail, string $rec = ''): void {
    global $checks;
    $checks[] = [
        'section' => $section,
        'name'    => $name,
        'status'  => $status, // PASS | WARNING | FAIL | NOT VERIFIED
        'detail'  => mc_mask_path($detail),
        'rec'     => $rec,
    ];
}

// ---------------------------------------------------------------------------
// 1. PHP Environment Verification
// ---------------------------------------------------------------------------
$secPhp = 'PHP Environment';
$phpVer = PHP_VERSION;
mc_add($secPhp, 'PHP Version', version_compare($phpVer, '8.0.0', '>=') ? 'PASS' : 'WARNING', $phpVer, 'PHP 8.0+ recommended for current security patches.');

foreach (['pdo', 'pdo_mysql', 'mysqli', 'openssl', 'curl', 'json', 'gd', 'fileinfo'] as $ext) {
    $loaded = extension_loaded($ext);
    $isCritical = in_array($ext, ['pdo', 'pdo_mysql', 'openssl', 'json', 'fileinfo'], true);
    mc_add(
        $secPhp,
        'Extension: ' . $ext,
        $loaded ? 'PASS' : ($isCritical ? 'FAIL' : 'WARNING'),
        $loaded ? 'Loaded' : 'Missing',
        $loaded ? '' : "Enable PHP extension '$ext' on server."
    );
}

mc_add($secPhp, 'memory_limit', 'PASS', (string)ini_get('memory_limit'));
mc_add($secPhp, 'max_execution_time', 'PASS', (string)ini_get('max_execution_time') . 's');
mc_add($secPhp, 'upload_max_filesize', 'PASS', (string)ini_get('upload_max_filesize'));
mc_add($secPhp, 'post_max_size', 'PASS', (string)ini_get('post_max_size'));
mc_add($secPhp, 'PHP Default Timezone', 'PASS', (string)ini_get('date.timezone') ?: 'UTC (fallback)');

// ---------------------------------------------------------------------------
// 2. Database Connectivity, Schema & Data Integrity (STRICTLY READ-ONLY)
// ---------------------------------------------------------------------------
$secDb = 'Database Connectivity';
$secSchema = 'Database Schema';
$secData = 'Data Integrity';

$pdo = null;
$dbName = '';
$tablesMeta = [];
$tableRows = [];
$migrationsRows = [];

$dbCfg = mc_load_db_config();
if ($dbCfg === null || $dbCfg['name'] === '') {
    mc_add($secDb, 'Database Configuration', 'FAIL', 'Could not read database configuration.', 'Ensure application/config/database.php exists and is readable.');
} else {
    $dbName = $dbCfg['name'];
    try {
        $dsn = 'mysql:host=' . $dbCfg['host'] . ';port=' . $dbCfg['port'] . ';dbname=' . $dbCfg['name'] . ';charset=utf8mb4';
        $pdo = new PDO($dsn, $dbCfg['user'], $dbCfg['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 5,
        ]);
        // Clear credentials from memory immediately
        $dbCfg['pass'] = '';
        $dbCfg['user'] = '';

        $ver = (string)$pdo->query('SELECT VERSION()')->fetchColumn();
        $dbInfo = $pdo->prepare('SELECT DEFAULT_CHARACTER_SET_NAME, DEFAULT_COLLATION_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?');
        $dbInfo->execute([$dbName]);
        $infoRow = $dbInfo->fetch() ?: [];

        mc_add($secDb, 'PDO MySQL Connection', 'PASS', 'Connected successfully (read-only checks only).');
        mc_add($secDb, 'Database Name', 'PASS', $dbName);
        mc_add($secDb, 'MySQL / MariaDB Version', 'PASS', $ver);
        mc_add($secDb, 'Character Set', 'PASS', (string)($infoRow['DEFAULT_CHARACTER_SET_NAME'] ?? 'unknown'));
        mc_add($secDb, 'Collation', 'PASS', (string)($infoRow['DEFAULT_COLLATION_NAME'] ?? 'unknown'));

        // List all tables with metadata
        $tStmt = $pdo->prepare('SELECT TABLE_NAME, ENGINE, TABLE_COLLATION, AUTO_INCREMENT, TABLE_ROWS FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ? ORDER BY TABLE_NAME ASC');
        $tStmt->execute([$dbName]);
        $tablesMeta = $tStmt->fetchAll();
        mc_add($secDb, 'Total Tables', count($tablesMeta) > 0 ? 'PASS' : 'FAIL', (string)count($tablesMeta) . ' tables found');

        // Schema checks for critical AcquiMerge tables & latest migrations
        $existingTables = array_column($tablesMeta, 'TABLE_NAME');
        $requiredTables = [
            'customerlist', 'business', 'oppounity', 'deals_interest',
            'assign_ageeement', 'deal_payment', 'financial_closer',
            'assets_closer', 'doc_upload', 'category', 'subcategory',
            'admin', 'apply_broker', 'employee', 'investor', 'myinvest',
            'schema_migrations', 'bid_history',
        ];
        foreach ($requiredTables as $rt) {
            $ok = in_array($rt, $existingTables, true);
            mc_add($secSchema, "Table: $rt", $ok ? 'PASS' : 'FAIL', $ok ? 'Present' : 'Missing', $ok ? '' : "Run pending migrations to create '$rt'.");
        }

        // Check expected migrated columns in deals_interest
        if (in_array('deals_interest', $existingTables, true)) {
            $cStmt = $pdo->prepare('SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?');
            $cStmt->execute([$dbName, 'deals_interest']);
            $diCols = array_column($cStmt->fetchAll(), 'COLUMN_NAME');
            foreach (['counter_amount', 'counter_note', 'counter_updated_at', 'workflow_stage', 'seller_docs_status', 'buyer_docs_status', 'deal_code', 'deal_created_at', 'last_offer_by', 'version', 'updated_at'] as $col) {
                $ok = in_array($col, $diCols, true);
                mc_add($secSchema, "Column: deals_interest.$col", $ok ? 'PASS' : 'FAIL', $ok ? 'Present' : 'Missing', $ok ? '' : 'Run php database/migrate.php up.');
            }
        }

        // Applied migrations
        if (in_array('schema_migrations', $existingTables, true)) {
            $migrationsRows = $pdo->query('SELECT version, batch, status, executed_at FROM schema_migrations ORDER BY id ASC')->fetchAll();
            $expectedMigs = [
                '2026_12_29_000001_user_integrity_and_indexes',
                '2026_12_29_000002_phase6_integrity_and_indexes',
                '2026_12_29_000003_batch3_broker_employee_indexes',
                '2026_12_29_000004_deals_interest_counter_offer',
                '2026_12_29_000005_bid_to_deal_workflow',
                '2026_12_29_000006_bid_history',
                '2026_12_29_000007_two_way_bid_management',
            ];
            $appliedVers = array_column($migrationsRows, 'version');
            $missingMigs = array_diff($expectedMigs, $appliedVers);
            mc_add(
                $secSchema,
                'Applied Migrations',
                empty($missingMigs) ? 'PASS' : 'WARNING',
                count($appliedVers) . ' applied' . (empty($missingMigs) ? ' (all 7 expected present)' : '; missing: ' . implode(', ', $missingMigs)),
                empty($missingMigs) ? '' : 'Run php database/migrate.php up on this environment.'
            );
        } else {
            mc_add($secSchema, 'Applied Migrations', 'FAIL', 'schema_migrations table missing.', 'Initialize database/migrate.php.');
        }

        // Exact row counts + basic read-only integrity checks
        $emptyTables = 0;
        foreach ($tablesMeta as $tm) {
            $tn = (string)$tm['TABLE_NAME'];
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $tn)) {
                continue;
            }
            try {
                $cnt = (int)$pdo->query("SELECT COUNT(*) FROM `$tn`")->fetchColumn();
                $tableRows[$tn] = $cnt;
                if ($cnt === 0) {
                    $emptyTables++;
                }
            } catch (Throwable $e) {
                $tableRows[$tn] = -1;
                mc_add($secData, "Table access: $tn", 'FAIL', 'Unreadable');
            }
        }
        mc_add($secData, 'Exact Table Accessibility', 'PASS', count($tableRows) . ' tables queried successfully; ' . $emptyTables . ' empty.');

        // Key business integrity checks
        if (in_array('deals_interest', $existingTables, true) && in_array('oppounity', $existingTables, true)) {
            $orph = (int)$pdo->query('SELECT COUNT(*) FROM deals_interest di LEFT JOIN oppounity o ON o.id = di.deal_id WHERE o.id IS NULL')->fetchColumn();
            mc_add($secData, 'Orphaned Bids (deals_interest → oppounity)', $orph === 0 ? 'PASS' : 'WARNING', "$orph orphaned row(s)");

            $dupWin = (int)$pdo->query('SELECT COUNT(*) FROM (SELECT deal_id FROM deals_interest WHERE accept_status = 1 GROUP BY deal_id HAVING COUNT(*) > 1) t')->fetchColumn();
            mc_add($secData, 'Duplicate Winning Bids per Proposal', $dupWin === 0 ? 'PASS' : 'FAIL', "$dupWin duplicate group(s)");
        }
        if (in_array('customerlist', $existingTables, true)) {
            $blankType = (int)$pdo->query("SELECT COUNT(*) FROM customerlist WHERE type IS NULL OR TRIM(type) = ''")->fetchColumn();
            mc_add($secData, 'Customers with Blank Role/Type', $blankType === 0 ? 'PASS' : 'WARNING', "$blankType historical row(s)", $blankType > 0 ? 'Review manually; do not auto-delete.' : '');
        }
        mc_add($secData, 'Source vs LIVE Record Comparison', 'NOT VERIFIED', 'No source database connection configured in standalone mode.', 'Compare row counts below against your LOCAL export manually.');
    } catch (Throwable $e) {
        if ($dbCfg) { $dbCfg['pass'] = ''; $dbCfg['user'] = ''; }
        mc_add($secDb, 'PDO MySQL Connection', 'FAIL', 'Connection failed (details suppressed for security).', 'Verify DB credentials, host, port, and user privileges.');
    }
}

// ---------------------------------------------------------------------------
// 3. File System Verification (relative names only — no full paths)
// ---------------------------------------------------------------------------
$secFs = 'File System';
$pathsToCheck = [
    ['application/', 'dir', false],
    ['acquimer_admin/', 'dir', false],
    ['brokerpannel/', 'dir', false],
    ['employeepannel/', 'dir', false],
    ['investerpanel/', 'dir', false],
    ['application/config/database.php', 'file', false],
    ['application/helpers/ui_format_helper.php', 'file', false],
    ['home/assets/js/acquimer-ui.js', 'file', false],
    ['upload/channels/', 'dir', true],
    ['upload/channels/.htaccess', 'file', false],
    ['application/logs/', 'dir', true],
    ['application/cache/', 'dir', true],
    ['database/migrations/', 'dir', false],
];
foreach ($pathsToCheck as [$rel, $kind, $needWrite]) {
    $full = __DIR__ . '/' . $rel;
    $exists = ($kind === 'dir') ? is_dir($full) : is_file($full);
    if (!$exists) {
        mc_add($secFs, $rel, 'FAIL', 'Missing');
        continue;
    }
    $readable = is_readable($full);
    $writable = !$needWrite || is_writable($full);
    $status = ($readable && $writable) ? 'PASS' : 'WARNING';
    $detail = 'Exists · readable=' . ($readable ? 'yes' : 'no') . ($needWrite ? ' · writable=' . ($writable ? 'yes' : 'no') : '');
    mc_add($secFs, $rel, $status, $detail, $status === 'PASS' ? '' : 'Verify file/directory permissions.');
}

// ---------------------------------------------------------------------------
// 4. Server Configuration Verification
// ---------------------------------------------------------------------------
$secSrv = 'Server Configuration';
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
mc_add($secSrv, 'Web Server Software', 'PASS', (string)($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'));
mc_add($secSrv, 'PHP SAPI', 'PASS', PHP_SAPI);
mc_add($secSrv, 'HTTPS Enabled', $isHttps ? 'PASS' : 'WARNING', $isHttps ? 'HTTPS active' : 'HTTP only (expected on localhost; HTTPS required on LIVE)');
mc_add($secSrv, 'Display Timezone', 'PASS', MC_APP_TZ . ' (now: ' . mc_now_ist() . ')');
mc_add($secSrv, 'SSL Certificate Validity', $isHttps ? 'NOT VERIFIED' : 'NOT VERIFIED', 'Verify SSL certificate expiry via browser/openssl on LIVE.');

// ---------------------------------------------------------------------------
// Summary counts & Overall Status
// ---------------------------------------------------------------------------
$counts = ['PASS' => 0, 'WARNING' => 0, 'FAIL' => 0, 'NOT VERIFIED' => 0];
foreach ($checks as $ch) {
    $counts[$ch['status']] = ($counts[$ch['status']] ?? 0) + 1;
}
$totalChecks = count($checks);

if ($counts['FAIL'] > 0) {
    $overall = 'NOT READY';
    $overallClass = 'danger';
} elseif ($counts['WARNING'] > 0) {
    $overall = 'READY WITH WARNINGS';
    $overallClass = 'warning';
} else {
    $overall = 'READY';
    $overallClass = 'success';
}

// ---------------------------------------------------------------------------
// Export Handlers (TXT / CSV)
// ---------------------------------------------------------------------------
$export = strtolower((string)($_GET['export'] ?? ''));
if ($export === 'txt') {
    header('Content-Type: text/plain; charset=UTF-8');
    header('Content-Disposition: attachment; filename="acquimerge-migration-check.txt"');
    echo "AcquiMerge Migration Verification Report\n";
    echo "Generated: " . mc_now_ist() . "\n";
    echo "Overall Status: $overall\n";
    echo "Total: $totalChecks | PASS: {$counts['PASS']} | WARNING: {$counts['WARNING']} | FAIL: {$counts['FAIL']} | NOT VERIFIED: {$counts['NOT VERIFIED']}\n";
    echo str_repeat('=', 72) . "\n\n";
    foreach ($checks as $c) {
        echo "[{$c['status']}] {$c['section']} :: {$c['name']} — {$c['detail']}";
        if ($c['rec'] !== '') echo " (Action: {$c['rec']})";
        echo "\n";
    }
    exit;
}
if ($export === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="acquimerge-migration-check.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Section', 'Check', 'Status', 'Detail', 'Recommendation']);
    foreach ($checks as $c) {
        fputcsv($out, [$c['section'], $c['name'], $c['status'], $c['detail'], $c['rec']]);
    }
    fclose($out);
    exit;
}

$grouped = [];
foreach ($checks as $c) {
    $grouped[$c['section']][] = $c;
}
$badgeMap = ['PASS' => 'success', 'WARNING' => 'warning text-dark', 'FAIL' => 'danger', 'NOT VERIFIED' => 'secondary'];
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>AcquiMerge — Migration Verification</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand fw-semibold">AcquiMerge · Migration Verification (Read-Only)</span>
    <div class="d-flex gap-2">
      <a href="?export=txt" class="btn btn-outline-light btn-sm">Download TXT</a>
      <a href="?export=csv" class="btn btn-outline-light btn-sm">Download CSV</a>
      <a href="?logout=1" class="btn btn-danger btn-sm">Lock / Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="alert alert-<?= $overallClass ?> d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <strong>Overall Status: <?= htmlspecialchars($overall, ENT_QUOTES, 'UTF-8') ?></strong>
      <div class="small">Verified at <?= htmlspecialchars(mc_now_ist(), ENT_QUOTES, 'UTF-8') ?></div>
    </div>
    <div class="small fw-semibold">Delete <code>migration-check.php</code> from LIVE after verification.</div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card border-0 shadow-sm text-center p-3"><div class="text-muted small">Total Checks</div><div class="fs-3 fw-bold"><?= $totalChecks ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card border-0 shadow-sm text-center p-3"><div class="text-muted small">Passed</div><div class="fs-3 fw-bold text-success"><?= $counts['PASS'] ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card border-0 shadow-sm text-center p-3"><div class="text-muted small">Warnings</div><div class="fs-3 fw-bold text-warning"><?= $counts['WARNING'] ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card border-0 shadow-sm text-center p-3"><div class="text-muted small">Failed</div><div class="fs-3 fw-bold text-danger"><?= $counts['FAIL'] ?></div></div></div>
  </div>

  <div class="accordion" id="mcAccordion">
    <?php $i = 0; foreach ($grouped as $secName => $items): $i++; $secId = 'sec' . $i; ?>
      <div class="accordion-item mb-2 border-0 shadow-sm">
        <h2 class="accordion-header">
          <button class="accordion-button <?= $i > 1 ? 'collapsed' : '' ?> fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $secId ?>">
            <?= htmlspecialchars($secName, ENT_QUOTES, 'UTF-8') ?>
            <span class="badge bg-dark ms-2"><?= count($items) ?></span>
          </button>
        </h2>
        <div id="<?= $secId ?>" class="accordion-collapse collapse <?= $i === 1 ? 'show' : '' ?>" data-bs-parent="#mcAccordion">
          <div class="accordion-body p-0">
            <div class="table-responsive">
              <table class="table table-hover mb-0 small">
                <thead class="table-light"><tr><th>Check</th><th>Status</th><th>Detail</th><th>Recommendation</th></tr></thead>
                <tbody>
                  <?php foreach ($items as $it): ?>
                    <tr>
                      <td class="fw-medium"><?= htmlspecialchars($it['name'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><span class="badge bg-<?= $badgeMap[$it['status']] ?? 'secondary' ?>"><?= htmlspecialchars($it['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                      <td><?= htmlspecialchars($it['detail'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td class="text-muted"><?= htmlspecialchars($it['rec'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <?php if (!empty($tablesMeta)): ?>
      <div class="accordion-item mb-2 border-0 shadow-sm">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secTables">
            All Database Tables &amp; Exact Record Counts <span class="badge bg-dark ms-2"><?= count($tablesMeta) ?></span>
          </button>
        </h2>
        <div id="secTables" class="accordion-collapse collapse" data-bs-parent="#mcAccordion">
          <div class="accordion-body p-0">
            <div class="table-responsive">
              <table class="table table-sm table-hover mb-0 small">
                <thead class="table-light"><tr><th>Table</th><th>Engine</th><th>Collation</th><th class="text-end">Exact Rows</th></tr></thead>
                <tbody>
                  <?php foreach ($tablesMeta as $tm): $tn = (string)$tm['TABLE_NAME']; ?>
                    <tr>
                      <td class="fw-medium"><?= htmlspecialchars($tn, ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars((string)($tm['ENGINE'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars((string)($tm['TABLE_COLLATION'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                      <td class="text-end"><?= isset($tableRows[$tn]) ? number_format($tableRows[$tn]) : '—' ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
