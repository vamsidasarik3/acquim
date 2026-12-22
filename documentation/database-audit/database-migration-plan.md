# AcquiMerge — Proposed Safe Database Migration Plan

> **Notice:** Migration **PLAN ONLY**. Do **NOT** execute against the live `aqua` database until the client reviews, resolves open decisions (`UD-01`–`UD-08`), approves `proposed_future_database_ddl.sql`, and tests against a **full staging clone**.

---

## 1. Classification Summary

| Action | Strategy |
|---|---|
| **Keep Conceptually (Restructure in Place / Rename)** | `customerlist` → `users` + `seller_profiles` + `buyer_profiles` + `user_roles`; `customer_oauth` → `user_oauth_accounts`; `plan` → `plans`; `active_seller_plan` → `seller_subscriptions`; `business` → `businesses`; `category` → `categories`; `oppounity` → `proposals`; `assign_ageeement` → `agreements`; `deal_payment` → `payments`; `financial_closer` → `financial_closures`; `assets_closer` → `asset_closures`; `broker_interest` → `broker_interests`; `contactus` → `contact_inquiries` |
| **Merge into Unified Tables** | `aboutus` + `privacy` + `termcondition` + `frard_desclaimer` + `changecontent` + `banner` + `dealdrop` → `cms_pages`; `temp_customer_signup` + `forgot_otp` → `otp_verifications`; `admin` + `employee` + `apply_broker` + `investor` → `users` + `user_roles`; `doc_upload` + 21 `business` doc cols + 21 `oppounity` doc cols + `customerlist` doc cols → `documents` + `document_versions` |
| **New Tables Required** | `roles`, `user_roles`, `saved_proposals`, `proposal_interests`, `bids`, `deals`, `deal_milestones`, `document_categories`, `document_requirements`, `documents`, `document_versions`, `agreement_versions`, `asset_transfer_items`, `notifications`, `activity_logs`, `system_settings` |
| **Deprecate / Archive (Do NOT Drop Immediately)** | `aura_signup`, `ci_sessions`, `enquiry_details`, `myinvest`, `new_oppounity`, `opoounity_fees`, `subcategory` (after verifying zero needed rows!), `user_interested`, `userlist`, `vendorlist` |

---

## 2. Foreign-Key-Safe Migration Order

1. **Snapshot & Backup:** Full `mysqldump` of `aqua` + backup of `./upload/` + checksum verification on a separate staging DB (`aqua_v2`).
2. **Tier 0 (Lookup / Independent):** `roles`, `system_settings`, `document_categories`, `document_requirements`, `plans`, `categories` (main first, then subcategories), `cms_pages`, `contact_inquiries`.
3. **Tier 1 (Identity):** `users` (from `customerlist`, `admin`, `employee`, `apply_broker`, `investor` with deduplicated emails & preserved bcrypt/rehash flags), `user_roles`, `user_oauth_accounts`, `seller_profiles`, `buyer_profiles`. *(Do NOT migrate expired 401k rows of `temp_customer_signup`!)*
4. **Tier 2 (Listings & Subscriptions):** `seller_subscriptions`, `businesses` (clean `no_of_employee`, trim categories), `proposals` (from `oppounity`; fix INT-overflow `2147483647` values manually reviewed with client; normalize `status` & `currency`).
5. **Tier 3 (Bidding & Deals):** `bids` (from `deals_interest`, flag/clean `id=64` self-bid & non-numeric `comment`), `deals` (create 1 Deal per valid accepted Proposal — **human review required** for any Proposal with >1 accepted bid!).
6. **Tier 4 (DMS & Closing):** `documents` + `document_versions` (copy referenced files from `upload/channels/` to private storage & compute SHA-256); `agreements` + `agreement_versions` (review `deal_id=119` buyer mismatch & `deal_id=155` duplicate!); `payments` (review duplicates on `125`/`155`); `financial_closures` (deduplicate `125`/`170`); `asset_closures` + `asset_transfer_items`.
7. **Tier 5 (Verification & Reconciliation):** Row-count comparisons, orphan checks, monetary sum checks (`SUM(deal_payment.payment_amount)` vs `SUM(payments.amount)`), file-existence checks.

---

## 3. Data Cleanup & Duplicate Handling Rules (Pre-Migration)

| Anomaly Found in Live `aqua` | Required Manual / Script Handling |
|---|---|
| `temp_customer_signup`: bloated expired OTP rows | Export count/archive, migrate **0 expired rows** |
| `deals_interest.id=64` (`user_id=69, seller_id=69`) | Flag as invalid test self-bid — exclude from `deals` (violates `CHECK seller_id <> buyer_id`) |
| `assign_ageeement.id=24` (`deal_id=119, buyer_id=19` vs bid `user_id=17`) | Client/QA verifies actual counterparty before backfill |
| `assign_ageeement.id=29 & 31` (`deal_id=155`) | Keep `id=29` (executed `1,1,1`); archive `id=31` (`0,0,0`) as draft/superseded |
| `financial_closer` duplicates (`deal_id=125` & `170`) | Merge blank row `14` & duplicate `20` into latest valid row (`13` / `21`), archive raw copies |
| `oppounity.opportunity_offer_price = 2147483647` | Signed 32-bit INT overflow; verify original intended amount with owner |
| `customerlist` duplicate/empty emails or `''` `type` (`id=44`) | Resolve manually before enforcing `UNIQUE (email)` |
| `category` trailing spaces (`'Manufacturing '`) | Trim whitespace & generate unique slugs **only after client approves taxonomy** |

---

## 4. Rollback & Cutover Strategy

1. **Dual-Database Cutover:** Build & verify `aqua_v2` in staging without touching `aqua`.
2. **Maintenance Window (Read-Only Freeze):** Put live site in maintenance mode → run final delta migration → validate smoke checks → swap app DB config to `aqua_v2`.
3. **Instant Rollback (< 5 min):** Keep `aqua` untouched (read-only archive) for at least 30 days. If critical regression occurs, point app config + release tag back to `aqua`.
4. **Never Drop Legacy Tables Day 1:** Rename deprecated tables with `_legacy_` prefix only after 30–60 days of clean production operation.

---

## 5. Application Code Impact

- Every controller, model, and view across all 5 CI instances (`application/`, `acquimer_admin/`, `employeepannel/`, `brokerpannel/`, `investerpanel/`) that references old table names (`oppounity`, `deals_interest`, `assign_ageeement`, `customerlist`, `doc_upload`, `deal_payment`, `financial_closer`, `assets_closer`, etc.) must be updated together in a versioned release branch — **or** developed cleanly on the target architecture (e.g., refactored CI3 or Laravel rewrite).
