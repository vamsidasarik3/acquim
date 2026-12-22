# AcquiMerge — Database Structure & Relationships

- **Database Name:** `aqua`
- **Total Tables:** **38**
- **Enforced SQL Foreign Keys:** **0** *(all relationships are logical, enforced only in PHP application queries)*

## 1. Complete Table Inventory (Exact Live Row Counts & Code References)

| Table | Rows | Cols | PK | Code Refs | Category / Purpose |
|---|---:|---:|---|---:|---|
| `aboutus` | 1 | 3 | `id` | 18 | CMS About Us page (legacy) |
| `active_seller_plan` | 110 | 6 | `id` | 10 | Seller active plan assignments |
| `admin` | 1 | 8 | `id` | 22 | Admin panel user accounts (`md5` password) |
| `apply_broker` | 9 | 13 | `id` | 20 | Broker applications & accounts (`brokerpannel`) |
| `assets_closer` | 6 | 11 | `id` | 11 | Asset closure workflow records |
| `assign_ageeement` *(typo)* | 8 | 10 | `id` | 31 | Assigned/uploaded/counter-signed deal agreements |
| `aura_signup` | 28 | 6 | `id` | **0** | **Unused** legacy app table |
| `banner` | 1 | 3 | `id` | 17 | Legacy banner table |
| `broker_interest` | 22 | 7 | `id` | 1 | Broker interest on deals |
| `business` | 28 | 54 | `id` | 58 | Seller business profiles + uploaded doc filenames |
| `category` | 9 | 6 | `id` | 201 | Industry verticals (`IT Companies`, `Manufacturing`, etc.) |
| `changecontent` | 11 | 5 | `id` | 36 | CMS dropdown content (`tab_id`: 1=Regulatory, 2=Services, 3=About) |
| `ci_sessions` | 5,743 | 4 | `id` | **0** | **Unused** CI DB session table (`sess_driver='files'`) |
| `contactus` | 132 | 7 | `id` | 10 | Contact form inquiries |
| `customerlist` | 39 | 38 | `id` | 241 | Unified Seller & Buyer accounts (`type` = `'seller'`/`'buyer'`) |
| `customer_oauth` | 0 | 8 | `id` | 1 | Google & LinkedIn OAuth identities (`customer_id` logical FK) |
| `dealdrop` | 3 | 3 | `id` | 17 | Deal dropdown labels (`Acquisitions`, `Mergers`, `Equity Investers`) |
| `deals_interest` | 7 | 11 | `id` | 54 | Buyer inquiries / bids / deal assignments |
| `deal_payment` | 7 | 9 | `id` | 12 | Manual deal payment records & proof files |
| `doc_upload` | 8 | 9 | `id` | 10 | Seller KYC / financial documents |
| `employee` | 9 | 8 | `id` | 40 | Internal employee accounts (`employeepannel`) |
| `enquiry_details` | 7 | 8 | `id` | 4 | Legacy enquiry records |
| `financial_closer` | 8 | 10 | `id` | 9 | Financial closure records |
| `forgot_otp` | 3 | 8 | `id` | 6 | Forgot-password OTPs (`expires_at`, `attempts`, `last_sent_at`) |
| `frard_desclaimer` *(typo)* | 1 | 3 | `id` | 14 | CMS Fraud Disclaimer |
| `investor` | 2 | 11 | `id` | 16 | Dedicated investor accounts (`investerpanel`) |
| `myinvest` | 1 | 5 | `id` | 8 | Investor investments |
| `new_oppounity` *(typo)* | 6 | 17 | `id` | **0** | **Unused** duplicate/draft opportunity table |
| `opoounity_fees` *(typo)* | 0 | 8 | `id` | **0** | **Unused** fee table |
| `oppounity` *(typo)* | 23 | 68 | `id` | 122 | Core opportunity proposals (Acq=`1`, Merger=`2`, Invest=`3`) |
| `plan` | 3 | 8 | `id` | 24 | Seller subscription plans |
| `privacy` | 1 | 3 | `id` | 15 | CMS Privacy Policy |
| `subcategory` | 47 | 7 | `id` | 254 | Legacy subcategories |
| `temp_customer_signup` | **401,205** | 9 | `id` | 4 | **CRITICAL:** Bloated temporary OTP signup table |
| `termcondition` | 1 | 2 | `id` | 17 | CMS Terms & Conditions |
| `userlist` | 2 | 11 | `id` | 8 | Legacy template user table |
| `user_interested` | 0 | 4 | `id` | **0** | **Unused** table |
| `vendorlist` | 1 | 15 | `id` | 32 | Legacy classifieds vendor table |

## 2. Logical Entity Relationship Diagram

```mermaid
erDiagram
    customerlist ||--o{ customer_oauth : "id = customer_id"
    customerlist ||--o{ business : "id = user_id (seller)"
    customerlist ||--o{ oppounity : "id = user_id (seller)"
    customerlist ||--o{ doc_upload : "id = user_id"
    customerlist ||--o{ active_seller_plan : "id = user_id"
    plan ||--o{ active_seller_plan : "id = plan_id"
    category ||--o{ business : "id = category"
    category ||--o{ oppounity : "id = category"
    business ||--o{ oppounity : "id = business_id"
    oppounity ||--o{ deals_interest : "id = deal_id"
    customerlist ||--o{ deals_interest : "id = user_id (buyer) / seller_id"
    apply_broker ||--o{ broker_interest : "id = broker_id"
    oppounity ||--o{ broker_interest : "id = deal_id"
    employee ||--o{ oppounity : "id = employee_id"
    oppounity ||--o{ assign_ageeement : "id = deal_id"
    oppounity ||--o{ deal_payment : "id = deal_id"
    customerlist ||--o{ deal_payment : "id = buyer_id / seller_id"
    oppounity ||--o{ financial_closer : "id = deal_id"
    oppounity ||--o{ assets_closer : "id = deal_id"
    customerlist ||--o{ assets_closer : "id = buyer_id / seller_id"
```

## 3. Critical Schema Notes

1. **Naming Inconsistency (`buyer_id` vs `user_id`):**
   - `deals_interest` uses **`user_id`** for the buyer and `seller_id` for the seller.
   - `deal_payment` and `assets_closer` use **`buyer_id`** and `seller_id`.
2. **Opportunity Status Values (`oppounity.status`):**
   - `0` = Inactive (`10` rows)
   - `1` = Active (`6` rows)
   - `2` = Rejected (`1` row)
   - `3` = Completed (`0` rows)
   - `4` = Assigned (`5` rows)
   - `''` = Empty legacy status (`1` row)
3. **Opportunity Categories (`oppounity.oppounity_category`):**
   - `1` = Acquisition / Businesses for Sale
   - `2` = Merger Opportunities
   - `3` = Investment / Equity Opportunities
4. **Wide Denormalized Tables:** `business` has **54 columns** and `oppounity` has **68 columns**, duplicating nearly 30 document/company columns between both tables.
5. **No Database Integrity:** Zero foreign keys and inconsistent column types (`status` stored as string/int mix, dates stored as strings in some columns, `opportunity_offer_price` containing non-standard numeric strings).
