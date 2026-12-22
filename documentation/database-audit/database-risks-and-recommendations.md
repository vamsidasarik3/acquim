# AcquiMerge — Database Risks & Recommendations

---

## 1. High-Severity Structural & Operational Risks in Current `aqua` DB

| Risk | Severity | Evidence | Impact | Mitigation |
|---|:---:|---|---|---|
| **Zero enforced Foreign Keys** | **Critical** | 0 FKs across all live tables | Orphaned & mismatched records already present (`assign_ageeement.id=24` links `buyer_id=19` to `deal_id=119`, while bid belongs to `user_id=17`) | Enforce InnoDB FKs in target schema |
| **No `deals` table / no 1-Deal-per-Proposal constraint** | **Critical** | `deals_interest` doubles as bid & deal | Multiple buyers can simultaneously receive accepted deals for one Proposal, corrupting downstream updates | Add `deals` with `UNIQUE (active_proposal_id)` |
| **32-bit signed `INT` price overflow** | **High** | `oppounity.opportunity_offer_price = 2147483647` (live row observed in Admin QA `12_admin_allopportunities.png`) | Business valuations above ₹214 Cr silently clamp to `2147483647`! | Migrate all monetary fields to `DECIMAL(18,2)` + `currency CHAR(3)` |
| **Bloated `temp_customer_signup` table** | **High** | ~401k rows vs. 39 real customers | Slow backups, wasted InnoDB buffer pool, potential bot/spam signup abuse | Prune expired OTPs + add rate limiting + scheduled cleanup cron |
| **Missing `UNIQUE` constraints on `users.email`, `bids`, `deals`** | **High** | Duplicate emails / self-bids (`id=64`) / duplicate `financial_closer` rows (`deal_id=125, 170`) | Account hijacking risk, duplicate payments, conflicting closures | Enforce `UNIQUE` & `CHECK` constraints after deduplicating legacy rows |
| **Plaintext / MD5 passwords** | **High** | `admin` uses 32-char MD5; `customerlist.id=12` stores plaintext `'123456'`; `editprofile()` writes raw POST password | Credential compromise if DB leaks | Migrate **all** portals (`admin`, `employee`, `broker`, `users`) to bcrypt/argon2id |
| **Wide denormalized tables (`business`, `oppounity`)** | **Medium** | `business` = 54 cols, `oppounity` = 68 cols; 21 doc columns duplicated verbatim | Confusing maintenance, silent column mismatch bugs (`no_of_employees` vs `no_of_employee`), dead storage | Move documents to unified `documents` + `document_versions` |
| **Typo-ridden table & column names** | **Medium** | `oppounity`, `assign_ageeement`, `frard_desclaimer`, `opoounity_fees`, `perposal_doc`, `transation_value`, `industary`, `leger_structure`, `compititive_podition`, `vendor_constract`, `pitch_duck` (missing) | High onboarding friction & frequent SQL bugs | Standardize snake_case English names in target DDL |
| **No audit trail or notification tables** | **Medium** | 0 `activity_logs` / `notifications` tables | Zero compliance history for M&A disputes or stakeholder alerts | Add `activity_logs` and `notifications` |
| **Legacy unused tables cluttering schema** | **Low** | `aura_signup`, `ci_sessions`, `new_oppounity`, `opoounity_fees`, `user_interested`, `userlist`, `vendorlist` | Confuses developers & client reviews ("too many tables") | Archive & deprecate only **after** confirming zero external dependencies |

---

## 2. Executive Recommendations

1. **Do NOT drop legacy tables directly on the live server.** Verify zero external scripts/cron dependencies, rename with `_legacy_` prefix, back up, and drop only after 30–60 days.
2. **Prioritize data integrity over simply minimizing table count.** Going from 38 sloppy tables (0 FKs) to **33 normalized, FK-enforced tables** looks close in raw count *only* because proper M&A platforms need dedicated tables for `deals`, `deal_milestones`, `documents`, `document_versions`, `agreements`, `agreement_versions`, `payments`, `asset_transfer_items`, `notifications`, and `activity_logs` — while eliminating 10+ redundant/obsolete legacy tables!
3. **Fix live blockers first (read-only audit → client sign-off → staging migration):** Never execute `proposed_future_database_ddl.sql` directly on `aqua`.
4. **Add regular maintenance jobs:** Daily OTP expiry cleanup, weekly DB backup + restore test, and automated SLA delay alert cron for Admin monitoring.
