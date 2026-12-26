<?php
/**
 * Standalone Cleanup Utility (cleanup.php)
 *
 * Zero framework dependencies (no CodeIgniter / Laravel).
 * Configure CLEANUP_TARGET_DIR below before using on a server.
 */

declare(strict_types=1);

// -----------------------------------------------------------------------------
// Configuration
// -----------------------------------------------------------------------------
// Dedicated directory whose CONTENTS may be cleaned up.
// Safety guards strictly prevent deleting outside this directory or deleting
// this script / its audit log.
const CLEANUP_TARGET_DIR    = __DIR__ . DIRECTORY_SEPARATOR . 'cleanup_target';
const CLEANUP_LOG_FILE      = __DIR__ . DIRECTORY_SEPARATOR . 'cleanup_audit.log';
const CLEANUP_PASSWORD_HASH = '$2y$12$D6bJvDZpncPnEdldujpdiOvtbhsEVAnL9N3eq11UpfYk8s0s0SMhm'; // password: vamsi
const CLEANUP_SESSION_NAME  = 'cleanup_util_sess';
const CLEANUP_IDLE_TIMEOUT  = 1800; // 30 minutes
const CLEANUP_PREVIEW_LIMIT = 500;  // Max rows rendered in preview table

// -----------------------------------------------------------------------------
// Security Headers & Session Bootstrap
// -----------------------------------------------------------------------------
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$isHttps = (
    (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') ||
    (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
);

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name(CLEANUP_SESSION_NAME);
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

// -----------------------------------------------------------------------------
// Helpers
// -----------------------------------------------------------------------------
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_client_ip(): string
{
    return (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function write_audit_log(string $event, string $detail = ''): void
{
    $line = sprintf(
        "[%s] [%s] [%s] %s%s",
        date('Y-m-d H:i:s'),
        get_client_ip(),
        $event,
        str_replace(["\r", "\n"], ' ', $detail),
        PHP_EOL
    );
    @file_put_contents(CLEANUP_LOG_FILE, $line, FILE_APPEND | LOCK_EX);
}

function read_recent_logs(int $maxLines = 40): array
{
    if (!is_file(CLEANUP_LOG_FILE) || !is_readable(CLEANUP_LOG_FILE)) {
        return [];
    }
    $lines = @file(CLEANUP_LOG_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!is_array($lines)) {
        return [];
    }
    return array_reverse(array_slice($lines, -$maxLines));
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $submitted): bool
{
    if (!is_string($submitted) || $submitted === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals((string)$_SESSION['csrf_token'], $submitted);
}

function is_authenticated(): bool
{
    if (empty($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
        return false;
    }
    $lastActivity = (int)($_SESSION['last_activity'] ?? 0);
    if ($lastActivity > 0 && (time() - $lastActivity) > CLEANUP_IDLE_TIMEOUT) {
        $_SESSION = [];
        session_destroy();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

function format_bytes(int $bytes): string
{
    if ($bytes < 1024) {
        return $bytes . ' B';
    }
    $units = ['KB', 'MB', 'GB', 'TB'];
    $value = (float)$bytes;
    foreach ($units as $unit) {
        $value /= 1024;
        if ($value < 1024 || $unit === 'TB') {
            return number_format($value, 2) . ' ' . $unit;
        }
    }
    return number_format($value, 2) . ' TB';
}

function normalize_path(string $path): string
{
    $p = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
    return rtrim($p, DIRECTORY_SEPARATOR);
}

/**
 * Validates that CLEANUP_TARGET_DIR exists, is a directory, and is NOT the
 * script's own directory, filesystem root, or a parent of the script.
 *
 * @return array{ok:bool, path:string, error:string}
 */
function resolve_safe_target(): array
{
    $raw = CLEANUP_TARGET_DIR;
    if (!is_dir($raw)) {
        return [
            'ok'    => false,
            'path'  => $raw,
            'error' => 'Configured target directory does not exist yet: ' . $raw,
        ];
    }

    $realTarget = realpath($raw);
    $realScript = realpath(__FILE__);
    $realSelfDir = realpath(__DIR__);

    if ($realTarget === false || $realScript === false || $realSelfDir === false) {
        return [
            'ok'    => false,
            'path'  => $raw,
            'error' => 'Unable to resolve real path for target directory.',
        ];
    }

    $tNorm = normalize_path($realTarget);
    $sNorm = normalize_path($realScript);
    $dNorm = normalize_path($realSelfDir);

    // Block root directories (e.g. "/" or "C:")
    if ($tNorm === '' || preg_match('/^[A-Za-z]:$/', $tNorm) === 1) {
        return [
            'ok'    => false,
            'path'  => $realTarget,
            'error' => 'Safety block: target directory cannot be a filesystem root.',
        ];
    }

    // Block same directory as cleanup.php or any parent directory containing cleanup.php
    $tLower = strtolower($tNorm);
    $sLower = strtolower($sNorm);
    $dLower = strtolower($dNorm);
    if (
        $tLower === $dLower ||
        strpos($sLower, $tLower . DIRECTORY_SEPARATOR) === 0
    ) {
        return [
            'ok'    => false,
            'path'  => $realTarget,
            'error' => 'Safety block: target directory must be a dedicated subdirectory and cannot contain cleanup.php.',
        ];
    }

    return [
        'ok'    => true,
        'path'  => $realTarget,
        'error' => '',
    ];
}

function is_protected_path(string $fullPath, string $realTarget): bool
{
    $realScript = realpath(__FILE__);
    $realLog    = realpath(CLEANUP_LOG_FILE);

    $candidate = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $fullPath);
    $target    = normalize_path($realTarget);

    $cLower = strtolower($candidate);
    $tLower = strtolower($target);

    // Must be strictly inside $realTarget (never equal to target root itself)
    if (strpos($cLower, $tLower . DIRECTORY_SEPARATOR) !== 0) {
        return true;
    }

    if ($realScript !== false && strtolower(normalize_path($realScript)) === $cLower) {
        return true;
    }

    if ($realLog !== false && strtolower(normalize_path($realLog)) === $cLower) {
        return true;
    }

    return false;
}

/**
 * Scans the target directory contents recursively without following symlinks.
 *
 * @return array{files:int, folders:int, symlinks:int, bytes:int, items:array<int,array{path:string,rel:string,type:string,size:int}>, truncated:bool}
 */
function scan_target_contents(string $realTarget): array
{
    $files    = 0;
    $folders  = 0;
    $symlinks = 0;
    $bytes    = 0;
    $items    = [];
    $truncated = false;

    $dirIter = new RecursiveDirectoryIterator(
        $realTarget,
        FilesystemIterator::SKIP_DOTS | FilesystemIterator::CURRENT_AS_FILEINFO
    );
    $iter = new RecursiveIteratorIterator($dirIter, RecursiveIteratorIterator::CHILD_FIRST);

    $prefixLen = strlen(normalize_path($realTarget)) + 1;

    foreach ($iter as $entry) {
        /** @var SplFileInfo $entry */
        $path = $entry->getPathname();
        if (is_protected_path($path, $realTarget)) {
            continue;
        }

        $rel = substr(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), $prefixLen);

        if ($entry->isLink()) {
            $symlinks++;
            $type = 'symlink';
            $size = 0;
        } elseif ($entry->isDir()) {
            $folders++;
            $type = 'folder';
            $size = 0;
        } else {
            $files++;
            $type = 'file';
            $size = max(0, (int)@$entry->getSize());
            $bytes += $size;
        }

        if (count($items) < CLEANUP_PREVIEW_LIMIT) {
            $items[] = [
                'path' => $path,
                'rel'  => $rel !== false ? $rel : $path,
                'type' => $type,
                'size' => $size,
            ];
        } else {
            $truncated = true;
        }
    }

    return [
        'files'     => $files,
        'folders'   => $folders,
        'symlinks'  => $symlinks,
        'bytes'     => $bytes,
        'items'     => $items,
        'truncated' => $truncated,
    ];
}

/**
 * Recursively deletes contents inside $realTarget while preserving $realTarget,
 * cleanup.php, and cleanup_audit.log.
 *
 * @return array{deleted_files:int, deleted_folders:int, deleted_symlinks:int, errors:array<int,string>}
 */
function execute_cleanup(string $realTarget): array
{
    $deletedFiles    = 0;
    $deletedFolders  = 0;
    $deletedSymlinks = 0;
    $errors          = [];

    $dirIter = new RecursiveDirectoryIterator(
        $realTarget,
        FilesystemIterator::SKIP_DOTS | FilesystemIterator::CURRENT_AS_FILEINFO
    );
    $iter = new RecursiveIteratorIterator($dirIter, RecursiveIteratorIterator::CHILD_FIRST);
    $prefixLen = strlen(normalize_path($realTarget)) + 1;

    foreach ($iter as $entry) {
        /** @var SplFileInfo $entry */
        $path = $entry->getPathname();
        $rel = substr(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), $prefixLen);

        if (is_protected_path($path, $realTarget)) {
            write_audit_log('SKIP_PROTECTED', (string)$rel);
            continue;
        }

        if ($entry->isLink()) {
            if (@unlink($path)) {
                $deletedSymlinks++;
                write_audit_log('DELETE_SYMLINK', (string)$rel);
            } else {
                $msg = 'Failed to remove symlink: ' . $rel;
                $errors[] = $msg;
                write_audit_log('DELETE_ERROR', $msg);
            }
        } elseif ($entry->isDir()) {
            if (@rmdir($path)) {
                $deletedFolders++;
                write_audit_log('DELETE_FOLDER', (string)$rel);
            } else {
                $msg = 'Failed to remove folder: ' . $rel;
                $errors[] = $msg;
                write_audit_log('DELETE_ERROR', $msg);
            }
        } else {
            if (@unlink($path)) {
                $deletedFiles++;
                write_audit_log('DELETE_FILE', (string)$rel);
            } else {
                $msg = 'Failed to remove file: ' . $rel;
                $errors[] = $msg;
                write_audit_log('DELETE_ERROR', $msg);
            }
        }
    }

    write_audit_log(
        'DELETE_SUMMARY',
        sprintf(
            'target=%s files=%d folders=%d symlinks=%d errors=%d',
            $realTarget,
            $deletedFiles,
            $deletedFolders,
            $deletedSymlinks,
            count($errors)
        )
    );

    return [
        'deleted_files'    => $deletedFiles,
        'deleted_folders'  => $deletedFolders,
        'deleted_symlinks' => $deletedSymlinks,
        'errors'           => $errors,
    ];
}

// -----------------------------------------------------------------------------
// Request Handling
// -----------------------------------------------------------------------------
$flashError   = '';
$flashSuccess = '';
$view         = 'dashboard'; // 'dashboard' | 'dryrun' | 'confirm' | 'result'
$deleteResult = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    $token  = (string)($_POST['csrf_token'] ?? '');

    if (!verify_csrf($token)) {
        $flashError = 'Invalid or expired security token (CSRF). Please try again.';
    } elseif ($action === 'login') {
        $password = (string)($_POST['password'] ?? '');
        if (password_verify($password, CLEANUP_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION['authenticated'] = true;
            $_SESSION['last_activity'] = time();
            $_SESSION['csrf_token']    = bin2hex(random_bytes(32));
            write_audit_log('LOGIN', 'Authenticated successfully');
        } else {
            write_audit_log('LOGIN_FAILED', 'Invalid password attempt');
            $flashError = 'Incorrect password.';
        }
    } elseif ($action === 'logout') {
        write_audit_log('LOGOUT', 'Session ended');
        $_SESSION = [];
        session_destroy();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } elseif (!is_authenticated()) {
        $flashError = 'Please log in to continue.';
    } elseif ($action === 'dryrun') {
        $target = resolve_safe_target();
        if (!$target['ok']) {
            $flashError = $target['error'];
        } else {
            $view = 'dryrun';
            write_audit_log('DRY_RUN', 'Previewed contents of ' . $target['path']);
        }
    } elseif ($action === 'confirm') {
        $target = resolve_safe_target();
        if (!$target['ok']) {
            $flashError = $target['error'];
        } else {
            $view = 'confirm';
        }
    } elseif ($action === 'execute') {
        $confirmText  = trim((string)($_POST['confirm_text'] ?? ''));
        $finalChecked = isset($_POST['final_ack']) && $_POST['final_ack'] === '1';
        $target       = resolve_safe_target();

        if (!$target['ok']) {
            $flashError = $target['error'];
            $view = 'dashboard';
        } elseif ($confirmText !== 'DELETE') {
            $flashError = 'You must type DELETE (exact uppercase) to confirm deletion.';
            $view = 'confirm';
        } elseif (!$finalChecked) {
            $flashError = 'Please check the final confirmation box before deleting.';
            $view = 'confirm';
        } else {
            $deleteResult = execute_cleanup($target['path']);
            $view = 'result';
            if (empty($deleteResult['errors'])) {
                $flashSuccess = 'Cleanup completed successfully.';
            } else {
                $flashError = 'Cleanup completed with ' . count($deleteResult['errors']) . ' error(s). Review the details below.';
            }
        }
    }
}

$authenticated = is_authenticated();
$targetInfo    = $authenticated ? resolve_safe_target() : ['ok' => false, 'path' => CLEANUP_TARGET_DIR, 'error' => ''];
$scan          = ($authenticated && $targetInfo['ok']) ? scan_target_contents($targetInfo['path']) : null;
$recentLogs    = $authenticated ? read_recent_logs(35) : [];
$tokenValue    = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cleanup Utility</title>
  <style>
    :root {
      --navy: #0A2035;
      --navy-soft: #13314F;
      --gold: #D9A441;
      --gold-dark: #BA8727;
      --danger: #B91C1C;
      --danger-bg: #FEF2F2;
      --ok: #0F766E;
      --ok-bg: #F0FDFA;
      --bg: #F4F6F9;
      --card: #FFFFFF;
      --border: #E2E8F0;
      --text: #1E293B;
      --muted: #64748B;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.5;
    }
    .topbar {
      background: var(--navy);
      color: #fff;
      padding: 16px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      border-bottom: 3px solid var(--gold);
    }
    .topbar h1 { margin: 0; font-size: 18px; font-weight: 700; letter-spacing: 0.2px; }
    .topbar .sub { font-size: 12px; color: #CBD5E1; }
    .container { max-width: 1080px; margin: 28px auto; padding: 0 18px 40px; }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 22px;
      margin-bottom: 20px;
      box-shadow: 0 1px 3px rgba(10, 32, 53, 0.06);
    }
    .login-card { max-width: 420px; margin: 80px auto; }
    .card h2 { margin: 0 0 8px; font-size: 18px; color: var(--navy); }
    .muted { color: var(--muted); font-size: 13.5px; }
    .alert {
      padding: 12px 15px;
      border-radius: 8px;
      margin-bottom: 18px;
      font-size: 14px;
      border: 1px solid transparent;
    }
    .alert-error { background: var(--danger-bg); color: var(--danger); border-color: #FECACA; }
    .alert-ok { background: var(--ok-bg); color: var(--ok); border-color: #99F6E4; }
    .alert-warn { background: #FFFBEB; color: #92400E; border-color: #FDE68A; }
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 14px;
      margin: 18px 0;
    }
    .stat {
      background: #F8FAFC;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 16px;
    }
    .stat .val { font-size: 26px; font-weight: 700; color: var(--navy); line-height: 1.2; }
    .stat .lbl { font-size: 12.5px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; margin-top: 4px; }
    .path-box {
      background: #F1F5F9;
      border: 1px solid var(--border);
      border-radius: 6px;
      padding: 10px 12px;
      font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
      font-size: 13px;
      word-break: break-all;
      color: var(--navy);
    }
    .btn-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; align-items: center; }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 10px 18px;
      font-size: 14px;
      font-weight: 600;
      border-radius: 7px;
      border: 1px solid transparent;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.15s ease, opacity 0.15s ease;
    }
    .btn:disabled { opacity: 0.55; cursor: not-allowed; }
    .btn-navy { background: var(--navy); color: #fff; }
    .btn-navy:hover { background: var(--navy-soft); }
    .btn-gold { background: var(--gold); color: var(--navy); }
    .btn-gold:hover { background: var(--gold-dark); color: #fff; }
    .btn-danger { background: var(--danger); color: #fff; }
    .btn-danger:hover { background: #991B1B; }
    .btn-outline { background: #fff; color: var(--text); border-color: #CBD5E1; }
    .btn-outline:hover { background: #F8FAFC; }
    .btn-sm { padding: 6px 12px; font-size: 13px; }
    input[type="password"], input[type="text"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #CBD5E1;
      border-radius: 7px;
      font-size: 14px;
      color: var(--text);
    }
    input[type="password"]:focus, input[type="text"]:focus {
      outline: none;
      border-color: var(--navy);
      box-shadow: 0 0 0 3px rgba(10, 32, 53, 0.12);
    }
    label.field-lbl { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--navy); }
    .table-wrap { max-height: 360px; overflow: auto; border: 1px solid var(--border); border-radius: 8px; margin-top: 14px; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { padding: 9px 12px; text-align: left; border-bottom: 1px solid var(--border); }
    th { background: #F8FAFC; position: sticky; top: 0; font-weight: 600; color: var(--navy); }
    td.mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12.5px; word-break: break-all; }
    .badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
    }
    .b-file { background: #E0F2FE; color: #0369A1; }
    .b-folder { background: #FEF3C7; color: #92400E; }
    .b-symlink { background: #EDE9FE; color: #6D28D9; }
    .log-box {
      background: #0F172A;
      color: #E2E8F0;
      border-radius: 8px;
      padding: 12px 14px;
      font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
      font-size: 12px;
      max-height: 240px;
      overflow: auto;
      line-height: 1.55;
    }
    .check-row {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-top: 14px;
      font-size: 14px;
      cursor: pointer;
    }
  </style>
</head>
<body>

<div class="topbar">
  <div>
    <h1>Directory Cleanup Utility</h1>
    <div class="sub">Standalone PHP &middot; Restricted recursive cleanup with audit logging</div>
  </div>
  <?php if ($authenticated): ?>
    <form method="post" style="margin:0;">
      <input type="hidden" name="csrf_token" value="<?php echo h($tokenValue); ?>">
      <input type="hidden" name="action" value="logout">
      <button type="submit" class="btn btn-outline btn-sm">Logout</button>
    </form>
  <?php endif; ?>
</div>

<div class="container">
  <?php if ($flashError !== ''): ?>
    <div class="alert alert-error"><?php echo h($flashError); ?></div>
  <?php endif; ?>
  <?php if ($flashSuccess !== ''): ?>
    <div class="alert alert-ok"><?php echo h($flashSuccess); ?></div>
  <?php endif; ?>

  <?php if (!$authenticated): ?>
    <div class="card login-card">
      <h2>Sign In</h2>
      <p class="muted" style="margin-top:0;">Enter the cleanup password to access the dashboard.</p>
      <form method="post" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?php echo h($tokenValue); ?>">
        <input type="hidden" name="action" value="login">
        <div style="margin-bottom:14px;">
          <label class="field-lbl" for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter password" required autofocus>
        </div>
        <button type="submit" class="btn btn-navy" style="width:100%;">Login</button>
      </form>
    </div>

  <?php elseif ($view === 'confirm' && $targetInfo['ok'] && $scan !== null): ?>
    <div class="card" style="border-color:#FECACA;">
      <h2 style="color:var(--danger);">Confirm Permanent Deletion</h2>
      <p class="muted">
        You are about to permanently delete all contents inside the dedicated target directory below.
        The directory itself, <code>cleanup.php</code>, and <code>cleanup_audit.log</code> will NOT be deleted.
      </p>

      <div class="path-box" style="margin:12px 0;"><?php echo h($targetInfo['path']); ?></div>

      <div class="stats">
        <div class="stat"><div class="val"><?php echo $scan['files']; ?></div><div class="lbl">Files to Delete</div></div>
        <div class="stat"><div class="val"><?php echo $scan['folders']; ?></div><div class="lbl">Folders to Delete</div></div>
        <div class="stat"><div class="val"><?php echo $scan['symlinks']; ?></div><div class="lbl">Symlinks</div></div>
        <div class="stat"><div class="val"><?php echo h(format_bytes($scan['bytes'])); ?></div><div class="lbl">Total Size</div></div>
      </div>

      <div class="alert alert-warn">
        This operation is irreversible. Please verify the path and counts before proceeding.
      </div>

      <form method="post" id="finalDeleteForm" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?php echo h($tokenValue); ?>">
        <input type="hidden" name="action" value="execute">

        <div style="max-width:340px;">
          <label class="field-lbl" for="confirm_text">Type <code>DELETE</code> to confirm</label>
          <input type="text" id="confirm_text" name="confirm_text" placeholder="DELETE" required>
        </div>

        <label class="check-row">
          <input type="checkbox" id="final_ack" name="final_ack" value="1" required>
          <span>I understand this action is permanent and will recursively remove all items inside the configured directory.</span>
        </label>

        <div class="btn-row">
          <button type="submit" id="executeDeleteBtn" class="btn btn-danger" disabled>Permanently Delete All Items</button>
          <a href="<?php echo h((string)$_SERVER['PHP_SELF']); ?>" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>

    <script>
      (function () {
        var input = document.getElementById('confirm_text');
        var ack = document.getElementById('final_ack');
        var btn = document.getElementById('executeDeleteBtn');
        var form = document.getElementById('finalDeleteForm');

        function sync() {
          btn.disabled = !(input.value.trim() === 'DELETE' && ack.checked);
        }
        input.addEventListener('input', sync);
        ack.addEventListener('change', sync);

        form.addEventListener('submit', function (e) {
          if (input.value.trim() !== 'DELETE' || !ack.checked) {
            e.preventDefault();
            return;
          }
          if (!window.confirm('FINAL CONFIRMATION: Permanently delete all files and folders inside the configured directory?')) {
            e.preventDefault();
          }
        });
      })();
    </script>

  <?php else: ?>
    <?php if ($view === 'result' && $deleteResult !== null): ?>
      <div class="card">
        <h2>Deletion Summary</h2>
        <div class="stats">
          <div class="stat"><div class="val"><?php echo $deleteResult['deleted_files']; ?></div><div class="lbl">Files Deleted</div></div>
          <div class="stat"><div class="val"><?php echo $deleteResult['deleted_folders']; ?></div><div class="lbl">Folders Deleted</div></div>
          <div class="stat"><div class="val"><?php echo $deleteResult['deleted_symlinks']; ?></div><div class="lbl">Symlinks Removed</div></div>
          <div class="stat"><div class="val"><?php echo count($deleteResult['errors']); ?></div><div class="lbl">Errors</div></div>
        </div>
        <?php if (!empty($deleteResult['errors'])): ?>
          <div class="alert alert-error">
            <?php foreach ($deleteResult['errors'] as $err): ?>
              <div><?php echo h($err); ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="card">
      <h2>Cleanup Dashboard</h2>
      <p class="muted" style="margin-top:0;">Configured target directory (deletion is strictly restricted to contents inside this folder):</p>
      <div class="path-box"><?php echo h($targetInfo['path']); ?></div>

      <?php if (!$targetInfo['ok']): ?>
        <div class="alert alert-warn" style="margin-top:16px;">
          <?php echo h($targetInfo['error']); ?><br>
          Update <code>CLEANUP_TARGET_DIR</code> in <code>cleanup.php</code> or create the folder to inspect it.
        </div>
      <?php elseif ($scan !== null): ?>
        <div class="stats">
          <div class="stat"><div class="val"><?php echo $scan['files']; ?></div><div class="lbl">Files</div></div>
          <div class="stat"><div class="val"><?php echo $scan['folders']; ?></div><div class="lbl">Folders</div></div>
          <div class="stat"><div class="val"><?php echo $scan['symlinks']; ?></div><div class="lbl">Symlinks</div></div>
          <div class="stat"><div class="val"><?php echo h(format_bytes($scan['bytes'])); ?></div><div class="lbl">Total Size</div></div>
        </div>

        <div class="btn-row">
          <form method="post" style="margin:0;">
            <input type="hidden" name="csrf_token" value="<?php echo h($tokenValue); ?>">
            <input type="hidden" name="action" value="dryrun">
            <button type="submit" class="btn btn-gold">Dry-Run Preview</button>
          </form>

          <?php if (($scan['files'] + $scan['folders'] + $scan['symlinks']) > 0): ?>
            <form method="post" style="margin:0;">
              <input type="hidden" name="csrf_token" value="<?php echo h($tokenValue); ?>">
              <input type="hidden" name="action" value="confirm">
              <button type="submit" class="btn btn-danger">Delete Contents&hellip;</button>
            </form>
          <?php else: ?>
            <span class="muted">Directory is already empty.</span>
          <?php endif; ?>

          <a href="<?php echo h((string)$_SERVER['PHP_SELF']); ?>" class="btn btn-outline">Refresh</a>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($view === 'dryrun' && $targetInfo['ok'] && $scan !== null): ?>
      <div class="card">
        <h2>Dry-Run Deletion Preview <span class="badge b-folder">No files deleted</span></h2>
        <p class="muted" style="margin-top:0;">
          Showing <?php echo count($scan['items']); ?> of <?php echo ($scan['files'] + $scan['folders'] + $scan['symlinks']); ?> item(s) that would be deleted in child-first order.
          <?php if ($scan['truncated']): ?> (Preview capped at <?php echo CLEANUP_PREVIEW_LIMIT; ?> entries.)<?php endif; ?>
        </p>
        <?php if (empty($scan['items'])): ?>
          <div class="alert alert-ok">Nothing to delete — the target directory is empty.</div>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th style="width:100px;">Type</th>
                  <th>Relative Path</th>
                  <th style="width:120px;">Size</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($scan['items'] as $item): ?>
                  <tr>
                    <td>
                      <span class="badge b-<?php echo h($item['type']); ?>"><?php echo h($item['type']); ?></span>
                    </td>
                    <td class="mono"><?php echo h($item['rel']); ?></td>
                    <td><?php echo $item['type'] === 'file' ? h(format_bytes($item['size'])) : '&mdash;'; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="btn-row">
            <form method="post" style="margin:0;">
              <input type="hidden" name="csrf_token" value="<?php echo h($tokenValue); ?>">
              <input type="hidden" name="action" value="confirm">
              <button type="submit" class="btn btn-danger">Proceed to Delete Confirmation&hellip;</button>
            </form>
            <a href="<?php echo h((string)$_SERVER['PHP_SELF']); ?>" class="btn btn-outline">Close Preview</a>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="card">
      <h2>Recent Deletion &amp; Access Log</h2>
      <?php if (empty($recentLogs)): ?>
        <p class="muted" style="margin:0;">No log entries recorded yet.</p>
      <?php else: ?>
        <div class="log-box">
          <?php foreach ($recentLogs as $logLine): ?>
            <div><?php echo h($logLine); ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
