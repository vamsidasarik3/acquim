# AcquiMerge — Project Architecture

## 1. Directory Structure

```text
G:/xampp/htdocs/custom/public_html/
├── index.php                       # Frontend CI3 front controller
├── .htaccess                       # Apache rewrite + SetEnv OAuth credentials (gitignored)
├── .gitignore                      # Strict exclusions (uploads, backups, private configs, malware scripts)
├── deploy.sh                       # Non-destructive production deploy script
├── DEPLOYMENT.md                   # Git & deployment runbook
├── application/                    # Frontend CodeIgniter 3 application
│   ├── config/
│   │   ├── autoload.php            # Libraries: database, email, session | Helpers: url
│   │   ├── config.php              # Dynamic base_url, security flags (gitignored)
│   │   ├── constants.php           # ADMIN_SESSION, SHOP_SESSION, EMPLOYEE_SESSION, USER_SESSION
│   │   ├── database.php            # MySQL/MariaDB 'aqua' connection (gitignored)
│   │   ├── email.php               # Env-driven SMTP configuration
│   │   ├── oauth.php               # Env-driven Google & LinkedIn OIDC config
│   │   └── routes.php              # 163 URL mappings -> Welcome/*
│   ├── controllers/
│   │   └── Welcome.php             # Monolithic god-controller (~220 KB, 174 public methods)
│   ├── libraries/
│   │   ├── Format.php              # Legacy REST format helper
│   │   ├── JWT.php                 # Legacy JWT helper
│   │   ├── OAuthService.php        # Active Google/LinkedIn OIDC Authorization Code + PKCE/JWKS service
│   │   ├── REST_Controller.php     # Legacy REST base controller
│   │   └── vendor/                 # Composer Google API Client (gitignored)
│   ├── models/
│   │   ├── Category_model.php      # Legacy category helpers
│   │   ├── Common_model.php        # Primary generic CRUD wrapper used everywhere
│   │   ├── Customer_oauth_model.php# Active OAuth identity linking model (customer_oauth)
│   │   ├── Products.php            # Legacy e-commerce model
│   │   └── SessionModel.php        # Legacy session helper
│   └── views/                      # 47 PHP view files (no Blade)
│       ├── layouts/auth_head.php   # Shared auth/error <head> partial
│       ├── partials/
│       │   ├── opportunity_card.php
│       │   └── opportunities_listing_v2.php
│       ├── navbar.php, footer.php  # Shared global layout partials
│       ├── index.php               # Homepage V2
│       ├── sellerpanel.php         # Seller Dashboard (tabbed SPA-style view)
│       ├── buyerpanel.php          # Buyer Dashboard (tabbed SPA-style view)
│       └── ...                     # Auth, listing, detail, service, legal, error views
├── home/assets/
│   ├── css/
│   │   ├── style.css               # Legacy frontend CSS
│   │   ├── acquimer-theme.css      # V1/V3 global Navy & Gold design system
│   │   ├── acquimer-portal.css     # Seller & Buyer portal design layer
│   │   ├── acquimer-v2.css         # Homepage V2 & Listings V2 layer
│   │   └── acquimer-motion.css     # GPU-composited motion design system
│   ├── js/
│   │   ├── acquimer-theme.js       # Navbar scroll, bookmarks, counters, eye toggle
│   │   └── acquimer-motion.js      # IntersectionObserver reveals, parallax, submit spinner
│   └── img/theme/                  # Corporate photography assets
├── system/                         # CodeIgniter 3.1.13 core
├── upload/channels/                # Runtime uploaded documents/images (gitignored)
├── acquimer_admin/                 # Separate CI3 Admin instance (modernized UI)
├── brokerpannel/                   # Separate CI3 Broker instance
├── employeepannel/                 # Separate CI3 Employee instance
├── investerpanel/                  # Separate CI3 Investor instance
├── backup/                         # Historical backups (gitignored)
└── documentation/application-analysis/  # This analysis suite
```

## 2. Architectural Pattern

- **Classic CI3 MVC (heavily controller-centric):** Almost all SQL queries, validation, file uploads, and email dispatch live directly inside `Welcome.php` instead of service classes or domain models.
- **Generic Repository Model:** `Common_model.php` provides generic table-name CRUD (`getSingleRecordById`, `getAllRecordsOrderById`, `addRecords`, `updateRecords`, `deleteRecords`). Controllers pass raw table name strings and associative arrays directly.
- **Single-Page Tabbed Portals:** Both `sellerpanel.php` and `buyerpanel.php` render **all** modules into one HTML document and toggle visibility client-side via `showTab(tabId)` JavaScript rather than separate routes/controllers.
- **Shared Database Coupling:** All 5 CI3 instances read and write directly to the same `aqua` database with zero API layer and zero database-level foreign keys.

## 3. Configuration & Security Flags (All 5 Instances)

| Setting | Current Value | Impact |
|---|---|---|
| `csrf_protection` | `FALSE` | All POST forms/AJAX endpoints lack CSRF token verification |
| `global_xss_filtering` | `FALSE` | Output escaping depends on manual `htmlspecialchars()` calls |
| `cookie_secure` | `FALSE` | Session cookies not forced HTTPS-only |
| `cookie_httponly` | `FALSE` | Session cookies readable from JavaScript |
| `sess_driver` | `'files'` | File-based sessions (`ci_sessions` DB table is unused) |
| `enable_hooks` | `FALSE` | No global auth/logging hooks |

## 4. Autoload Configuration (Frontend)

- **Libraries:** `database`, `email`, `session`
- **Helpers:** `url`
- **Models:** *(none autoloaded; controllers load `Common_model` manually)*

## 5. File Upload & Storage Architecture

- Primary upload handler: `Welcome::uploadchannelfile($key)` (`application/controllers/Welcome.php:6473`).
- Destination: `FCPATH . 'upload/channels/'` (frontend) and `acquimer_admin/upload/channels/` (admin).
- Admin avatar uploads: `acquimer_admin/upload/admin/`.
- Multiple images/documents are stored as **JSON-encoded filename arrays** (e.g. `["file1.jpg","file2.jpg"]`) in `TEXT` columns (`oppounity.image`, `oppounity.perposal_doc`, etc.), while single uploads store bare filenames (`customerlist.profile_image`, `assign_ageeement.document`, `doc_upload.pan_card`).
- Cross-instance lookup: Frontend views check both `FCPATH . 'upload/channels/'` and `FCPATH . 'acquimer_admin/upload/channels/'`.

## 6. Email & OAuth Architecture

- **Frontend Email:** Env-driven CI3 email library in `application/config/email.php` (`SMTP_HOST`, `SMTP_PORT`, `SMTP_CRYPTO`, `SMTP_USER`, `SMTP_PASS`, `SMTP_FROM_EMAIL`, `SMTP_FROM_NAME`). Falls back to `mail` protocol if SMTP env vars are unset.
- **OAuth 2.0 / OIDC:** `application/libraries/OAuthService.php` + `application/config/oauth.php` + `application/models/Customer_oauth_model.php` supporting Google (PKCE + JWKS) and LinkedIn (OIDC + JWKS) backed by `customer_oauth`.
- **Admin & Sub-Panels Email:** Still use raw PHP `mail()` with hardcoded `From: support@acquimerge.com` headers.

## 7. Scheduled Jobs & Background Processes

- **In-app cron / queues:** None exist inside CodeIgniter.
- **Server-level crontab:** `UNVERIFIED` (requires SSH access to production host).
