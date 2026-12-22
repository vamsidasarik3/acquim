# AcquiMerge — Current Database Data Dictionary

Exact live column definitions exported from `aqua` (read-only). Total tables: **38**, total columns: **426**.

## `aboutus`
- **Purpose:** CMS About Us page (legacy single-row)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `note` | `text` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `active_seller_plan`
- **Purpose:** Seller plan assignments (no expiry/gateway)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 110 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `plan_id` | `int(11)` | NO |  | *NULL* |  |
| `oppounity_id` | `int(11)` | NO |  | *NULL* |  |
| `seller_id` | `int(11)` | NO |  | *NULL* |  |
| `created_date` | `date` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `admin`
- **Purpose:** Admin panel accounts (32-char MD5 password)
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `full_name` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `mobile_no` | `varchar(255)` | NO |  | *NULL* |  |
| `profile_image` | `varchar(255)` | YES |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `c_password` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `apply_broker`
- **Purpose:** Broker applications & login accounts
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 9 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `full_name` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `confirm_password` | `varchar(255)` | NO |  | *NULL* |  |
| `phone_no` | `varchar(255)` | NO |  | *NULL* |  |
| `experiance` | `varchar(255)` | NO |  | *NULL* |  |
| `prefer_area` | `varchar(255)` | NO |  | *NULL* |  |
| `prefer_location` | `varchar(255)` | NO |  | *NULL* |  |
| `zipcode` | `varchar(255)` | NO |  | *NULL* |  |
| `geographical` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `assets_closer`
- **Purpose:** Asset closure records (empty asset_name/value)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 6 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `deal_id` | `int(11)` | NO |  | *NULL* |  |
| `asset_name` | `varchar(255)` | NO |  | *NULL* |  |
| `buyer_id` | `int(11)` | NO |  | *NULL* |  |
| `seller_id` | `int(11)` | NO |  | *NULL* |  |
| `assets_value` | `varchar(255)` | NO |  | *NULL* |  |
| `comment` | `varchar(255)` | NO |  | *NULL* |  |
| `buyer_comment` | `varchar(255)` | NO |  | *NULL* |  |
| `closer_file` | `varchar(255)` | NO |  | *NULL* |  |
| `closure_date` | `date` | NO |  | *NULL* |  |
| `closure_status` | `int(11)` | NO |  | *NULL* |  |

## `assign_ageeement`
- **Purpose:** Assigned & signed deal agreements (typo table)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 8 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `deal_id` | `int(11)` | NO |  | *NULL* |  |
| `seller_id` | `int(11)` | NO |  | *NULL* |  |
| `buyer_id` | `int(11)` | NO |  | *NULL* |  |
| `document` | `varchar(255)` | NO |  | *NULL* |  |
| `buyer_assign` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |
| `buyer_status` | `int(11)` | NO |  | *NULL* |  |
| `seller_assign` | `varchar(255)` | NO |  | *NULL* |  |
| `seller_status` | `int(11)` | NO |  | *NULL* |  |

## `aura_signup`
- **Purpose:** Legacy/unrelated Aura app signup table
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 28 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `mobile_no` | `varchar(255)` | NO |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `c_password` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `banner`
- **Purpose:** Legacy homepage banner table
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `images` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `broker_interest`
- **Purpose:** Broker interest submissions on proposals
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 22 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `deal_id` | `int(11)` | NO |  | *NULL* |  |
| `broker_id` | `int(11)` | NO |  | *NULL* |  |
| `employee_id` | `int(11)` | NO |  | *NULL* |  |
| `seller_id` | `int(11)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |
| `created_date` | `date` | NO |  | *NULL* |  |

## `business`
- **Purpose:** Seller business profiles + 21 doc columns
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 28 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `category` | `int(11)` | NO |  | *NULL* |  |
| `company_name` | `varchar(255)` | NO |  | *NULL* |  |
| `type` | `varchar(255)` | NO |  | *NULL* |  |
| `industry` | `varchar(255)` | NO |  | *NULL* |  |
| `country` | `varchar(255)` | NO |  | *NULL* |  |
| `headquater` | `varchar(255)` | NO |  | *NULL* |  |
| `leger_structure` | `varchar(255)` | NO |  | *NULL* |  |
| `cin` | `varchar(255)` | NO |  | *NULL* |  |
| `no_of_employee` | `varchar(255)` | NO |  | *NULL* |  |
| `article_of_incorporation` | `varchar(255)` | NO |  | *NULL* |  |
| `shareholder_agree` | `varchar(255)` | NO |  | *NULL* |  |
| `ip_registration` | `varchar(255)` | NO |  | *NULL* |  |
| `litigation_history` | `varchar(255)` | NO |  | *NULL* |  |
| `regularity_filings` | `varchar(255)` | NO |  | *NULL* |  |
| `additional_info` | `text` | NO |  | *NULL* |  |
| `audited_finance` | `varchar(255)` | NO |  | *NULL* |  |
| `p&l_document` | `varchar(255)` | NO |  | *NULL* |  |
| `balance_sheet` | `varchar(255)` | NO |  | *NULL* |  |
| `tax_return` | `varchar(255)` | NO |  | *NULL* |  |
| `bank_statement` | `varchar(255)` | NO |  | *NULL* |  |
| `financial_projection` | `varchar(255)` | NO |  | *NULL* |  |
| `auditor_report` | `varchar(255)` | NO |  | *NULL* |  |
| `market_analysis` | `varchar(255)` | NO |  | *NULL* |  |
| `customer_contract` | `varchar(255)` | NO |  | *NULL* |  |
| `sales_data_crm` | `varchar(255)` | NO |  | *NULL* |  |
| `compititive_podition` | `varchar(255)` | NO |  | *NULL* |  |
| `org_chart` | `varchar(255)` | NO |  | *NULL* |  |
| `facility_info` | `varchar(255)` | NO |  | *NULL* |  |
| `it_intrastructure` | `varchar(255)` | NO |  | *NULL* |  |
| `vendor_constract` | `varchar(255)` | NO |  | *NULL* |  |
| `industry_data` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `varchar(255)` | NO |  | `0` |  |
| `assigner` | `varchar(255)` | NO |  | *NULL* |  |
| `employee_id` | `varchar(355)` | NO |  | *NULL* |  |
| `plan_id` | `int(11)` | NO |  | *NULL* |  |
| `payment` | `varchar(255)` | NO |  | *NULL* |  |
| `new_status` | `int(11)` | NO |  | *NULL* |  |
| `broker_id` | `int(11)` | NO |  | *NULL* |  |
| `payment_date` | `date` | NO |  | *NULL* |  |
| `opportunity_id` | `varchar(255)` | NO |  | *NULL* |  |
| `opportunity_title` | `varchar(255)` | NO |  | *NULL* |  |
| `opportunity_description` | `varchar(255)` | NO |  | *NULL* |  |
| `opportunity_offer_price` | `varchar(255)` | NO |  | *NULL* |  |
| `offer_start_date` | `varchar(255)` | NO |  | *NULL* |  |
| `offer_end_date` | `varchar(255)` | NO |  | *NULL* |  |
| `brokers_allowed` | `varchar(255)` | NO |  | *NULL* |  |
| `commission_percentage` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_name` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_phone` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_email` | `varchar(255)` | NO |  | *NULL* |  |
| `proposal_documents` | `varchar(255)` | NO |  | *NULL* |  |
| `updated_at` | `date` | NO |  | *NULL* |  |

## `category`
- **Purpose:** Industry vertical master categories
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 9 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `category_name` | `varchar(255)` | NO |  | *NULL* |  |
| `images` | `varchar(255)` | NO |  | *NULL* |  |
| `note` | `varchar(255)` | NO |  | *NULL* |  |
| `created_at` | `timestamp` | NO |  | `current_timestamp()` | on update current_timestamp() |
| `updated_at` | `int(11)` | NO |  | *NULL* |  |

## `changecontent`
- **Purpose:** CMS dropdown content (tab_id: 1=Regulatory, 2=Services, 3=About)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 11 | **Size:** 64 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `tab_id` | `int(11)` | NO |  | *NULL* |  |
| `name` | `text` | NO |  | *NULL* |  |
| `note` | `text` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `ci_sessions`
- **Purpose:** Unused CodeIgniter DB session table (driver=files)
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 5,745 | **Size:** 1824 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `varchar(40)` | NO | PRI | *NULL* |  |
| `ip_address` | `varchar(45)` | NO |  | *NULL* |  |
| `timestamp` | `int(10) unsigned` | NO | MUL | `0` |  |
| `data` | `blob` | NO |  | *NULL* |  |

## `contactus`
- **Purpose:** Public contact form submissions
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 132 | **Size:** 128 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `name` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `phone_no` | `varchar(255)` | NO |  | *NULL* |  |
| `message` | `text` | NO |  | *NULL* |  |
| `best_time` | `varchar(255)` | NO |  | *NULL* |  |
| `attachment` | `varchar(255)` | NO |  | *NULL* |  |

## `customerlist`
- **Purpose:** Unified Seller & Buyer accounts (38 cols)
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 39 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `type` | `varchar(255)` | NO |  | *NULL* |  |
| `full_name` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `user_id` | `varchar(255)` | NO |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `c_password` | `varchar(255)` | NO |  | *NULL* |  |
| `person_podition` | `varchar(255)` | NO |  | *NULL* |  |
| `company_category` | `varchar(255)` | NO |  | *NULL* |  |
| `founded_date` | `date` | NO |  | *NULL* |  |
| `no_employees` | `varchar(255)` | NO |  | *NULL* |  |
| `company_email` | `varchar(255)` | NO |  | *NULL* |  |
| `company_register_no` | `varchar(255)` | NO |  | *NULL* |  |
| `mobile_no` | `varchar(255)` | NO |  | *NULL* |  |
| `country` | `varchar(255)` | NO |  | *NULL* |  |
| `city` | `varchar(255)` | NO |  | *NULL* |  |
| `state` | `varchar(255)` | NO |  | *NULL* |  |
| `address` | `varchar(255)` | NO |  | *NULL* |  |
| `company_name` | `varchar(255)` | NO |  | *NULL* |  |
| `company_address` | `varchar(255)` | NO |  | *NULL* |  |
| `industary` | `varchar(255)` | NO |  | *NULL* |  |
| `leger_structure` | `varchar(255)` | NO |  | *NULL* |  |
| `zipcode` | `varchar(255)` | NO |  | *NULL* |  |
| `company_website` | `varchar(255)` | NO |  | *NULL* |  |
| `company_type` | `varchar(255)` | NO |  | *NULL* |  |
| `company_logo` | `varchar(255)` | NO |  | *NULL* |  |
| `profile_image` | `varchar(255)` | NO |  | *NULL* |  |
| `created_by` | `varchar(11)` | NO |  | *NULL* |  |
| `financial_doc` | `varchar(255)` | NO |  | *NULL* |  |
| `nda_doc` | `varchar(255)` | NO |  | *NULL* |  |
| `cim` | `varchar(255)` | NO |  | *NULL* |  |
| `plan_id` | `int(11)` | NO |  | *NULL* |  |
| `cloud_integrade` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | `0` |  |
| `otp` | `int(11)` | NO |  | *NULL* |  |
| `verify_otp` | `int(11)` | NO |  | `0` |  |
| `created_at` | `timestamp` | NO |  | `current_timestamp()` | on update current_timestamp() |
| `updated_at` | `timestamp` | NO |  | `0000-00-00 00:00:00` |  |

## `customer_oauth`
- **Purpose:** Google & LinkedIn OAuth identities
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 0 | **Size:** 48 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `customer_id` | `int(11)` | NO | MUL | *NULL* |  |
| `provider` | `varchar(32)` | NO | MUL | *NULL* |  |
| `provider_user_id` | `varchar(255)` | NO |  | *NULL* |  |
| `provider_email` | `varchar(255)` | NO |  | *NULL* |  |
| `email_verified` | `tinyint(1)` | NO |  | `0` |  |
| `created_at` | `datetime` | NO |  | `current_timestamp()` |  |
| `updated_at` | `datetime` | NO |  | `current_timestamp()` | on update current_timestamp() |

## `dealdrop`
- **Purpose:** Deal type dropdown labels (Acquisitions/Mergers/Equity)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 3 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `name` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `deals_interest`
- **Purpose:** Buyer inquiries, bids & virtual deals combined
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 7 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `deal_id` | `int(11)` | NO |  | *NULL* |  |
| `employee_id` | `int(11)` | NO |  | *NULL* |  |
| `broker_id` | `int(11)` | NO |  | *NULL* |  |
| `seller_id` | `int(11)` | NO |  | *NULL* |  |
| `comment` | `varchar(255)` | NO |  | *NULL* |  |
| `created_date` | `date` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | `0` |  |
| `accept_status` | `int(11)` | NO |  | *NULL* |  |
| `agreement` | `varchar(255)` | NO |  | *NULL* |  |

## `deal_payment`
- **Purpose:** Manual buyer deal payments & proof JSON
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 7 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `deal_id` | `varchar(255)` | NO |  | *NULL* |  |
| `buyer_id` | `int(11)` | NO |  | *NULL* |  |
| `seller_id` | `int(11)` | NO |  | *NULL* |  |
| `payment_amount` | `int(11)` | NO |  | *NULL* |  |
| `payment_status` | `int(11)` | NO |  | *NULL* |  |
| `payment_proof` | `varchar(255)` | NO |  | *NULL* |  |
| `payment_date` | `date` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `doc_upload`
- **Purpose:** Seller KYC uploads (all types stored in pan_card)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 8 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `document_type` | `varchar(255)` | NO |  | *NULL* |  |
| `user_id` | `varchar(255)` | NO |  | *NULL* |  |
| `pan_card` | `varchar(255)` | NO |  | *NULL* |  |
| `adhaar_card` | `varchar(255)` | NO |  | *NULL* |  |
| `financial_doc` | `varchar(255)` | NO |  | *NULL* |  |
| `nda_document` | `varchar(255)` | NO |  | *NULL* |  |
| `cloud_inteation` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `employee`
- **Purpose:** Internal employee accounts (employeepannel)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 9 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `employee_name` | `varchar(255)` | NO |  | *NULL* |  |
| `date_of_joining` | `varchar(255)` | NO |  | *NULL* |  |
| `phone_no` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `reset_token` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `enquiry_details`
- **Purpose:** Legacy enquiry table
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 7 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `cat_id` | `int(11)` | NO |  | *NULL* |  |
| `subcat_id` | `int(11)` | NO |  | *NULL* |  |
| `user_id` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `mobile_no` | `varchar(255)` | NO |  | *NULL* |  |
| `comment` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `financial_closer`
- **Purpose:** Seller financial closure submissions (typo col)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 8 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `deal_id` | `int(11)` | NO |  | *NULL* |  |
| `buyer_id` | `int(11)` | NO |  | *NULL* |  |
| `seller_id` | `int(11)` | NO |  | *NULL* |  |
| `transation_value` | `varchar(255)` | NO |  | *NULL* |  |
| `payment_status` | `int(11)` | NO |  | *NULL* |  |
| `closer_date` | `date` | NO |  | *NULL* |  |
| `agreement_file` | `varchar(255)` | NO |  | *NULL* |  |
| `comment` | `varchar(255)` | NO |  | *NULL* |  |
| `buyer_comment` | `varchar(255)` | NO |  | *NULL* |  |

## `forgot_otp`
- **Purpose:** Forgot-password OTP verification tokens
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 3 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `otp` | `int(11)` | NO |  | *NULL* |  |
| `create_date` | `date` | NO |  | *NULL* |  |
| `expires_at` | `datetime` | YES |  | *NULL* |  |
| `attempts` | `int(11)` | NO |  | `0` |  |
| `last_sent_at` | `datetime` | YES |  | *NULL* |  |
| `status` | `int(11)` | NO |  | `0` |  |

## `frard_desclaimer`
- **Purpose:** CMS Fraud Disclaimer page (typo table)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `note` | `text` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `investor`
- **Purpose:** Separate investor portal accounts (investerpanel)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 2 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `full_name` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `phone_no` | `varchar(255)` | NO |  | *NULL* |  |
| `sector` | `varchar(255)` | NO |  | *NULL* |  |
| `budget` | `varchar(255)` | NO |  | *NULL* |  |
| `message` | `varchar(255)` | NO |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `confirm_password` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `myinvest`
- **Purpose:** Investor investment records
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `oppounity_id` | `varchar(255)` | NO |  | *NULL* |  |
| `amount` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `new_oppounity`
- **Purpose:** Unused duplicate/draft opportunity table (typo)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 6 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `oppounity_tittle` | `varchar(255)` | NO |  | *NULL* |  |
| `price` | `int(11)` | NO |  | *NULL* |  |
| `oppounity_category` | `varchar(255)` | NO |  | *NULL* |  |
| `description` | `varchar(255)` | NO |  | *NULL* |  |
| `start_date` | `varchar(255)` | NO |  | *NULL* |  |
| `end_date` | `varchar(255)` | NO |  | *NULL* |  |
| `broker_allowed` | `varchar(255)` | NO |  | *NULL* |  |
| `commission` | `varchar(255)` | NO |  | *NULL* |  |
| `no_of_broker` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_name` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_phone` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_email` | `varchar(255)` | NO |  | *NULL* |  |
| `perposal_doc` | `text` | NO |  | *NULL* |  |
| `image` | `text` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | `0` |  |

## `opoounity_fees`
- **Purpose:** Unused fee plans table (typo, 0 rows)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 0 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `plan_name` | `varchar(255)` | NO |  | *NULL* |  |
| `plan_price` | `varchar(255)` | NO |  | *NULL* |  |
| `post_limit` | `varchar(255)` | NO |  | *NULL* |  |
| `is_unlimited` | `int(11)` | NO |  | *NULL* |  |
| `features` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |
| `created_date` | `date` | NO |  | *NULL* |  |

## `oppounity`
- **Purpose:** Core opportunity proposals (68 cols, typo table)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 23 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `unique_id` | `varchar(255)` | NO |  | *NULL* |  |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `business_id` | `varchar(255)` | NO |  | *NULL* |  |
| `category` | `int(11)` | NO |  | *NULL* |  |
| `company_name` | `varchar(255)` | NO |  | *NULL* |  |
| `type` | `varchar(255)` | NO |  | *NULL* |  |
| `industry` | `varchar(255)` | NO |  | *NULL* |  |
| `country` | `varchar(255)` | NO |  | *NULL* |  |
| `headquater` | `varchar(255)` | NO |  | *NULL* |  |
| `leger_structure` | `varchar(255)` | NO |  | *NULL* |  |
| `cin` | `varchar(255)` | NO |  | *NULL* |  |
| `no_of_employee` | `varchar(255)` | NO |  | *NULL* |  |
| `article_of_incorporation` | `varchar(255)` | NO |  | *NULL* |  |
| `shareholder_agree` | `varchar(255)` | NO |  | *NULL* |  |
| `ip_registration` | `varchar(255)` | NO |  | *NULL* |  |
| `litigation_history` | `varchar(255)` | NO |  | *NULL* |  |
| `regularity_filings` | `varchar(255)` | NO |  | *NULL* |  |
| `additional_info` | `text` | NO |  | *NULL* |  |
| `audited_finance` | `varchar(255)` | NO |  | *NULL* |  |
| `p&l_document` | `varchar(255)` | NO |  | *NULL* |  |
| `balance_sheet` | `varchar(255)` | NO |  | *NULL* |  |
| `tax_return` | `varchar(255)` | NO |  | *NULL* |  |
| `bank_statement` | `varchar(255)` | NO |  | *NULL* |  |
| `financial_projection` | `varchar(255)` | NO |  | *NULL* |  |
| `auditor_report` | `varchar(255)` | NO |  | *NULL* |  |
| `market_analysis` | `varchar(255)` | NO |  | *NULL* |  |
| `customer_contract` | `varchar(255)` | NO |  | *NULL* |  |
| `sales_data_crm` | `varchar(255)` | NO |  | *NULL* |  |
| `compititive_podition` | `varchar(255)` | NO |  | *NULL* |  |
| `org_chart` | `varchar(255)` | NO |  | *NULL* |  |
| `facility_info` | `varchar(255)` | NO |  | *NULL* |  |
| `it_intrastructure` | `varchar(255)` | NO |  | *NULL* |  |
| `vendor_constract` | `varchar(255)` | NO |  | *NULL* |  |
| `industry_data` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `varchar(255)` | NO |  | `0` |  |
| `assigner` | `varchar(255)` | NO |  | *NULL* |  |
| `employee_id` | `varchar(355)` | NO |  | *NULL* |  |
| `investor_id` | `int(11)` | NO |  | *NULL* |  |
| `plan_id` | `int(11)` | NO |  | *NULL* |  |
| `payment` | `varchar(255)` | NO |  | *NULL* |  |
| `new_status` | `int(11)` | NO |  | *NULL* |  |
| `broker_id` | `int(11)` | NO |  | *NULL* |  |
| `payment_date` | `date` | NO |  | *NULL* |  |
| `opportunity_id` | `varchar(255)` | NO |  | *NULL* |  |
| `opportunity_title` | `varchar(255)` | NO |  | *NULL* |  |
| `oppounity_category` | `varchar(255)` | NO |  | *NULL* |  |
| `opportunity_description` | `varchar(255)` | NO |  | *NULL* |  |
| `opportunity_offer_price` | `int(11)` | NO |  | *NULL* |  |
| `opportunity_currency` | `varchar(255)` | NO |  | `INR` |  |
| `custom_currency` | `varchar(200)` | NO |  | *NULL* |  |
| `offer_start_date` | `varchar(255)` | NO |  | *NULL* |  |
| `offer_end_date` | `varchar(255)` | NO |  | *NULL* |  |
| `brokers_allowed` | `varchar(255)` | NO |  | *NULL* |  |
| `commission_percentage` | `varchar(255)` | NO |  | *NULL* |  |
| `no_of_broker` | `int(11)` | NO |  | *NULL* |  |
| `deal_manager_name` | `varchar(255)` | NO |  | *NULL* |  |
| `country_code` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_phone` | `varchar(255)` | NO |  | *NULL* |  |
| `deal_manager_email` | `varchar(255)` | NO |  | *NULL* |  |
| `perposal_doc` | `varchar(255)` | NO |  | *NULL* |  |
| `image` | `varchar(255)` | NO |  | *NULL* |  |
| `location` | `varchar(255)` | NO |  | *NULL* |  |
| `perposal_doc1` | `varchar(255)` | NO |  | *NULL* |  |
| `images1` | `varchar(255)` | NO |  | *NULL* |  |
| `created_date` | `date` | NO |  | *NULL* |  |
| `time` | `time` | NO |  | *NULL* |  |
| `created_by` | `varchar(255)` | NO |  | *NULL* |  |

## `plan`
- **Purpose:** Seller subscription plans
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 3 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `plan_name` | `varchar(255)` | NO |  | *NULL* |  |
| `price` | `varchar(255)` | NO |  | *NULL* |  |
| `oppounity_limit` | `varchar(255)` | NO |  | *NULL* |  |
| `is_unlimited` | `varchar(255)` | NO |  | *NULL* |  |
| `features` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |
| `created_date` | `date` | NO |  | *NULL* |  |

## `privacy`
- **Purpose:** CMS Privacy Policy page
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `note` | `text` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `subcategory`
- **Purpose:** Legacy template subcategories
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 47 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `category_name` | `varchar(255)` | NO |  | *NULL* |  |
| `subcategory_name` | `varchar(255)` | NO |  | *NULL* |  |
| `image` | `varchar(255)` | NO |  | *NULL* |  |
| `note` | `varchar(255)` | NO |  | *NULL* |  |
| `created_at` | `int(11)` | NO |  | *NULL* |  |
| `updated_at` | `int(11)` | NO |  | *NULL* |  |

## `temp_customer_signup`
- **Purpose:** Temporary signup OTP records (severely bloated!)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 385,215 | **Size:** 146080 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `full_name` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `user_id` | `varchar(255)` | NO |  | *NULL* |  |
| `mobile_no` | `varchar(255)` | NO |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `type` | `varchar(100)` | YES |  | *NULL* |  |
| `otp` | `varchar(10)` | NO |  | *NULL* |  |
| `created_at` | `datetime` | NO |  | *NULL* |  |

## `termcondition`
- **Purpose:** CMS Terms & Conditions page
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `note` | `text` | NO |  | *NULL* |  |

## `userlist`
- **Purpose:** Legacy template user table
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 2 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `role` | `varchar(255)` | NO |  | *NULL* |  |
| `full_name` | `varchar(255)` | NO |  | *NULL* |  |
| `busi_area` | `varchar(255)` | NO |  | *NULL* |  |
| `email` | `varchar(255)` | NO |  | *NULL* |  |
| `phone` | `varchar(255)` | NO |  | *NULL* |  |
| `address` | `varchar(255)` | NO |  | *NULL* |  |
| `city` | `varchar(255)` | NO |  | *NULL* |  |
| `password` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `user_interested`
- **Purpose:** Unused buyer interest table (0 rows)
- **Engine / Collation:** `InnoDB` / `utf8mb4_unicode_ci` | **Rows:** 0 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `post_id` | `int(11)` | NO |  | *NULL* |  |
| `user_id` | `int(11)` | NO |  | *NULL* |  |
| `status` | `int(11)` | NO |  | *NULL* |  |

## `vendorlist`
- **Purpose:** Legacy classifieds vendor table
- **Engine / Collation:** `InnoDB` / `latin1_swedish_ci` | **Rows:** 1 | **Size:** 16 KB
- **Foreign Keys:** None (0 enforced FKs in `aqua`)

| Column | Type | Null | Key | Default | Extra |
|---|---|---|---|---|---|
| `id` | `int(11)` | NO | PRI | *NULL* | auto_increment |
| `full_name` | `varchar(255)` | NO |  | *NULL* |  |
| `email_id` | `varchar(255)` | NO |  | *NULL* |  |
| `phone_no` | `varchar(255)` | NO |  | *NULL* |  |
| `country` | `varchar(255)` | NO |  | *NULL* |  |
| `city` | `varchar(255)` | NO |  | *NULL* |  |
| `address` | `text` | NO |  | *NULL* |  |
| `category` | `varchar(255)` | NO |  | *NULL* |  |
| `subcategory` | `varchar(255)` | NO |  | *NULL* |  |
| `image` | `varchar(255)` | NO |  | *NULL* |  |
| `business_name` | `varchar(255)` | NO |  | *NULL* |  |
| `plantype` | `varchar(255)` | NO |  | *NULL* |  |
| `status` | `varchar(255)` | NO |  | *NULL* |  |
| `created_at` | `timestamp` | NO |  | `current_timestamp()` | on update current_timestamp() |
| `updated_at` | `timestamp` | NO |  | `0000-00-00 00:00:00` |  |

