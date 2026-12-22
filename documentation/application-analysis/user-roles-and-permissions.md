# AcquiMerge — User Roles & Permissions Matrix

## 1. Identified User Roles

The platform stores different roles across **separate database tables** and **separate session keys** rather than using a single RBAC/users/permissions table.

| Role | Database Table | Session Key | Portal / App | Auth Method |
|---|---|---|---|---|
| **Administrator** | `admin` (1 row) | `ADMIN_SESSION` | `/acquimer_admin/` | `md5()` email + password |
| **Seller** | `customerlist` (`type='seller'`) | `USER_SESSION` | `/` → `/sellerpanel` | `password_verify()` (lazy MD5 migration) + OAuth |
| **Buyer / Investor** | `customerlist` (`type='buyer'`) | `USER_SESSION` | `/` → `/buyerpanel` | `password_verify()` (lazy MD5 migration) + OAuth |
| **Broker** | `apply_broker` (9 rows) | `BROKER_SESSION` | `/brokerpannel/` | `md5()` |
| **Employee** | `employee` (9 rows) | `EMPLOYEE_SESSION` | `/employeepannel/` | `md5()` |
| **Dedicated Investor** | `investor` (2 rows) | `INVESTOR_SESSION` | `/investerpanel/` | `md5()` |
| **Guest (Public)** | None | None | `/` | Unauthenticated |

> **Legacy Unused Session Constants:** `SHOP_SESSION`, `DOCTOR_SESSION`, and `DIEGNOSTIC_SESSION` appear in `config/constants.php` across instances — leftovers from unrelated template projects.

---

## 2. Role Details

### 2.1 Administrator (`acquimer_admin/`)
- **Login:** `/acquimer_admin/` (`Welcome::index()`). Requires `admin.status = 1`.
- **Dashboard:** `/acquimer_admin/dashboard` (KPIs, counts, quick navigation).
- **Capabilities:**
  - Approve/deactivate/create/edit/delete **Users** (`customerlist`) via consolidated `/alluserlist` + AJAX endpoints.
  - Manage **Opportunities** (`oppounity`) via consolidated `/allopportunities` (All, Active `1`, Inactive `0`, Rejected `2`, Completed `3`, Assigned `4`) + full doc edit (`addlisting`) & proposal creation (`createperposal`).
  - Manage **Businesses** (`business`), **Employees** (`employee`), **Brokers** (`apply_broker`), **Investors** (`investor`), **Subscribers** (`customerlist.plan_id`), **Plans/Fees** (`plan`).
  - Manage **Deals** (`deals_interest`), **Agreements** (`assign_ageeement`), **Deal Payments** (`deal_payment`), **Financial Closure** (`financial_closer`), **Asset Closure** (`assets_closer`), **Bids** (`deals_interest`).
  - Manage **Categories** (`category`), **Documents** (`doc_upload`), **Inquiries** (`contactus`), **CMS Content** (`changecontent`, `dealdrop`, `aboutus`, `privacy`, `termcondition`, `frard_desclaimer`).
  - Admin **Edit Profile** (`Welcome/editprofile/<id>`) & **Change Password** (`Welcome/changepassword/<id>` — note: current password verification was intentionally removed per prior user request).
- **Restrictions:** `_require_admin()` blocks unauthenticated access on modernized methods, though several legacy methods inside `acquimer_admin/application/controllers/Welcome.php` rely on ad-hoc inline session checks or omit them entirely (`managerlist`, `userdetails`, `userinvestment`, `subcategorylist`, `postjoblist`).

### 2.2 Seller (`customerlist.type = 'seller'`)
- **Registration:** `/signup` (or Google/LinkedIn OAuth `?intent=signup`) → `temp_customer_signup` → Email OTP (`/verifyotp`) → copied into `customerlist` with `verify_otp = 1, status = 0` → **requires Admin approval** before login.
- **Login:** `/login` (accepts `email` OR `user_id` + password, or linked Google/LinkedIn OAuth).
- **Dashboard:** `/sellerpanel` (`Welcome::sellerpanel()`).
- **Menu / Tabs:** Profile, Documents, Businesses (`addbusiness`/`editbusiness`), Plan (`planpost`), Proposals (`saveoppounity`/`editoppounity`), Bids & Interest (`leads`), Upload Agreement (`assignselleragreement`), Counter-Sign Agreement (`logout` tab — misleading DOM ID!), Financial Closure (`financialclosureedit`), Asset Closure (`assetscloser`), Notifications.
- **Data Visibility:** Filtered in queries by `user_id = $session['id']` (or `seller_id = $session['id']` on `deals_interest`).
- **Known Gaps:** `deleteoppounity($id)` lacks session and ownership checks; the Counter-Sign tab in `sellerpanel.php` uses DOM id `logout` (confusing naming).

### 2.3 Buyer / Investor (`customerlist.type = 'buyer'`)
- **Registration & Login:** Same flow as Seller, selecting `type = 'buyer'`.
- **Dashboard:** `/buyerpanel` (`Welcome::buyerpanel()`).
- **Menu / Tabs:** Profile (`buyerprofile`), My Inquiries (`interestedpost` / `/interested`), Assigned Deals (`assigneddeal`), Deal Status (`dealstatus`), Agreements (`agree` / `assignbuyeragreement`), Payments (`dealpayment` / `/Welcome/payment/<id>`), Asset Closure (`assetclosure` / `/Welcome/buyerassetscloser/<id>`), Notifications, Logout.
- **Public Actions + Local Bookmarks:** Browse/search/filter opportunities, view details, submit interest/bids, bookmark favorites in browser `localStorage.favorites` (not persisted server-side).
- **Known Gaps:** `deleteinterest($id)` lacks session and ownership checks; `buyerpanel` does not enforce `type === 'buyer'` strictly on controller entry (only checks `USER_SESSION`).

### 2.4 Broker (`brokerpannel/`)
- **Account Table:** `apply_broker`. Password setup link points to frontend `/create_password` → `Welcome::save_password()`.
- **Access:** Separate CI3 portal `/brokerpannel/` using `BROKER_SESSION` and `md5()`.
- **Capabilities:** Views assigned/interested deals (`broker_interest`, `oppounity.broker_id`).
- **Status:** Partially modernized / legacy UI (`UNVERIFIED` live session walkthrough).

### 2.5 Employee (`employeepannel/`)
- **Account Table:** `employee`. Password setup link points to frontend `/employee_password` → `Welcome::save_employee_password()`.
- **Access:** Separate CI3 portal `/employeepannel/` using `EMPLOYEE_SESSION` and `md5()`.
- **Capabilities:** Views deals assigned via `oppounity.employee_id` and manages bid/closure progress.
- **Status:** Legacy UI (`UNVERIFIED` live session walkthrough).

### 2.6 Dedicated Investor (`investerpanel/`)
- **Account Table:** `investor`.
- **Access:** Separate CI3 portal `/investerpanel/` using `INVESTOR_SESSION` and `md5()`.
- **Status:** Legacy UI; note table `investor` only has **2 rows** and `myinvest` has **1 row**.

### 2.7 Guest (Public Visitor)
- **Accessible:** Homepage (`/`), Opportunities (`pagelisting/1,2,3`), Verticals (`listingpage/<id>`), Search (`filterpage1`), Opportunity Details (`viewlisting/<id>`), Services (`services`, `maadvisory`), About/Leadership (`aboutus/4,5`), Contact (`contactus`), Auth pages, Local Favorites (`favorites`).
- **Gated (redirects to `/login`):** `sellerpanel`, `buyerpanel`, `editbusiness`, `editoppounity`, `payment`, `financialclosureedit`, `brokerage`, `investor`, `privacy`, `termsandcondition`, `services` (check inline session!).
  - *Note:* `Welcome::services()`, `brokerage()`, `investor()`, `businessvaluation()`, `growthstrategy()`, `investorrelations()`, `dealstructuring()`, `postmerger()`, `privacy()`, `termsandcondition()` check `USER_SESSION` in parts of their methods — verify individually before refactoring!
