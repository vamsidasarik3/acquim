# AcquiMerge — Proposed Future Database Architecture

> **Status:** PROPOSAL ONLY (`documentation/database-audit/sql/proposed_future_database_ddl.sql`). **NOT executed** against `aqua`.

---

## 1. Architectural Summary

The proposed MySQL 8+ (InnoDB, `utf8mb4_unicode_ci`) schema consolidates AcquiMerge's fragmented **38+ tables (0 foreign keys)** into **33 strongly normalized, FK-enforced, purpose-built tables** organized into **8 cohesive domains**:

| Domain | Proposed Tables | Count | Replaces / Solves |
|---|---|---:|---|
| **1. Identity & Roles** | `roles`, `users`, `user_roles`, `user_oauth_accounts`, `otp_verifications`, `seller_profiles`, `buyer_profiles` | 7 | Unifies `customerlist`, `admin`, `employee`, `apply_broker`, `investor`, `userlist`, `customer_oauth`, `temp_customer_signup`, `forgot_otp` |
| **2. Category Hierarchy** | `categories` | 1 | Unifies `category`, `subcategory`, free-text `industry`; separates transaction type from industry |
| **3. Plans & Businesses** | `plans`, `seller_subscriptions`, `businesses` | 3 | Cleans `plan`, `active_seller_plan`, `business` (moves 21 doc cols into DMS) |
| **4. Proposals & Bidding** | `proposals`, `saved_proposals`, `proposal_interests`, `bids` | 4 | Splits `deals_interest` into real Interest + structured Bids + persistent Favorites; cleans `oppounity` (moves 21 dup doc cols) |
| **5. Deal Management** | `deals`, `deal_milestones` | 2 | **NEW** dedicated Deal entity enforcing **1 active/completed Deal per Proposal** + automatic stage tracker |
| **6. Centralized 4-Cat DMS** | `document_categories`, `document_requirements`, `documents`, `document_versions` | 4 | Replaces `doc_upload`, `customerlist` docs, `business` docs, `oppounity` dup docs, and JSON file arrays |
| **7. Agreements & Closures** | `agreements`, `agreement_versions`, `payments`, `financial_closures`, `asset_closures`, `asset_transfer_items` | 6 | Fixes `assign_ageeement`, `deal_payment`, `financial_closer`, `assets_closer` with proper versioning, reconciliation & checklists |
| **8. Comms, Audit & CMS** | `notifications`, `activity_logs`, `broker_interests`, `cms_pages`, `contact_inquiries`, `system_settings` | 6 | Adds real notifications + immutable audit trail; consolidates `aboutus`, `privacy`, `termcondition`, `frard_desclaimer`, `changecontent`, `banner`, `dealdrop`, `contactus` |
| **TOTAL** | | **33** | *(+5 removed legacy orphans = much cleaner, higher integrity!)* |

---

## 2. How Every Confirmed Business Rule Is Enforced at DB Level

1. **One Proposal → Max One Successful Deal:**
   `deals.active_proposal_id` (STORED generated column = `IF(status IN ('active','on_hold','completed'), proposal_id, NULL)`) with `UNIQUE KEY uq_deals_one_active_per_proposal`.
2. **One Deal ↔ Exactly One Seller & One Buyer (No Self-Deals):**
   `seller_id FK`, `buyer_id FK`, `CHECK (seller_id <> buyer_id)`.
3. **Permanent Bid + Proposal Linkage:**
   `deals.accepted_bid_id FK UNIQUE` + `deals.proposal_id FK`.
4. **One Active Bid per Buyer per Proposal:**
   `bids.active_key` (STORED generated column) with `UNIQUE KEY uq_bids_one_active_buyer_prop` + `CHECK (bid_amount > 0)`.
5. **No Negative or Overflowing Prices:**
   `DECIMAL(18,2)` everywhere (supports up to ₹99,999,999,999,999.99, eliminating the `2147483647` 32-bit INT overflow found in live `oppounity`!) + ISO-4217 `CHAR(3) currency`.
6. **Logical Document Separation Without 50 Rigid Columns:**
   One centralized `documents` + `document_versions` engine classified cleanly via `document_categories` (`profile`, `proposal`, `deal`, `agreement`, `financial_closure`, `asset_closure`) with `visibility`, `review_status`, `signature_status`, and immutable `sha256_hash`.
   *Trade-off evaluation:* A single unified DMS table with explicit `entity_type`/`entity_id` + FK-backed `document_categories` beats 6 separate document tables because it eliminates duplicated upload/versioning/download/permission code, allows dynamic checklists via `document_requirements`, and still keeps each category cleanly isolated logically and visually.
7. **Reconciled Payments & Closures:**
   `financial_closures.due_balance` is a STORED generated column (`agreed_amount - verified_total`), preventing stale or falsified balances.
8. **Append-Only History:**
   `activity_logs` records `actor_id`, `actor_role`, `deal_id`, `entity_type`, `entity_id`, `action`, `from_state`, `to_state`, `metadata_json`, IP, and timestamp.
