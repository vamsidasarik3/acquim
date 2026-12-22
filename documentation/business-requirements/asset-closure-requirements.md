# AcquiMerge — Asset Closure Requirements

---

## 1. Existing Implementation vs. Proposed Requirements

| Aspect | Existing (`assets_closer`) | Proposed (`asset_closures` + `asset_transfer_items`) |
|---|---|---|
| Asset Tracking | Single row; `asset_name` & `assets_value` **empty in all 6 live DB rows** | Structured **Asset Transfer Checklist** (multiple itemized assets per Deal) |
| Closing Authority | **Buyer can unilaterally mark `closure_status=2 (Completed)` or `3 (Cancelled)`** without Seller confirmation or Admin oversight (`Welcome::buyerassetscloser()` lacks auth!) | **Dual-party confirmation required:** Seller marks `transferred` (+ proof) → Buyer verifies & marks `received` |
| Auto-Completion | Completing `assets_closer` leaves `deals_interest` & `oppounity` open! | When all mandatory items are `received` + handover memo signed → **AUTO `asset_closure = completed` AND `deal = completed`!** |
| Collision Risk | Updates `WHERE deal_id` only | Keyed strictly to `deals.id` (unique per Deal) |

---

## 2. Asset Closure Flow Diagram

```mermaid
flowchart TD
    START["Deal Stage: asset_closure<br/>(Financial Closure = completed)"] --> LIST["Seller defines / reviews Asset Transfer Checklist<br/>(Shares, IP/Domains, Equipment, Accounts, Licenses, Inventory)"]
    LIST --> TRF["Seller uploads transfer proof & marks item 'transferred'"]
    TRF --> NOTIF["Notify Buyer to inspect & verify asset"]
    NOTIF --> CHK{"Buyer confirms receipt?"}
    CHK -- "Issue / Missing" --> DISP["Item status = 'disputed' (+ comment/photo)<br/>Notify Seller (+ Admin alert if unresolved)"]
    DISP --> TRF
    CHK -- "Confirmed" --> REC["Item status = 'received' + received_at"]
    REC --> ALL{"All mandatory items 'received'<br/>AND Handover Sign-Off done?"}
    ALL -- No --> TRF
    ALL -- Yes --> DONE["AUTO: asset_closures.status = 'completed'<br/>AUTO: deals.status = 'completed', stage = 'completed'<br/>AUTO: proposals.status = 'completed'<br/>Generate Deal Completion Certificate PDF"]
```

---

## 3. Recommended Asset Transfer Categories

| Category | Example Transfer Items | Typical Proof Document | Mandatory? |
|---|---|---|---|
| **Legal / Equity** | Share certificates, board resolution, ROC/MCA filings | Signed transfer deed / filing receipt | Yes (Equity deals) |
| **Digital & IP** | Domains, source code repos, trademarks, social accounts | Transfer confirmation email / WHOIS screenshot | Yes (where applicable) |
| **Physical Assets** | Machinery, real estate lease, office inventory, vehicles | Signed handover memo / inventory sheet | Yes (Asset deals) |
| **Financial / Banking** | Authorized signatory change, merchant accounts | Bank acknowledgement letter | Conditional |
| **Operational** | Key customer/vendor contracts, software licenses, SOPs | Novation letter / access receipt | Optional / Conditional |

---

## 4. Safeguards & Cancellation Rules

- **No unilateral cancellation:** Buyer cannot simply select `Cancelled` after funds have cleared without initiating a formal **Dispute / Escalation** (notifying Seller and Admin).
- **Mandatory Proof:** Seller cannot mark an asset item `transferred` without either attaching transfer proof OR entering a structured handover reference note.
- **Buyer Inspection Window (Configurable SLA):** If Buyer does not respond within e.g. `7` business days after Seller marks items `transferred`, system sends automated reminders and flags the Deal in Admin's **Delayed Deals** monitor.
