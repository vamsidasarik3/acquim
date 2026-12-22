# AcquiMerge — Browser Page Inventory

**Audit Tool:** Playwright MCP (Chromium headless, `1440×900` desktop, `768×1024` tablet, `390×844` mobile)
**Environment:** `http://custom.local:8084/` (local CodeIgniter 3.1.13, DB `aqua`)
**Screenshots Directory:** `documentation/qa/screenshots/` (**61 screenshots captured**)
**Code/Data Policy:** Read-only inspection + safe negative/auth checks. **Zero source code modified.**

---

## 1. Public & Authentication Pages

| Page | URL | HTTP | Rendered `<title>` | Forms | Tables | Broken Imgs / Console Errors | Screenshot |
|---|---|---:|---|---:|---:|---|---|
| Homepage | `/` | 200 | `AcquiMerge® — Buy, Sell or Invest in Businesses` | 1 | 0 | **7 broken imgs** (`upload/channels/*`: `gym32.jpg`, `ash5.jpg`, `ash.jpg`, `textile.jpg`, `ash2.jpg`, `abusiness2.jpg`; `acquimer_admin/upload/channels/dummy227.jpg`) | `02_homepage_desktop.png` |
| Acquisition Listing | `/Welcome/pagelisting/1` | 200 | `Acquisition Opportunities — AcquiMerge®` | 0 | 0 | None | `03_listing_acquisition.png` |
| Proposal Detail | `/Welcome/viewlisting/170` | 200 | `Opportunity Details — AcquiMerge®` | 1 | 0 | **4 JS PAGEERRORs:** `$ is not defined`, `Cannot read properties of null (reading 'addEventListener')` (×2), `Identifier 'images' has already been declared` | `04_viewlisting_170.png` |
| Login | `/login` | 200 | `Log In — AcquiMerge®` | 1 | 0 | 404 `/favicon.ico` | `01_login_desktop.png` |
| Invalid Login Test | `/login` | 200 | `Log In — AcquiMerge®` | 1 | 0 | Alert rendered: `Invalid credentials. Account not found.` | `08_login_invalid.png` |
| Register / Signup | `/signup` | 200 | `Register — AcquiMerge®` | 1 | 0 | None | `05_signup_desktop.png` |
| Forgot Password | `/forgotpassword` | 200 | `Forgot Password — AcquiMerge®` | 1 | 0 | None | `06_forgotpassword_desktop.png` |
| Saved Opportunities | `/favorites` | 200 | `Saved Opportunities — AcquiMerge®` | 0 | 0 | None (`localStorage` only) | `07_favorites_desktop.png` |

---

## 2. Buyer Panel Tabs (`/buyerpanel` — Tested as Buyer `sahil.ethnocart@gmail.com`, `id=17`)

- **Console Error on load:** `PAGEERROR: Cannot set properties of null (setting 'innerHTML')`
- **Visual/UI Notes:** Heading typo `"Assign Agreeement"` (3 `e`s); `Notifications` button stays highlighted after programmatic `showTab('agree')`; KPI card displays `Assigned Deals: 1` while table has `0` rows.

| Tab ID | Button Label | Table Rows | Forms | Screenshot | Notes |
|---|---|---:|---:|---|---|
| `editprofile` | Profile | 0 | 1 | `buyer_tab_editprofile.png` | Readonly password input has `name="password"` |
| `interestedpost` | My Inquiries | 3 | 0 | `buyer_tab_interestedpost.png` | Header typo `OPPORTUNITY TITTLE` |
| `assigneddeal` | Assigned Deals | 0 | 0 | `buyer_tab_assigneddeal.png` | Header typo `OPPOUNITY TITTLE`; 0 rows despite KPI `1` |
| `dealstatus` | Deal Status | 0 | 0 | `buyer_tab_dealstatus.png` | Empty (filters strictly on `status=1`) |
| `agree` | Agreements | 2 | 2 | `buyer_tab_agree.png` | Double slash action `//Welcome/assignbuyeragreement`; **empty `<form>` tags** inside table |
| `dealpayment` | Payments | 2 | 0 | `buyer_tab_dealpayment.png` | Standalone form via `/Welcome/payment/{deal_id}` |
| `assetclosure` | Asset Closure | 2 | 0 | `buyer_tab_assetclosure.png` | Standalone form via `/Welcome/buyerassetscloser/{deal_id}` |
| `notifications` | Notifications | 0 | 0 | `buyer_tab_notifications.png` | Copy-paste of `assigneddeal` table |
| `messages` | *(none)* | — | — | *(orphaned)* | Dead `<div>`, no tab button |
| `logout` | Logout | 0 | 0 | `buyer_tab_logout.png` | Logout tab container |

**Standalone Buyer Routes:**
- `/interested` — `My Inquiries — AcquiMerge®` (`3` rows) — `23_buyer_interested_standalone.png`
- `/Welcome/payment/125` — `Deal Payment — AcquiMerge®` — `24_buyer_payment_125.png`
- `/Welcome/buyerassetscloser/125` — `Asset Closure — AcquiMerge®` — `25_buyer_assetclosure_125.png`

---

## 3. Seller Panel Tabs (`/sellerpanel` — Cross-Role Accessed by Buyer `id=17`!)

- **Console Error on load:** `PAGEERROR: Identifier 'currentStep' has already been declared`
- **CRITICAL Security Finding:** Logged-in Buyer (`type='buyer'`) opened `/sellerpanel` (`26_buyer_accessing_sellerpanel.png`) without redirection!
- **Visual Bug:** Tab bar displays a **horizontal scrollbar even at 1440px desktop** (`Asset Clo...` clipped).

| Tab ID | Button Label | Table Rows | Forms | Screenshot | Notes |
|---|---|---:|---:|---|---|
| `editprofile` | Profile | 0 | 1 | `seller_tab_editprofile.png` | 22 fields; duplicate `company_name` input |
| `documents` | Documents | 0 | 1 | `seller_tab_documents.png` | All 14 dropdown types upload to `pan_card` |
| `postdeal` | Businesses | 0 | 1 | `seller_tab_postdeal.png` | 5-step wizard, 32 fields (21 file uploads) |
| `assignedplan` | Plan | 0 | 3 | `seller_tab_assignedplan.png` | Buttons say `Pay & Activate Plan` (no gateway!) |
| `postoppo` | Proposals | 0 | 1 | `seller_tab_postoppo.png` | 24 fields; duplicate `opportunity_currency` input |
| `leads` | Bids & Interest | 0 (×3 tables) | 0 | `seller_tab_leads.png` | Header typo `OPPOUNITY TITTLE` |
| `uploadagreement` | Upload Agreement | 0 | 0 | `seller_tab_uploadagreement.png` | Empty for buyer account |
| `logout` | **Counter-Sign** | 0 | 0 | `seller_tab_logout.png` | **BUG:** `Counter-Sign` button calls `showTab('logout')`! |
| `financialclosure` | Financial Closure | 0 | 0 | `seller_tab_financialclosure.png` | Standalone edit via `/Welcome/financialclosureedit/{deal_id}` |
| `assetclosure` | Asset Closure | 0 | 0 | `seller_tab_assetclosure.png` | Closure listing table |
| `dealstatus` | *(no button)* | 1 | 0 | `seller_tab_dealstatus.png` | Present in DOM |
| `notifications` | Notifications | 0 | 0 | `seller_tab_notifications.png` | Copy of proposals table headers (`DEL ID`, etc.) |
| `payment` | *(no button)* | 0 | 0 | `seller_tab_payment.png` | Empty container |

**Standalone Seller Route:**
- `/Welcome/financialclosureedit/125` — `<title>` is still generic **`acquimerger`**.

---

## 4. Admin Panel Pages (`/acquimer_admin/` — Tested as `admin@demo.com`)

| Page | URL | HTTP | `<title>` | Rows | Forms | Broken Imgs / Errors | Screenshot |
|---|---|---:|---|---:|---:|---|---|
| Admin Login | `/acquimer_admin/` | 200 | — | 0 | 1 | None | `09_admin_login.png` |
| Dashboard | `/acquimer_admin/dashboard` | 200 | — | — | — | None | `10_admin_dashboard.png` |
| All Users | `/acquimer_admin/alluserlist` | 200 | `Users \| AcquiMerge Admin` | 10 | 1 | **2× 404 avatar imgs** (`visalogo4.png`, `girl-bitmojee...png`) | `11_admin_allusers.png` |
| All Opportunities | `/acquimer_admin/allopportunities` | 200 | `All Opportunities \| AcquiMerge Admin` | 10 | 1 | None *(data note: row 5 shows `2147483647` INT max)* | `12_admin_allopportunities.png` |
| Business List | `/acquimer_admin/businesslist` | 200 | `Business List \| AcquiMerge Admin` | 10 | 0 | None | `13_admin_businesslist.png` |
| All Bids | `/acquimer_admin/allbids` | 200 | `All Bids \| AcquiMerge Admin` | 8 | 0 | None | `14_admin_allbids.png` |
| All Deals | `/acquimer_admin/alldeals` | 200 | `All Deals \| AcquiMerge Admin` | 2 | 0 | None | `15_admin_alldeals.png` |
| Assign Agreement | `/acquimer_admin/assignagreement` | 200 | `Send Agreement \| AcquiMerge Admin` | 2 | 0 | **6× broken LIVE URL imgs** (`https://acquimer.com/acquimerge_web/upload/channels/download.png`) | `16_admin_assignagreement.png` |
| Deal Payment | `/acquimer_admin/dealpayment` | 200 | `Send Payment \| AcquiMerge Admin` | 7 | 0 | None | `17_admin_dealpayment.png` |
| Financial Closure | `/acquimer_admin/finacialcloser` | 200 | `Financial Closure \| AcquiMerge Admin` | 8 | 0 | None | `18_admin_financialcloser.png` |
| Asset Closure | `/acquimer_admin/assetscloser` | 200 | `Asset Closure \| AcquiMerge Admin` | 6 | 0 | None | `19_admin_assetscloser.png` |
| Completed Deals | `/acquimer_admin/completedeal` | 200 | `Complete Deals \| AcquiMerge Admin` | 2 | 0 | None | `20_admin_completedeal.png` |
| Document | `/acquimer_admin/document` | 200 | **`Documentt \| AcquiMerge Admin`** *(typo!)* | **0** | 0 | None | `21_admin_document.png` |
