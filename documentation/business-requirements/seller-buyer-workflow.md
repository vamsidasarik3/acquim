# AcquiMerge — End-to-End Seller & Buyer Workflow (Processes A–O)

Maps all 15 required business processes from initial registration through final deal completion, separating **EXISTING IMPLEMENTATION** from **PROPOSED REQUIREMENTS**.

---

## End-to-End Target Workflow Diagram

```mermaid
flowchart TD
    A["A. Seller Registration & Verification"] --> B["B. Seller Business Registration"]
    B --> C["C. Proposal Creation & Publication"]
    D["D. Buyer Registration & Verification"] --> E["E. Buyer Proposal Discovery"]
    C --> E
    E --> F["F. Buyer Interest / Shortlist"]
    F --> G["G. Buyer Bid Submission"]
    G --> H["H. Seller Bid Review"]
    H --> I["I. Accept 1 Bid / Reject Others"]
    I --> J["J. AUTO: Create Deal & Lock Proposal"]
    J --> K["K. Seller & Buyer Deal Document Exchange"]
    K --> L["L. Agreement Upload & Dual Signing"]
    L --> M["M. Financial Closure & Payment Verification"]
    M --> N["N. Asset Closure & Dual Confirmation"]
    N --> O["O. AUTO: Final Deal Completion & Archive"]

    AD["Admin: Read-Only Monitoring, Delay Alerts & Audit Oversight"] -.-> J
    AD -.-> K
    AD -.-> L
    AD -.-> M
    AD -.-> N
    AD -.-> O
```

---

## Process Breakdown (A–O)

### A. Seller Registration & Verification
- **Existing:** `/signup` → `Welcome::signup()` (L1874) → `temp_customer_signup` → `/verifyotp` (`verifyotp()` L1762) → `customerlist` (`verify_otp=1`, `status=0`). Admin activates via `/acquimer_admin/alluserlist`. OAuth supported (`google_login`/`linkedin_login`).
- **Proposed:** Preserve OTP + bcrypt hashing + OAuth. Add **Profile Documents** upload (ID/PAN/GST/Incorporation) with structured verification status (`pending → verified | rejected`). Record registration & verification events in `activity_logs`. Enforce strict `type='seller'` isolation on `/sellerpanel`.

### B. Seller Business Registration
- **Existing:** 5-step wizard in `sellerpanel.php` → `POST Welcome/sellerpanel` inserts into `business` (54 cols; bug: controller writes `no_of_employees`, DB col is `no_of_employee`). 21 file uploads have mismatched labels vs. DB column names.
- **Proposed:** Clean business entity linked to `seller_id` with validated legal/financial fields (`company_name`, `cin`, `legal_structure`, `industry`, `country`, `headquarters`, `employee_count`). Store business/org documents inside the unified DMS (`documents` table, Category = `Proposal`/`Profile`), eliminating the 21 duplicated columns on `oppounity`.

### C. Seller Proposal Creation & Publication
- **Existing:** `Welcome::planpost()` (L2859) grants plan instantly without payment gateway. `Welcome::saveoppounity()` (L3967) checks `customerlist.plan_id` and `oppounity_limit` (bug: blocks editing when at limit!) and inserts `oppounity` (`status='0'`, `payment='1'`). Admin/Employee/Broker manually sets `status='1'` or `'4'`.
- **Proposed:** Require valid active plan (real payment or verified invoice) → Seller creates Proposal (`draft` → `submitted` or directly `published` per UD-01) → attach **Proposal Documents** (teaser, sanitized pitch deck, non-confidential highlights). Proposals are uniquely identified (`OPP-YYYY-XXXX`), support multi-currency, and expose `bidding_open` flag (`true` while accepting bids).

### D. Buyer Registration & Verification
- **Existing:** Same `/signup` → `/verifyotp` → `customerlist` (`type='buyer'`). `/buyerpanel` `editprofile` has **no** company/KYC upload and overwrites password from POST.
- **Proposed:** Buyer completes personal + optional/required company/investor profile (`company_name`, `investor_type`, `budget_range`, `preferred_industries`) + **Profile Documents** (ID/PAN/Certificate of Incorporation/optional Proof of Funds). Password changes strictly separated via `/changepassword`.

### E. Buyer Proposal Discovery
- **Existing:** Public routes `/`, `/Welcome/pagelisting/{1,2,3}`, `/Welcome/listingpage/{cat}`, `/filterpage`, `/Welcome/viewlisting/{id}` show proposals where `payment=1 AND status IN (1,4)`. Favorites stored only in browser `localStorage`.
- **Proposed:** Persist Saved/Shortlisted Proposals in DB (`saved_proposals`). Keep public view restricted to **non-confidential teaser details**; protect sensitive Proposal/Deal docs behind authenticated NDA acceptance.

### F. Buyer Interest Submission
- **Existing:** Merged with Bidding — no separate Interest entity exists (`user_interested` table has 0 rows).
- **Proposed:** Allow Buyers to submit a lightweight **Expression of Interest (EOI) / NDA Request** (optionally distinct from binding Bid) OR save/follow proposals in DB. Seller sees interested buyers count without exposing competing buyers' identities to each other.

### G. Buyer Bid Submission
- **Existing:** `POST Welcome/buyerdealpost` (L2891) inserts into `deals_interest` with raw text `comment` as bid amount (no auth guard, no numeric validation, no currency, allows self-bids and duplicate bids).
- **Proposed:** Authenticated Buyer (`type='buyer'`, `buyer_id != seller_id`) submits structured Bid (`bid_amount DECIMAL(18,2)`, `currency`, `offer_terms`, `validity_date`, optional `loi_document`). Allowed only while `proposal.status = 'published'`. Prevent accidental duplicate active bids (allow **Revise/Withdraw** while `pending`).

### H. Seller Bid Review
- **Existing:** `sellerpanel.php` `$taxlist5` displays hardcoded `"Open"` label and raw `comment` string.
- **Proposed:** Clean Bids dashboard per Proposal showing anonymized/named verified Buyer summary, structured offer amount + currency, financing terms, LOI attachment, validity date, and status badges. Seller can **Shortlist**, **Request Clarification**, **Accept (1)**, or **Reject**.

### I. Bid Acceptance & Rejection
- **Existing:** `Welcome::acceptstatus()` updates single `accept_status` with no auth guard, no cascade, no lock. `Welcome::update_status()` crashes (missing model method). Admin `changebidstatus()` corrupts all bids via `WHERE deal_id`.
- **Proposed:** Atomic DB transaction: accepting 1 bid sets `accepted_bid.status = 'accepted'`, sets **all other pending/shortlisted bids on that Proposal to `'unsuccessful'`** (with optional reason), and notifies every bidder automatically.

### J. Automatic Deal Creation
- **Existing:** **NOT IMPLEMENTED** — no `deals` table exists.
- **Proposed:** Same atomic DB transaction creates **`deals`** row (`deal_code = DL-YYYY-XXXX`, `proposal_id` **UNIQUE**, `accepted_bid_id` **UNIQUE**, `seller_id`, `buyer_id`, `agreed_amount`, `currency`, `stage = 'documentation'`, `status = 'active'`), transitions `proposal.status = 'under_deal'` (locking out new bids), initializes required milestones & document checklist, and logs `deal.created` in `activity_logs`.

### K. Seller & Buyer Document Exchange
- **Existing:** Static uploads on `business`/`oppounity`; Admin `documentationdeal()` wrongly displays `customerlist`.
- **Proposed:** Private **Deal Document Room** scoped strictly to `(deal_id, seller_id, buyer_id)` + Admin oversight. Both parties upload required **Deal Documents** (due diligence packs, KYC, updated financials, valuation, tax clearances), review (`approved | revision_requested | rejected`), and version replacements. Once all mandatory Deal Documents reach `approved`, system auto-advances Deal stage to **`agreement`**.

### L. Agreement Upload & Counter-Signing
- **Existing:** Admin uploads master PDF (`assignagreement()` omits `buyer_id` & `status=1`). Buyer/Seller upload signed PDFs by `deal_id` only (no auth, no reject/revision flow, empty `<form>` tags in Buyer UI).
- **Proposed:** Seller (or platform template / Admin if requested) uploads Draft Agreement (`v1`). Buyer reviews → either **Requests Revision** (looping back to Draft `v2`) or **Approves & Signs**. Seller then **Counter-Signs**. Once both signatures exist, system auto-marks Agreement **`fully_executed`**, locks PDF immutably, notifies both parties + Admin, and auto-advances Deal stage to **`financial_closure`**.

### M. Financial Closure
- **Existing:** Buyer uploads manual proof (`Welcome::payment()`, always INSERTs); Seller uploads `financial_closer` (`financialclosureedit()`, always INSERTs). No reconciliation, receipts, or cross-linking.
- **Proposed:** Supports single or multi-tranche payments tied to `deal_id` (gateway webhook and/or bank transfer proof). Seller confirms receipt (or gateway auto-verifies). System tracks `SUM(verified_payments) vs. agreed_amount`. When balance = `0` and closing financial statement is uploaded & acknowledged by both parties, system auto-marks **`financial_closure = completed`** and advances Deal stage to **`asset_closure`**.

### N. Asset Closure
- **Existing:** Seller creates `assets_closer` (empty `asset_name`/`assets_value`); Buyer unilaterally flips `closure_status` to `Completed`/`Cancelled` with no auth guard or Seller/Admin sign-off.
- **Proposed:** Structured Asset Transfer Checklist (entity shares, IP/domains, equipment, bank accounts, licenses, employee handover). Seller attaches transfer proof and marks item `transferred`; Buyer verifies and marks `received`. When all mandatory items + handover memo are confirmed by both parties, system auto-marks **`asset_closure = completed`**.

### O. Final Deal Completion
- **Existing:** Manual Admin action only (`completedeal()` checks `deals_interest.status=3`, while `oppounity` has `0` rows at `status=3`).
- **Proposed:** **Automatic completion!** When `agreement = fully_executed` AND `financial_closure = completed` AND `asset_closure = completed`, the system atomically sets:
  - `deals.status = 'completed'`, `deals.stage = 'completed'`, `deals.completed_at = NOW()`
  - `proposals.status = 'completed'`
  - Generates downloadable **Deal Completion Summary Certificate**
  - Writes immutable `deal.completed` entry to `activity_logs` and sends completion notifications to Seller, Buyer, and Admin.
