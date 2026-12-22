# AcquiMerge — Existing Issues, Risks & Gaps

> All items below are verified directly against live source code and the `aqua` database schema. **No code or DB changes were made during this analysis.**

## 1. Critical Security Issues

| Severity | Issue | Location | Evidence |
|---|---|---|---|
| **CRITICAL** | Unauthenticated delete endpoints | `application/controllers/Welcome.php:55,64` | `deleteoppounity($id)` and `deleteinterest($id)` perform no `USER_SESSION` or ownership check |
| **CRITICAL** | Unauthenticated document downloads | `application/controllers/Welcome.php:2133` | `download_docs($id)` lacks session and record-ownership verification |
| **CRITICAL** | Hardcoded dummy reset token in broker/employee password setup | `create_password.php`, `employee_password.php`, `Welcome::save_password()`, `save_employee_password()` | Form sends literal `value="your-token-goes-here"`; backend updates password by submitted email without validating a secret token |
| **CRITICAL** | CSRF protection disabled globally | All 5 `application/config/config.php` files | `$config['csrf_protection'] = FALSE;` |
| **HIGH** | Legacy `md5()` password hashing | `acquimer_admin/`, `brokerpannel/`, `employeepannel/`, `investerpanel/` | Only frontend `customerlist` uses `password_hash()`/`password_verify()` |
| **HIGH** | Insecure session cookie settings | All 5 `application/config/config.php` files | `cookie_secure = FALSE`, `cookie_httponly = FALSE` |
| **HIGH** | Unvalidated `change_status` table/column parameters | `acquimer_admin/application/controllers/Welcome.php:3861` | Passes POST `tablename`, `whrcol`, `whrstatuscol` straight into `$this->db->update()` without allowlist or `_require_admin()` guard |
| **MEDIUM** | Admin Change Password skips current password check | `acquimer_admin/application/controllers/Welcome.php:2134` | Intentional per earlier request, but carries session-hijack risk |
| **MEDIUM** | Role boundary not enforced strictly in Seller/Buyer panels | `Welcome::sellerpanel()`, `Welcome::buyerpanel()` | Checks `USER_SESSION` presence only; does not verify `type === 'seller'` vs `type === 'buyer'` |
| **MEDIUM** | Frontend `Welcome::assignagreement()` checks `ADMIN_SESSION` | `application/controllers/Welcome.php:803` | Admin session check misplaced inside public frontend controller |
| **MEDIUM** | Suspicious unrelated root PHP scripts on disk | Project root (`wp-*.php`, `cache-*.php`, `pulispdr.php`, `unZIPpeRlik.php`, etc.) | Excluded from Git via `.gitignore`, still present locally and should be audited/removed after verification |

## 2. Critical Database & Data Quality Issues

1. **`temp_customer_signup` bloat:** **401,205 rows** (likely automated bot flood or runaway signup loop — needs cleanup + rate limiting / CAPTCHA).
2. **`ci_sessions` dead weight:** **5,743 rows** unused because `sess_driver = 'files'`.
3. **Zero enforced foreign keys:** `0` FK constraints across all 38 tables — orphaned rows possible on deletes.
4. **Placeholder/junk records in live `oppounity`:** e.g., `"testing test"` (`1 INR`), `"Lorum Ipsum Text"`, `"Test Description"`, `"this is new description"` (sanitized in V2 display, still exist in DB).
5. **Column/table spelling bugs baked into schema:** `oppounity`, `assign_ageeement`, `frard_desclaimer`, `opoounity_fees`, `leger_structure`, `compititive_podition`, `it_intrastructure`, `vendor_constract`, `perposal_doc`, `regularity_filings`.
6. **Inconsistent buyer key naming:** `deals_interest.user_id` vs `deal_payment.buyer_id` / `assets_closer.buyer_id`.
7. **Unused tables (0 code references):** `aura_signup` (28 rows), `ci_sessions` (5,743 rows), `new_oppounity` (6 rows), `opoounity_fees` (0 rows), `user_interested` (0 rows).

## 3. Architecture & Code Maintainability Gaps

- **5 duplicated CI3 installations** sharing one database with copied `system/`, `Common_model.php`, and legacy template code (visa consultancy, classifieds, jobs, matrimonial, e-commerce).
- **Monolithic God Controllers:** Frontend `Welcome.php` (220 KB, 174 methods), Admin `Welcome.php` (134 methods).
- **50 broken routes & 20 duplicate route definitions** across all 5 `routes.php` files.
- **No automated test suite** or CI pipeline in the repository.
- **Legacy `mail()`** still used in Admin, Broker, Employee, and Investor panels (only Frontend uses env-driven SMTP).
- **Client-only Favorites:** `/favorites` uses `localStorage`, so saved opportunities do not sync across devices or sessions.
- **Confusing DOM IDs:** In `sellerpanel.php`, the Counter-Sign Agreement tab uses `id="logout"`.
- **Two duplicate `showTab()` definitions** inside `sellerpanel.php`.

## 4. Functional Gaps & Unverified Flows

- **Chat / Support:** `/chat` and `/Support` routes exist in `routes.php` but have **no backing methods or views**.
- **Online Payments:** No payment gateway webhook or server-side verification found; payments rely on manual proof uploads (`deal_payment.payment_proof`).
- **Broker / Employee / Investor Panels:** Full interactive end-to-end testing in authenticated browser sessions is **`UNVERIFIED`**.
- **Production Cron / OS-level Jobs:** **`UNVERIFIED`** (no SSH access in this environment).
- **Real testimonials & business financial metrics (`Revenue`, `EBITDA`, `Valuation`, `Equity Offered`):** Dedicated structured columns do not exist in `oppounity` / `business` tables.

## 5. Recommended Remediation Roadmap (Priority Order)

1. **Immediate (Security):** Add session + ownership checks to `deleteoppounity`, `deleteinterest`, `download_docs`, and allowlist/auth guard to admin `change_status`; replace hardcoded password-setup tokens with cryptographically random expiring DB tokens; remove suspicious root `wp-*.php` scripts after server audit.
2. **High (Auth & Data):** Upgrade `admin`, `brokerpannel`, `employeepannel`, and `investerpanel` from `md5()` to `password_hash()`/`password_verify()`; add rate limiting + purge stale rows from `temp_customer_signup` (401k rows) and `ci_sessions`; enable `cookie_httponly`, `cookie_secure` (on HTTPS), and CSRF protection.
3. **Medium (Architecture):** Clean 50 broken & 20 duplicate routes; move Admin/Panels to the shared SMTP helper; enforce role checks (`type === 'seller'` / `'buyer'`); add structured financial columns (`annual_revenue`, `ebitda`, `equity_offered`, `valuation`) if needed by business owners.
4. **Long-Term:** Gradually refactor monolithic `Welcome.php` controllers into domain controllers/services or plan a phased migration to a single unified framework with proper RBAC, foreign keys, and automated tests.
