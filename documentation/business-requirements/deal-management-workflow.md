# AcquiMerge — Deal Management & Automatic Progression Workflow

---

## 1. Existing Implementation vs. Proposed Requirements

| Aspect | Existing Implementation | Proposed Requirement |
|---|---|---|
| Deal Workspace | Scattered tabs in `buyerpanel.php` & `sellerpanel.php`; no unified Deal Detail page | Unified **Deal Workspace** (`/deals/{deal_code}`) shared by Seller, Buyer, and Admin (read-only) |
| Stage Control | Fragmented; requires Admin to manually flip `deals_interest.status=1` and `assign_ageeement.status=1` | **Seller & Buyer drive normal stages**; system **auto-advances** milestones when criteria are met |
| Milestone Tracking | None (`dealstatus` tab shows only `Active` rows where `status='1'`) | Persistent `deal_milestones` table powering visual progress stepper (`Documentation → Agreement → Financial Closure → Asset Closure → Completed`) |
| Transaction History | None | Immutable `activity_logs` timeline visible inside the Deal Workspace |

---

## 2. Automatic Deal Progression Rules

Each stage advances **automatically** — **without requiring Admin approval**:

```mermaid
flowchart LR
    S1["Stage 1: Created<br/>(auto on Bid Accept)"] --> S2["Stage 2: Documentation<br/>(Deal Docs Exchange)"]
    S2 -->|"AUTO: All mandatory<br/>Deal Docs approved"| S3["Stage 3: Agreement<br/>(Draft -> Review -> Dual Sign)"]
    S3 -->|"AUTO: buyer_signed AND<br/>seller_signed"| S4["Stage 4: Financial Closure<br/>(Payments + Reconcile)"]
    S4 -->|"AUTO: Balance = 0 AND<br/>both parties confirm"| S5["Stage 5: Asset Closure<br/>(Checklist + Dual Sign-Off)"]
    S5 -->|"AUTO: All mandatory assets<br/>confirmed received"| S6["Stage 6: Completed<br/>(Certificate + Archive)"]
```

| Milestone | Who Acts | Automated Trigger Condition | Auto Status Updates | Notifications Sent |
|---|---|---|---|---|
| **1. Deal Created** | Seller (accepts bid) | `bids.status` → `accepted` | `deals.stage = 'documentation'`, `deals.status = 'active'`, `proposals.status = 'under_deal'` | Buyer, Seller, rival bidders, Admin |
| **2. Documentation Complete** | Seller & Buyer | **All mandatory `deal` documents** for both parties have `review_status = 'approved'` | `deal_milestones['documentation'] = 'completed'`; `deals.stage = 'agreement'` | Buyer, Seller, Admin |
| **3. Agreement Executed** | Seller & Buyer | Draft uploaded + `buyer_signed_at IS NOT NULL` AND `seller_signed_at IS NOT NULL` | `agreements.status = 'fully_executed'`; `deal_milestones['agreement'] = 'completed'`; `deals.stage = 'financial_closure'` | Buyer, Seller, Admin |
| **4. Financial Closure** | Buyer (pays) & Seller (confirms) | `SUM(verified_payments) >= deals.agreed_amount` AND closing financial doc acknowledged by both | `financial_closures.status = 'completed'`; `deal_milestones['financial_closure'] = 'completed'`; `deals.stage = 'asset_closure'` | Buyer, Seller, Admin |
| **5. Asset Closure** | Seller (transfers) & Buyer (confirms) | **All mandatory asset checklist items** marked `received` by Buyer + handover doc confirmed | `asset_closures.status = 'completed'`; `deal_milestones['asset_closure'] = 'completed'` | Buyer, Seller, Admin |
| **6. Deal Completed** | System (Automatic) | Milestones 2, 3, 4, and 5 all `completed` | `deals.stage = 'completed'`, `deals.status = 'completed'`, `deals.completed_at = NOW()`, `proposals.status = 'completed'`; generates **Completion Certificate PDF** | Buyer, Seller, Admin |

---

## 3. Unified Deal Workspace Layout

Every Deal displays a role-appropriate workspace at `/deals/{deal_code}`:
- **Header:** Deal Code (`DL-YYYY-XXXX`), Proposal Title, Agreed Price & Currency, Current Stage Badge, Overall % Progress, Party Cards (Seller & Buyer), Expected Target Close Date.
- **Stepper Bar:** 5 sequential milestones showing `Completed`, `In Progress`, `Action Required`, or `Locked` with timestamps.
- **Tabs:** `Overview` | `Documents` (Category 3 & 4) | `Agreement` | `Payments & Financial Closure` | `Asset Closure` | `Messages / Clarifications` | `Activity Log`
- **Action Required Banner:** Always surfaces **whose turn it is** (e.g., *"Waiting on Buyer to sign Agreement v2"* or *"Waiting on Seller to confirm ₹5,00,000 bank transfer"*).
- **Exception Control:** **Request Cancellation / Raise Dispute** (halts auto-progression, alerts Admin for oversight intervention).

---

## 4. What Remains Outside Normal Automation

- **No unilateral skipping:** Neither Seller nor Buyer can jump from `Documentation` directly to `Completed`.
- **Admin Exception Powers (Logged):** Admin can intervene **only** for:
  1. Dispute / escalation (`on_hold` / `under_review`)
  2. Cancellation settlement (`cancelled`)
  3. Manual compliance document override (with mandatory written justification stored in `activity_logs`)
