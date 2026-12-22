# AcquiMerge — Proposed Category & Subcategory Architecture

> **Status:** PROPOSAL ONLY — no database or application changes have been made.

---

## 1. Design Goals

Replace the fragmented current setup (`category`, legacy `subcategory`, `dealdrop`, and free-text `industry` strings across `business`, `oppounity`, and `customerlist`) with **one unified, hierarchical, self-referencing `categories` table** supporting:
- **Main Categories** (`parent_id IS NULL`, `depth = 0`) — e.g., `IT Companies`, `Manufacturing`, `Healthcare`, `Finance`, `Real Estate`, `Education`, `Retail`, `Engineering`, `Biotech`
- **Subcategories** (`parent_id = main.id`, `depth = 1`) — e.g., `IT Companies → SaaS`, `IT Companies → IT Services`, `Manufacturing → Automotive Components`
- **Optional Nested Levels** (`depth = 2+`) — supported without schema changes if the client ever expands taxonomy

---

## 2. Proposed Schema (`categories`)

Defined in `documentation/database-audit/sql/proposed_future_database_ddl.sql`:
- `id` (`INT UNSIGNED PK AUTO_INCREMENT`)
- `parent_id` (`INT UNSIGNED NULL FK → categories.id ON DELETE RESTRICT`)
- `name` (`VARCHAR(120) NOT NULL`)
- `slug` (`VARCHAR(150) NOT NULL UNIQUE`) — SEO-friendly URL identifier (e.g., `it-companies/saas`)
- `description` (`TEXT NULL`)
- `icon_or_image` (`VARCHAR(255) NULL`)
- `depth` (`TINYINT UNSIGNED DEFAULT 0`)
- `sort_order` (`INT DEFAULT 0`)
- `is_active` (`TINYINT(1) DEFAULT 1`)
- `seo_title`, `seo_description`
- `created_at`, `updated_at`, `deleted_at` (soft delete!)
- **Constraints:** `UNIQUE (slug)`, `UNIQUE (parent_id, name)`, composite index `(is_active, parent_id, sort_order)`

---

## 3. Reusing One Category System Across Entities

| Entity | Relationship | Why |
|---|---|---|
| **Seller Business** (`businesses`) | `primary_category_id` (required), `subcategory_id` (nullable) | Classifies the underlying legal entity's core industry |
| **Proposal** (`proposals`) | `category_id` (required), `subcategory_id` (nullable) | **Explicitly stored (pre-filled from Business)** — allows filtering & historical snapshot even if Business changes industry later |
| **Deal** (`deals`) | **Inherited via `deals.proposal_id → proposals.category_id`** | Avoids redundant duplicate column; a Deal always reflects the Proposal's classification at closing |
| **Buyer Preferences** *(optional future)* | `buyer_preferred_categories (buyer_profile_id, category_id)` | Supports tailored recommendations & email alerts |

### Direct Assignment vs. Inheritance for Proposals
| Option | Pros | Cons | Recommendation |
|---|---|---|---|
| **Inherit solely from Business** | Zero duplication | Breaks if a conglomerate sells a **subsidiary / division** in a different sector (e.g., IT unit of a Manufacturing firm) or if Proposal has no Business record | Not recommended alone |
| **Pre-fill from Business + store explicitly on Proposal** | Fast UX (auto-selected), supports standalone/divestiture proposals, preserves historical snapshot, fast indexed filtering | Slight controlled redundancy (kept in sync via UI) | **RECOMMENDED** |

---

## 4. Separating Deal Type from Industry Category

**Critical clarity:** The existing `dealdrop` table (`Acquisitions`, `Mergers`, `Equity Investers`) is **NOT** an industry category — it is a **Transaction / Proposal Type**. In the proposed schema:
- **Industry Taxonomy** → `categories` (self-referencing hierarchy)
- **Transaction Type** → `proposals.proposal_type ENUM('acquisition','merger','investment')` (eliminating `dealdrop` as a pseudo-category table!)

---

## 5. Admin Management Capabilities

- Create/edit Main Categories & Subcategories with drag-and-drop `sort_order`
- Auto-generate unique `slug` (with collision suffix check)
- Activate/deactivate toggle (`is_active = 0` hides from new forms while preserving historical Proposals)
- Block hard-deletion if referenced by child categories, Businesses, or Proposals (`ON DELETE RESTRICT` + soft delete)
- Cascading AJAX dropdown (`Main Category → Subcategory`) reused across Business Registration, Proposal Creation, Search Filters, and Admin Console
