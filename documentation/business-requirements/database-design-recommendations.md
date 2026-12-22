# AcquiMerge — Proposed Database Design Recommendations

> **Notice:** This is a **PROPOSED target relational schema** (MySQL 8 / InnoDB / `utf8mb4`). The existing `aqua` database has **NOT** been modified. All tables enforce foreign keys, proper decimal monetary types, timestamps, and strict uniqueness guarantees.

---

## 1. Entity Relationship Diagram (Target Architecture)

```mermaid
erDiagram
    users ||--o{ businesses : owns
    users ||--o{ proposals : creates
    businesses ||--o{ proposals : lists
    proposals ||--o{ proposal_interests : receives
    proposals ||--o{ bids : receives
    proposals ||--o| deals : "max 1 active deal"
    bids ||--|| deals : "accepted_bid_id (UNIQUE)"
    deals ||--o{ deal_milestones : tracks
    deals ||--o| agreements : governs
    agreements ||--o{ agreement_versions : versions
    deals ||--o{ payments : settles
    deals ||--|| financial_closures : reconciles
    deals ||--|| asset_closures : transfers
    asset_closures ||--o{ asset_transfer_items : itemizes
    document_categories ||--o{ document_requirements : defines
    document_categories ||--o{ documents : classifies
    documents ||--o{ document_versions : histories
    users ||--o{ notifications : receives
    users ||--o{ activity_logs : performs
```

---

## 2. Core Table Definitions & Key Constraints

### 2.1 `proposals` *(replaces `oppounity`)*
- **PK:** `id BIGINT UNSIGNED AUTO_INCREMENT`
- **Unique:** `unique_code` (`OPP-YYYY-XXXX`)
- **FKs:** `seller_id → users(id)`, `business_id → businesses(id)`, `category_id → categories(id)`, `plan_id → plans(id)`
- **Key Columns:** `title`, `proposal_type ENUM('acquisition','merger','investment')`, `asking_price DECIMAL(18,2)`, `currency CHAR(3) DEFAULT 'INR'`, `location`, `description`, `offer_start_date`, `offer_end_date`, `is_bidding_open TINYINT(1) DEFAULT 0`, `status ENUM('draft','published','paused','under_deal','completed','withdrawn','expired','rejected')`, `created_at`, `updated_at`, `deleted_at`.
- **Indexes:** `(status, is_bidding_open, proposal_type)`, `(seller_id)`, `(category_id)`.

### 2.2 `bids` *(replaces dual-purpose `deals_interest`)*
- **PK:** `id BIGINT UNSIGNED AUTO_INCREMENT`
- **Unique:** `bid_code` (`BID-YYYY-XXXX`)
- **FKs:** `proposal_id → proposals(id)`, `buyer_id → users(id)`
- **Key Columns:** `bid_amount DECIMAL(18,2) NOT NULL`, `currency CHAR(3) NOT NULL`, `offer_terms TEXT`, `valid_until DATE`, `status ENUM('pending','shortlisted','accepted','unsuccessful','rejected','withdrawn')`, `close_reason VARCHAR(255)`, `decided_at TIMESTAMP NULL`, `created_at`, `updated_at`.
- **Enforcement:** Application + optional generated column **`active_buyer_proposal_key`** = `IF(status IN ('pending','shortlisted'), CONCAT(proposal_id,':',buyer_id), NULL)` with `UNIQUE KEY` to guarantee **at most 1 active bid per buyer per proposal**!

### 2.3 `deals` *(NEW — critical missing table!)*
- **PK:** `id BIGINT UNSIGNED AUTO_INCREMENT`
- **Unique Constraints (ENFORCING BR-05!):**
  - `UNIQUE KEY uq_deals_code (deal_code)` (`DL-YYYY-XXXX`)
  - **`UNIQUE KEY uq_deals_accepted_bid (accepted_bid_id)`**
  - **`active_proposal_id BIGINT UNSIGNED GENERATED ALWAYS AS (IF(status IN ('active','on_hold','completed'), proposal_id, NULL)) STORED`**
  - **`UNIQUE KEY uq_deals_one_active_per_proposal (active_proposal_id)`**  
    *(Enforces strictly **ONE** active/completed Deal per Proposal while still allowing a historical cancelled Deal row to remain preserved if a Proposal is later reopened per UD-05!)*
- **FKs:** `proposal_id → proposals(id)`, `accepted_bid_id → bids(id)`, `seller_id → users(id)`, `buyer_id → users(id)`
- **CHECK Constraint:** `CHECK (seller_id <> buyer_id)` *(prevents self-deals at the DB layer!)*
- **Key Columns:** `agreed_amount DECIMAL(18,2)`, `currency CHAR(3)`, `stage ENUM('documentation','agreement','financial_closure','asset_closure','completed')`, `status ENUM('active','on_hold','completed','cancelled')`, `target_close_date DATE`, `completed_at TIMESTAMP NULL`, `cancelled_at TIMESTAMP NULL`, `cancel_reason TEXT`, `cancelled_by BIGINT UNSIGNED NULL`, `created_at`, `updated_at`.

### 2.4 Unified Document Management Tables
- **`document_categories`:** `id`, `slug UNIQUE` (`profile`, `proposal`, `deal`, `agreement_closure`), `name`, `description`, `sort_order`.
- **`document_requirements`:** `id`, `category_id FK`, `proposal_type` (nullable), `stage` (nullable), `doc_code UNIQUE`, `doc_name`, `uploader_role ENUM('seller','buyer','admin','system')`, `reviewer_role`, `is_mandatory TINYINT(1)`, `allowed_extensions VARCHAR(100)`, `max_size_mb INT`.
- **`documents`:** `id`, `uuid CHAR(36) UNIQUE`, `category_id FK`, `requirement_id FK NULL`, `entity_type ENUM('profile','proposal','deal','agreement','financial_closure','asset_closure')`, `entity_id BIGINT UNSIGNED`, `visibility ENUM('private_owner_admin','nda_buyers','deal_parties','public')`, `current_version INT DEFAULT 1`, `review_status ENUM('uploaded','under_review','approved','revision_requested','rejected','superseded')`, `signature_status ENUM('none','pending','buyer_signed','fully_executed')`, `reviewed_by FK NULL`, `reviewed_at TIMESTAMP NULL`, `review_note TEXT`, `locked_at TIMESTAMP NULL`, `created_at`, `updated_at`, `deleted_at`.
- **`document_versions`:** `id`, `document_id FK`, `version INT`, `original_filename`, `storage_path` *(outside web root)*, `mime_type`, `file_size BIGINT`, `sha256_hash CHAR(64)`, `uploaded_by FK`, `uploaded_at TIMESTAMP`, `UNIQUE (document_id, version)`.

### 2.5 Agreement, Milestones, Payments & Closures
- **`agreements`:** `id`, `deal_id FK UNIQUE`, `current_version INT`, `status ENUM('draft','under_review','revision_requested','approved_for_signing','buyer_signed','fully_executed','voided')`, `buyer_signed_at`, `buyer_signed_by FK`, `seller_signed_at`, `seller_signed_by FK`, `executed_document_id FK → documents(id)`, `parent_agreement_id FK NULL` *(for addenda)*.
- **`agreement_versions`:** `id`, `agreement_id FK`, `version INT`, `document_id FK → documents(id)`, `uploaded_by FK`, `change_notes TEXT`, `created_at`, `UNIQUE (agreement_id, version)`.
- **`deal_milestones`:** `id`, `deal_id FK`, `milestone_key ENUM('documentation','agreement','financial_closure','asset_closure','completed')`, `status ENUM('locked','pending','in_progress','completed','on_hold')`, `due_date DATE NULL`, `started_at`, `completed_at`, `UNIQUE (deal_id, milestone_key)`.
- **`payments`:** `id`, `payment_code UNIQUE`, `deal_id FK`, `payer_id FK → users(id)`, `tranche_number INT`, `amount DECIMAL(18,2) CHECK (amount > 0)`, `currency CHAR(3)`, `method ENUM('gateway','escrow','bank_transfer','other')`, `gateway_tx_ref VARCHAR(128) NULL`, `proof_document_id FK NULL`, `receipt_document_id FK NULL`, `status ENUM('initiated','pending_confirmation','verified','failed','rejected','refunded')`, `verified_by FK NULL`, `verified_at`, `rejection_reason TEXT`, `payment_date DATE`, `created_at`.
- **`financial_closures`:** `id`, `deal_id FK UNIQUE`, `agreed_amount DECIMAL(18,2)`, `verified_total DECIMAL(18,2) DEFAULT 0`, `due_balance DECIMAL(18,2) GENERATED ALWAYS AS (agreed_amount - verified_total) STORED`, `payment_status ENUM('unpaid','partially_paid','fully_paid','overpaid_review')`, `statement_document_id FK NULL`, `buyer_acknowledged_at`, `status ENUM('open','partially_paid','awaiting_acknowledgement','completed')`, `completed_at`.
- **`asset_closures`:** `id`, `deal_id FK UNIQUE`, `handover_document_id FK NULL`, `status ENUM('open','in_progress','disputed','completed')`, `completed_at`.
- **`asset_transfer_items`:** `id`, `asset_closure_id FK`, `category VARCHAR(60)`, `item_name VARCHAR(255)`, `estimated_value DECIMAL(18,2) NULL`, `is_mandatory TINYINT(1) DEFAULT 1`, `proof_document_id FK NULL`, `status ENUM('pending','transferred','received','disputed')`, `transferred_at`, `received_at`, `buyer_note TEXT`.

### 2.6 Notifications & Audit Trail
- **`notifications`:** `id`, `user_id FK`, `type VARCHAR(60)`, `entity_type`, `entity_id`, `title VARCHAR(255)`, `body TEXT`, `action_url VARCHAR(255)`, `is_read TINYINT(1) DEFAULT 0`, `read_at TIMESTAMP NULL`, `created_at`. Index: `(user_id, is_read, created_at)`.
- **`activity_logs` (Append-Only):** `id`, `actor_id FK NULL`, `actor_role VARCHAR(30)`, `deal_id FK NULL`, `entity_type`, `entity_id`, `action VARCHAR(80)`, `from_state VARCHAR(60) NULL`, `to_state VARCHAR(60) NULL`, `metadata_json JSON`, `ip_address VARCHAR(45)`, `user_agent VARCHAR(255)`, `created_at`.
