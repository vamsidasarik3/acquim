# AcquiMerge — Redundant, Duplicate & Poorly Designed Table Analysis

Evidence-based classification using exact live schema + cross-instance code reference scan (all 5 CI instances).

## A. Duplicate / Substantially Similar Tables

| Table | Rows | Cols | Code Refs | Overlap / Redundancy | Recommendation |
|---|---:|---:|---:|---|---|
| `new_oppounity` | 6 | 17 | 0 | Duplicate draft schema of `oppounity` (17 cols, typo name) | **DEPRECATE** |
| `opoounity_fees` | 0 | 8 | 0 | Duplicate fee/plan schema mirroring `plan` (typo name, 0 rows) | **DEPRECATE** |

## B. Overlapping Tables (Consolidation Candidates)

| Tables | Total Rows | Overlap Reason | Recommendation |
|---|---:|---|---|
| `aboutus`, `privacy`, `termcondition`, `frard_desclaimer`, `changecontent`, `banner` | 16 | 6 separate tiny CMS tables (1–11 rows each) | **MERGE** into `cms_pages` |
| `admin`, `employee`, `apply_broker`, `investor`, `customerlist`, `userlist` | 62 | 6 separate account tables with duplicated auth/profile/MD5 password columns | **MERGE** into `users` + `roles` + `user_roles` + role profiles |
| `temp_customer_signup`, `forgot_otp` | 385,218 | Two OTP verification tables | **MERGE** into `otp_verifications` (prune expired!) |
| `business` (21 doc cols) + `oppounity` (21 dup doc cols) + `doc_upload` + `customerlist` (3 doc cols) | — | 46+ scattered/duplicated document filename columns | **RESTRUCTURE** into `documents` + `document_versions` |
| `dealdrop` | 3 | Stores transaction types (`Acquisitions`/`Mergers`/`Equity Investers`) as dropdown rows | **MERGE** into `proposals.proposal_type ENUM` / `cms_pages` |

## C. Poorly Designed Active Tables

| Table | Key Design Flaws | Recommendation |
|---|---|---|
| `oppounity` | 68 cols, typo name, 21 unused dup doc cols, `INT(11)` offer price overflow (`2147483647`), mixed `status` string/empty | **RESTRUCTURE** → `proposals` |
| `business` | 54 cols, 21 embedded doc cols, `no_of_employee` vs PHP `no_of_employees` mismatch | **RESTRUCTURE** → `businesses` |
| `deals_interest` | Doubles as Inquiry + Bid + Deal; `comment` stores bid amount string; no self-bid check or unique constraint | **RESTRUCTURE** → `proposal_interests` + `bids` + `deals` |
| `assign_ageeement` | Typo name, no version history, no `accepted_bid_id`, updates by `deal_id` only | **RESTRUCTURE** → `agreements` + `agreement_versions` |
| `deal_payment` | `deal_id` stored as `VARCHAR(255)`, JSON `payment_proof`, no gateway ref | **RESTRUCTURE** → `payments` |
| `financial_closer` | Typo `transation_value`, no unique `deal_id` (duplicates exist), no Buyer ack column | **RESTRUCTURE** → `financial_closures` |
| `assets_closer` | Empty `asset_name`/`assets_value` across all 6 rows; no itemized checklist | **RESTRUCTURE** → `asset_closures` + `asset_transfer_items` |
| `doc_upload` | `user_id` is `VARCHAR`, all 14 dropdown types save into `pan_card`, 4 cols unused | **RESTRUCTURE** → `documents` |
| `temp_customer_signup` | **No cleanup cron** → bloated to 385,215 rows | **MERGE & PRUNE** |
