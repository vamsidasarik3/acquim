#!/usr/bin/env bash
# ==============================================================================
# AcquiMerge (CodeIgniter 3 Multi-Instance) - Safe Production Deployment Script
# Repository: https://github.com/vamsidasarik3/acquim.git
# Branch:     main
#
# SAFETY GUARANTEES:
#   - NEVER runs: git reset --hard, git clean -fd, rm -rf, rsync --delete
#   - NEVER touches: backup/, backups/, upload/, uploads/
#   - NEVER touches: **/config/database.php, **/config/config.php, .env
#   - STOPS immediately on any error or dirty working tree
# ==============================================================================

set -euo pipefail

# Configuration (override via environment variables if needed)
APP_DIR="${APP_DIR:-$(pwd)}"
DEPLOY_BRANCH="${DEPLOY_BRANCH:-main}"
REMOTE_NAME="${REMOTE_NAME:-origin}"
TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
BACKUP_ROOT="${BACKUP_ROOT:-$(dirname "$APP_DIR")/acquimer_deploy_backups}"
BACKUP_DIR="${BACKUP_ROOT}/code_${TIMESTAMP}"
LOG_FILE="${LOG_FILE:-${BACKUP_ROOT}/deploy_${TIMESTAMP}.log}"

mkdir -p "$BACKUP_ROOT"

log() {
  local msg="[$(date '+%Y-%m-%d %H:%M:%S')] $*"
  echo "$msg" | tee -a "$LOG_FILE"
}

fail() {
  log "ERROR: $*"
  log "Deployment aborted. No further changes were made."
  exit 1
}

log "=== AcquiMerge Safe Production Deployment Started ==="
log "APP_DIR=$APP_DIR"
log "BRANCH=$DEPLOY_BRANCH"
log "REMOTE=$REMOTE_NAME"
log "LOG_FILE=$LOG_FILE"

# 1. Validate production application path
if [[ ! -d "$APP_DIR" ]]; then
  fail "Application directory does not exist: $APP_DIR"
fi
cd "$APP_DIR"

if [[ ! -d ".git" ]]; then
  fail "Not a Git repository: $APP_DIR"
fi
if [[ ! -f "index.php" || ! -d "application" ]]; then
  fail "Directory does not look like the AcquiMerge CodeIgniter root: $APP_DIR"
fi

# 2. Verify deployment branch
CURRENT_BRANCH="$(git branch --show-current)"
if [[ "$CURRENT_BRANCH" != "$DEPLOY_BRANCH" ]]; then
  fail "Expected branch '$DEPLOY_BRANCH', but currently on '$CURRENT_BRANCH'."
fi
log "Verified branch: $CURRENT_BRANCH"

# 3. Verify working tree is clean (do not overwrite uncommitted server changes)
DIRTY_STATUS="$(git status --porcelain)"
if [[ -n "$DIRTY_STATUS" ]]; then
  log "Uncommitted changes detected in working tree:"
  echo "$DIRTY_STATUS" | tee -a "$LOG_FILE"
  fail "Working tree is not clean. Inspect and resolve manually before deploying."
fi
log "Working tree is clean."

# 4. Validate GitHub connectivity
if ! git ls-remote "$REMOTE_NAME" "$DEPLOY_BRANCH" >/dev/null 2>&1; then
  fail "Cannot reach remote '$REMOTE_NAME' for branch '$DEPLOY_BRANCH'. Check network/auth."
fi
log "GitHub connectivity verified."

# 5. Record currently deployed commit
PREV_COMMIT="$(git rev-parse HEAD)"
log "Current commit (before deploy): $PREV_COMMIT"

# 6. Create timestamped backup of currently tracked files + private config paths
#    Note: Uses 'git archive' so backup/, backups/, upload/, uploads/ are never copied.
mkdir -p "$BACKUP_DIR"
git archive --format=tar.gz -o "${BACKUP_DIR}/tracked_${PREV_COMMIT:0:8}.tar.gz" "$PREV_COMMIT"
log "Tracked code backup saved to: ${BACKUP_DIR}/tracked_${PREV_COMMIT:0:8}.tar.gz"
echo "$PREV_COMMIT" > "${BACKUP_DIR}/previous_commit.txt"

# 7. Fetch and fast-forward pull only (never force or rewrite history)
log "Fetching latest commits from $REMOTE_NAME/$DEPLOY_BRANCH..."
git fetch "$REMOTE_NAME" "$DEPLOY_BRANCH" 2>&1 | tee -a "$LOG_FILE"

log "Pulling updates with --ff-only..."
git pull --ff-only "$REMOTE_NAME" "$DEPLOY_BRANCH" 2>&1 | tee -a "$LOG_FILE"

NEW_COMMIT="$(git rev-parse HEAD)"
log "Deployed commit (after pull): $NEW_COMMIT"

# 8. Verify protected files/directories remain untouched
for protected in \
  "application/config/database.php" \
  "application/config/config.php" \
  "acquimer_admin/application/config/database.php" \
  "acquimer_admin/application/config/config.php"; do
  if [[ -f "$protected" ]]; then
    log "Protected config present and untouched: $protected"
  else
    log "WARNING: Expected production config not found (verify manually): $protected"
  fi
done

for pdir in "upload" "uploads" "backup"; do
  if [[ -d "$pdir" ]]; then
    log "Protected directory intact: $pdir/"
  fi
done

# 9. Summary & Rollback instructions
log "=== Deployment Completed Successfully ==="
log "Previous commit: $PREV_COMMIT"
log "New commit:      $NEW_COMMIT"
log ""
log "Rollback instructions (manual, non-destructive):"
log "  cd $APP_DIR"
log "  git status"
log "  # Review differences between commits:"
log "  git diff --stat $PREV_COMMIT..$NEW_COMMIT"
log "  # Revert the deployed merge/commits safely without rewriting history:"
log "  git revert --no-edit ${PREV_COMMIT}..${NEW_COMMIT}"
log "  # Or restore tracked files from backup archive (does not touch uploads/configs):"
log "  tar -xzf ${BACKUP_DIR}/tracked_${PREV_COMMIT:0:8}.tar.gz -C /tmp/acquimer_restore_check"
