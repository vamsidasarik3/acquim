# AcquiMerge — Bid-to-Deal Conversion Specification

Authoritative specification for **atomic bid acceptance & automatic Deal creation**, contrasted against the current virtual-deal behavior in `application/controllers/Welcome.php`.

---

## 1. Existing vs. Target Conversion Behavior

| Behavior | Existing Implementation | Proposed Requirement |
|---|---|---|
| Separate `deals` record created? | **NO** (virtual row in `deals_interest`) | **YES** — automatically inserted on acceptance |
| Enforce 1 Deal per Proposal? | **NO** (multiple accepts allowed) | **YES** — DB `UNIQUE (proposal_id)` constraint + transaction row lock |
| Link accepted `bid_id` in Deal? | **NO** (never stored downstream) | **YES** — `deals.accepted_bid_id` FK (`UNIQUE`) |
| Link original `proposal_id`? | Yes (`deal_id = oppounity.id`) | **YES** — `deals.proposal_id` FK (`UNIQUE`) |
| What happens to competing bids? | Nothing (stay `pending`/`open`) | **AUTO-UPDATED** to `status = 'unsuccessful'` + notified |
| Does Proposal stop accepting bids? | **NO** | **YES** — `proposals.status = 'under_deal'`, `is_bidding_open = 0` |
| Buyer sees Deal immediately? | **NO** (hidden until Admin sets `status=1`) | **YES** — visible immediately to Seller & Buyer |
| Admin manual approval required? | Implicitly yes (due to split fields) | **NO** — Admin receives read-only notification |
| Audit log recorded? | **NO** | **YES** — immutable entries for Bid Accepted, Bids Closed, Proposal Locked, Deal Created |

---

## 2. Atomic Transaction Flow (`SELECT ... FOR UPDATE`)

When the authenticated **Seller** clicks **Accept Bid** on `bid_id` belonging to `proposal_id`:

```mermaid
flowchart TD
    REQ["POST /proposals/{proposal_id}/bids/{bid_id}/accept"] --> AUTH{"Session valid AND<br/>user == proposal.seller_id?"}
    AUTH -- No --> E403["403 Forbidden"]
    AUTH -- Yes --> TX["BEGIN DB TRANSACTION"]
    TX --> LOCK["SELECT proposal FOR UPDATE<br/>(prevents race conditions!)"]
    LOCK --> CHK{"proposal.status == 'published'<br/>AND no existing deal<br/>AND bid.status IN ('pending','shortlisted')?"}
    CHK -- No --> E409["ROLLBACK -> 409 Conflict<br/>(Already converted or invalid bid)"]
    CHK -- Yes --> S1["1. UPDATE bids SET status='accepted',<br/>decided_at=NOW() WHERE id=bid_id"]
    S1 --> S2["2. UPDATE bids SET status='unsuccessful',<br/>decided_at=NOW(), close_reason='Another bid accepted'<br/>WHERE proposal_id=proposal_id AND id != bid_id<br/>AND status IN ('pending','shortlisted')"]
    S2 --> S3["3. UPDATE proposals SET status='under_deal',<br/>is_bidding_open=0 WHERE id=proposal_id"]
    S3 --> S4["4. INSERT INTO deals<br/>(deal_code='DL-YYYY-XXXX', proposal_id,<br/>accepted_bid_id, seller_id, buyer_id,<br/>agreed_amount=bid.bid_amount, currency=bid.currency,<br/>stage='documentation', status='active')"]
    S4 --> S5["5. INSERT default deal_milestones &<br/>mandatory document_requirements checklists"]
    S5 --> S6["6. INSERT immutable activity_logs entries"]
    S6 --> COMMIT["COMMIT TRANSACTION"]
    COMMIT --> NOTIF["Queue notifications & SMTP emails:<br/>- Winning Buyer: Deal Created!<br/>- Seller: Deal Workspace Ready<br/>- Unsuccessful Bidders: Proposal Awarded<br/>- Admin: New Active Deal (Monitoring)"]
```

---

## 3. Race-Condition & Edge-Case Handling

1. **Double-Click / Concurrent Acceptance:** Handled by **`SELECT ... FROM proposals WHERE id = ? FOR UPDATE`** + database-level **`UNIQUE KEY uq_deals_proposal (proposal_id)`** (or partial/filtered unique index if cancelled deals may be archived into history — see `database-design-recommendations.md`).
2. **Competing Buyer Submits Bid Simultaneously:** Bid submission locks/checks `proposals.is_bidding_open = 1`; losing request receives `409 Conflict`.
3. **Deal Cancellation (Exception Flow):**
   - Cannot be triggered unilaterally without reason. Requires mutual cancellation request (or Admin intervention on dispute).
   - Preserves original `deals` record with `status = 'cancelled'`, `cancelled_at`, `cancel_reason`, and `cancelled_by` (never hard-deleted!).
   - Per unresolved decision **UD-05**, Proposal moves to `paused` until Seller explicitly chooses to reopen bidding (creating a fresh Deal if a new bid is accepted — meaning `UNIQUE (active_proposal_id)` or `deals_archive` strategy prevents duplicate active deals while keeping historical cancelled deals intact!).
4. **Reopening a Cancelled Deal:** Disallowed by default to preserve audit integrity; Seller creates a new acceptance cycle by reopening the Proposal.
5. **Backward Migration Note (Legacy `aqua` Data):** Existing `deals_interest` rows (`id=56, 66`, etc.) should be backfilled into `deals` carefully after resolving known anomalies (`id=64` self-bid, `assign_ageeement.id=24` buyer mismatch on `deal_id=119`).
