# AcquiMerge — Seller–Buyer–Admin Interaction Matrix

Maps every handoff, actor permission, shared record, and communication gap across the M&A lifecycle.

---

## 1. Stage-by-Stage Responsibility Matrix (RACI)

**Legend:** `A` = Accountable/Executes | `V` = Views | `P` = Partially involved / Optional | `—` = No access / Not involved | `⚠` = Missing auth/role enforcement in code

| # | Stage | Seller | Buyer | Admin | Employee | Broker | Actual Enforcement |
|---:|---|:---:|:---:|:---:|:---:|:---:|---|
| 1 | Account Registration & OTP | `A` | `A` | `—` | `—` | `P` (`apply_broker`) | Enforced via OTP (`temp_customer_signup`) |
| 2 | Account Activation | `—` | `—` | `A` | `—` | `—` | Admin flips `customerlist.status=1` (raw `mail()`) |
| 3 | Profile Completion | `A` `⚠` | `A` `⚠` | `V` | `—` | `—` | No session check on `editprofile`/`buyerprofile` |
| 4 | Business Registration | `A` | `—` | `A` | `—` | `—` | `business` table (`user_id` = seller) |
| 5 | KYC / Org Doc Submission | `A` `⚠` | `—` *(Missing)* | `V` | `—` | `—` | No Admin verify/reject on `doc_upload` |
| 6 | Plan Selection / Purchase | `A` `⚠` | `—` | `A` *(CRUD `plan`)* | `—` | `—` | No payment gateway; instant activation |
| 7 | Proposal Creation | `A` `⚠` | `—` | `A` | `A` (`postlisting`) | `A` (`postlisting`) | Plan limit checked in `saveoppounity()` |
| 8 | Proposal Publication (`status=1/4`) | `—` | `—` | `A` | `A` | `A` | **Gap:** Broker & Employee can also update status |
| 9 | Proposal Discovery & Favorites | `—` | `A` | `V` | `V` | `V` | `localStorage` only; no DB shortlist |
| 10 | Interest / Bid Submission | `—` | `A` `⚠` | `V` | `V` | `P` (`broker_interest`) | Creates `deals_interest` row (`comment` = amount) |
| 11 | Bid Review | `V` | `V` *(own)* | `V` | `V` | `V` | Seller sees all bids matching `seller_id` |
| 12 | Bid Accept / Reject | `A` `⚠` (`accept_status`) | `—` | `A` (`status`) | `A` (`status`) | `—` | **Split fields:** Seller sets `accept_status`; Admin sets `status` |
| 13 | Virtual Deal Assignment | `V` | `V` *(only if `status=1 & accept_status=1`)* | `V` | `—` | `—` | No `deals` table created |
| 14 | Master Agreement Upload | `—` | `—` | `A` *(Admin)* | `—` | `—` | Admin omits `buyer_id` & `status=1` |
| 15 | Agreement Buyer Signing | `—` | `A` `⚠` | `V` | `—` | `—` | Updates `assign_ageeement` by `deal_id` only |
| 16 | Agreement Seller Counter-Sign | `A` `⚠` | `V` | `V` | `—` | `—` | Updates `assign_ageeement` by `deal_id` only |
| 17 | Deal Payment Submission | `V` | `A` `⚠` | `V` | `—` | `—` | Buyer self-reports amount & `payment_status` |
| 18 | Deal Payment Verification | `—` | `—` | `A` `⚠` | `—` | `—` | Admin sets `deal_payment.status` (`0/1`) |
| 19 | Financial Closure | `A` `⚠` | `—` *(`buyer_comment` unused)* | `V` | `—` | `—` | `financialclosureedit()` always INSERTs |
| 20 | Asset Closure Initiation | `A` `⚠` | `V` | `V` | `—` | `—` | Seller inserts/updates `assets_closer` |
| 21 | Asset Closure Confirmation | `V` | `A` `⚠` | `V` | `—` | `—` | Buyer can unilaterally set `Completed`/`Cancelled` |
| 22 | Final Deal Completion | `—` | `—` | `A` *(manual)* | `A` *(via bid status)* | `—` | Manual update to `deals_interest.status=3` |

---

## 2. Direct Seller ↔ Buyer Interaction Channels

| Interaction | Implemented? | Mechanism / Evidence | Notes |
|---|:---:|---|---|
| Proposal discovery | **Yes** | `oppounity` public listings (`status IN (1,4)`, `payment=1`) | No NDA gating |
| Bid / price offer | **Yes (basic)** | `deals_interest.comment` via `buyerdealpost()` | Raw string, no currency column |
| Bid counter-offer / negotiation | **No** | No negotiation/message table | Only Accept (`1`) or Reject (`2`) |
| Private messaging / chat | **No** | Orphaned `<div id="messages">` in `buyerpanel.php` | No backend, route, or DB table |
| NDA execution before due diligence | **No** | `customerlist.nda_doc` is just a static upload | No clickwrap or buyer signing |
| Q&A / due-diligence requests | **No** | Absent | No table or views |
| Agreement review & redlining | **No** | Only file upload (`buyer_assign` / `seller_assign`) | No comments, reject, or version history |
| In-app notifications | **No** | No `notifications` table | `buyerpanel.php` tab duplicates `assigneddeal` |
| Lifecycle emails | **No** | Only OTP + account activation emails | Zero emails on bid/agreement/payment/closure |
| Disputes / cancellation flow | **No** | Absent | Only buyer-side `closure_status=3` (Cancelled) |

---

## 3. Handoff Breakpoints Observed in Source Code

1. **Seller Accepts Bid → Buyer Does Not See Assigned Deal:** Seller sets `accept_status=1` (via `Welcome::acceptstatus()`), leaving `status=0`. Buyer's `assigneddeal` tab requires `status='1' AND accept_status='1'`, so the deal is invisible until Admin separately updates `status=1`.
2. **Admin Uploads Agreement → Buyer Does Not See It:** `acquimer_admin/Welcome::assignagreement()` inserts `deal_id`, `seller_id`, and `document`, leaving `buyer_id=0` and `status=0`. Buyer's `agree` tab queries `WHERE buyer_id = $subscriber_id AND status = 1`.
3. **Seller Edits Financial Closure → Duplicate Rows Created:** `Welcome::financialclosureedit()` always inserts a new row instead of updating the existing record for that `deal_id`.
4. **Buyer Submits Payment → Seller/Admin Have No Alert:** Neither receives an email or dashboard notification; Admin must manually check `/acquimer_admin/dealpayment`.
5. **Buyer Marks Asset Closure Complete → Deal Remains Open:** `assets_closer.closure_status=2` never triggers `deals_interest.status=3` or `oppounity.status=3`.
6. **Role Cross-Access:** Neither `Welcome::sellerpanel()` nor `Welcome::buyerpanel()` verifies `USER_SESSION['type']` (`seller` vs `buyer`). Any active logged-in customer can load either panel URL.
