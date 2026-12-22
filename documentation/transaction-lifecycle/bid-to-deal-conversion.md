# AcquiMerge — Bid-to-Deal Conversion Deep-Dive

This document answers every specific architectural question regarding what happens when a Seller (or Admin/Employee) accepts a Buyer's bid, based strictly on source code and live `aqua` database inspection.

---

## 1. Direct Answers to Core Questions

| Question | Actual Implementation | Evidence |
|---|---|---|
| **Is a Deal record automatically created?** | **NO.** There is **no `deals` table** in `aqua`. A `deals_interest` row simply becomes treated as a "Deal" when `accept_status = 1` (and for Buyer visibility, `status = 1 AND accept_status = 1`). | `SHOW TABLES` (38 tables); `Welcome::buyerpanel()` L992; `Welcome::sellerpanel()` L518; `acquimer_admin/Welcome::alldeals()` L1870 |
| **Is the accepted Bid ID stored in the Deal?** | **NO.** The "Bid" and the "Deal" are the **exact same row** (`deals_interest.id`). Downstream tables (`assign_ageeement`, `deal_payment`, `financial_closer`, `assets_closer`) do **NOT** store `deals_interest.id` — they only store `deal_id` (= `oppounity.id`). | Schemas of `assign_ageeement`, `deal_payment`, `financial_closer`, `assets_closer` (none have a `bid_id` or `deals_interest_id` column) |
| **Is the original Proposal ID retained?** | **YES.** `deals_interest.deal_id` holds `oppounity.id` (rendered in UI as `DL{deal_id}`). All downstream tables also store `deal_id` = `oppounity.id`. | `Welcome::buyerdealpost()` L2898; `sellerpanel.php` L1187 (`DL...`) |
| **How is the Buyer ID assigned?** | Stored at **bid submission time** as `deals_interest.user_id = $subscriber_id` (from `USER_SESSION`). Downstream tables rename it to `buyer_id`, looking it up from `assign_ageeement WHERE deal_id = ...` (NOT from `deals_interest`!). | `buyerdealpost()` L2897; `finanicalcloser()` L1331; `assetscloser()` L762 |
| **How is the Seller ID assigned?** | Passed via **hidden POST field `seller_id`** from `viewlisting.php` into `deals_interest.seller_id` (not verified server-side against `oppounity.user_id`!). Live DB row `id=64` even has `user_id = 69` and `seller_id = 69` (self-bid). | `buyerdealpost()` L2900; live `deals_interest` row `id=64` |
| **What happens to other bids?** | **Nothing.** Accepting one bid does **NOT** automatically reject, close, or archive competing bids on the same `deal_id`. | `Welcome::acceptstatus()` L397–L419 executes a single `UPDATE deals_interest SET accept_status = $status WHERE id = $user_id` |
| **Can multiple buyers receive assigned deals?** | **YES — and it corrupts downstream records.** Neither `deals_interest` nor `assign_ageeement` / `assets_closer` / `financial_closer` enforces a unique constraint on `(deal_id, buyer_id)` or `deal_id`. Live DB `deals_interest` has `deal_id=170` with 2 buyers (`user_id=19` accepted `status=3`, `user_id=17` pending `status=0`) and `deal_id=144` with 2 buyers (`69` & `19`). | `assignbuyeragreement()` L881 & `buyerassetscloser()` L1215 update using **`WHERE deal_id = $deal_id` only**, overwriting whichever row matches first! |
| **Can the seller accept multiple bids?** | **YES.** No check verifies whether another bid for the same `deal_id` already has `accept_status = 1`. | `Welcome::acceptstatus()` L397–L419 |
| **What happens if a deal is cancelled?** | **No formal deal-cancellation flow exists.** Only `assets_closer.closure_status = 3` (`Cancelled`) exists on the Buyer asset-closure form, and `deals_interest.status = 2` (`Rejected`) / `accept_status = 2`. Setting either does **not** cascade to `oppounity`, `assign_ageeement`, `deal_payment`, or `financial_closer`. | `Welcome::buyerassetscloser()` L1196; `Welcome::acceptstatus()` L397 |
| **Can a deal be reopened?** | **Technically yes, without guardrails.** Admin/Employee/Seller can overwrite `deals_interest.status` or `accept_status` back to `0` or `1` anytime because there is **no state-machine guard, transition check, or audit log**. | `Welcome::acceptstatus()`, `acquimer_admin/Welcome::statusupdatebids()`, `changebidstatus()` |

---

## 2. Actual Execution Trace (Code Level)

### Path A — Seller Accepts Bid (`sellerpanel.php` → `Welcome::acceptstatus()`)
```text
POST /Welcome/acceptstatus
Body: id=<deals_interest.id>&accept_status=1
  │
  ├─ NO USER_SESSION check
  ├─ NO seller ownership verification (does not check seller_id == session user)
  ├─ Executes: UPDATE deals_interest SET accept_status = 1 WHERE id = <id>
  ├─ Does NOT update deals_interest.status (stays 0 unless Admin updates it separately!)
  ├─ Does NOT update oppounity.status (stays 1 or 4)
  ├─ Does NOT reject competing bids on same deal_id
  ├─ Does NOT create assign_ageeement, financial_closer, or assets_closer rows
  └─ Returns JSON {"status":"success","message":"Status updated"}
```

### Path B — Dead / Broken Endpoint (`Welcome::update_status()`, L421)
```text
POST /Welcome/update_status
  └─ Calls $this->Common_model->update_accept_status($bidId, $status)
     └─ METHOD DOES NOT EXIST in Common_model.php → Fatal Error!
```

### Path C — Admin Changes Bid Status (`acquimer_admin/Welcome::changebidstatus()`, L1427)
```text
POST /acquimer_admin/changebidstatus
  └─ UPDATE deals_interest SET status = <status>, comment = <comment> WHERE deal_id = <deal_id>
     └─ ⚠️ CRITICAL BUG: Filters by deal_id instead of id!
        Overwrites status AND bid amount (comment) for EVERY buyer who bid on that proposal!
```
*(By contrast, `acquimer_admin/Welcome::statusupdatebids()` L2520 and `employeepannel/Welcome::changebidstatus()` L49 correctly filter by `WHERE id = $post_id`.)*

---

## 3. Visibility Discrepancy After Bid Acceptance

| Portal / Screen | SQL Condition | Visible When Seller Sets `accept_status=1` (with `status=0`)? |
|---|---|:---:|
| Seller Panel (`taxlist6` — Accepted Deals) | `seller_id = $uid AND accept_status = '1'` | **YES** |
| Admin Panel (`alldeals`) | `accept_status = '1'` | **YES** |
| Admin Agreement Assignment dropdown (`assignagreement`) | `accept_status = 1` | **YES** |
| **Buyer Panel (`assigneddeal` & `dealstatus`)** | `user_id = $uid AND status = '1' AND accept_status = '1'` | **NO ❌ (Hidden until Admin sets `status=1`)** |
| Buyer Panel (`agree` tab) | `buyer_id = $uid AND status = 1` (on `assign_ageeement`) | **NO ❌ (Admin leaves `buyer_id=0, status=0`)** |

---

## 4. Live Database Evidence (`aqua.deals_interest`)

| `id` | `user_id` (Buyer) | `deal_id` (`oppounity.id`) | `seller_id` | `comment` (Bid) | `status` | `accept_status` | Notable Anomaly |
|---:|---:|---:|---:|---|---:|---:|---|
| 54 | 17 | 119 | 54 | `40000` | 2 (Rejected) | 0 | `assign_ageeement` row 24 exists for `deal_id=119` with **`buyer_id=19`**, NOT `17`! |
| 56 | 17 | 125 | 60 | `33000` | 3 (Complete) | 1 | `oppounity` has 0 rows at `status=3` |
| 62 | 69 | 144 | 60 | `9001` | 4 (Process) | 0 | Same `deal_id` as row 85 |
| 64 | 69 | 154 | **69** | `1000` | 1 (Active) | 2 (Rejected) | **Self-bid:** `user_id == seller_id`! |
| 66 | 19 | 170 | 31 | `91000` | 3 (Complete) | 1 | Completed bid; `financial_closer` duplicated (rows 20 & 21) |
| 73 | 17 | 170 | 31 | `1000` | 0 (Inactive) | 0 | Competing bid left open on completed deal `170` |
| 85 | 19 | 144 | 60 | `7000` | 0 (Inactive) | 0 | Second buyer on `deal_id=144` |
