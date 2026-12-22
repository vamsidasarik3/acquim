# AcquiMerge — Proposed Status Transition Matrix

Complete target state machines for all **8 core entities**, specifying triggering actions, responsible parties, conditions, validations, and notifications. *(Contrasted against the current unguarded integer flags documented in `documentation/transaction-lifecycle/status-transition-matrix.md`.)*

---

## 1. Proposal (`proposals.status`)

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> published: Seller publishes
    published --> paused: Seller pauses
    paused --> published: Seller resumes
    published --> under_deal: System (1 Bid accepted)
    under_deal --> completed: System (Deal completed)
    under_deal --> paused: Deal cancelled (UD-05)
    published --> withdrawn: Seller withdraws
    published --> expired: System (offer_end_date passed)
    published --> rejected: Admin compliance flag
```

| From | To | Trigger | Actor | Conditions / Validation | Notifications |
|---|---|---|---|---|---|
| `—` | `draft` | Create Proposal | Seller | Active plan & within `oppounity_limit` | — |
| `draft` | `published` | Publish | Seller | Mandatory fields + active plan | Admin (monitoring) |
| `published` | `paused` | Pause | Seller | No active Deal | — |
| `paused` | `published` | Resume | Seller | Active plan + valid dates | — |
| `published` | `under_deal` | Bid Accepted | **System** | Atomic tx creates Deal; `is_bidding_open = 0` | All bidders, Seller, Admin |
| `under_deal` | `completed` | Deal Completed | **System** | `deals.status == 'completed'` | Seller, Buyer, Admin |
| `under_deal` | `paused` | Deal Cancelled | **System** | Approved cancellation (**UD-05**) | Seller, Admin |
| `published` | `expired` | Scheduled Job | **System** | `NOW() > offer_end_date` | Seller |
| `published` | `rejected` | Policy Flag | Admin | Written reason required | Seller |

---

## 2. Bid (`bids.status`)

| From | To | Trigger | Actor | Conditions / Validation | Notifications |
|---|---|---|---|---|---|
| `—` | `pending` | Submit Bid | Buyer | `buyer_id != seller_id`, `proposal.is_bidding_open = 1`, `bid_amount > 0`, no active duplicate | Seller, Buyer |
| `pending` | `shortlisted` | Shortlist | Seller | `proposal.status == 'published'` | Buyer (optional) |
| `pending`/`shortlisted` | `withdrawn` | Withdraw Bid | Buyer | Own bid, not yet accepted | Seller |
| `pending`/`shortlisted` | `rejected` | Reject Bid | Seller | Reason optional | Buyer |
| `pending`/`shortlisted` | `accepted` | Accept Bid | Seller | **Atomic tx:** creates Deal & locks Proposal | Winning Buyer, Seller, Admin |
| `pending`/`shortlisted` | `unsuccessful` | Another Bid Accepted | **System** | Auto-cascades on sibling bid accept | Unsuccessful Bidders |

---

## 3. Deal (`deals.status` & `deals.stage`)

- **`deals.status`:** `active` | `on_hold` | `completed` | `cancelled`
- **`deals.stage`:** `documentation` → `agreement` → `financial_closure` → `asset_closure` → `completed`

| From Stage | To Stage | Trigger | Actor | Required Condition | Notifications |
|---|---|---|---|---|---|
| `—` | `documentation` (`active`) | Bid Accepted | **System** | Valid atomic tx from `bids` | Seller, Buyer, Admin |
| `documentation` | `agreement` | Docs Approved | **System** | All mandatory Category 3 Deal Docs = `approved` | Seller, Buyer, Admin |
| `agreement` | `financial_closure` | Both Signed | **System** | `agreements.status == 'fully_executed'` | Seller, Buyer, Admin |
| `financial_closure` | `asset_closure` | Paid & Acknowledged | **System** | `due_balance == 0` & statement acknowledged by Buyer | Seller, Buyer, Admin |
| `asset_closure` | `completed` (`completed`) | Assets Confirmed | **System** | All mandatory asset items = `received` | Seller, Buyer, Admin |
| Any active | `on_hold` | Raise Dispute | Seller / Buyer / Admin | Written dispute reason | Counterparty, Admin |
| `on_hold` | Previous stage | Resolve Dispute | Admin | Resolution note logged | Seller, Buyer |
| Active / `on_hold` | `cancelled` | Cancel Deal | Mutual / Admin | Logged reason; cannot delete history | Seller, Buyer, Admin |

---

## 4. Document (`documents.review_status`)

| From | To | Trigger | Actor | Conditions / Validation | Notifications |
|---|---|---|---|---|---|
| `—` | `uploaded` | Upload File | Owner (Seller/Buyer/Admin) | Valid MIME, ≤ max size, private storage | Reviewing party |
| `uploaded` | `under_review` | Open / Review | Reviewer | Authorized access | — |
| `uploaded`/`under_review` | `approved` | Approve | Reviewer (Counterparty / Admin for KYC) | Validations pass; locks file | Uploader |
| `uploaded`/`under_review` | `revision_requested` | Request Changes | Reviewer | Mandatory comment | Uploader |
| `uploaded`/`under_review` | `rejected` | Reject | Reviewer | Mandatory reason | Uploader |
| `revision_requested`/`rejected` | `superseded` (+ new v+1 `uploaded`) | Upload New Version | Uploader | Increments `version` | Reviewer |

---

## 5. Agreement (`agreements.status`)

| From | To | Trigger | Actor | Conditions / Validation | Notifications |
|---|---|---|---|---|---|
| `—` | `draft` | Upload Draft | Seller (or template) | `deals.stage == 'agreement'` | Buyer |
| `draft` | `under_review` | Share for Review | Seller (or auto) | PDF/DOCX attached | Buyer |
| `under_review` | `revision_requested` | Request Revision | Buyer | Comment / redline attached | Seller |
| `revision_requested` | `draft` (v+1) | Upload Revised Draft | Seller | New version incremented | Buyer |
| `under_review` | `approved_for_signing` | Approve Terms | Buyer | — | Seller, Buyer |
| `approved_for_signing` | `buyer_signed` | Upload Signed / e-Sign | Buyer | Hash + `buyer_signed_at` stored | Seller |
| `buyer_signed` | `fully_executed` | Counter-Sign | Seller | Hash + `seller_signed_at`; locks file; **AUTO → `financial_closure`** | Buyer, Seller, Admin |

---

## 6. Payment (`payments.status`)

| From | To | Trigger | Actor | Conditions / Validation | Notifications |
|---|---|---|---|---|---|
| `—` | `initiated` | Start Gateway Pay | Buyer | `agreements.status == 'fully_executed'`, `amount > 0` | — |
| `initiated` | `verified` | Gateway Webhook | **System** | Valid HMAC signature & settled amount | Buyer, Seller, Admin |
| `initiated` | `failed` | Gateway Failure | **System** | Error code logged | Buyer |
| `—` | `pending_confirmation` | Submit Offline Proof | Buyer | `amount > 0`, valid ref + proof file | Seller, Admin (monitor) |
| `pending_confirmation` | `verified` | Confirm Receipt | Seller | Matches bank receipt | Buyer, Admin |
| `pending_confirmation` | `rejected` | Reject Proof | Seller | Mandatory reason | Buyer |
| `verified` | `refunded` | Issue Refund | Mutual / Admin | Reversal reference logged (row immutable) | Buyer, Seller, Admin |

---

## 7. Financial Closure (`financial_closures.status`)

| From | To | Trigger | Actor | Conditions | Notifications |
|---|---|---|---|---|---|
| `—` | `open` | Agreement Executed | **System** | Auto-created on `deals.stage='financial_closure'` | Buyer, Seller |
| `open` | `partially_paid` | Tranche Verified | **System** | `0 < verified_total < agreed_amount` | Buyer, Seller |
| `partially_paid`/`open` | `awaiting_acknowledgement` | Upload Final Statement | Seller | `verified_total >= agreed_amount` | Buyer |
| `awaiting_acknowledgement` | `completed` | Buyer Acknowledges | Buyer → **System** | Triggers **AUTO → `asset_closure`** | Seller, Buyer, Admin |

---

## 8. Asset Closure (`asset_closures.status` & `asset_transfer_items.status`)

**Per-item:** `pending` → `transferred` (Seller + proof) → `received` (Buyer) *(or `disputed` → back to `transferred`)*.

| From | To | Trigger | Actor | Conditions | Notifications |
|---|---|---|---|---|---|
| `—` | `open` | Financial Closure Done | **System** | Auto-created on `deals.stage='asset_closure'` | Seller, Buyer |
| `open` | `in_progress` | First Item Transferred | **System** | ≥ 1 item `transferred` | Buyer |
| `in_progress` | `disputed` | Item Issue Raised | Buyer | Written issue + optional proof | Seller, Admin |
| `in_progress`/`disputed` | `completed` | Last Mandatory Item Received | **System** | All mandatory items = `received` + handover signed → **AUTO Deal Completed** | Seller, Buyer, Admin |
