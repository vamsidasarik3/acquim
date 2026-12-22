# AcquiMerge — Form Field Inventory (Captured Live via Playwright DOM)

All forms below were extracted directly from the live rendered DOM using Playwright `page.evaluate()`.

---

## 1. Homepage Opportunity Search (`#proposalForm`)
- **Action / Method:** `GET http://custom.local:8084/welcome/filterpage1`
- **Buttons:** `All Opportunities`, `Acquisition`, `Merger`, `Investment` (tabs), `Search` (submit)

| Label | `name` | Type | Required | Options / Default |
|---|---|---|---|---|
| *(hidden)* | `deal_type` | `hidden` | No | `""` |
| Keyword, business or industry | `search` | `text` | No | `""` |
| Location (Any) | `location` | `text` | No | `""` |
| Industry (Any) | `categories[]` | `select` | No | 10 options (`IT Companies`, `Manufacturing`, `Finance`, `Real Estate`, `Engineering`, `Health Care`, `Biotech`, `Education`, `Retail`, Any) |

---

## 2. Authentication Forms

### Login (`/login`)
- **Action / Method:** `POST` (self), `enctype="multipart/form-data"`
- **Submit:** `Log In`
- **Observed Invalid Error:** `Invalid credentials. Account not found.`

| Label | `name` | Type | Required |
|---|---|---|---|
| Email Address or User ID | `user_id` | `text` | Yes |
| Password | `password` | `password` | Yes |

### Register / Signup (`/signup`)
- **Action / Method:** `POST` (self), `enctype="multipart/form-data"`
- **Submit:** `Create Account`

| Label | `name` | Type | Required | Options |
|---|---|---|---|---|
| Full Name | `full_name` | `text` | Yes | — |
| Email Address | `email` | `email` | Yes | — |
| Mobile Number | `mobile_no` | `number` | Yes | — |
| Preferred User ID | `user_id` | `text` | Yes | — |
| Password | `password` | `password` | Yes | — |
| Confirm Password | `c_password` | `password` | Yes | — |
| Select Account Type | `type` | `select` | Yes | `buyer` (Buyer / Investor), `seller` (Seller) |
| *(hidden)* | `id` | `hidden` | No | `""` |

### Forgot Password (`/forgotpassword`)
- **Action / Method:** `POST` (self) | **Submit:** `Send Reset OTP`
- **Fields:** `email` (`email`, required), `id` (`hidden`)

### Admin Login (`/acquimer_admin/`)
- **Action / Method:** `POST` (self)
- **Fields:** `email` (`text`, required, placeholder `Enter your email`), `password` (`password`, required, placeholder `Enter password`)

---

## 3. Bid Submission (`/Welcome/viewlisting/170`)
- **Action / Method:** `POST http://custom.local:8084/Welcome/buyerdealpost`
- **Buttons:** `Submit Bid` (submit), `Cancel` (button)

| Field / Label | `name` | Type | Required | Default Value (Live) |
|---|---|---|---|---|
| *(hidden)* | `deal_id` | `hidden` | Yes | `170` |
| *(hidden)* | `employee_id` | `hidden` | Yes | `5` |
| *(hidden)* | `seller_id` | `hidden` | Yes | `31` |
| Bid Amount | `comment` | `number` | Yes | `""` |

*(No currency selector, NDA checkbox, or validation bounds like `min="1"`.)*

---

## 4. Buyer Panel Profile (`/buyerpanel` → `editprofile`)
- **Action / Method:** `POST http://custom.local:8084/Welcome/buyerprofile`, `multipart/form-data`
- **Submit:** `Update Profile`

| Label | `name` | Type | Required | Readonly | Notes |
|---|---|---|---|---|---|
| *(hidden)* | `email` | `hidden` | No | No | Trusted as SQL `WHERE` key! |
| Name | `first_name` | `text` | No | No | Pre-filled |
| Phone No. | `mobile_no` | `number` | No | No | Pre-filled |
| Email ID | *(none)* | `email` | No | Yes | Display-only |
| Address | `address` | `text` | No | No | — |
| Enter state | `state` | `text` | No | No | — |
| Enter city | `city` | `text` | No | No | — |
| Enter zip code | `zipcode` | `text` | No | No | — |
| *(password)* | `password` | `password` | No | Yes | **Security bug:** sends `password` on submit |
| Profile Picture | `profile_image` | `file` | No | No | No `accept=` restriction |

### Buyer Agreement Upload (`buyerpanel` → `agree`)
- **Anomaly:** `<form action="http://custom.local:8084//Welcome/assignbuyeragreement" method="POST" enctype="multipart/form-data">` rendered **0 inputs & 0 buttons inside the `<form>` tag** (double slash in action URL + malformed HTML table/form nesting).

---

## 5. Seller Panel Forms (`/sellerpanel`)

### Seller Profile (`editprofile` — 22 fields, 0 required)
- **Action:** `POST http://custom.local:8084/Welcome/editprofile` (`multipart/form-data`)
- **Submit:** `Update Profile`
- **Fields:** `email` (hidden), `first_name`, email (no name), `password` (password), `profile_image` (file), **`company_name` (×2 duplicate inputs!)**, `company_type`, `industary`, `company_category` (select, 9 options), `founded_date` (date), `no_employees` (number), `leger_structure`, `company_register_no`, `country`, `address`, `state`, `city`, `company_address`, `company_email` (email), `company_website` (url), `company_logo` (file).

### Seller Documents (`documents` — 2 fields, 2 required)
- **Action:** `POST http://custom.local:8084/Welcome/document` (`multipart/form-data`) | **Submit:** `Submit`
- `document_type` (`select`, required, 14 options: PAN, Aadhaar, Voter ID, DL, Passport, Ration Card, Birth Cert, GST, MSME, Udyog Aadhaar, Incorporation, TAN, Other)
- `pan_card` (`file`, required) — **ALL document types submit into `pan_card`!**

### Seller Business Registration (`postdeal` — 5-step wizard, 32 fields, 0 required, 21 file uploads)
- **Action:** `POST http://custom.local:8084/Welcome/sellerpanel` (`multipart/form-data`)
- **Buttons:** `← Back`, `Next →`, `Complete ✓`
- **Step 1 (Info):** `new_status` (checkbox), `company_name`, `type`, `industry`, `country`, `headquater`, `leger_structure`, `cin`, `no_of_employee` *(DB col singular; controller reads `no_of_employees` plural!)*, `category` (select, 9 opts).
- **Steps 2–5 (Files + info):** `article_of_incorporation`, `shareholder_agree`, `ip_registration` *(label: Financial Document)*, `litigation_history` *(label: Product and Service Info)*, `regularity_filings` *(label: Customer and Market Data)*, `additional_info`, `audited_finance`, `p&l_document`, `balance_sheet`, `tax_return`, `bank_statement`, `financial_projection`, `auditor_report`, `market_analysis`, `customer_contract`, `sales_data_crm`, `compititive_podition`, `org_chart` *(label: Vendor List)*, `facility_info` *(label: Asset Details)*, `it_intrastructure` *(label: Infrastructure)*, `vendor_constract`, `industry_data`.

### Seller Plan Selection (`assignedplan` — 3 forms)
- **Action:** `POST http://custom.local:8084/Welcome/planpost` | **Submit:** `Pay & Activate Plan`
- **Fields:** Only `plan_id` (`hidden`). **Zero payment fields or gateway checkout.**

### Seller Proposal Creation (`postoppo` — 24 fields, 11 required)
- **Action:** `POST http://custom.local:8084/Welcome/saveoppounity` (`multipart/form-data`) | **Submit:** `Submit`
- **Fields:** `opportunity_title`* (text), `opportunity_offer_price`* (number), **`opportunity_currency` (×2: select + text duplicate!)**, `no_of_employee` (number), `category` (select, 9 opts), `business_id`* (select), `oppounity_category` (select, 3 opts), `offer_start_date`* (date), `offer_end_date` (date), `brokers_allowed`* (select, 3 opts), `commission_type` (radio ×2), `commission_percentage` (number), `no_of_broker` (number), `deal_manager_name`* (text), `country_code`* (select, 5 opts), `deal_manager_phone`* (tel), `deal_manager_email`* (email), `location`* (text), `perposal_doc[]` (file), `image[]` (file), `opportunity_description`* (textarea), `id` (hidden).

---

## 6. Standalone Transaction Forms

### Deal Payment (`/Welcome/payment/125` — `POST`)
- `deal_id` (text, pre-filled `125`), `payment_amount` (number), `payment_status` (select: `1:Partial | 2:Completed | 3:Failed`), `payment_proof[]` (file), `payment_date` (date), `id` (hidden `26`). **Submit:** `Update Payment` *(Note: controller always INSERTs!)*. **Zero visible `<label>` tags!**

### Buyer Asset Closure (`/Welcome/buyerassetscloser/125` — `POST`)
- `closure_status` (select: `0:Pending | 1:In-Progress | 2:Completed | 3:Cancelled`), `buyer_comment` (textarea, pre-filled `"assets Provide"`), `id` (hidden `11`). **Submit:** `Save Changes`.

### Financial Closure Edit (`/Welcome/financialclosureedit/125` — `POST`)
- `deal_id` (text `125`), `transation_value` (number — *label wrongly reads `Deal ID`!*), `payment_status` (select `1:Pending | 2:Completed | 3:Rejected` — *label wrongly reads `Deal ID`!*), `agreement_file` (file), `closer_date` (date — *label wrongly reads `Closure File`!*), `comment` (textarea), `id` (hidden `27`). **Submit:** `Save Changes`. *(Note: controller always INSERTs!)*.
