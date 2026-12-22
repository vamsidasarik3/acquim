# AcquiMerge — Agreement Management Workflow

---

## 1. Existing Implementation vs. Proposed Requirements

| Aspect | Existing (`assign_ageeement`) | Proposed (`agreements` + `agreement_versions`) |
|---|---|---|
| Table & Naming | `assign_ageeement` *(typo)* | `agreements` linked to `deals.id` (`UNIQUE deal_id` for active agreement) |
| Who Uploads Master | **Admin only** (`acquimer_admin/Welcome::assignagreement()` omits `buyer_id` & `status=1`!) | **Seller** (or platform template / Admin only on request/dispute — per **UD-04**) |
| Buyer UI Status | Broken empty `<form>` tags + double-slash `//Welcome/assignbuyeragreement` (verified in Playwright `TC-10`) | Clean inline upload / e-Sign modal inside Deal Workspace |
| Revision / Rejection | **Not supported** — only overwrite file | Full cycle: `draft → buyer_review → revision_requested → approved → buyer_signed → fully_executed` |
| Multi-Buyer Safety | Updates `WHERE deal_id` only (collisions!) | Scoped strictly by `agreement.deal_id` (1-to-1 with unique `deals.id`) |
| Immutability | Files can be overwritten anytime | Once `fully_executed`, locked read-only with SHA-256 checksum & timestamps |

---

## 2. Agreement Workflow Diagram

```mermaid
stateDiagram-v2
    [*] --> Draft: Seller uploads v1 Draft Agreement
    Draft --> UnderReview: Shared with Buyer (auto-notify)
    UnderReview --> RevisionRequested: Buyer requests changes (+ notes/redline)
    RevisionRequested --> Draft: Seller uploads v2 Revised Draft
    UnderReview --> ApprovedForSigning: Buyer approves terms
    ApprovedForSigning --> BuyerSigned: Buyer uploads signed PDF / e-Signs
    BuyerSigned --> FullyExecuted: Seller counter-signs
    BuyerSigned --> Voided: Mutual cancel / Admin dispute hold
    FullyExecuted --> [*]: Locked (SHA-256) + AUTO -> Financial Closure
```

---

## 3. Detailed Step Rules

1. **Draft Upload (`draft` → `under_review`):** Seller uploads PDF/DOCX agreement (SPA / Merger / Investment Agreement). System stores `version = 1`, notifies Buyer immediately, and records `agreement.uploaded`.
2. **Review & Revision (`under_review` → `revision_requested`):** Buyer can attach a redlined DOCX/PDF + structured comment noting clauses needing change. Seller receives notification and uploads `v2` (retaining `v1` in version history).
3. **Buyer Signing (`approved_for_signing` → `buyer_signed`):** Buyer downloads final approved PDF, signs (wet-ink scan upload or future e-Sign provider), and uploads signed copy. System records `buyer_signed_at`, `buyer_signed_by`, and SHA-256 hash, then notifies Seller.
4. **Seller Counter-Signing (`buyer_signed` → `fully_executed`):** Seller downloads the buyer-signed copy, counter-signs, and uploads final executed PDF. System:
   - Sets `agreements.status = 'fully_executed'`
   - Records `seller_signed_at`, `seller_signed_by`, and SHA-256 hash
   - Locks all agreement files immutably
   - Auto-advances `deals.stage = 'financial_closure'`
   - Notifies Buyer, Seller, and Admin.
5. **Post-Execution Amendments:** Any later change must be uploaded as a separate **Addendum** (`parent_agreement_id`), requiring both parties' signatures again.
