# AcquiMerge — Business Overview & Platform Blueprint

> **Framework Clarification:** The existing codebase is **CodeIgniter 3.1.13** (PHP 8.4.16, MySQL/MariaDB `aqua` with 38 tables and 0 enforced SQL foreign keys), deployed across 5 instances (`application/`, `acquimer_admin/`, `employeepannel/`, `brokerpannel/`, `investerpanel/`). It is **not** Laravel/Blade.
>
> **Document Scope:** Master functional requirements blueprint contrasting **EXISTING IMPLEMENTATION** (verified from source code, live DB, and Playwright QA) against **PROPOSED REQUIREMENTS** (authoritative confirmed M&A business rules). No application code or database changes were made.

---

## 1. Platform Purpose & Actors

AcquiMerge is a confidential **Mergers, Acquisitions & Investment (M&A) marketplace** where business owners (Sellers) publish acquisition, merger, or investment proposals, qualified acquirers (Buyers/Investors) discover proposals and submit bids, and both parties progress through structured deal documentation, agreement signing, financial closure, and asset closure.

| Actor | Role in Proposed Target Model | Existing Account Table & Portal |
|---|---|---|
| **Seller** | Registers business, uploads profile/proposal docs, purchases plan, publishes proposals, reviews bids, selects **one** winning bid, exchanges deal docs, counter-signs agreement, confirms financial & asset closure | `customerlist` (`type='seller'`), `/sellerpanel` (`application/controllers/Welcome.php::sellerpanel()`) |
| **Buyer** | Registers & completes profile, discovers proposals, expresses interest, submits bids, exchanges deal docs, signs agreement, submits payments, confirms asset transfer & receipt | `customerlist` (`type='buyer'`), `/buyerpanel` (`application/controllers/Welcome.php::buyerpanel()`) |
| **Admin** | **Monitoring & oversight only** for normal deal progression — activates accounts if required, manages plans/CMS/categories, monitors deals/docs/delays/audit trails, handles exceptions/disputes. **Does NOT manually approve routine transaction stages.** | `admin`, `/acquimer_admin/` (`acquimer_admin/application/controllers/Welcome.php`) |
| **Employee** *(Auxiliary)* | Assigned internal deal coordinator | `employee`, `/employeepannel/` |
| **Broker** *(Auxiliary)* | Optional intermediary participating in broker-allowed proposals | `apply_broker`, `/brokerpannel/` |
| **Investor** *(Legacy Auxiliary)* | Parallel investor portal (`myinvest` has 1 row) | `investor`, `/investerpanel/` |

---

## 2. Existing Implementation vs. Target Blueprint Summary

| Capability | Existing Implementation | Proposed Requirement |
|---|---|---|
| **Proposal → Deal Cardinality** | **Not enforced.** Multiple bids can be accepted on one `oppounity.id` (`deals_interest` has no uniqueness rule). | **Strictly 1 successful Deal per Proposal.** Accepting one bid auto-closes competing bids & locks proposal bidding. |
| **Deal Entity** | **No `deals` table.** A `deals_interest` row doubles as Inquiry, Bid, and Deal. | Dedicated `deals` table created **automatically** in a DB transaction upon bid acceptance. |
| **Control of Progression** | Split & Admin-dependent (`acceptstatus` sets `accept_status=1` while Buyer panel waits on Admin setting `status=1`; Admin uploads master agreement with `buyer_id=0, status=0`). | **Seller & Buyer drive normal stages.** System auto-advances statuses when prerequisites are satisfied; Admin monitors. |
| **Document Management** | Scattered across `doc_upload.pan_card`, `customerlist`, 21 cols in `business`, 21 duplicate cols in `oppounity`, `upload/channels/` publicly readable. | Centralized, categorized, versioned, access-controlled 4-tier Document Architecture (Profile, Proposal, Deal, Agreement/Closure). |
| **Notifications & Audit Trail** | **No `notifications` table** (`buyerpanel.php` tab duplicates `assigneddeal`), **no `audit_logs` table**, zero lifecycle emails. | Real-time in-app notifications + SMTP emails on every milestone; immutable activity log for every state change. |
| **Payments** | Seller plan activates instantly (`planpost()`); Buyer payments are unverified proof uploads (`deal_payment`). | Verified payment recording / gateway integration, balance reconciliation, receipts, optional escrow support. |
| **Security & Auth** | Missing `USER_SESSION` guards on 14+ mutating methods; no `seller`/`buyer` role isolation (proven via Playwright `TC-11`); plaintext password overwrite in `editprofile()`/`buyerprofile()`. | Strict authentication, role-based access control (RBAC), ownership verification, private file streaming, hashed passwords. |

---

## 3. Master Documentation Index

| # | File | Focus |
|---:|---|---|
| 1 | `business-overview.md` | Platform context, actors, high-level gap matrix, index |
| 2 | `confirmed-business-rules.md` | Authoritative confirmed rules (`BR-01` to `BR-16`) & unresolved decisions |
| 3 | `seller-buyer-workflow.md` | End-to-end 15-process workflow (A–O) with Mermaid overview |
| 4 | `proposal-and-bidding-workflow.md` | Proposal lifecycle, discovery, interest vs. bid, locking rules |
| 5 | `bid-to-deal-conversion.md` | Atomic acceptance, auto-deal creation, rival-bid rejection |
| 6 | `deal-management-workflow.md` | Automated milestone progression & Seller/Buyer/System responsibilities |
| 7 | `document-management-requirements.md` | 4-category DMS specification, permissions, versioning, storage |
| 8 | `agreement-management-workflow.md` | Draft, upload, review, revision, dual signing, immutable archive |
| 9 | `financial-closure-requirements.md` | Payment recording, verification, reconciliation, closure completion |
| 10 | `asset-closure-requirements.md` | Asset checklist, transfer proof, dual confirmation, final close |
| 11 | `admin-monitoring-requirements.md` | Oversight dashboard, SLA/delay alerts, audit logs, exception controls |
| 12 | `status-transition-matrix.md` | Complete state machines & Mermaid diagrams for all 8 entities |
| 13 | `database-design-recommendations.md` | Proposed normalized schema, FKs, unique constraint (`1 Deal / Proposal`) |
| 14 | `security-and-permissions.md` | RBAC matrix, private documents, OWASP controls, legacy fixes |
| 15 | `functional-gaps-and-recommendations.md` | Code-level gap catalog, roadmap, unresolved business decisions |
