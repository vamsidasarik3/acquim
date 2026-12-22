# AcquiMerge — Current Database Overview

> **STRICTLY READ-ONLY AUDIT** — No tables, views, triggers, or records were modified in `aqua`.

## 1. Server & Database Metadata

| Property | Value |
|---|---|
| **Database Name** | `aqua` |
| **MySQL / MariaDB Version** | `10.4.32-MariaDB` |
| **Default Character Set** | `utf8mb4` |
| **Default Collation** | `utf8mb4_general_ci` |
| **Total Base Tables** | **38** |
| **Total Columns** | **426** |
| **Total Exact Rows** | **391,505** |
| **Total Storage Size** | **145.19 MB** (148,672.00 KB) |
| **Views** | **0** |
| **Stored Procedures / Functions** | **0** |
| **Triggers** | **0** |
| **Scheduled Events** | **0** |
| **Enforced Foreign Keys** | **0** |

## 2. Engine & Collation Breakdown

| Engine | Tables |
|---|---:|
| `InnoDB` | 38 |

| Collation | Tables |
|---|---:|
| `utf8mb4_unicode_ci` | 30 |
| `latin1_swedish_ci` | 8 |

## 3. Largest Tables by Row Count / Storage

| Table | Exact Rows | Data (KB) | Index (KB) | Total (KB) |
|---|---:|---:|---:|---:|
| `temp_customer_signup` | 385,215 | 146080 | 0 | 146080 |
| `ci_sessions` | 5,745 | 1552 | 272 | 1824 |
| `contactus` | 132 | 128 | 0 | 128 |
| `changecontent` | 11 | 64 | 0 | 64 |
| `customer_oauth` | 0 | 16 | 32 | 48 |
| `aboutus` | 1 | 16 | 0 | 16 |
| `active_seller_plan` | 110 | 16 | 0 | 16 |
| `admin` | 1 | 16 | 0 | 16 |
| `apply_broker` | 9 | 16 | 0 | 16 |
| `assets_closer` | 6 | 16 | 0 | 16 |
