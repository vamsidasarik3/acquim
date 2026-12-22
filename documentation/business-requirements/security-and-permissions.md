# AcquiMerge — Security & Permissions Specification

---

## 1. Critical Existing Security Deficiencies (Verified)

| Severity | Finding | Verified Source |
|---|---|---|
| **Critical** | 14+ mutating frontend methods lack `USER_SESSION` checks | `Welcome::acceptstatus()`, `buyerdealpost()`, `editprofile()`, `buyerprofile()`, `document()`, `planpost()`, `assignbuyeragreement()`, `assignselleragreement()`, `payment()`, `finanicalcloser()`, `financialclosureedit()`, `assetscloser()`, `buyerassetscloser()`, `deleteinterest()` |
| **Critical** | Admin `changepaymentstatus()` lacks `ADMIN_SESSION` check | `acquimer_admin/application/controllers/Welcome.php:1394` |
| **Critical** | Cross-role access — logged-in Buyer opened `/sellerpanel` | Proven live in Playwright `TC-11` (`26_buyer_accessing_sellerpanel.png`) |
| **Critical** | Profile forms expose/overwrite raw POSTed `password` & trust POSTed `email` | `Welcome::editprofile()` L2982, `buyerprofile()` L3049 |
| **High** | Confidential docs publicly downloadable under `/upload/channels/` | `Welcome::uploadchannelfile()` L6473; no auth streaming |
| **High** | Admin `changebidstatus()` updates `WHERE deal_id` (cross-bid corruption) | `acquimer_admin/Welcome::changebidstatus()` L1430 |
| **High** | Legacy Admin password still uses MD5 (`admin.password` len=32) | `aqua.admin` row `1` |
| **Medium** | No CSRF protection enabled across AJAX/form POST endpoints | `application/config/config.php` (`csrf_protection`) |

---

## 2. Target RBAC Permission Matrix

| Resource / Action | Guest | Seller | Buyer | Admin | Scope / Condition |
|---|:---:|:---:|:---:|:---:|---|
| View public proposal teasers | Yes | Yes | Yes | Yes | `status = 'published'` only |
| View confidential Proposal docs (CIM/Deck) | No | Own | NDA-accepted | Yes | Server-side NDA check |
| View/Edit own Profile & Profile KYC docs | No | Own | Own | Read KYC + verify | **Never** visible to other users |
| Create/Edit/Publish Proposal | No | Own | No | Flag/Suspend | Seller owns `business_id` |
| Submit / Withdraw / Revise Bid | No | No* | Own | No | *Only if dual-role on *another* Seller's proposal |
| View competing Buyers' bids | No | Own Proposal | **NO** | Yes | Strictly hidden between Buyers |
| Accept 1 Bid / Reject Bids | No | Own Proposal | No | Dispute only | Triggers atomic Deal creation |
| Access Deal Workspace & Deal Docs | No | Assigned Deal | Assigned Deal | Monitoring (RO) | **Strictly 1 Seller + 1 Buyer + Admin** |
| Upload / Approve Deal Docs | No | Assigned Deal | Assigned Deal | Compliance override | Counterparty approves; locked once approved |
| Draft / Counter-Sign Agreement | No | Assigned Deal | Sign only | Monitor / Dispute | Locked once `fully_executed` |
| Submit Payment Proof / Gateway Pay | No | No | Assigned Deal | Monitor | Tied to `deals.id` |
| Confirm Offline Payment Receipt | No | Assigned Deal | No | Dispute only | Seller verifies bank credit |
| Transfer / Confirm Asset Checklist | No | Transfer | Confirm | Monitor / Dispute | Dual-party required |
| View `activity_logs` | No | Own Deal events | Own Deal events | Full platform | Append-only (no edit/delete) |
| Manage Plans, Categories, Settings, Disputes | No | No | No | Yes | Logged |

---

## 3. Mandatory Application Security Controls

1. **Authentication & Sessions:** Enforce `password_hash()` (bcrypt/argon2id) across **all** portals including `admin`, `employee`, and `apply_broker`. Regenerate session ID on login; enforce `HttpOnly`, `SameSite=Lax`, and `Secure` (HTTPS) cookies.
2. **Centralized Authorization Middleware / Hooks:** Reject unauthenticated requests (`401`/`302`) and unauthorized role/ownership attempts (`403 Forbidden`) **before** controller logic executes. Never trust client-supplied `seller_id`, `buyer_id`, or `email` as `WHERE` keys — derive user identity strictly from server session.
3. **Private Document Delivery:** Move uploads outside `public_html` (`storage/private/`). Validate file extension **and** real MIME type via `finfo_file()`. Rename stored files to random UUIDs. Stream downloads only after ownership verification with `Content-Disposition: attachment` and `X-Content-Type-Options: nosniff`.
4. **CSRF & Input Validation:** Enable CSRF tokens on all state-changing forms/AJAX calls. Enforce parameterized queries / Query Builder strictly, HTML-escape all view outputs (`html_escape()`), and validate numeric ranges (`bid_amount > 0`, `payment_amount > 0`).
5. **Rate Limiting & Hygiene:** Rate-limit login, signup, OTP, and forgot-password endpoints. Schedule cleanup cron for expired rows in `temp_customer_signup` (currently **401,205 bloated rows!**) and `forgot_otp`.
