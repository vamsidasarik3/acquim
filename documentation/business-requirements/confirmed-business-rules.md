# AcquiMerge — Confirmed Business Rules & Compliance Status

The rules below are **authoritative confirmed business requirements**. Each rule is checked directly against the existing CodeIgniter 3 codebase (`application/`, `acquimer_admin/`, and `aqua` DB).

---

## 1. Proposal & Deal Relationship Rules

| Rule ID | Confirmed Business Rule | Existing Implementation Status | Evidence / Gap |
|---|---|---|---|
| **BR-01** | One Seller creates a Proposal. | **IMPLEMENTED (with gaps)** | `Welcome::saveoppounity()` (L3967) stores `oppounity.user_id`. Gap: lacks `USER_SESSION` check; Broker/Employee portals can also insert into `oppounity`. |
| **BR-02** | Multiple Buyers can view and bid on that Proposal. | **IMPLEMENTED** | Public discovery on `pagelisting`, `filterpage`, `viewlisting`; `deals_interest` allows multiple `user_id` rows per `deal_id`. |
| **BR-03** | A Seller can receive multiple bids. | **IMPLEMENTED** | `Welcome::sellerpanel()` loads `$taxlist5 = deals_interest WHERE seller_id = $subscriber_id`. |
| **BR-04** | The Seller selects **one** successful bid. | **NOT ENFORCED** | `Welcome::acceptstatus()` (L397) lets Seller click Accept on any number of bids simultaneously. |
| **BR-05** | Only **ONE** successful Deal can be created from a Proposal. | **NOT ENFORCED** | No `deals` table; no unique constraint on `proposal_id`. Multiple rows can share `deal_id` with `accept_status=1`. |
| **BR-06** | A Deal connects **exactly one Seller and one Buyer**. | **PARTIAL / CORRUPTED** | Downstream tables (`assign_ageeement`, `assets_closer`) update `WHERE deal_id` only, risking buyer cross-writes. Live DB row `deals_interest.id=64` shows `user_id == seller_id` (`69 == 69`). |
| **BR-07** | Once a bid is accepted, all other bids become unsuccessful (`rejected` / `closed`). | **NOT IMPLEMENTED** | `Welcome::acceptstatus()` updates only the clicked `id`. Live DB `deals_interest.id=73` stays `status=0` on completed deal `170`. |
| **BR-08** | The Proposal must **no longer accept new bids** after conversion into a Deal. | **NOT IMPLEMENTED** | `Welcome::buyerdealpost()` (L2891) does not check `oppounity.status` or existing accepted bids. |

---

## 2. Deal Management & Automation Rules

| Rule ID | Confirmed Business Rule | Existing Implementation Status | Evidence / Gap |
|---|---|---|---|
| **BR-09** | The Deal is created **automatically** after successful bid acceptance. | **NOT IMPLEMENTED** | No `deals` table or auto-creation transaction exists; Deal is a virtual query over `deals_interest`. |
| **BR-10** | Accepted Bid, original Proposal, Seller, and Buyer must remain permanently connected to the Deal. | **PARTIAL** | Downstream tables store `deal_id` (= `oppounity.id`), `seller_id`, `buyer_id`, **but never store `accepted_bid_id` (`deals_interest.id`)**. |
| **BR-11** | Deal progression is controlled by **Seller and Buyer actions**, not manual Admin approvals of normal stages. | **NOT ENFORCED** | Currently Buyer's `assigneddeal` tab requires Admin to set `deals_interest.status=1`; Buyer's `agree` tab requires Admin to set `assign_ageeement.status=1` and `buyer_id`. |
| **BR-12** | Admin has **monitoring & oversight** responsibilities (not routine bottleneck approvals). | **PARTIAL** | Admin views exist for bids, deals, payments, closures, and docs — **but** lack SLA/delay tracking, unified timeline, and `doc_upload` verification view (`document` page rendered 0 rows in QA `TC-18`). |
| **BR-13** | System automatically updates statuses when required conditions are satisfied. | **NOT IMPLEMENTED** | Zero state-machine cascading. Completing `assets_closer` leaves `deals_interest` and `oppounity` open (`0` rows in `oppounity` at `status=3`). |
| **BR-14** | All important actions must be recorded in an immutable transaction history / audit trail. | **NOT IMPLEMENTED** | **No `audit_logs` or `deal_history` table exists** in `aqua`. |

---

## 3. Document Management Rules

| Rule ID | Confirmed Business Rule | Existing Implementation Status | Evidence / Gap |
|---|---|---|---|
| **BR-15** | Documents must be organized into **4 clear categories**: (1) Profile Documents, (2) Proposal Documents, (3) Deal Documents, (4) Agreement & Closure Documents. | **PARTIAL / FRAGMENTED** | Spread across `doc_upload` (all types into `pan_card`), `customerlist`, 21 cols in `business`, 21 unused duplicate cols in `oppounity`, `oppounity.perposal_doc`, `assign_ageeement`, `deal_payment`, `financial_closer`, `assets_closer`. |
| **BR-16** | Unauthorized users must not access sensitive documents. | **NOT ENFORCED** | All files sit in web-accessible `./upload/channels/` with no authenticated download streaming or deal-party ownership checks. |

---

## 4. Unresolved Business Decisions Requiring Client Sign-Off

| ID | Decision Required | Default Recommendation (Pending Approval) |
|---|---|---|
| **UD-01** | Should new Seller/Buyer accounts require manual Admin activation (`status=0 → 1`) after OTP verification, or auto-activate with Seller KYC gating before publishing? | Keep Admin activation for initial trust/KYC (or auto-activate Buyers for browsing, require KYC before bidding/publishing). |
| **UD-02** | Must **Seller** pay a real plan fee via gateway (Razorpay/Stripe) before publishing proposals, or are plans invoice/offline-verified? | Integrate payment gateway (`order_id`, webhook) with option for Admin offline override. |
| **UD-03** | Should **Buyers** also submit KYC / Proof of Funds before bidding? | Optional profile KYC for browsing; mandatory NDA acceptance + optional proof-of-funds for bidding. |
| **UD-04** | Who drafts/uploads the **Master Agreement** when Admin does not intervene in normal flow — Seller, Buyer, or generated template (with Admin optional override)? | Allow **Seller** (or platform auto-generated template) to upload initial agreement; both parties review/sign; Admin monitors & can intervene on disputes. |
| **UD-05** | If a Deal is **cancelled** after creation, should the original Proposal reopen automatically for new bids, remain closed, or require Seller action? | Mark Deal `cancelled`, keep Proposal `paused` until Seller explicitly chooses `Reopen Proposal`. |
| **UD-06** | Is a single **escrow/gateway payment** required, or are **multi-tranche offline bank transfers + proof uploads + Seller confirmation** allowed? | Support multi-tranche payments with both gateway webhooks and bank-transfer proof confirmed by Seller (Admin monitors). |
| **UD-07** | What exact **currencies** must be supported (INR, USD, EUR, GBP)? | Multi-currency ISO-4217 code (`INR` default) stored separately on Proposal, Bid, Deal, and Payment. |
| **UD-08** | What SLA timeouts trigger **Admin delay alerts** (e.g., pending bid review > 7 days, unsigned agreement > 5 days, overdue payment > 14 days)? | Configurable thresholds in `settings` table; default 5/7/14 days. |
