# AcquiMerge — Financial Closure Requirements

---

## 1. Existing Implementation vs. Proposed Requirements

| Aspect | Existing (`deal_payment` + `financial_closer`) | Proposed (`payments` + `financial_closures`) |
|---|---|---|
| Payment Gateway | **NONE** — manual proof upload only | Support **gateway/escrow webhook** AND **offline bank transfer + proof + Seller confirmation** (per **UD-06**) |
| Payment Validation | Buyer self-selects `payment_amount` and `payment_status='Completed'` | Server validates `amount > 0`, currency matches `deals.currency`, tracks `SUM(verified_amount) vs. deals.agreed_amount` |
| Edit Bug | `Welcome::payment()` & `financialclosureedit()` always `INSERT` duplicates (confirmed on live deals `125` & `170`) | Proper `UPDATE` by `id` for edits; immutable history for verified payments |
| Who Confirms Payment | Admin (`changepaymentstatus()` — **lacks auth guard!**) | **Seller confirms receipt** for offline transfers (or gateway auto-verifies); Admin monitors & handles disputes |
| Financial Closure Approval | Seller uploads `financial_closer`; `buyer_comment` unused; **no Buyer acknowledgement or Admin status** | Auto-reconciled balance + closing statement uploaded by Seller + **acknowledged by Buyer** → **AUTO `completed`** |
| Receipts / Invoices | None | Auto-generated PDF Receipt per verified payment |

---

## 2. Financial Closure Flow Diagram

```mermaid
flowchart TD
    START["Deal Stage: financial_closure<br/>(Agreement = fully_executed)"] --> PAY["Buyer submits Payment Tranche<br/>(Gateway OR Bank Transfer + Proof)"]
    PAY --> MODE{"Payment Method?"}
    MODE -- "Online Gateway / Escrow" --> GW["Webhook verifies signature & amount"]
    GW --> VER["Payment status = 'verified'<br/>+ Receipt PDF generated"]
    MODE -- "Bank Transfer / Offline" --> PEN["Payment status = 'pending_confirmation'<br/>(Notify Seller)"]
    PEN --> REV{"Seller checks bank"}
    REV -- "Received" --> VER
    REV -- "Not Received / Mismatch" --> REJ["Payment status = 'rejected' (+ reason)<br/>Notify Buyer to resubmit"]
    VER --> CALC["AUTO: Recalculate<br/>paid_total = SUM(verified)<br/>due_balance = agreed_amount - paid_total"]
    CALC --> FULL{"due_balance == 0?"}
    FULL -- No --> PAY
    FULL -- Yes --> STMT["Seller uploads Final Settlement Statement"]
    STMT --> ACK["Buyer reviews & acknowledges statement"]
    ACK --> DONE["AUTO: financial_closures.status = 'completed'<br/>AUTO: deals.stage = 'asset_closure'<br/>Notify Seller, Buyer & Admin"]
```

---

## 3. Functional Rules & Controls

1. **Multi-Tranche Support:** A deal (e.g., ₹5 Cr acquisition) may be paid in multiple tranches (e.g., 20% deposit, 80% closing). Each payment row records `tranche_number`, `amount`, `currency`, `method`, `transaction_ref`, `payment_date`, `proof_document_id`, `status`, `verified_by`, `verified_at`.
2. **Exact Reconciliation:** System never trusts a user-typed `"Completed"` dropdown. `financial_closures.payment_status` is **computed**:
   - `unpaid` (`verified_total == 0`)
   - `partially_paid` (`0 < verified_total < agreed_amount`)
   - `fully_paid` (`verified_total >= agreed_amount`)
   - `overpaid_review` *(flagged for Admin oversight if `verified_total > agreed_amount`)*
3. **Prerequisite Guard:** Financial closure **cannot** complete until `agreements.status == 'fully_executed'` (preventing payment closure without a signed contract).
4. **Refunds / Adjustments (Optional Extension):** Record negative adjustment/refund entries with reference ID, reason, and dual confirmation (never delete original verified payments).
5. **Admin Monitoring View:** Flags payments stuck in `pending_confirmation` > configured SLA (default 3–5 business days) or amount discrepancies.
