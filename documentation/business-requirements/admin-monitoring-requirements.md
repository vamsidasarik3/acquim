# AcquiMerge — Admin Monitoring & Oversight Requirements

---

## 1. Shift in Admin Role: Bottleneck → Oversight

| Dimension | Existing Admin Panel (`/acquimer_admin/`) | Proposed Admin Oversight Role |
|---|---|---|
| Routine Deal Progression | Admin **accidentally blocks** deals (`Buyer` waits for Admin `deals_interest.status=1` and `assign_ageeement.status=1` + `buyer_id`) | **Zero routine approvals.** Seller & Buyer drive normal transitions; system auto-advances stages. |
| Visibility | Separate unlinked tables (`allbids`, `alldeals`, `dealpayment`, `finacialcloser`, `assetscloser`, broken `document` page showing 0 rows) | **Unified Deal Oversight Cockpit** showing full lifecycle, docs, agreements, payments, closures, SLAs, and timeline in one screen |
| Alerts & Delays | None | Automated **Overdue / Stalled Deal Monitor** with configurable SLA thresholds |
| Audit Trail | None | Searchable immutable **`activity_logs`** viewer across every actor & entity |
| Exception Handling | Direct unfiltered status overwrites (`changebidstatus()` bug overwrites all bids!) | Formal logged interventions: Dispute Hold, Cancellation Resolution, Compliance Flag, Document Override |

---

## 2. Admin Monitoring Dashboard KPIs

1. **Active Deals by Stage:** `Documentation` | `Agreement` | `Financial Closure` | `Asset Closure` | `On Hold / Disputed`
2. **Completed Deals & Total Facilitated Value** (grouped by currency)
3. **Pending vs. Completed Documents:** Count of missing mandatory docs, awaiting review, rejected/revision requested
4. **Agreements Pipeline:** Draft | Under Review | Buyer Signed | Fully Executed
5. **Payments Summary:** Verified Total | Pending Confirmation | Disputed / Mismatched
6. **Stalled / Overdue Actions (SLA Alerts):** Highlight deals idle longer than threshold (per **UD-08**, e.g., Bid Review > 7d, Deal Docs > 10d, Agreement Signing > 5d, Payment Confirmation > 3d, Asset Confirmation > 7d)
7. **Proposal Health:** Published | Under Deal (locked) | Completed | Flagged

---

## 3. Required Admin Views

| View | Purpose | Read / Write Scope |
|---|---|---|
| **Deal Monitor (`/admin/deals`)** | Filterable list by stage, status, Seller, Buyer, SLA health, date range | Read-only monitoring + Dispute Hold / Export |
| **Deal 360° Detail (`/admin/deals/{code}`)** | Full stepper, pending/completed docs, agreement versions, payment tranches, asset checklist, complete `activity_logs` timeline | Read-only + Add Internal Note + Escalation Actions |
| **Document Oversight (`/admin/documents`)** | Replace broken `document` page (0 rows in QA `TC-18`); inspect Profile KYC (`pending/verified/rejected`) & monitor Deal/Agreement/Closure docs | Approve/Reject **Profile KYC**; Read-only monitor for Deal/Agreement docs *(override only with written reason)* |
| **Exception & Dispute Queue (`/admin/disputes`)** | Handle buyer/seller escalations, cancellation requests, overpayments, and fraud flags | Resolve (`resume`, `cancel_deal`, `suspend_user`) — **every action mandatory-logged** |
| **Activity / Audit Log (`/admin/audit-logs`)** | Filter by user, role, deal, action type, IP address, date | **Strictly append-only (read-only)** |
| **Platform Configuration (`/admin/settings`)** | Manage plans, categories, document requirement templates, and SLA alert timeouts | Admin write |

---

## 4. What Admin MUST NOT Do in Normal Flow

- MUST NOT be required to activate `deals_interest.status=1` for Buyer visibility.
- MUST NOT be required to upload/assign routine Master Agreements (unless Seller requests assistance or Admin resolves a dispute — **UD-04**).
- MUST NOT silently alter `bid_amount`, `payment_amount`, or overwrite executed agreements without an immutable audit entry.
- MUST fix existing Admin defects: `changebidstatus()` `WHERE deal_id` bug, `changepaymentstatus()` missing auth guard, broken `https://acquimer.com/.../download.png` URLs, `Documentt` typo, and `0`-row document table.
