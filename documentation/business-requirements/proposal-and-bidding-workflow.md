# AcquiMerge — Proposal & Bidding Workflow

---

## 1. Existing Implementation vs. Proposed Requirements

| Aspect | Existing (`application/controllers/Welcome.php`) | Proposed Requirement |
|---|---|---|
| Proposal Table | `oppounity` (68 cols, typo name) | Normalized `proposals` (linked to `businesses`, `categories`, `plans`) |
| Proposal Types | `1`=Acquisition, `2`=Merger, `3`=Investment | Same 3 types (configurable lookup/enum) |
| Proposal Visibility | `payment=1 AND status IN (1,4)` | `status = 'published' AND is_bidding_open = 1` (public teaser only) |
| Proposal Edit Bug | `saveoppounity()` blocks edits if Seller reached `plan.oppounity_limit` | Check plan limit **only on INSERT** (new proposals), never on edit |
| Interest vs. Bid | Same row (`deals_interest`) | Separate `proposal_interests` (EOI/NDA) + `bids` (structured financial offers) |
| Bid Amount & Currency | Unvalidated text in `deals_interest.comment` (hardcoded `RS/-`) | `bid_amount DECIMAL(18,2) > 0`, ISO `currency CHAR(3)`, `payment_terms`, `valid_until` |
| Duplicate / Self Bids | Allowed (live DB `id=64`: `user_id=69, seller_id=69`) | Reject `buyer_id == seller_id`; max 1 active (`pending`/`shortlisted`) bid per `(proposal_id, buyer_id)` |
| Bidding Lock | Never locked | Auto-locked immediately when a bid is accepted (`proposal.status = 'under_deal'`) |
| Shortlist / Favorites | Browser `localStorage` only | Persisted DB table `saved_proposals` |

---

## 2. Proposal & Bidding Flow Diagram

```mermaid
stateDiagram-v2
    [*] --> Draft: Seller creates proposal
    Draft --> Published: Seller publishes (plan active + required docs)
    Published --> Paused: Seller temporarily pauses
    Paused --> Published: Seller resumes
    Published --> UnderDeal: 1 Bid accepted (bidding LOCKED!)
    UnderDeal --> Completed: Deal reaches completion
    UnderDeal --> Paused: Deal cancelled (pending UD-05)
    Published --> Rejected: Policy/compliance issue (Admin oversight)
    Published --> Expired: offer_end_date passed
    Published --> Withdrawn: Seller withdraws (no accepted deal)
```

---

## 3. Bidding Validation Rules (Mandatory)

1. **Authentication & Role:** Only authenticated users with verified `type = 'buyer'` (or dual-role Seller acting as Buyer on *another* Seller's proposal) may submit a bid.
2. **Ownership Block:** `buyer_id` MUST NOT equal `proposal.seller_id`.
3. **Proposal Eligibility:** `proposal.status === 'published'` AND `proposal.is_bidding_open === 1` AND current date ≤ `offer_end_date` (if set).
4. **Numeric Financial Offer:** `bid_amount` must be numeric, `> 0`, with valid ISO currency code (`INR`, `USD`, `EUR`, `GBP`).
5. **Uniqueness per Active Bid:** A Buyer may have at most **one** active (`pending` or `shortlisted`) bid per Proposal. Updating/revising creates a versioned bid update (or updates amount while keeping history in `activity_logs`).
6. **Confidentiality:** Buyers can **NEVER** view competing Buyers' bids, identities, amounts, or comments.
7. **Post-Acceptance Lock:** Once any bid is accepted, every `POST /bids` request for that Proposal must fail with HTTP `409 Conflict` (`"This proposal is no longer accepting bids."`).
8. **Withdrawal:** A Buyer may withdraw their own `pending`/`shortlisted` bid prior to acceptance (status → `withdrawn`, notified to Seller). Accepted bids cannot be unilaterally withdrawn without formal Deal Cancellation.

---

## 4. Seller Bid Review Capabilities

For each Proposal, the Seller receives a dedicated Bid Comparison table containing:
- Bid Reference (`BID-YYYY-XXXX`), Buyer Display Name / Verified Badge, Buyer Type & Location
- Offered Amount + Currency (`bid_amount`, `currency`), % vs. Asking Price
- Proposed Terms / Payment Structure & Validity Date
- Optional LOI / Proof of Funds attachment (private authenticated download)
- Status (`pending`, `shortlisted`, `accepted`, `unsuccessful`, `rejected`, `withdrawn`)
- Actions: **Shortlist**, **Message / Clarify**, **Reject** (with optional reason), **Accept Bid** (triggers confirmation modal explaining: *"Accepting this bid will automatically create a Deal, close all competing bids, and stop new bids on this proposal."*)
