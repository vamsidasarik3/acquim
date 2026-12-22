# AcquiMerge — Current vs. Future Database Comparison

| Existing Table (`aqua`) | Proposed Table (`aqua_v2`) | Classification | Reason / Key Change |
|---|---|---|---|
| `aboutus` | `cms_pages` | **MERGED** | Consolidated tiny CMS tables into unified `cms_pages` |
| `active_seller_plan` | `seller_subscriptions` | **MODIFIED** | Added expiry, gateway ref, currency, real FK |
| `admin` | `users + user_roles` | **MERGED** | Unified auth with bcrypt passwords |
| `apply_broker` | `users + user_roles` | **MERGED** | Unified auth with broker role |
| `assets_closer` | `asset_closures + asset_transfer_items` | **MODIFIED** | Itemized transfer checklist + dual sign-off |
| `assign_ageeement` | `agreements + agreement_versions` | **MODIFIED** | Fixed typo, added versioning & immutable lock |
| `aura_signup` | `—` | **DEPRECATED** | 0 refs; unrelated legacy app table |
| `banner` | `cms_pages` | **MERGED** | Consolidated CMS content |
| `broker_interest` | `broker_interests` | **MODIFIED** | Added FKs & unique `(proposal_id, broker_id)` |
| `business` | `businesses` | **MODIFIED** | Moved 21 doc cols to DMS; added financial metrics & FKs |
| `category` | `categories` | **MODIFIED** | Self-referencing hierarchy (`parent_id`), slugs, `sort_order` |
| `changecontent` | `cms_pages` | **MERGED** | Consolidated dropdown CMS content |
| `ci_sessions` | `—` | **DEPRECATED** | Unused (`sess_driver=files`) |
| `contactus` | `contact_inquiries` | **MODIFIED** | Added workflow `status` & timestamps |
| `customer_oauth` | `user_oauth_accounts` | **MODIFIED** | Proper FK to `users` + unique provider/subject |
| `customerlist` | `users + seller_profiles + buyer_profiles` | **RESTRUCTURED** | Split auth from Seller/Buyer profiles; enforced unique email |
| `deal_payment` | `payments` | **MODIFIED** | Multi-tranche `DECIMAL(18,2)` ledger + receipts + FKs |
| `dealdrop` | `proposals.proposal_type ENUM` | **MERGED** | Separated transaction type from industry category |
| `deals_interest` | `proposal_interests + bids + deals` | **RESTRUCTURED** | **Split dual-purpose table**; added `deals` enforcing 1 Deal/Proposal |
| `doc_upload` | `documents + document_versions` | **MERGED** | Unified 4-category DMS replacing `pan_card` overload |
| `employee` | `users + user_roles` | **MERGED** | Unified auth with employee role |
| `enquiry_details` | `—` | **DEPRECATED** | Legacy enquiry table (investigate before drop) |
| `financial_closer` | `financial_closures` | **MODIFIED** | Fixed typo, unique `deal_id`, computed `due_balance`, Buyer ack |
| `forgot_otp` | `otp_verifications` | **MERGED** | Unified OTP store with expiry index |
| `frard_desclaimer` | `cms_pages` | **MERGED** | Fixed typo; consolidated CMS |
| `investor` | `users + user_roles` | **MERGED** | Unified auth (investigate `investerpanel` usage) |
| `myinvest` | `—` | **DEPRECATED** | Legacy investor table (1 row; verify before drop) |
| `new_oppounity` | `—` | **DEPRECATED** | 0 refs; duplicate draft opportunity table |
| `opoounity_fees` | `—` | **DEPRECATED** | 0 refs; unused fee table |
| `oppounity` | `proposals` | **MODIFIED** | Fixed typo, removed 21 dup doc cols, `DECIMAL(18,2)` price |
| `plan` | `plans` | **MODIFIED** | Standardized `DECIMAL(12,2)`, `slug`, `validity_days`, JSON features |
| `privacy` | `cms_pages` | **MERGED** | Consolidated CMS |
| `subcategory` | `categories (parent_id)` | **MERGED** | Verify M&A-relevant rows only; archive classifieds leftovers |
| `temp_customer_signup` | `otp_verifications` | **MERGED** | Prune expired 401k rows + scheduled cleanup |
| `termcondition` | `cms_pages` | **MERGED** | Consolidated CMS |
| `user_interested` | `saved_proposals` | **MERGED** | Replaces unused table with persistent favorites |
| `userlist` | `—` | **DEPRECATED** | Legacy template user table |
| `vendorlist` | `—` | **DEPRECATED** | Legacy classifieds vendor table |
| `— (NEW)` | `roles` | **NEW** | Normalized RBAC role catalog |
| `— (NEW)` | `deal_milestones` | **NEW** | Automated milestone tracker |
| `— (NEW)` | `document_categories` | **NEW** | 4-category DMS taxonomy |
| `— (NEW)` | `document_requirements` | **NEW** | Dynamic mandatory/optional doc checklist |
| `— (NEW)` | `notifications` | **NEW** | Real in-app notifications |
| `— (NEW)` | `activity_logs` | **NEW** | Append-only M&A audit trail |
| `— (NEW)` | `system_settings` | **NEW** | Configurable SLA timeouts & platform settings |
