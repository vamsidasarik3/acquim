# AcquiMerge — Application Overview

> **Important Architecture Clarification:** Although the audit prompt references Laravel/Blade (`web.php`, `api.php`), this codebase is a **multi-instance CodeIgniter 3.1.13 PHP application** (no Laravel, no Blade, no `web.php`/`api.php`). All findings below are derived directly from the source code and the live `aqua` MySQL/MariaDB database on `http://custom.local:8084/`.

## 1. Executive Summary

**AcquiMerge** is a B2B mergers, acquisitions, and investment marketplace platform supporting:
- Public browsing, searching, and filtering of **Acquisition**, **Merger**, and **Investment** opportunities across industry verticals.
- **Seller** workflows: account registration with email OTP & admin approval, business profile creation, document uploads, subscription/plan selection, opportunity proposal publishing, buyer bid viewing, agreement uploads/counter-signing, financial closure, and asset closure.
- **Buyer / Investor** workflows: account registration, browsing & bookmarking (`localStorage`), expressing interest/bidding, tracking assigned deals, viewing/uploading agreements, submitting deal payments & proof, and updating asset closure status.
- **Operational Portals** deployed as separate CodeIgniter 3 copies inside the same webroot:
  - **Admin Panel** (`/acquimer_admin/`) — full approval, user, opportunity, employee, broker, investor, deal, bid, document, inquiry, CMS, and fee management.
  - **Broker Panel** (`/brokerpannel/`) — broker-facing deal & commission workspace.
  - **Employee Panel** (`/employeepannel/`) — internal employee workspace for assigned deals/bids.
  - **Investor Panel** (`/investerpanel/`) — dedicated investor portal instance.

## 2. Verified Runtime Stack

| Component | Detected Value | Source |
|---|---|---|
| Framework | **CodeIgniter 3.1.13** | `system/core/CodeIgniter.php` (`CI_VERSION`) |
| PHP Version (CLI) | **8.4.16** | `php -v` |
| Database | **MySQL / MariaDB (`aqua`)** — **38 tables** | `application/config/database.php` |
| Frontend UI | **Bootstrap 5.3 + Font Awesome 6.4 + jQuery 3.6 + SweetAlert2** | `application/views/` |
| Admin UI | **Bootstrap 3.3.2 + jQuery 2.1.3 + Lucide Icons + `acquimer-modern.css`** | `acquimer_admin/application/views/layouts/` |
| Authentication (Frontend) | PHP `password_hash()` / `password_verify()` (lazy MD5 migration) + Google/LinkedIn OIDC OAuth | `application/controllers/Welcome.php`, `application/libraries/OAuthService.php` |
| Authentication (Admin & Panels) | **Legacy `md5()`** session login | `acquimer_admin/`, `brokerpannel/`, `employeepannel/`, `investerpanel/` |
| Email (Frontend) | Environment-driven CodeIgniter SMTP library (`application/config/email.php`) | `SMTP_HOST`, `SMTP_USER`, `SMTP_PASS` env vars |
| Email (Admin & Panels) | Raw PHP `mail()` | `acquimer_admin/application/controllers/Welcome.php` |
| File Storage | Local filesystem: `upload/channels/`, `acquimer_admin/upload/channels/`, `acquimer_admin/upload/admin/` | `uploadchannelfile()` |
| Session Driver | **`files`** (database table `ci_sessions` exists with 5,743 stale rows but is unused) | `application/config/config.php` |
| Scheduled Jobs / Cron | None configured in application source (`UNVERIFIED` at OS/cPanel level) | Workspace audit |

## 3. Multi-Instance Inventory

| Instance | Path | Controllers | Public Methods | Models | Views | Routes | Dup Routes | Broken Routes |
|---|---|---:|---:|---:|---:|---:|---:|---:|
| Frontend (Public + Seller + Buyer) | `/` | 1 (`Welcome.php`) | 174 | 5 | 47 | 163 | 7 | 21 |
| Admin Panel | `/acquimer_admin/` | 1 (`Welcome.php`) | 134 | 4 | 103 | 130 | 5 | 13 |
| Broker Panel | `/brokerpannel/` | 1 (`Welcome.php`) | 90 | 4 | 19 | 87 | 3 | 5 |
| Employee Panel | `/employeepannel/` | 1 (`Welcome.php`) | 93 | 4 | 21 | 89 | 3 | 5 |
| Investor Panel | `/investerpanel/` | 1 (`Welcome.php`) | 88 | 4 | 17 | 87 | 2 | 6 |

> **Observation:** Every instance duplicates the entire `system/` core, `Common_model.php`, and a monolithic `Welcome.php` god-controller containing leftover methods from earlier unrelated projects (visa consultancy, classifieds, jobs, matrimonial, e-commerce).

## 4. Implementation Status Summary

- **Implemented & Active:** Homepage V2, Opportunities Listing V2 (`pagelisting`, `listingpage`, `filterpage1`), Auth (`login`, `signup`, `verifyotp`, `forgotpassword`, `enterotp`, `changepassword`, Google/LinkedIn OAuth hooks), Seller/Buyer Dashboards, Admin Panel (modernized theme + consolidated Users & Opportunities CRUD), Public corporate/service/legal/contact pages.
- **Partially Implemented:** Payments (manual proof upload — no live payment gateway webhook verification found), Notifications (static/DB tab rendering), Broker/Employee/Investor sub-panels (legacy MD5 auth + raw `mail()`), Testimonials/Partners (institutional placeholder cards pending real reviews).
- **Missing / Broken:** Enforced SQL foreign keys (`0` FKs in DB), CSRF protection (`FALSE`), unified RBAC middleware, real-time messaging/chat (`chat` route is broken), automated background jobs/queue, token-verified broker/employee password setup (`token` is hardcoded literal `"your-token-goes-here"`).
