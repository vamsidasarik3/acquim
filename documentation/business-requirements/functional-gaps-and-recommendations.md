# AcquiMerge — Functional Gaps & Implementation Roadmap

Synthesizes every verified code, database, browser-QA, and business-rule gap across the platform alongside a phased remediation roadmap and final open decisions.

---

## 1. Master Gap Summary (Actual Code vs. Confirmed Rules)

| # | Area | Priority | Existing Reality | Target Requirement |
|---:|---|:---:|---|---|
| 1 | **14+ unauthenticated mutating endpoints + Buyer→Seller cross-access** | **P0** | Proven in code + Playwright `TC-11` | Centralized session, role, & ownership guards |
| 2 | **Password overwrite bug in `editprofile()` / `buyerprofile()`** | **P0** | Writes raw POST `password`; trusts POST `email` | Separate password change via `password_hash()` |
| 3 | **Publicly exposed confidential files (`upload/channels/`)** | **P0** | Direct URL download bypasses auth | Private storage + authenticated streaming |
| 4 | **Admin `changebidstatus()` corrupts all bids on a deal** | **P0** | `WHERE deal_id = $post_id` | Target `WHERE id = $bid_id` |
| 5 | **No `deals` table / no 1-Deal-per-Proposal enforcement** | **P1** | Virtual deal in `deals_interest`; multiple accepts allowed | `deals` table + `UNIQUE (active_proposal_id)` + atomic tx |
| 6 | **Broken handoffs (Seller accept → Buyer invisible; Admin agreement → Buyer invisible)** | **P1** | Split `accept_status`/`status`; Admin omits `buyer_id`/`status=1` | Auto-create Deal visible immediately; Seller drafts agreement |
| 7 | **Broken Buyer `agree` forms & Seller `Counter-Sign` tab bug** | **P1** | Playwright `TC-10` (empty `<form>`, `//Welcome/...`) & `TC-15` (`showTab('logout')`) | Unified Deal Workspace with valid forms |
| 8 | **JS `PAGEERROR`s & broken assets** | **P1** | `viewlisting/170` (4 errors), `buyerpanel`, `sellerpanel`, 7 broken homepage imgs, 6 hardcoded live URLs in Admin | Fix script ordering, duplicate `let`, missing images, `/favicon.ico` |
| 9 | **Duplicate inserts on edit (`payment()`, `financialclosureedit()`)** | **P1** | Always `addRecords()` — live DB dupes on deals `125` & `170` | Proper `UPDATE` by `id` + multi-tranche ledger |
| 10 | **Missing DMS (4 categories, versioning, review workflow)** | **P1** | Fragmented across 6 tables; `doc_upload` puts all in `pan_card` | Centralized `documents` + `document_versions` |
| 11 | **No auto-progression or completion** | **P1** | Completing `assets_closer` leaves Deal/Proposal open | Automated stage engine + Completion Certificate |
| 12 | **No payment gateway / Buyer self-reports `Completed`** | **P2** | `planpost()` & `deal_payment` have zero verification | Gateway/escrow + bank-transfer Seller confirmation |
| 13 | **No notifications table / lifecycle emails / audit trail** | **P2** | `buyerpanel` tab duplicates `assigneddeal`; 0 `activity_logs` | `notifications` + SMTP templates + append-only `activity_logs` |
| 14 | **Column/typo bugs & bloated DB** | **P2** | `no_of_employees` vs `no_of_employee`; `pitch_duck`; `temp_customer_signup` (**401,205 rows**); `oppounity` INT overflow `2147483647` | Clean schema migration + `DECIMAL(18,2)` + OTP cleanup cron |
| 15 | **Unimplemented Buyer KYC / NDA / Messaging / Q&A** | **P2** | Orphaned `<div id="messages">`; no Buyer docs | Add NDA gate, Buyer KYC (per UD-03), Deal Q&A/messages |

---

## 2. Recommended Phased Roadmap

### Phase 1 — Stabilize & Secure Existing Codebase (Quick Wins)
- Add auth, RBAC (`seller`/`buyer`/`admin`), and ownership guards to all mutating endpoints.
- Fix `editprofile()` / `buyerprofile()` password overwrite, `changebidstatus()` `WHERE` bug, `saveoppounity()` edit limit bug, `update_status()` dead call, and JS `PAGEERROR`s.
- Fix broken Buyer `agree` form markup, Seller `Counter-Sign` tab target (`logout`), `Documentt` typo, 0-row Admin Document page, broken homepage/admin images, and mobile hamburger contrast.
- Prune `temp_customer_signup` and move `upload/channels/` behind authenticated download controller.

### Phase 2 — Core M&A Transaction Engine
- Introduce `deals`, `deal_milestones`, `bids` (with `DECIMAL(18,2)` + `currency`), and `UNIQUE (active_proposal_id)`.
- Implement atomic Bid-to-Deal acceptance transaction (auto-reject rival bids, lock Proposal, create Deal).
- Backfill valid legacy `deals_interest` records after resolving anomalies (`id=64` self-bid, `deal_id=119` mismatch).
- Build unified **Deal Workspace** (`/deals/{deal_code}`) shared by Seller, Buyer, and Admin.

### Phase 3 — Unified DMS, Agreements, Closures & Oversight
- Implement `document_categories`, `document_requirements`, `documents`, `document_versions` with private storage and review workflow.
- Implement versioned **Agreement** review/revision/dual-signing cycle with SHA-256 locking.
- Upgrade **Financial Closure** (reconciliation + receipts + Buyer ack) and **Asset Closure** (itemized checklist + dual sign-off + automatic Deal Completion).
- Build **Notifications**, **SMTP Lifecycle Emails**, append-only **`activity_logs`**, and **Admin Oversight Cockpit** with SLA delay alerts.

### Phase 4 — Commercial & Enterprise Enhancements
- Integrate online payment gateway / escrow (for Seller plans and Buyer deal tranches).
- Add e-Signature provider integration (DocuSign / Aadhaar eSign).
- Add NDA clickwrap gate, Buyer Proof-of-Funds verification, Bid counter-offers / LOIs, and in-Deal messaging/Q&A.

---

## 3. Unresolved Decisions Checklist (Requires Client Approval)

Refer to `confirmed-business-rules.md` §4 (`UD-01` through `UD-08`):
- **UD-01:** Manual Admin activation vs. auto-activation with KYC gating?
- **UD-02:** Real payment gateway for Seller plans vs. invoice/offline verification?
- **UD-03:** Mandatory Buyer KYC / Proof of Funds before bidding?
- **UD-04:** Who uploads the initial Master Agreement (Seller vs. template vs. Admin)?
- **UD-05:** On Deal cancellation, auto-reopen Proposal or require Seller action?
- **UD-06:** Online escrow/gateway vs. offline bank transfer + Seller confirmation?
- **UD-07:** Official supported currencies list?
- **UD-08:** Exact SLA timeout days for Admin delay alerts?
