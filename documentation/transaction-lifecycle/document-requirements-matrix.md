# AcquiMerge — Document Requirements & Exchange Matrix

Documents collected across Seller, Buyer, Admin, and Broker/Employee workflows, verified directly from `application/views/sellerpanel.php`, `application/views/buyerpanel.php`, `application/controllers/Welcome.php`, `acquimer_admin/application/controllers/Welcome.php`, and live `aqua` schemas.

**Common Storage Location:** Nearly all frontend and admin uploads use `uploadchannelfile()` → **`./upload/channels/`** (`allowed_types: gif|jpg|png|jpeg|pdf|PDF|mp4`, `max_size: 204800` KB = **200 MB**, despite inline comment stating 100 MB). No encryption, virus scan, private/signed URLs, or role-based download protection exists — files are web-accessible directly under `/upload/channels/<filename>`.

---

## 1. Master Document Matrix

| # | Document / UI Label | Uploaded By | Reviewed By | Mandatory? | Table.Column | Storage Path | Verification Status Column | Linked Entity |
|---:|---|---|---|:---:|---|---|---|---|
| 1 | Profile Photo | Seller / Buyer | Admin (view) | No | `customerlist.profile_image` | `upload/channels/` | None | User Profile |
| 2 | Company Logo | Seller | Admin (view) | No | `customerlist.company_logo` | `upload/channels/` | None | User Profile |
| 3 | KYC / Tax Doc (`pan`, `aadhaar`, `voter_id`, `driving_license`, `passport`, `ration_card`, `birth_certificate`, `gst`, `msme`, `udyog_aadhaar`, `company_incorporation`, `tan`, `other`) | Seller | Admin (`/acquimer_admin/document` view-only) | Form `required` (not workflow-gated) | **`doc_upload.pan_card`** *(all types write here!)* | `upload/channels/` | `doc_upload.status` *(never updated from `0`)* | Seller (`user_id`) |
| 4 | CIM (Confidential Info Memo) | Seller | None | No | `customerlist.cim` | `upload/channels/` | None | Seller (`id`) |
| 5 | Financial Doc (Profile) | Seller | None | No | `customerlist.financial_doc` | `upload/channels/` | None | Seller (`id`) |
| 6 | NDA Document | Seller | None | No | `customerlist.nda_doc` | `upload/channels/` | None | Seller (`id`) |
| 7 | Pitch Deck | Seller | None | No | `customerlist.pitch_duck` *(**BUG: column does not exist!**)* | `upload/channels/` | None | Seller (`id`) |
| 8 | Incorporation Document | Seller (or Admin) | Admin (implicit) | No | `business.article_of_incorporation` | `upload/channels/` | None | Business |
| 9 | Shareholder Details | Seller (or Admin) | Admin | No | `business.shareholder_agree` | `upload/channels/` | None | Business |
| 10 | Financial Document *(label mismatch!)* | Seller (or Admin) | Admin | No | `business.ip_registration` | `upload/channels/` | None | Business |
| 11 | Product & Service Info *(label mismatch!)* | Seller (or Admin) | Admin | No | `business.litigation_history` | `upload/channels/` | None | Business |
| 12 | Customer & Market Data *(label mismatch!)* | Seller (or Admin) | Admin | No | `business.regularity_filings` | `upload/channels/` | None | Business |
| 13 | Audited Financials | Seller (or Admin) | Admin | No | `business.audited_finance` | `upload/channels/` | None | Business |
| 14 | P&L Document | Seller (or Admin) | Admin | No | `business.p&l_document` | `upload/channels/` | None | Business |
| 15 | Balance Sheet | Seller (or Admin) | Admin | No | `business.balance_sheet` | `upload/channels/` | None | Business |
| 16 | Tax Returns | Seller (or Admin) | Admin | No | `business.tax_return` | `upload/channels/` | None | Business |
| 17 | Bank Statement | Seller (or Admin) | Admin | No | `business.bank_statement` | `upload/channels/` | None | Business |
| 18 | Financial Projections | Seller (or Admin) | Admin | No | `business.financial_projection` | `upload/channels/` | None | Business |
| 19 | Auditor Report | Seller (or Admin) | Admin | No | `business.auditor_report` | `upload/channels/` | None | Business |
| 20 | Market Analysis | Seller (or Admin) | Admin | No | `business.market_analysis` | `upload/channels/` | None | Business |
| 21 | Customer Contracts | Seller (or Admin) | Admin | No | `business.customer_contract` | `upload/channels/` | None | Business |
| 22 | Sales Data / CRM | Seller (or Admin) | Admin | No | `business.sales_data_crm` | `upload/channels/` | None | Business |
| 23 | Competitive Positioning | Seller (or Admin) | Admin | No | `business.compititive_podition` | `upload/channels/` | None | Business |
| 24 | Vendor List *(label mismatch!)* | Seller (or Admin) | Admin | No | `business.org_chart` | `upload/channels/` | None | Business |
| 25 | Asset Details *(label mismatch!)* | Seller (or Admin) | Admin | No | `business.facility_info` | `upload/channels/` | None | Business |
| 26 | Infrastructure *(label mismatch!)* | Seller (or Admin) | Admin | No | `business.it_intrastructure` | `upload/channels/` | None | Business |
| 27 | Vendor Contract | Seller (or Admin) | Admin | No | `business.vendor_constract` | `upload/channels/` | None | Business |
| 28 | Industry Data | Seller (or Admin) | Admin | No | `business.industry_data` | `upload/channels/` | None | Business |
| 29 | Proposal Documents (multi) | Seller | Admin / Public (`viewlisting`) | No | `oppounity.perposal_doc` (JSON array) | `upload/channels/` | None | Proposal (`oppounity`) |
| 30 | Proposal Images (multi) | Seller | Admin / Public | No | `oppounity.image` (JSON array) | `upload/channels/` | None | Proposal (`oppounity`) |
| 31 | Master Deal Agreement | **Admin** | Buyer, Seller | Required to initiate signing | `assign_ageeement.document` | `upload/channels/` | `assign_ageeement.status` (`0/1`) | Deal (`deal_id`) |
| 32 | Buyer-Signed Agreement | **Buyer** | Seller, Admin | Yes (for Seller counter-sign view) | `assign_ageeement.buyer_assign` | `upload/channels/` | `assign_ageeement.buyer_status` (`0/1`) | Deal (`deal_id`) |
| 33 | Seller Counter-Signed Agreement | **Seller** | Buyer, Admin | Yes | `assign_ageeement.seller_assign` | `upload/channels/` | `assign_ageeement.seller_status` (`0/1`) | Deal (`deal_id`) |
| 34 | Payment Proof (multi) | **Buyer** | Admin (`/acquimer_admin/dealpayment`) | No (form permits empty) | `deal_payment.payment_proof` (JSON array) | `upload/channels/` | `deal_payment.status` (`0/1`) | Deal (`deal_id`) |
| 35 | Financial Closure Document | **Seller** | Admin (`/acquimer_admin/finacialcloser`) | No | `financial_closer.agreement_file` | `upload/channels/` | None *(no Admin status col)* | Deal (`deal_id`) |
| 36 | Asset Closure File(s) (multi) | **Seller** | Buyer, Admin | No | `assets_closer.closer_file` (JSON array) | `upload/channels/` | `assets_closer.closure_status` (`0..3`) | Deal (`deal_id`) |

---

## 2. Unused / Orphaned Document Columns & Roles

- **Buyer Documents:** **ZERO** KYC, proof-of-funds, net-worth, or NDA documents exist for Buyers.
- **Broker / Employee Documents:** No dedicated transaction document upload exists in `brokerpannel` or `employeepannel` (aside from general listing creation on `oppounity`).
- **Unused `doc_upload` columns:** `adhaar_card`, `financial_doc`, `nda_document`, `cloud_inteation` are never written by `Welcome::document()`.
- **Duplicated columns:** All 21 `business` document columns are **duplicated verbatim on `oppounity`**, yet `Welcome::saveoppounity()` never copies or populates them!
- **Legacy `deals_interest.agreement` column:** Empty/unused in active workflow (superseded by `assign_ageeement`).
- **No Document Security:** Download endpoints (`acquimer_admin/Welcome::downloadDocument($id)` and `Welcome::download_docs($id)`) do not verify that the downloader is a party to that specific deal, and direct `/upload/channels/<name>` access bypasses PHP completely.
