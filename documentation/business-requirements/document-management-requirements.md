# AcquiMerge — Document Management System (DMS) Requirements

---

## 1. Existing Implementation vs. Proposed Architecture

| Aspect | Existing (`aqua` / CodeIgniter 3) | Proposed DMS Architecture |
|---|---|---|
| Schema | Fragmented: `doc_upload` (all types into `pan_card`), `customerlist` (`cim`, `nda_doc`, `financial_doc`, broken `pitch_duck`), 21 cols on `business`, 21 duplicate unused cols on `oppounity`, plus `assign_ageeement`, `deal_payment`, `financial_closer`, `assets_closer` | **Unified `documents` table** linked via `document_categories`, `document_requirements`, `entity_type`, and `entity_id` (plus immutable `document_versions` history) |
| Storage | Publicly readable `./upload/channels/<filename>` (200 MB limit, comment says 100 MB) | **Private storage outside web root** (`storage/private/documents/{category}/{entity_id}/{uuid}.{ext}`), streamed via authenticated controller |
| Versioning | Overwrites filename string; old version lost | Auto-incremented `version` (`1, 2, 3...`), previous versions retained read-only |
| Review Workflow | `doc_upload.status` stays `0` forever; no approve/reject/comment | Full lifecycle: `uploaded → under_review → approved | revision_requested | rejected | superseded` |
| Access Control | None — direct URL downloads allowed | Strict server-side ownership & Deal-party check + signed expiring download tokens |

**Architectural Recommendation:** Use a **common centralized document architecture** (`document_categories` + `document_requirements` + `documents` + `document_versions`) with polymorphic/explicit entity foreign keys (`entity_type` ∈ `profile`, `proposal`, `deal`, `agreement`, `financial_closure`, `asset_closure`, `entity_id`). This avoids adding dozens of rigid columns per table, supports dynamic admin-configurable document checklists, enables versioning, and enforces one consistent security gateway.

---

## 2. The 4 Required Document Categories & Specifications

> **Common Defaults:** Allowed formats `pdf, jpg, jpeg, png` (plus `xlsx, docx` where financial/draft editing applies). Max size: **10 MB** for KYC/proofs, **25 MB** for data-room packs, **15 MB** for agreements/closures. Every upload records `version`, `uploaded_by`, `uploaded_at`, `mime_type`, `file_size`, `sha256_hash`, and `activity_logs` entry.

### Category 1: Profile Documents (`entity_type = 'profile'`)
*Associated with Seller or Buyer `customerlist` accounts.*

| Document Name | Uploading Party | Receiving / Reviewing Party | Mandatory? | Formats / Max Size | Review / Sign Status | Permissions |
|---|---|---|---|---|---|---|
| Government Photo ID (PAN / Passport / National ID) | Seller, Buyer | Admin *(monitoring / KYC)* | Seller: Yes; Buyer: per **UD-03** | PDF, JPG, PNG / 10 MB | `review_status` (`pending/verified/rejected`) | Owner + Admin ONLY (never shared with other party) |
| Address / Tax Registration (GST / TAN / MSME) | Seller *(Buyer optional)* | Admin | Seller: Optional/Recommended | PDF, JPG, PNG / 10 MB | `review_status` | Owner + Admin ONLY |
| Certificate of Incorporation (Company Entity) | Seller *(Buyer corp optional)* | Admin | Conditional (corp entity) | PDF / 10 MB | `review_status` | Owner + Admin ONLY |
| Proof of Funds / Net Worth Statement | Buyer | Seller *(masked summary)* / Admin | Optional (per **UD-03**) | PDF / 10 MB | `review_status` | Buyer + Admin (shared with Seller only after NDA/Deal) |

### Category 2: Proposal Documents (`entity_type = 'proposal'`)
*Associated with an individual Proposal (`proposals.id`).*

| Document Name | Uploading Party | Receiving / Reviewing Party | Mandatory? | Formats / Max Size | Review / Sign Status | Permissions |
|---|---|---|---|---|---|---|
| Business Teaser / Executive Summary | Seller | Logged-in Buyers *(non-confidential)* | Recommended | PDF / 15 MB | `published` / `archived` | Public/Authenticated Buyers (no competitor financials unless flagged public) |
| Proposal Images / Gallery | Seller | Public | Optional | JPG, PNG, WebP / 5 MB each | Active | Public |
| Sanitized Pitch Deck / Presentation | Seller | NDA-accepted Buyers | Optional | PDF, PPTX / 25 MB | `review_status` | Seller + Admin + NDA-verified Buyers |
| Confidential Information Memorandum (CIM) | Seller | Shortlisted / NDA-accepted Buyers | Optional | PDF / 25 MB | `review_status` | Seller + Admin + NDA-accepted Buyers ONLY |

### Category 3: Deal Documents (`entity_type = 'deal'`)
*Associated with an individual Deal (`deals.id`). Strictly private to the Deal's Seller & Buyer + Admin oversight.*

| Document Name | Uploading Party | Receiving / Reviewing Party | Mandatory? | Formats / Max Size | Review / Sign Status | Permissions |
|---|---|---|---|---|---|---|
| Non-Disclosure Agreement (NDA) | Seller / System | Buyer *(sign)* → Seller | Yes *(before sensitive DD)* | PDF / 10 MB | `signature_status` | Deal Seller + Deal Buyer + Admin |
| Audited Financial Statements (last 3 yrs) | Seller | Buyer | Yes *(Acquisition/Merger)* | PDF, XLSX / 25 MB | `review_status` (`approved/revision`) | Deal Seller + Deal Buyer + Admin |
| Balance Sheet, P&L & Cash Flow | Seller | Buyer | Yes | PDF, XLSX / 25 MB | `review_status` | Deal Seller + Deal Buyer + Admin |
| Tax Returns & Compliance Filings | Seller | Buyer | Yes | PDF / 25 MB | `review_status` | Deal Seller + Deal Buyer + Admin |
| Incorporation, Cap Table & Shareholder Docs | Seller | Buyer | Yes | PDF / 15 MB | `review_status` | Deal Seller + Deal Buyer + Admin |
| Customer / Vendor Contracts & IP List | Seller | Buyer | Conditional | PDF, XLSX / 25 MB | `review_status` | Deal Seller + Deal Buyer + Admin |
| Litigation & Regulatory Disclosure | Seller | Buyer | Optional / Conditional | PDF / 15 MB | `review_status` | Deal Seller + Deal Buyer + Admin |
| Valuation Report / Due Diligence Queries | Seller or Buyer | Counterparty | Optional | PDF, XLSX, DOCX / 25 MB | `review_status` | Deal Seller + Deal Buyer + Admin |
| Buyer Acquisition Readiness / KYC Pack | Buyer | Seller | Optional | PDF / 15 MB | `review_status` | Deal Seller + Deal Buyer + Admin |

### Category 4: Agreement & Closure Documents (`entity_type IN ('agreement', 'financial_closure', 'asset_closure')`)
*Associated with an individual Deal and its specific closing milestone.*

| Document Name | Uploading Party | Receiving / Reviewing Party | Mandatory? | Formats / Max Size | Review / Sign Status | Permissions |
|---|---|---|---|---|---|---|
| Draft Master Agreement (SPA / Merger / SHA) | Seller *(or template/Admin)* | Buyer | Yes | PDF, DOCX / 15 MB | `draft / revision_requested / approved` | Deal Seller + Deal Buyer + Admin |
| Buyer-Signed Agreement | Buyer | Seller | Yes | PDF / 15 MB | `signature_status = 'buyer_signed'` | Deal Seller + Deal Buyer + Admin |
| Fully Executed (Counter-Signed) Agreement | Seller *(or e-Sign engine)* | Buyer, Admin | Yes | PDF / 15 MB | `signature_status = 'fully_executed'` *(LOCKED)* | Deal Seller + Deal Buyer + Admin |
| Payment Proof / Bank Receipt / Wire Advice | Buyer | Seller *(confirm)* + Admin *(monitor)* | Yes *(offline transfer)* | PDF, JPG, PNG / 10 MB | `verified / rejected` | Deal Seller + Deal Buyer + Admin |
| Platform Invoice / Payment Receipt | System | Buyer, Seller, Admin | Auto-generated | PDF / 5 MB | Immutable | Deal Seller + Deal Buyer + Admin |
| Financial Closure Settlement Statement | Seller | Buyer *(acknowledge)* + Admin | Yes | PDF / 15 MB | `confirmed_by_buyer` | Deal Seller + Deal Buyer + Admin |
| Asset Transfer Proof / Handover Docs | Seller | Buyer *(confirm)* + Admin | Yes | PDF, JPG, PNG / 25 MB | `transferred / received` | Deal Seller + Deal Buyer + Admin |
| Deal Completion Certificate | System | Seller, Buyer, Admin | Auto-generated | PDF / 5 MB | Immutable | Deal Seller + Deal Buyer + Admin |

---

## 3. Replacement, Resubmission & Audit Rules

1. **While `pending` / `revision_requested` / `rejected`:** Uploading party may upload a new version (`version = previous + 1`). Previous file is preserved in `document_versions` and marked `superseded`.
2. **Once `approved` or `fully_executed`:** Document is **locked read-only** — cannot be overwritten or deleted! Changes require creating a formal Addendum/Amendment document.
3. **Never Hard-Delete:** Soft-delete only (`deleted_at`), retaining metadata & audit logs for legal/M&A compliance.
4. **Secure Sharing Mechanism:** Downloads route through `GET /documents/{uuid}/download` which checks:
   - Active authenticated session
   - Role & exact entity ownership (e.g., `deal.seller_id == user.id || deal.buyer_id == user.id || user.role == 'admin'`)
   - Logs download event (`document.downloaded`) in `activity_logs`
   - Streams with `Content-Disposition: attachment` and `X-Content-Type-Options: nosniff`.
