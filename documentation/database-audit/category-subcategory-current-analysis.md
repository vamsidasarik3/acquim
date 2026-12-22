# AcquiMerge — Current Category & Subcategory Analysis

Verified directly from live `aqua` tables: `category`, `subcategory`, `dealdrop`, `business`, `oppounity`, `customerlist`.

## 1. `category` Table (9 rows)

| id | category_name | images | note | created_at | updated_at |
|---|---|---|---|---|---|
| 23 | IT Companies | ChatGPT_Image_Jun_20,_2026,_10_45_28_PM.png |  | 2026-06-28 20:51:52 | 0 |
| 24 | Manufacturing  | automobile.png |  | 2025-12-02 14:16:09 | 0 |
| 25 | Finance | circular-economy.png |  | 2025-09-23 16:26:19 | 0 |
| 26 | Real Estate | Real_Estate_Investments.png |  | 2025-09-23 16:14:00 | 0 |
| 27 | Engineering | civil-engineer.png |  | 2025-09-23 16:50:30 | 0 |
| 28 | Health Care | healthcare.png |  | 2025-09-23 16:26:39 | 0 |
| 29 | Biotech | thread.png |  | 2025-12-14 13:25:18 | 0 |
| 30 | Education | education.png |  | 2025-09-23 16:34:12 | 0 |
| 31 | Retail | imgi_37_1162499.png |  | 2025-12-14 13:31:01 | 0 |

*(Notice trailing spaces such as `'Manufacturing '` if present — requires client review before trimming/merging!)*

## 2. `subcategory` Table (47 rows)

| id | category_name | subcategory_name | image | note | created_at | updated_at |
|---|---|---|---|---|---|---|
| 1 | 1 | Restaurants & Food |  |  | 0 | 0 |
| 2 | 1 | Hotels & Resorts |  |  | 0 | 0 |
| 3 | 1 | Shopping |  |  | 0 | 0 |
| 4 | 1 | Health & Fitness |  |  | 0 | 0 |
| 5 | 1 | Education |  |  | 0 | 0 |
| 6 | 1 | Beauty & Personal Care |  |  | 0 | 0 |
| 7 | 1 | Home Services |  |  | 0 | 0 |
| 8 | 1 | Travel & Transport |  |  | 0 | 0 |
| 9 | 1 | Real Estate |  |  | 0 | 0 |
| 10 | 1 | Entertainment |  |  | 0 | 0 |
| 11 | 1 | Automobiles |  |  | 0 | 0 |
| 12 | 1 | Finance & Insurance |  |  | 0 | 0 |
| 13 | 1 | Legal Services |  |  | 0 | 0 |
| 14 | 1 | Events |  |  | 0 | 0 |
| 15 | 1 | Electronics & Appliances |  |  | 0 | 0 |
| 24 | 2 | Post your Job Opening(Individual) |  |  | 0 | 0 |
| 25 | 2 | Post your CV(Individual) |  |  | 0 | 0 |
| 27 | 3 | Ad by Dealer |  |  | 0 | 0 |
| 28 | 3 | Ad by Owner/Individual |  |  | 0 | 0 |
| 30 | 4 | I want to Sell |  |  | 0 | 0 |
| 31 | 4 | I want to Rent/Lease ( New/Old ) |  |  | 0 | 0 |
| 33 | 5 | Electronics & Computers |  |  | 0 | 0 |
| 34 | 5 | Business & Industrial |  |  | 0 | 0 |
| 35 | 5 | Home Appliances |  |  | 0 | 0 |
| 36 | 5 | Sports Equipment |  |  | 0 | 0 |
| 37 | 5 | Fashion & Accessories |  |  | 0 | 0 |
| 38 | 5 | Pet Supplies & Accessories |  |  | 0 | 0 |
| 39 | 5 | Musical Instruments |  |  | 0 | 0 |
| 40 | 5 | Toys & Games |  |  | 0 | 0 |
| 41 | 5 | Collectibles |  |  | 0 | 0 |
| 42 | 5 | Books |  |  | 0 | 0 |
| 43 | 5 | Furniture, Home & Garden |  |  | 0 | 0 |
| 44 | 5 | Mobile Phones & Tablets |  |  | 0 | 0 |
| 45 | 5 | Take for Free |  |  | 0 | 0 |
| 46 | 5 | Others |  |  | 0 | 0 |
| 47 | 5 | Furniture & Home Living |  |  | 0 | 0 |
| 48 | 5 | Gifts |  |  | 0 | 0 |
| 49 | 6 | Household Services & Repair |  |  | 0 | 0 |
| 50 | 6 | Wedding Services |  |  | 0 | 0 |
| 51 | 6 | Astrology |  |  | 0 | 0 |
| 52 | 6 | Education , Tution & Hobby Classes |  |  | 0 | 0 |
| 53 | 6 | Travel , Adventures & Tourism |  |  | 0 | 0 |
| 54 | 6 | Restaurants & Cafe |  |  | 0 | 0 |
| 55 | 6 | Health Services |  |  | 0 | 0 |
| 56 | 6 | Financial Services |  |  | 0 | 0 |
| 57 | 7 | Looking for a Bride |  |  | 0 | 0 |
| 58 | 7 | Looking for a Groom |  |  | 0 | 0 |

## 3. `dealdrop` Table (3 rows — Deal Types, NOT Industries)

| id | name | status |
|---|---|---|
| 1 | Acquisitions | 0 |
| 2 | Mergers | 0 |
| 3 | Equity Investers | 0 |

## 4. Category vs. Free-Text `industry` Distribution

### In `business`
| `category` | `industry` | Count |
|---|---|---:|
| `23` | `` | 10 |
| `23` | `private` | 5 |
| `24` | `private` | 3 |
| `26` | `private` | 2 |
| `25` | `private` | 2 |
| `23` | `Rocket Lanches` | 1 |
| `23` | `Health Care` | 1 |
| `26` | `Public` | 1 |
| `28` | `private` | 1 |
| `24` | `manufacturing` | 1 |
| `23` | `Real` | 1 |

### In `oppounity`
| `oppounity_category` | `category` | `industry` | Count |
|---|---|---|---:|
| `2` | `23` | `` | 4 |
| `1` | `23` | `` | 4 |
| `2` | `24` | `` | 4 |
| `1` | `28` | `` | 2 |
| `2` | `25` | `` | 2 |
| `1` | `27` | `` | 1 |
| `2` | `29` | `` | 1 |
| `3` | `24` | `` | 1 |
| `2` | `26` | `` | 1 |
| `2` | `28` | `` | 1 |
| `2` | `31` | `` | 1 |
| `2` | `30` | `` | 1 |

### In `customerlist`
| `type` | `company_category` | `industary` | Count |
|---|---|---|---:|
| `seller` | `` | `` | 12 |
| `buyer` | `` | `` | 7 |
| `seller` | `23` | `Pithampur` | 4 |
| `seller` | `test` | `` | 2 |
| `seller` | `23` | `Health Care` | 2 |
| `seller` | `23` | `Sector 1` | 1 |
| `seller` | `23` | `public` | 1 |
| `seller` | `31` | `Private` | 1 |
| `seller` | `29` | `Private` | 1 |
| `seller` | `24` | `it ` | 1 |
| `` | `26` | `Real Estate` | 1 |
| `seller` | `23` | `test` | 1 |
| `seller` | `25` | `Pithampur` | 1 |
| `seller` | `23` | `Technology` | 1 |
| `` | `` | `` | 1 |
| `seller` | `26` | `` | 1 |
| `buyer` | `23` | `public` | 1 |

## 5. Key Findings

1. **Multiple competing classification systems:** `category` (industry IDs), `subcategory` (legacy classifieds template), `dealdrop` (deal types), and free-text `industry`/`industary` columns.
2. **Inconsistent naming/values:** M&A verticals share `category` with legacy template `subcategory` records unrelated to M&A.
3. **No slugs, no `sort_order`, no soft-delete, no parent-child FK.**
4. **Not automatically merged** — client must review and approve final M&A category + subcategory taxonomy.
