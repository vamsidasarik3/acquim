# AcquiMerge — Complete Seller-to-Buyer Transaction Lifecycle

> **Audit Basis:** Actual CodeIgniter 3.1.13 source code (`application/`, `acquimer_admin/`, `employeepannel/`, `brokerpannel/`, `investerpanel/`) and live MySQL `aqua` database schema/records (38 tables, **0 enforced SQL foreign keys**). No application code or data was modified.
>
> **Legend:** `IMPLEMENTED` = working in code | `PARTIAL` = incomplete / bypassed / buggy | `MISSING` = not implemented | `UNVERIFIED` = cannot be fully verified without runtime trace.

---

## Executive Summary

AcquiMerge's transaction lifecycle spans **5 separate CodeIgniter 3 instances** sharing the single `aqua` database. While the **happy path** (register → approve → list business → select plan → publish proposal → submit bid → accept bid → upload agreement → submit manual payment → submit financial closure → submit asset closure) is **coded end-to-end**, **it does not enforce transaction integrity**:

- There is **no dedicated `deals` table** — a `deals_interest` row serves as Inquiry, Bid, *and* Assigned Deal simultaneously.
- There is **no payment gateway** for Seller plans or Buyer deal payments.
- **No automated in-app notifications** or lifecycle emails fire between stages (only OTP + account activation emails).
- **Multiple endpoints lack session/role checks**, and downstream tables (`assign_ageeement`, `financial_closer`, `assets_closer`, `deal_payment`) join loosely by `deal_id`, causing collisions and duplicate rows.

---

## Complete 25-Stage Lifecycle Mapping

### Stage 1: Seller Registration (`IMPLEMENTED`)
- **Responsible User:** Prospective Seller (Guest)
- **Starting Condition:** Unauthenticated visitor on `/signup`
- **Required Info:** Full name, email, user_id, password, mobile number, account type (`seller`)
- **Required Docs:** None
- **DB Operation:** `INSERT` into `temp_customer_signup` (with 6-digit OTP & expiry), then on OTP verification `INSERT` into `customerlist` (`verify_otp=1`, `status=0`) and `DELETE` from `temp_customer_signup`
- **Controller & Method:** `application/controllers/Welcome.php::signup()` (L1874), `verifyotp()` (L1762); optional OAuth via `google_login()` / `linkedin_login()`
- **Route:** `GET/POST /signup`, `GET/POST /verifyotp`
- **Status Before → After:** None → `customerlist.verify_otp=1`, `customerlist.status=0` (Awaiting Admin Approval)
- **Next Responsible User:** Admin (to activate account)
- **Notification Trigger:** SMTP email with 6-digit signup OTP (`_send_auth_email()`); **no email to Admin** notifying of pending approval
- **Failure / Rejection Scenarios:** Invalid/expired OTP, duplicate email/`user_id`, SMTP failure. *(Admin activates via `acquimer_admin/Welcome::change_status()` which sends raw PHP `mail()` to the user.)*

---

### Stage 2: Seller Profile Completion (`PARTIAL / INSECURE`)
- **Responsible User:** Seller
- **Starting Condition:** Admin has set `customerlist.status = 1`; Seller logs in via `/login`
- **Required Info:** `full_name`, `person_podition`, `company_name`, `company_email`, `company_register_no`, `company_category`, `company_type`, `industary`, `leger_structure`, `founded_date`, `no_employees`, `company_address`, `country`, `state`, `city`, `address`, `company_website`, `password` *(overwritten!)*
- **Required Docs:** Optional `profile_image`, `company_logo`
- **DB Operation:** `UPDATE customerlist ... WHERE email = POST['email']`
- **Controller & Method:** `application/controllers/Welcome.php::editprofile()` (L2976–L3041)
- **Route:** `/sellerpanel` (`editprofile` tab) → `POST /Welcome/editprofile` (or `/editprofile`)
- **Status Before → After:** `status=1` → `status=1` *(no profile-completion flag exists)*
- **Next Responsible User:** Seller
- **Notification Trigger:** None (session flashdata only)
- **Failure / Rejection Scenarios:** **No `USER_SESSION` check**; trusts POSTed `email` as `WHERE` key; writes raw POSTed `password` directly into `customerlist.password` without hashing. No mandatory completion gate blocks Stage 3 or Stage 6.

---

### Stage 3: Seller Business Registration (`PARTIAL / BUGGY`)
- **Responsible User:** Seller (or Admin via `addbusiness()`)
- **Starting Condition:** Seller logged into `/sellerpanel`
- **Required Info:** `category`, `company_name`, `type`, `industry`, `country`, `headquater`, `legal_structure`, `cin`, `no_of_employees` *(BUG: DB column is `no_of_employee` singular!)*, `additional_info`
- **Required Docs:** 21 optional file fields across Steps 2–5 (see `document-requirements-matrix.md`); note mismatched UI labels vs column names (e.g., `"Financial Document"` saves to `ip_registration`)
- **DB Operation:** `INSERT INTO business` (54 columns); edit uses `UPDATE business ... WHERE id = $id` via `editbusiness()` (L646)
- **Controller & Method:** `application/controllers/Welcome.php::sellerpanel()` (L445–L493), `editbusiness()` (L646); Admin: `acquimer_admin/Welcome::addbusiness()` (L2552)
- **Route:** `POST /sellerpanel`, `GET/POST /editbusiness/{id}`
- **Status Before → After:** None → `business.new_status = 0` (or POST value), `business.status = '0'` (DB default)
- **Next Responsible User:** Seller (to upload docs / purchase plan / create proposal)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Redirects to `base_url('')` (homepage) instead of `/sellerpanel` after insert. `no_of_employees` vs `no_of_employee` column mismatch. `editbusiness()` updates only 9 text fields (cannot update uploaded files) and lacks ownership check (`user_id`).

---

### Stage 4: Seller Document Submission (`PARTIAL`)
- **Responsible User:** Seller
- **Starting Condition:** Seller logged into `/sellerpanel`
- **Required Info:** `document_type` dropdown (`pan`, `aadhaar`, `voter_id`, `driving_license`, `passport`, `ration_card`, `birth_certificate`, `gst`, `msme`, `udyog_aadhaar`, `company_incorporation`, `tan`, `other`)
- **Required Docs:** Single file input `name="pan_card"` (stored in `doc_upload.pan_card` regardless of selected type); separate `createdocument()` route uploads `cim`, `financial_doc`, `nda_doc`, `cloud_integrade` into `customerlist` *(also attempts non-existent column `pitch_duck`!)*
- **DB Operation:** `INSERT/UPDATE doc_upload` (`status` stays `0`) and/or `UPDATE customerlist`
- **Controller & Method:** `application/controllers/Welcome.php::document()` (L1137), `createdocument()` (L2028); Admin view: `acquimer_admin/Welcome::document()` (L1948)
- **Route:** `POST /Welcome/document`, `GET/POST /Welcome/createdocument`, Admin: `/acquimer_admin/document`
- **Status Before → After:** None → `doc_upload.status = 0` *(no Admin approve/reject action exists on `doc_upload`!)*
- **Next Responsible User:** Admin (view-only) / Seller (proceeds without gate)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Missing `USER_SESSION` check in `Welcome::document()`; redirects to homepage instead of `/sellerpanel`. Documents are **not verified** before proposal publication.

---

### Stage 5: Seller Plan Purchase (`PARTIAL — NO PAYMENT GATEWAY`)
- **Responsible User:** Seller
- **Starting Condition:** Seller opens Plans tab in `/sellerpanel` (`$taxlist12 = plan`)
- **Required Info:** `plan_id` (`2` = Premium ₹5999 / limit 4, `3` = Platinum ₹6999 / limit 6, `9` = Basic ₹0 / limit 1)
- **Required Docs:** None
- **DB Operation:**
  1. `INSERT INTO active_seller_plan (seller_id, plan_id, created_date, status=1)`
  2. `UPDATE oppounity SET payment=1 WHERE user_id = $subscriber_id` *(marks ALL seller proposals paid)*
  3. `UPDATE customerlist SET plan_id = $plan WHERE id = $subscriber_id`
- **Controller & Method:** `application/controllers/Welcome.php::planpost()` (L2859–L2889)
- **Route:** `POST /Welcome/planpost`
- **Status Before → After:** `customerlist.plan_id = 0` → selected `plan_id`; `active_seller_plan.status = 1`; `oppounity.payment = 1`
- **Next Responsible User:** Seller (now unlocked to create proposal)
- **Notification Trigger:** None (session flashdata `plan_success`)
- **Failure / Rejection Scenarios:** **No payment gateway or payment verification** — clicking submit grants the plan instantly! **No `USER_SESSION` check** in `planpost()`. No plan expiry date is tracked (`active_seller_plan` has 110 rows for 39 customers). Separate `opoounity_fees` table exists with **0 rows** and is unused.

---

### Stage 6: Proposal Creation (`IMPLEMENTED — WITH PLAN GATE`)
- **Responsible User:** Seller (or Admin via `opportunity_save()`, or Broker/Employee via `postlisting()`)
- **Starting Condition:** `customerlist.plan_id != 0` and `count(oppounity WHERE user_id = $subscriber_id) < plan.oppounity_limit`
- **Required Info:** `opportunity_title`, `oppounity_category` (`1`=Acquisition, `2`=Merger, `3`=Investment), `opportunity_offer_price`, `opportunity_currency` (default `INR`), `category`, `business_id`, `opportunity_description`, `location`, `offer_start_date`, `offer_end_date`, `brokers_allowed`, `commission_percentage`, `no_of_broker`, `deal_manager_name`, `deal_manager_phone`, `deal_manager_email`, `country_code`
- **Required Docs:** Optional multi-file `perposal_doc[]` (JSON array) and `image[]` (JSON array) → `./upload/channels/`
- **DB Operation:** `INSERT INTO oppounity` (sets `unique_id = 'OPP'.time().rand(100,999)`, `plan_id`, **`payment = 1`**, `created_date`, default `status = '0'`)
- **Controller & Method:** `application/controllers/Welcome.php::saveoppounity()` (L3967–L4115); edit UI: `editoppounity()` (L622)
- **Route:** `POST /saveoppounity` (AJAX JSON), `GET /editoppounity/{id}`
- **Status Before → After:** None → `oppounity.status = '0'` (Inactive/Draft), `oppounity.payment = '1'`
- **Next Responsible User:** Admin (to activate/approve or assign Employee/Broker)
- **Notification Trigger:** None (JSON response `{success: true}` only)
- **Failure / Rejection Scenarios:** Blocked if `plan_id == 0` or `posted_count >= oppounity_limit`. **BUG:** Edit mode (`!empty($edit_id)`) still runs the plan-limit check at the top of `saveoppounity()`, so a Seller at their limit **cannot even edit an existing proposal**! Also lacks `USER_SESSION` check and ownership verification on update.

---

### Stage 7: Proposal Publication (`IMPLEMENTED`)
- **Responsible User:** Admin *(also exposed in `employeepannel` and `brokerpannel`)*
- **Starting Condition:** Proposal exists in `oppounity` with `status = '0'`
- **Required Info:** Target status (`1`=Active, `2`=Rejected, `3`=Completed, `4`=Assigned), optional `assigner` (`broker`/`employee`), `broker_id`/`employee_id`, `investor_id`
- **Required Docs:** None
- **DB Operation:** `UPDATE oppounity SET status = ...`
- **Controller & Method:** `acquimer_admin/Welcome::opportunity_save()` (L1628), `statusupdateoppounity()` (L2688), `change_status()` (L3865); `employeepannel/Welcome::statusupdateoppounity()` (L116); `brokerpannel/Welcome::statusupdateoppounity()` (L48)
- **Route:** `/acquimer_admin/allopportunities`, `POST /acquimer_admin/opportunity_save`, `POST /acquimer_admin/change_status`
- **Status Before → After:** `0` (Inactive) → `1` (Active) or `4` (Assigned) or `2` (Rejected)
- **Next Responsible User:** Buyers (for discovery)
- **Notification Trigger:** None (no email/alert sent to Seller or matched Buyers)
- **Failure / Rejection Scenarios:** Admin can create/publish directly with `status='1'` and `payment=''`. Note: `oppounity.status` has 1 legacy row with empty string `''` and 2 rows with empty `payment`.

---

### Stage 8: Proposal Visibility to Buyers (`IMPLEMENTED`)
- **Responsible User:** Buyer (or Guest browsing publicly)
- **Starting Condition:** `oppounity.payment = 1 AND oppounity.status IN (1, 4)`
- **Required Info:** Optional category/type/location/keyword filters
- **Required Docs:** None
- **DB Operation:** `SELECT` on `oppounity` joined with `category`/`business`
- **Controller & Method:** `Welcome::index()` (L4296), `pagelisting()` (L2468), `listingpage()` (L2195), `filterpage()` (L2234), `filterpage1()` (L2356), `search_suggestions()` (L4358), `viewlisting()` (L2162)
- **Route:** `/`, `/Welcome/pagelisting/{1,2,3}`, `/Welcome/listingpage/{cat}`, `/filterpage`, `/Welcome/viewlisting/{id}`
- **Status Before → After:** Read-only (`status` remains `1` or `4`)
- **Next Responsible User:** Buyer
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Proposals with `status = 0`, `2`, `3`, or `payment != 1` are hidden from public listings (`viewlisting/{id}` itself should be checked for direct ID access — no confidentiality/NDA gate blocks viewing full proposal details!).

---

### Stage 9: Buyer Registration (`IMPLEMENTED`)
- **Responsible User:** Prospective Buyer (Guest)
- **Starting Condition:** Unauthenticated visitor on `/signup`
- **Required Info:** Full name, email, `user_id`, password, mobile number, account type (`buyer`)
- **Required Docs:** None
- **DB Operation:** `INSERT` into `temp_customer_signup` → on OTP verification `INSERT` into `customerlist` (`verify_otp=1`, `status=0`) & `DELETE` from `temp_customer_signup`
- **Controller & Method:** `Welcome::signup()` (L1874), `verifyotp()` (L1762); OAuth: `google_login()` / `linkedin_login()`
- **Route:** `GET/POST /signup`, `GET/POST /verifyotp`
- **Status Before → After:** None → `verify_otp=1`, `status=0` (Pending Admin Approval)
- **Next Responsible User:** Admin
- **Notification Trigger:** SMTP signup OTP email to Buyer; no alert to Admin
- **Failure / Rejection Scenarios:** Same as Stage 1.

---

### Stage 10: Buyer Profile Completion (`PARTIAL / INSECURE`)
- **Responsible User:** Buyer
- **Starting Condition:** Admin sets `customerlist.status = 1`; Buyer logs in via `/login`
- **Required Info:** `full_name`, `mobile_no`, `address`, `state`, `city`, `zipcode`, `password` *(overwritten!)*, optional `profile_image`
- **Required Docs:** **None** (no Buyer company details or KYC upload exists in `buyerpanel.php`)
- **DB Operation:** `UPDATE customerlist ... WHERE email = POST['email']`
- **Controller & Method:** `application/controllers/Welcome.php::buyerprofile()` (L3043–L3084)
- **Route:** `/buyerpanel` (`editprofile` tab) → `POST /Welcome/buyerprofile`
- **Status Before → After:** `status=1` → `status=1`
- **Next Responsible User:** Buyer
- **Notification Trigger:** None (session flashdata)
- **Failure / Rejection Scenarios:** Missing `USER_SESSION` check; trusts POSTed `email`; writes raw POSTed `password` back without hashing.

---

### Stage 11: Buyer Proposal Discovery (`IMPLEMENTED`)
- **Responsible User:** Buyer
- **Starting Condition:** Browsing public listings or searching
- **Required Info:** Keyword, location, industry, opportunity type
- **Required Docs:** None
- **DB Operation:** Read-only `SELECT` on `oppounity`; optional client-side Favorites stored in `localStorage.favorites` *(unused `user_interested` table has 0 rows)*
- **Controller & Method:** Same as Stage 8 + `Welcome::favorites()` (L239)
- **Route:** `/`, `/Welcome/pagelisting/{1,2,3}`, `/filterpage`, `/favorites`, `/Welcome/viewlisting/{id}`
- **Status Before → After:** Unchanged
- **Next Responsible User:** Buyer
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Favorites are lost across devices/browsers because they are not persisted to MySQL.

---

### Stage 12 & Stage 13: Buyer Interest Submission & Bid Submission (`MERGED — PARTIAL`)
> **Key Architecture Fact:** Expressing interest and submitting a bid are **the exact same database record and action** (`deals_interest`). There is no separate `interests` vs `bids` table.

- **Responsible User:** Buyer
- **Starting Condition:** Buyer opens `/Welcome/viewlisting/{id}` and submits the bid/interest form
- **Required Info:** `deal_id` (`oppounity.id`), `seller_id`, `employee_id` or `broker_id`, **`comment` (used as raw Bid Amount string!)**
- **Required Docs:** None (no NDA signature, proof of funds, or LOI required)
- **DB Operation:** `INSERT INTO deals_interest (user_id, deal_id, seller_id, employee_id/broker_id, comment, created_date, status=0)` *(DB default `accept_status=0`)*
- **Controller & Method:** `application/controllers/Welcome.php::buyerdealpost()` (L2891–L2931)
- **Route:** `POST /Welcome/buyerdealpost` (standard POST or AJAX)
- **Status Before → After:** None → `deals_interest.status = 0` (Inactive/Pending), `accept_status = 0` (Pending)
- **Next Responsible User:** Seller (or Admin / Employee)
- **Notification Trigger:** **None** (no email/alert sent to Seller, Admin, Employee, or Buyer)
- **Failure / Rejection Scenarios:** **No `USER_SESSION` check**; allows empty/non-numeric/negative bids; allows duplicate bids by same buyer on same deal; allows Seller to bid on their own deal (verified in live DB row `id=64`: `user_id=69, seller_id=69`!). Currency is not stored — displayed hardcoded as `RS/-`.

---

### Stage 14: Seller Bid Review (`IMPLEMENTED`)
- **Responsible User:** Seller (also Admin `/acquimer_admin/allbids`, Employee `/employeepannel/allbids`)
- **Starting Condition:** `deals_interest` row exists with `seller_id = $subscriber_id`
- **Required Info:** None (read-only listing)
- **Required Docs:** None
- **DB Operation:** `SELECT * FROM deals_interest WHERE seller_id = $subscriber_id` (`$taxlist5` in `sellerpanel()`)
- **Controller & Method:** `application/controllers/Welcome.php::sellerpanel()` (L515–L516); View: `sellerpanel.php` (L1151–L1249)
- **Route:** `/sellerpanel` (Bids tab), `/acquimer_admin/allbids`, `/acquimer_admin/openbids`
- **Status Before → After:** Read-only
- **Next Responsible User:** Seller (or Admin / Employee)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Shows hardcoded label `"Open"` in `sellerpanel.php` L1190 regardless of actual `status`/`accept_status`. Trash button is dead.

---

### Stage 15: Bid Acceptance or Rejection (`PARTIAL / INSECURE`)
- **Responsible User:** Seller (`acceptstatus`), Admin (`changebidstatus` / `statusupdatebids`), or Employee (`employeepannel/changebidstatus` / `statusupdatebids`)
- **Starting Condition:** Bid row in `deals_interest`
- **Required Info:** `id` (`deals_interest.id`), `accept_status` (`1`=Accept, `2`=Reject) — OR Admin/Employee `status` (`0..4`) & `comment`
- **Required Docs:** None
- **DB Operation:**
  - Seller AJAX: `UPDATE deals_interest SET accept_status = $status WHERE id = $bid_id` *(does NOT update `deals_interest.status`!)*
  - Admin `changebidstatus()`: `UPDATE deals_interest SET status = ..., comment = ... WHERE deal_id = $post_id` *(**BUG:** updates ALL bids on that deal!)*
  - Admin `statusupdatebids()` & Employee `changebidstatus()`: `UPDATE deals_interest ... WHERE id = $post_id` *(does NOT update `accept_status`!)*
- **Controller & Method:** `Welcome::acceptstatus()` (L397), `Welcome::update_status()` (L421 — **BROKEN**, calls non-existent `Common_model::update_accept_status()`!), `acquimer_admin/Welcome::changebidstatus()` (L1427), `statusupdatebids()` (L2520)
- **Route:** `POST /Welcome/acceptstatus`, `/acquimer_admin/changebidstatus/{id}`, `/acquimer_admin/statusupdatebids/{id}`
- **Status Before → After:** `accept_status = 0` → `1` (Accepted) or `2` (Rejected); Admin separately toggles `status` (`0..4`)
- **Next Responsible User:** Admin (to upload/assign agreement) & Buyer/Seller
- **Notification Trigger:** **None**
- **Failure / Rejection Scenarios:** **No `USER_SESSION` or ownership check** on `Welcome::acceptstatus()`. Other competing bids are **NOT auto-rejected**. Multiple bids can be accepted simultaneously.

---

### Stage 16: Deal Creation (`NO SEPARATE RECORD — VIRTUAL STATE`)
- **Responsible User:** Implicit (triggered by `accept_status = 1`)
- **Starting Condition:** `deals_interest.accept_status = 1`
- **Required Info:** Derived dynamically from `deals_interest` + `oppounity` + `customerlist` + `business`
- **Required Docs:** None
- **DB Operation:** **NONE.** No `deals` table exists; no `INSERT` runs when accepting a bid.
- **Controller & Method:** Displayed via queries filtering `deals_interest.accept_status = '1'` (`Welcome::sellerpanel()` L518, `Welcome::buyerpanel()` L992, `acquimer_admin/Welcome::alldeals()` L1870)
- **Route:** `/sellerpanel`, `/buyerpanel` (`assigneddeal` tab), `/acquimer_admin/alldeals`
- **Status Before → After:** Buyer sees it in `assigneddeal` ONLY when **BOTH** `status='1' AND accept_status='1'`! Seller & Admin see it whenever `accept_status='1'` (even if `status='0'` or `'3'`)!
- **Next Responsible User:** Admin (agreement upload)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Because Seller only flips `accept_status = 1` while `status` stays `0`, **a Seller-accepted bid does NOT appear in the Buyer's Assigned Deal tab until Admin separately sets `deals_interest.status = 1`!**

---

### Stage 17: Buyer and Seller Assignment (`PARTIAL`)
- **Responsible User:** Admin (assigns Employees/Brokers to `oppounity`) / Seller (accepts bid in `deals_interest`)
- **Starting Condition:** `deals_interest` row has `user_id` (buyer) and `seller_id` (seller) populated at Stage 13
- **Required Info:** `buyer_id`/`user_id`, `seller_id`, optional `employee_id` or `broker_id`
- **Required Docs:** None
- **DB Operation:** `oppounity` updated with `assigner`, `employee_id`/`broker_id`, `investor_id`, `status=4` via `statusupdateoppounity()`. Buyer–Seller pair lives on `deals_interest`.
- **Controller & Method:** `acquimer_admin/Welcome::statusupdateoppounity()` (L2688), `Welcome::acceptstatus()` (L397)
- **Route:** `/acquimer_admin/statusupdateoppounity/{id}`
- **Status Before → After:** `oppounity.status` → `4` (Assigned); `deals_interest.accept_status` → `1`
- **Next Responsible User:** Admin (Stage 19)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** No check prevents assigning a deal whose `seller_id` mismatches `oppounity.user_id`.

---

### Stage 18: Deal Documentation (`DISCONNECTED`)
- **Responsible User:** Seller / Admin
- **Starting Condition:** Business/Proposal created (Stages 3, 4, 6)
- **Required Info:** Deal-room documents (CIM, NDA, financials, etc.)
- **Required Docs:** Static uploads on `business` (21 fields), `doc_upload` (1 active slot), `customerlist` (`cim`, `financial_doc`, `nda_doc`), `oppounity` (`perposal_doc`)
- **DB Operation:** **No deal-specific data-room table exists.** Buyers cannot access structured post-bid due-diligence files gated by NDA.
- **Controller & Method:** `acquimer_admin/Welcome::documentationdeal()` (L1918) — **renders `customerlist`, NOT documents!**
- **Route:** `/acquimer_admin/documentationdeal`
- **Status Before → After:** None
- **Next Responsible User:** Admin
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** No NDA signing workflow, no Q&A/due-diligence log, no document request/approval tracking.

---

### Stage 19: Agreement Upload (`PARTIAL / BUGGY`)
- **Responsible User:** Admin *(note misplaced `Welcome::assignagreement()` also exists on frontend)*
- **Starting Condition:** `deals_interest.accept_status = 1`
- **Required Info:** `deal_id`, `seller_id`, master agreement PDF (`document`) — **Admin omits `buyer_id` and `status`!**
- **Required Docs:** `assign_ageeement.document` → `./upload/channels/`
- **DB Operation:** `INSERT INTO assign_ageeement (deal_id, seller_id, document)` *(defaults: `buyer_id=0, status=0, buyer_status=0, seller_status=0`)*
- **Controller & Method:** `acquimer_admin/Welcome::assignagreement()` (L1791–L1846); frontend copy: `application/controllers/Welcome.php::assignagreement()` (L803 — checks `ADMIN_SESSION`!)
- **Route:** `/acquimer_admin/assignagreement`
- **Status Before → After:** None → `assign_ageeement.status = 0` *(must be manually toggled to `1` via `change_status`!)*
- **Next Responsible User:** Buyer (Stage 20)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Because Admin form doesn't store `buyer_id` or set `status=1`, **Buyer's `agree` tab (`WHERE buyer_id = $subscriber_id AND status = 1`) will NOT show the agreement unless Admin manually patches `buyer_id` and `status=1`!** Duplicate row observed in live DB (`deal_id=155` has `id=29` and `id=31`).

---

### Stage 20: Agreement Review & Buyer Signing (`PARTIAL / INSECURE`)
- **Responsible User:** Buyer
- **Starting Condition:** `assign_ageeement.buyer_id = $subscriber_id AND assign_ageeement.status = 1`
- **Required Info:** `deal_id`, `seller_id`, signed file (`buyer_assign`)
- **Required Docs:** `assign_ageeement.buyer_assign` → `./upload/channels/`
- **DB Operation:** Lookup `assign_ageeement WHERE deal_id = $deal_id`; if exists `UPDATE ... WHERE deal_id = $deal_id` setting `buyer_id=$subscriber_id, buyer_status=1, buyer_assign=...`, else `INSERT`
- **Controller & Method:** `application/controllers/Welcome.php::assignbuyeragreement()` (L856–L914)
- **Route:** `/buyerpanel` (`agree` tab) → `POST /Welcome/assignbuyeragreement`
- **Status Before → After:** `buyer_status = 0` → `1`
- **Next Responsible User:** Seller (Stage 21)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** **No `USER_SESSION` check**; updates by `deal_id` ONLY (multi-buyer collision); **no reject/revision/comments workflow**; no e-signature provider (DocuSign/Aadhaar eSign).

---

### Stage 21: Agreement Counter-Signing (`PARTIAL / INSECURE`)
- **Responsible User:** Seller
- **Starting Condition:** `assign_ageeement.seller_id = $subscriber_id AND assign_ageeement.buyer_status = 1`
- **Required Info:** `deal_id`, `buyer_id`, counter-signed file (`seller_assign`)
- **Required Docs:** `assign_ageeement.seller_assign` → `./upload/channels/`
- **DB Operation:** Lookup `assign_ageeement WHERE deal_id = $deal_id`; `UPDATE` setting `seller_id=$subscriber_id, seller_status=1, seller_assign=...`
- **Controller & Method:** `application/controllers/Welcome.php::assignselleragreement()` (L915–L974)
- **Route:** `/sellerpanel` (`$taxlist7`) → `POST /Welcome/assignselleragreement`
- **Status Before → After:** `seller_status = 0` → `1` (Both signed)
- **Next Responsible User:** Buyer (Stage 23 Payment) / Seller (Stage 22 Financial Closure)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** **No `USER_SESSION` check**; updates by `deal_id` ONLY; no digital signature verification or immutable timestamped hash.

---

### Stage 22: Financial Closure (`PARTIAL / DUPLICATE-INSERT BUG`)
> **Note on ordering:** In the UI, **Payment (Stage 23)** logically precedes **Financial Closure (Stage 22)** — `financialclosureedit($id)` loads `tax_data` from `deal_payment`! However, both can be submitted independently with zero prerequisite enforcement.

- **Responsible User:** Seller *(Admin views `/acquimer_admin/finacialcloser`)*
- **Starting Condition:** Agreement exists in `assign_ageeement` (used to look up `buyer_id`)
- **Required Info:** `deal_id`, `transation_value`, `payment_status` (`1`=Partial, `2`=Completed), `closer_date`, `comment`
- **Required Docs:** Optional `agreement_file` → `./upload/channels/`
- **DB Operation:**
  - `finanicalcloser()`: `INSERT` or `UPDATE financial_closer` (if POST `id` present)
  - `financialclosureedit()`: **ALWAYS calls `addRecords()` (`INSERT`)**, never `UPDATE`!
- **Controller & Method:** `Welcome::finanicalcloser()` (L1308), `Welcome::financialclosureedit()` (L348); Admin: `acquimer_admin/Welcome::finacialcloser()` (L1902), `pendingfinancialclosure()` (L138)
- **Route:** `POST /Welcome/finanicalcloser`, `GET/POST /Welcome/financialclosureedit/{deal_id}`, `/acquimer_admin/finacialcloser`
- **Status Before → After:** None → `financial_closer.payment_status` (`1` or `2`)
- **Next Responsible User:** Seller/Buyer (Asset Closure) & Admin
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Missing `USER_SESSION` check; **duplicate rows in live DB** (`deal_id=125` has `id=13,14`; `deal_id=170` has `id=20,21`); `buyer_comment` column exists in DB but is never written; **no Admin approval/sign-off action** on `financial_closer`.

---

### Stage 23: Payment Processing (`PARTIAL — MANUAL PROOF ONLY`)
- **Responsible User:** Buyer (submits), Admin (approves `status`)
- **Starting Condition:** Agreement exists in `assign_ageeement` (`seller_id` fetched from `assign_ageeement WHERE deal_id = POST['deal_id']`)
- **Required Info:** `deal_id`, `payment_amount` *(self-entered!)*, `payment_status` (`1`=Partial, `2`=Completed, `3`=Failed — *self-selected!*), `payment_date`
- **Required Docs:** `payment_proof[]` (multi-file JSON array) → `./upload/channels/`
- **DB Operation:** `INSERT INTO deal_payment` (always inserts, never updates); Admin updates `deal_payment.status` via `changepaymentstatus()`
- **Controller & Method:** `Welcome::payment()` (L1246); Admin: `acquimer_admin/Welcome::dealpayment()` (L1886), `changepaymentstatus()` (L1394)
- **Route:** `POST /Welcome/payment`, `/acquimer_admin/dealpayment`, `/acquimer_admin/changepaymentstatus/{id}`
- **Status Before → After:** None → `deal_payment.status = 0` (Pending Verification) → Admin sets `1` (Verified)
- **Next Responsible User:** Admin (verify) / Seller (Financial Closure & Asset Closure)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** **No payment gateway, escrow, invoice, receipt, or refund logic.** Missing `USER_SESSION` check on `Welcome::payment()` and `acquimer_admin/Welcome::changepaymentstatus()`. Does not reconcile total `SUM(payment_amount)` against accepted bid amount.

---

### Stage 24: Asset Closure (`PARTIAL / INSECURE`)
- **Responsible User:** Seller (initiates), Buyer (updates status/comment), Admin (view-only)
- **Starting Condition:** Agreement row exists in `assign_ageeement` (used by Seller to look up `buyer_id`)
- **Required Info:**
  - Seller: `deal_id`, `comment`, optional `closer_file[]` (JSON array)
  - Buyer: `buyer_comment`, `closure_status` (`0`=Pending, `1`=In-Progress, `2`=Completed, `3`=Cancelled)
- **Required Docs:** `assets_closer.closer_file` (Seller only; no mandatory Buyer doc upload)
- **DB Operation:** Seller `INSERT/UPDATE assets_closer`; Buyer `UPDATE assets_closer SET buyer_comment, closure_status, closure_date WHERE deal_id = $id`
- **Controller & Method:** Seller: `Welcome::assetscloser()` (L727); Buyer: `Welcome::buyerassetscloser()` (L1196); Admin: `acquimer_admin/Welcome::assetscloser()` (L1507)
- **Route:** `POST /Welcome/assetscloser`, `GET/POST /Welcome/buyerassetscloser/{deal_id}`, `/acquimer_admin/assetscloser`
- **Status Before → After:** `closure_status = 0` → `2` (Completed) or `3` (Cancelled)
- **Next Responsible User:** Admin (manual deal completion — Stage 25)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** Missing `USER_SESSION` checks on both `assetscloser()` and `buyerassetscloser()`. **Buyer can unilaterally set `Completed` or `Cancelled`.** `asset_name` and `assets_value` columns are empty in all 6 live DB rows. Updates by `deal_id` only.

---

### Stage 25: Final Deal Completion (`MANUAL / DISCONNECTED`)
- **Responsible User:** Admin *(manual only — NO automatic completion!)*
- **Starting Condition:** Theoretically after agreement signed, payment verified, financial closure completed, and asset closure completed — **in practice, NONE of these prerequisites are checked!**
- **Required Info:** `deals_interest.status = 3` (Complete), optionally `oppounity.status = 3` (Completed)
- **Required Docs:** None
- **DB Operation:** Manual Admin update to `deals_interest.status = 3` (via `statusupdatebids()`/`changebidstatus()`) and separately to `oppounity.status = 3` (via `opportunity_save()`/`statusupdateoppounity()`)
- **Controller & Method:** `acquimer_admin/Welcome::completedeal()` (L1933 — reads `deals_interest WHERE status = 3`), `completedopportunitie()` (L1769 — reads `oppounity WHERE status = 3`)
- **Route:** `/acquimer_admin/completedeal`, `/acquimer_admin/completedopportunitie`
- **Status Before → After:** `deals_interest.status = 1/4` → `3` (Complete); **`oppounity.status` stays `1`/`4` unless manually updated!**
- **Next Responsible User:** None (End of Lifecycle)
- **Notification Trigger:** None
- **Failure / Rejection Scenarios:** In live DB, **`deals_interest` has 2 rows at `status=3` (`id=56, 66`), while `oppounity` has `0` rows at `status=3`!** Completing asset closure (`assets_closer.closure_status = 2` on 5 live rows) does not automatically close either `deals_interest` or `oppounity`. No closing certificate, commission payout, or broker settlement exists.
