# AcquiMerge — Current Database Table Inventory

Complete inventory of all **38** live tables in `aqua` with exact row counts, column counts, engines, collations, sizes, indexes, and code references across all 5 CodeIgniter instances.

| # | Table | Engine | Collation | Cols | Exact Rows | Size (KB) | PK | Indexes | Code Refs | Instances | Purpose |
|---:|---|---|---|---:|---:|---:|---|---:|---:|---|---|
| 1 | `aboutus` | InnoDB | utf8mb4_unicode_ci | 3 | 1 | 16 | `id` | 1 | **46** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | CMS About Us page (legacy single-row) |
| 2 | `active_seller_plan` | InnoDB | utf8mb4_unicode_ci | 6 | 110 | 16 | `id` | 1 | **11** | application, acquimer_admin, employeepannel, brokerpannel | Seller plan assignments (no expiry/gateway) |
| 3 | `admin` | InnoDB | latin1_swedish_ci | 8 | 1 | 16 | `id` | 1 | **689** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Admin panel accounts (32-char MD5 password) |
| 4 | `apply_broker` | InnoDB | utf8mb4_unicode_ci | 13 | 9 | 16 | `id` | 1 | **21** | application, acquimer_admin, brokerpannel | Broker applications & login accounts |
| 5 | `assets_closer` | InnoDB | utf8mb4_unicode_ci | 11 | 6 | 16 | `id` | 1 | **11** | application, acquimer_admin | Asset closure records (empty asset_name/value) |
| 6 | `assign_ageeement` | InnoDB | utf8mb4_unicode_ci | 10 | 8 | 16 | `id` | 1 | **31** | application, acquimer_admin | Assigned & signed deal agreements (typo table) |
| 7 | `aura_signup` | InnoDB | utf8mb4_unicode_ci | 6 | 28 | 16 | `id` | 1 | **0** | — | Legacy/unrelated Aura app signup table |
| 8 | `banner` | InnoDB | utf8mb4_unicode_ci | 3 | 1 | 16 | `id` | 1 | **29** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Legacy homepage banner table |
| 9 | `broker_interest` | InnoDB | utf8mb4_unicode_ci | 7 | 22 | 16 | `id` | 1 | **3** | application, acquimer_admin | Broker interest submissions on proposals |
| 10 | `business` | InnoDB | utf8mb4_unicode_ci | 54 | 28 | 16 | `id` | 1 | **179** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Seller business profiles + 21 doc columns |
| 11 | `category` | InnoDB | latin1_swedish_ci | 6 | 9 | 16 | `id` | 1 | **638** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Industry vertical master categories |
| 12 | `changecontent` | InnoDB | utf8mb4_unicode_ci | 5 | 11 | 64 | `id` | 1 | **36** | application, acquimer_admin | CMS dropdown content (tab_id: 1=Regulatory, 2=Services, 3=About) |
| 13 | `ci_sessions` | InnoDB | latin1_swedish_ci | 4 | 5,745 | 1824 | `id` | 2 | **5** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Unused CodeIgniter DB session table (driver=files) |
| 14 | `contactus` | InnoDB | utf8mb4_unicode_ci | 7 | 132 | 128 | `id` | 1 | **13** | application, acquimer_admin | Public contact form submissions |
| 15 | `customerlist` | InnoDB | latin1_swedish_ci | 38 | 39 | 16 | `id` | 1 | **258** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Unified Seller & Buyer accounts (38 cols) |
| 16 | `customer_oauth` | InnoDB | utf8mb4_unicode_ci | 8 | 0 | 48 | `id` | 3 | **2** | application | Google & LinkedIn OAuth identities |
| 17 | `dealdrop` | InnoDB | utf8mb4_unicode_ci | 3 | 3 | 16 | `id` | 1 | **17** | application, acquimer_admin | Deal type dropdown labels (Acquisitions/Mergers/Equity) |
| 18 | `deals_interest` | InnoDB | utf8mb4_unicode_ci | 11 | 7 | 16 | `id` | 1 | **55** | application, acquimer_admin, employeepannel, brokerpannel | Buyer inquiries, bids & virtual deals combined |
| 19 | `deal_payment` | InnoDB | utf8mb4_unicode_ci | 9 | 7 | 16 | `id` | 1 | **12** | application, acquimer_admin | Manual buyer deal payments & proof JSON |
| 20 | `doc_upload` | InnoDB | utf8mb4_unicode_ci | 9 | 8 | 16 | `id` | 1 | **10** | application, acquimer_admin, employeepannel, brokerpannel | Seller KYC uploads (all types stored in pan_card) |
| 21 | `employee` | InnoDB | utf8mb4_unicode_ci | 8 | 9 | 16 | `id` | 1 | **69** | application, acquimer_admin, employeepannel, brokerpannel | Internal employee accounts (employeepannel) |
| 22 | `enquiry_details` | InnoDB | utf8mb4_unicode_ci | 8 | 7 | 16 | `id` | 1 | **4** | application | Legacy enquiry table |
| 23 | `financial_closer` | InnoDB | utf8mb4_unicode_ci | 10 | 8 | 16 | `id` | 1 | **12** | application, acquimer_admin | Seller financial closure submissions (typo col) |
| 24 | `forgot_otp` | InnoDB | latin1_swedish_ci | 8 | 3 | 16 | `id` | 1 | **6** | application | Forgot-password OTP verification tokens |
| 25 | `frard_desclaimer` | InnoDB | utf8mb4_unicode_ci | 3 | 1 | 16 | `id` | 1 | **14** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | CMS Fraud Disclaimer page (typo table) |
| 26 | `investor` | InnoDB | utf8mb4_unicode_ci | 11 | 2 | 16 | `id` | 1 | **25** | application, acquimer_admin, investerpanel | Separate investor portal accounts (investerpanel) |
| 27 | `myinvest` | InnoDB | utf8mb4_unicode_ci | 5 | 1 | 16 | `id` | 1 | **8** | acquimer_admin, investerpanel | Investor investment records |
| 28 | `new_oppounity` | InnoDB | utf8mb4_unicode_ci | 17 | 6 | 16 | `id` | 1 | **0** | — | Unused duplicate/draft opportunity table (typo) |
| 29 | `opoounity_fees` | InnoDB | utf8mb4_unicode_ci | 8 | 0 | 16 | `id` | 1 | **0** | — | Unused fee plans table (typo, 0 rows) |
| 30 | `oppounity` | InnoDB | utf8mb4_unicode_ci | 68 | 23 | 16 | `id` | 1 | **139** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Core opportunity proposals (68 cols, typo table) |
| 31 | `plan` | InnoDB | utf8mb4_unicode_ci | 8 | 3 | 16 | `id` | 1 | **177** | application, acquimer_admin, employeepannel, brokerpannel | Seller subscription plans |
| 32 | `privacy` | InnoDB | utf8mb4_unicode_ci | 3 | 1 | 16 | `id` | 1 | **71** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | CMS Privacy Policy page |
| 33 | `subcategory` | InnoDB | latin1_swedish_ci | 7 | 47 | 16 | `id` | 1 | **275** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Legacy template subcategories |
| 34 | `temp_customer_signup` | InnoDB | utf8mb4_unicode_ci | 9 | 385,215 | 146080 | `id` | 1 | **4** | application | Temporary signup OTP records (severely bloated!) |
| 35 | `termcondition` | InnoDB | utf8mb4_unicode_ci | 2 | 1 | 16 | `id` | 1 | **37** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | CMS Terms & Conditions page |
| 36 | `userlist` | InnoDB | latin1_swedish_ci | 11 | 2 | 16 | `id` | 1 | **72** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Legacy template user table |
| 37 | `user_interested` | InnoDB | utf8mb4_unicode_ci | 4 | 0 | 16 | `id` | 1 | **0** | — | Unused buyer interest table (0 rows) |
| 38 | `vendorlist` | InnoDB | latin1_swedish_ci | 15 | 1 | 16 | `id` | 1 | **39** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | Legacy classifieds vendor table |
