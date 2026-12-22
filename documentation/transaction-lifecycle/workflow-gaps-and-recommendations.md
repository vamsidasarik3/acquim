# AcquiMerge — Workflow Gaps & Prioritized Recommendations

Consolidated audit of structural, security, data-integrity, and M&A business-process gaps identified during the Seller-to-Buyer transaction lifecycle investigation.

---

## 1. Critical Security & Authorization Gaps (P0 — Immediate)

| # | Gap | Exact Location | Risk | Recommended Fix |
|---:|---|---|---|---|
| 1 | **Missing session & ownership checks on transaction endpoints** | `Welcome::acceptstatus()`, `buyerdealpost()`, `editprofile()`, `buyerprofile()`, `document()`, `planpost()`, `assignbuyeragreement()`, `assignselleragreement()`, `payment()`, `finanicalcloser()`, `financialclosureedit()`, `assetscloser()`, `buyerassetscloser()`, `deleteinterest()`, `acquimer_admin/Welcome::changepaymentstatus()` | Any unauthenticated HTTP POST can accept bids, alter profiles, upload agreements, fake payments, or close assets | Add strict session + role + record-ownership middleware/guard on every mutating method |
| 2 | **Profile password overwrite bug** | `Welcome::editprofile()` (L2982), `buyerprofile()` (L3049) | Writes POSTed `password` directly without hashing; exposes hash in HTML input | Remove password field from profile update; force password changes through hashed `/changepassword` |
| 3 | **Missing role isolation (`seller` vs `buyer`)** | `Welcome::sellerpanel()` (L445), `buyerpanel()` (L976) | Any logged-in Buyer can open `/sellerpanel` and vice versa | Enforce `$userdata['type'] === 'seller'` / `'buyer'` |
| 4 | **Publicly accessible confidential documents** | `upload/channels/` + `Welcome::download_docs()` / `acquimer_admin/Welcome::downloadDocument()` | KYC PDFs, bank statements, balance sheets, and signed agreements are directly downloadable without auth | Move uploads outside web root; serve via authenticated controller verifying deal-party membership |
| 5 | **Admin `changebidstatus()` overwrites all bids on a deal** | `acquimer_admin/Welcome::changebidstatus()` (L1430) | Updates `WHERE deal_id = $post_id` instead of `WHERE id = $post_id` | Change `WHERE` condition to `['id' => $id]` (matching `statusupdatebids()`) |
| 6 | **Self-bidding allowed** | `Welcome::buyerdealpost()` (L2891) + live DB `deals_interest.id=64` (`user_id=69, seller_id=69`) | Seller can bid on their own proposal | Derive `seller_id` from `oppounity.user_id` server-side and reject if `$buyer_id == $seller_id` |

---

## 2. Transaction Integrity & Data Model Gaps (P1 — High)

| # | Gap | Evidence | Impact | Recommended Fix |
|---:|---|---|---|---|
| 7 | **No dedicated `deals` table & no `bid_id` linkage** | `deals_interest` doubles as Inquiry + Bid + Deal | Cannot cleanly track negotiation, rival bids, cancellation, or reopen history | Introduce `deals` table (`id`, `deal_code`, `proposal_id`, `accepted_bid_id`, `seller_id`, `buyer_id`, `deal_status`, `agreed_amount`, `currency`, `created_at`, `closed_at`) |
| 8 | **Multi-buyer collision (`WHERE deal_id` only)** | `assignbuyeragreement()`, `assignselleragreement()`, `buyerassetscloser()` | Multiple accepted buyers on one `oppounity.id` overwrite each other's agreement and closure | Key all downstream records on `deal_record_id` (unique per accepted bid) or `(deal_id, buyer_id)` |
| 9 | **Duplicate record insertion on edit** | `Welcome::payment()` (L1246), `Welcome::financialclosureedit()` (L348) | Live DB shows duplicate rows for `deal_id=125` and `deal_id=170` in `financial_closer` and `deal_payment` | Update by primary key `id` when editing, and enforce idempotency |
| 10 | **Split status fields cause invisible deals** | Seller sets `deals_interest.accept_status=1`; Buyer panel requires `status=1 AND accept_status=1` | Accepted deals stay hidden from Buyers until Admin intervenes | Synchronize status transition in one atomic DB transaction |
| 11 | **Admin `assignagreement()` omits `buyer_id` & `status=1`** | `acquimer_admin/Welcome::assignagreement()` (L1791) | Newly uploaded agreements never appear on Buyer's `agree` tab | Add `buyer_id` selector from accepted `deals_interest` row and set `status=1` |
| 12 | **Broken dead endpoint** | `Welcome::update_status()` (L421) calls missing `Common_model::update_accept_status()` | Fatal PHP error if called | Remove or implement properly with auth + transaction |
| 13 | **Column/code mismatches** | `business.no_of_employee` vs POST `no_of_employees`; `customerlist` missing `pitch_duck`; `$taxlist10` overwritten in `sellerpanel()` | Silent data loss / broken tabs / SQL errors on strict MySQL | Align column names and use distinct view variable names |
| 14 | **Zero enforced SQL foreign keys & mixed naming** | 0 FKs across 38 tables; `user_id` vs `buyer_id`; typo table names (`oppounity`, `assign_ageeement`, `frard_desclaimer`, `opoounity_fees`) | Orphaned rows (`assign_ageeement.id=24` links `buyer_id=19` to `deal_id=119`, while `deals_interest` has `user_id=17`) | Add FKs/indexes in a staged migration once legacy anomalies are cleaned |

---

## 3. Missing M&A Business Workflow Features (P2 — Functional)

1. **No Payment Gateway / Escrow / Fee Enforcement:**
   - Seller plans (`planpost()`) activate instantly without collecting ₹5,999 / ₹6,999.
   - Buyer deal payments (`deal_payment`) have no gateway, escrow tracking, invoice/receipt generation, balance reconciliation (`SUM(payment_amount) == agreed_amount`), or refund workflow.
2. **No State Machine or Completion Prerequisites:**
   - No step gating (e.g., Agreement → Payment → Financial Closure → Asset Closure → Completed).
   - Buyer can unilaterally mark `assets_closer.closure_status = 2 (Completed)` or `3 (Cancelled)` with no Seller confirmation or Admin sign-off.
   - Completing asset closure does not automatically mark `deals_interest` or `oppounity` as `Completed (3)`.
3. **No Bid Management / Negotiation / Rejection Cascade:**
   - Bid amount stored as unvalidated free text in `deals_interest.comment` (hardcoded `RS/-`).
   - No counter-offer, LOI, revision, or Q&A flow.
   - Accepting one bid does not auto-reject or notify competing bidders.
4. **No NDA / Virtual Data Room (VDR):**
   - `oppounity` details and proposal documents are viewable without signing an NDA.
   - No post-bid document request/review checklist, and **no Buyer KYC / proof-of-funds** collection.
   - `doc_upload` stores all document types inside column `pan_card` with no Admin approve/reject action.
5. **No Notification System or Audit Trail:**
   - Zero `notifications` table (Buyer's `notifications` tab literally copy-pastes `assigneddeal`).
   - Zero lifecycle emails on bid submit/accept/reject, agreement assign/sign, payment submit/verify, or closure.
   - No `audit_logs` table tracking *who changed what, from which status, to which status, and when* (critical for M&A compliance & dispute resolution).
6. **Plan Edit Bug:**
   - `saveoppounity()` blocks editing an existing proposal if the Seller has already hit `plan.oppounity_limit` (limit check runs before checking `edit_id`).
7. **Unused / Redundant Tables & Legacy Code:**
   - `user_interested` (0 rows), `new_oppounity` (6 rows, 0 refs), `opoounity_fees` (0 rows, 0 refs), `aura_signup` (0 refs), `ci_sessions` (5,743 rows, unused), `temp_customer_signup` (**401,205 bloated rows!**).
   - Add scheduled cleanup for expired OTPs in `temp_customer_signup` and `forgot_otp`.

---

## 4. Recommended Implementation Roadmap

| Phase | Scope | Key Outcome |
|---|---|---|
| **Phase 1: Security & Bug Fixes** | Auth/ownership guards, role checks, fix `changebidstatus()`, fix `editprofile()`/`buyerprofile()` password handling, fix `saveoppounity()` edit limit check, protect `upload/channels/`, prune `temp_customer_signup` | Eliminates critical unauthorized access & data corruption |
| **Phase 2: Transaction Data Integrity** | Introduce `deals` table, link `accepted_bid_id`, fix `assignagreement()` `buyer_id`/`status=1`, fix duplicate inserts in `payment()`/`financialclosureedit()`, cascade rival-bid rejection & deal completion | Single source of truth for every transaction |
| **Phase 3: Notifications & Audit Trail** | Create `notifications` & `audit_logs` tables; hook SMTP emails + in-app alerts into all 7 milestone events | Full stakeholder visibility & compliance log |
| **Phase 4: Real M&A Capabilities** | Payment gateway + invoices for plans/deals, NDA clickwrap + gated VDR, numeric multi-currency bids & counter-offers, Buyer KYC, formal dual-party closure sign-off | Enterprise-ready M&A transaction platform |
