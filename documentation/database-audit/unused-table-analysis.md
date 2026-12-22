# AcquiMerge — Unused & Low-Usage Table Analysis

Scanned across **all 5 CodeIgniter instances** (`application`, `acquimer_admin`, `employeepannel`, `brokerpannel`, `investerpanel`).

> **Safety Rule:** Zero code references does **NOT** guarantee safe deletion — verify external cron jobs, direct DB queries, and client backups before deprecating.

| Table | Exact Rows | Size (KB) | Code Refs | Instances | Sample Files | Classification | Recommendation |
|---|---:|---:|---:|---|---|---|---|
| `aura_signup` | 28 | 16 | **0** | — | `—` | **Unused (0 refs)** | **DEPRECATE** (after verify) |
| `broker_interest` | 22 | 16 | **3** | application, acquimer_admin | `application/controllers/Welcome.php (1); acquimer_admin/application/controllers/Welcome.php (2)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `ci_sessions` | 5,745 | 1824 | **5** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | `application/config/config.php (1); acquimer_admin/application/config/config.php (1); employeepannel/application/config/config.php (1)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `customer_oauth` | 0 | 48 | **2** | application | `application/controllers/Welcome.php (1); application/models/Customer_oauth_model.php (1)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `doc_upload` | 8 | 16 | **10** | application, acquimer_admin, employeepannel, brokerpannel | `application/controllers/Welcome.php (6); application/views/sellerpanel.php (1); acquimer_admin/application/controllers/Welcome.php (1)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `enquiry_details` | 7 | 16 | **4** | application | `application/controllers/Welcome.php (4)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `forgot_otp` | 3 | 16 | **6** | application | `application/controllers/Welcome.php (6)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `myinvest` | 1 | 16 | **8** | acquimer_admin, investerpanel | `acquimer_admin/application/controllers/Welcome.php (1); acquimer_admin/application/views/myinvestment.php (1); investerpanel/application/controllers/Welcome.php (4)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `new_oppounity` | 6 | 16 | **0** | — | `—` | **Unused (0 refs)** | **DEPRECATE** (after verify) |
| `opoounity_fees` | 0 | 16 | **0** | — | `—` | **Unused (0 refs)** | **DEPRECATE** (after verify) |
| `subcategory` | 47 | 16 | **275** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | `application/controllers/Welcome.php (192); application/models/Products.php (1); application/views/header.php (13)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `temp_customer_signup` | 385,215 | 146080 | **4** | application | `application/controllers/Welcome.php (4)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `userlist` | 2 | 16 | **72** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | `application/controllers/Welcome.php (3); application/config/routes.php (2); acquimer_admin/application/controllers/Welcome.php (3)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
| `user_interested` | 0 | 16 | **0** | — | `—` | **Unused (0 refs)** | **DEPRECATE** (after verify) |
| `vendorlist` | 1 | 16 | **39** | application, acquimer_admin, employeepannel, brokerpannel, investerpanel | `application/controllers/Welcome.php (7); application/config/routes.php (2); acquimer_admin/application/controllers/Welcome.php (5)` | Low / Legacy | INVESTIGATE / RESTRUCTURE |
