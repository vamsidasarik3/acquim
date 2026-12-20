# AcquiMerge Deployment Guide

> **Note:** AcquiMerge is a **CodeIgniter 3 multi-instance PHP application** (not Laravel). It consists of the root frontend application plus four panel sub-applications:
> - Frontend root (`application/`, `system/`, `index.php`)
> - `acquimer_admin/`
> - `brokerpannel/`
> - `employeepannel/`
> - `investerpanel/`

---

## 1. GitHub Repository Information

- **Repository URL:** `https://github.com/vamsidasarik3/acquim.git`
- **Remote Name:** `origin`
- **Primary Branch:** `main`

---

## 2. Initial Git Setup (Local)

```bash
git init
git remote add origin https://github.com/vamsidasarik3/acquim.git
git branch -M main
```

Always confirm `.gitignore` is in place **before** staging files.

---

## 3. Protected Directories & Excluded Files

The following are strictly excluded in `.gitignore` and must **never** be committed, uploaded, or overwritten during deployment:

- **Backups:** `backup/`, `backups/`, `**/backup/`, `**/backups/`
- **User Uploads:** `upload/`, `uploads/`, `**/upload/`, `**/uploads/`
- **CodeIgniter Private Configs:** `**/config/database.php`, `**/config/config.php`
- **Environment / Secrets:** `.env`, `.env.*` (except `.env.example`)
- **Dependencies:** `/vendor/`, `**/libraries/vendor/`, `node_modules/`
  - *Note:* Frontend UI theme plugins under `application/assets/vendor/` and `*/application/assets/vendor/` **are kept** so CSS/JS assets continue to work.
- **Runtime Logs & Cache:** `error_log`, `**/error_log`, `*.log`, `*.tmp`, `**/application/logs/*`, `**/application/cache/*`
- **Archives & DB Dumps:** `*.sql`, `*.sql.gz`, `*.dump`, `*.bak`, `*.zip`, `*.tar`, `*.tar.gz`, `*.rar`, `*.7z`
- **Hosting / DB Tools:** `cgi-bin/`, `**/cgi-bin/`, `adminer/`, `php.ini`, `.user.ini`, `info.php`
- **Suspicious/unrelated root PHP scripts** (excluded pending manual security review): `wp-*.php`, `cache-*.php`, `class-wp-*.php`, `upgrade-*.php`, `pulispdr.php`, `unZIPpeRlik.php`, etc.

Environment-driven config files (`application/config/email.php` and `application/config/oauth.php`) contain **no hardcoded secrets** — they read exclusively from server environment variables (`SMTP_*`, `GOOGLE_*`, `LINKEDIN_*`).

---

## 4. Daily Commit & Push Workflow

```bash
# 1. Inspect changes
git status

# 2. Stage intended files
git add .

# 3. Verify no forbidden files are staged
git diff --cached --name-only | grep -iE 'backup|upload|config/database\.php|config/config\.php|\.env|\.sql$|\.zip$' || echo "Clean"

# 4. Commit and push
git commit -m "Describe your change"
git push origin main
```

Never use `git push --force`.

---

## 5. Production Server Preparation (First Time)

1. SSH into the production server and inspect `public_html`.
2. Back up the live database and application files **outside** `public_html` before connecting Git:
   ```bash
   mkdir -p ~/acquimer_backups
   mysqldump -u <DB_USER> -p <DB_NAME> > ~/acquimer_backups/aqua_$(date +%Y%m%d_%H%M%S).sql
   ```
3. Confirm existing `upload/`, `uploads/`, `backup/`, and all `**/config/database.php` & `**/config/config.php` files exist and record their permissions.
4. Set required server environment variables (Apache `SetEnv` or PHP-FPM/cPanel env config) for:
   - `APP_BASE_URL`
   - `SMTP_HOST`, `SMTP_PORT`, `SMTP_CRYPTO`, `SMTP_USER`, `SMTP_PASS`, `SMTP_FROM_EMAIL`, `SMTP_FROM_NAME`
   - `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`
   - `LINKEDIN_CLIENT_ID`, `LINKEDIN_CLIENT_SECRET`, `LINKEDIN_REDIRECT_URI`
5. Ensure `application/libraries/vendor/` (Google API Client) remains on the server since it is excluded from Git.
6. Connect the production directory to Git safely (do **not** overwrite existing files):
   ```bash
   cd /path/to/public_html
   git init
   git remote add origin https://github.com/vamsidasarik3/acquim.git
   git fetch origin
   git branch -M main
   # Compare differences before checking out!
   git status
   ```

---

## 6. Deployment Script Usage

On the production server:

```bash
chmod +x deploy.sh
APP_DIR=/path/to/public_html ./deploy.sh
```

What `deploy.sh` does:
1. Validates `APP_DIR` is the AcquiMerge CodeIgniter root on branch `main`.
2. Stops immediately if there are uncommitted changes on the server.
3. Verifies GitHub connectivity.
4. Creates a timestamped `git archive` backup outside `APP_DIR`.
5. Records the previous commit hash.
6. Runs `git fetch origin main` and `git pull --ff-only origin main`.
7. Verifies protected config files and upload/backup directories remain intact.
8. Logs every step to `../acquimer_deploy_backups/deploy_<TIMESTAMP>.log`.

`deploy.sh` **never** runs `git reset --hard`, `git clean -fd`, `rm -rf`, `rsync --delete`, or destructive database commands.

---

## 7. Backup & Rollback Procedures

To roll back the latest deployment safely:

```bash
cd /path/to/public_html
git log --oneline -n 5
git revert --no-edit <BAD_COMMIT_HASH>
```

To inspect a previous backup archive without overwriting production uploads or configs:

```bash
ls -lh ../acquimer_deploy_backups/
tar -xzf ../acquimer_deploy_backups/code_<TIMESTAMP>/tracked_<HASH>.tar.gz -C /tmp/acquimer_restore_check
```

---

## 8. Post-Deployment Verification Checklist

- [ ] Homepage loads with CSS/JS/images intact.
- [ ] User registration, OTP email, login, and forgot password work.
- [ ] Admin login (`/acquimer_admin/`), dashboard, All Users, and Opportunities (`/acquimer_admin/allopportunities`) work.
- [ ] Existing `brokerpannel/`, `employeepannel/`, and `investerpanel/` remain unaffected.
- [ ] Uploaded files under `upload/` and `uploads/` remain accessible.
- [ ] Check server `error_log` files for any new PHP or DB errors.

---

## 9. Troubleshooting Commands

```bash
# Check Git status and active branch
git status && git branch -vv

# View recent deployed commits
git log --oneline -n 10

# Inspect what changed in the last pull
git diff --stat HEAD~1..HEAD

# Tail PHP error logs
tail -n 50 error_log
tail -n 50 acquimer_admin/error_log
```
