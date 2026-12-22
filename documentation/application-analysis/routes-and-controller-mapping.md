# AcquiMerge — Routes & Controller Mapping

Every route in all 5 instances maps to a single controller: `Welcome`.

## 1. Frontend Key Routes (`application/config/routes.php` → `application/controllers/Welcome.php`)

| Route | Target Method | Auth Check | Purpose |
|---|---|---|---|
| `/`, `/index` | `Welcome::index()` | None | Homepage V2 |
| `/login` | `Welcome::login()` | None | Customer login (email/user_id + password) |
| `/signup` | `Welcome::signup()` | None | Registration → `temp_customer_signup` + OTP |
| `/verifyotp` | `Welcome::verifyotp()` | None | Email OTP verification |
| `/forgotpassword` | `Welcome::forgotpassword()` | None | Forgot password OTP request |
| `/enterotp` | `Welcome::enterotp()` | None | Verify password-reset OTP |
| `/changepassword` | `Welcome::changepassword()` | Reset session | Save new bcrypt password |
| `/Welcome/google_login`, `google_callback` | `Welcome::google_*()` | None | Google OIDC login/signup |
| `/Welcome/linkedin_login`, `linkedin_callback` | `Welcome::linkedin_*()` | None | LinkedIn OIDC login/signup |
| `/Welcome/pagelisting/{1,2,3}` | `Welcome::pagelisting()` | None | Opportunities by type (Acq/Merger/Invest) |
| `/Welcome/listingpage/{id}` | `Welcome::listingpage()` | None | Opportunities by industry vertical |
| `/welcome/filterpage`, `filterpage1` | `Welcome::filterpage*()` | None | Multi-criteria search & filter |
| `/Welcome/viewlisting/{id}` | `Welcome::viewlisting()` | None | Opportunity details + interest trigger |
| `/favorites` | `Welcome::favorites()` | None | Browser `localStorage` saved deals |
| `/sellerpanel` | `Welcome::sellerpanel()` | `USER_SESSION` | Seller Portal dashboard |
| `/buyerpanel` | `Welcome::buyerpanel()` | `USER_SESSION` | Buyer Portal dashboard |
| `/interested` | `Welcome::interested()` | `USER_SESSION` | Buyer submitted inquiries |
| `/Welcome/editbusiness/{id}` | `Welcome::editbusiness()` | `USER_SESSION` | Edit Seller business profile |
| `/Welcome/editoppounity/{id}` | `Welcome::editoppounity()` | `USER_SESSION` | Edit Seller opportunity proposal |
| `/Welcome/saveoppounity` | `Welcome::saveoppounity()` | `USER_SESSION` | Create/update proposal |
| `/Welcome/deleteoppounity/{id}` | `Welcome::deleteoppounity()` | **MISSING** | Delete proposal |
| `/Welcome/deleteinterest/{id}` | `Welcome::deleteinterest()` | **MISSING** | Delete buyer inquiry |
| `/Welcome/view_document` | `Welcome::view_document()` | `USER_SESSION` | View uploaded documents |
| `/Welcome/download_docs/{id}` | `Welcome::download_docs()` | **MISSING** | Download document file |
| `/Welcome/payment/{id}` | `Welcome::payment()` | `USER_SESSION` | Buyer payment proof update |
| `/Welcome/financialclosureedit/{id}` | `Welcome::financialclosureedit()` | `USER_SESSION` | Seller financial closure edit |
| `/Welcome/buyerassetscloser/{id}` | `Welcome::buyerassetscloser()` | `USER_SESSION` | Buyer asset closure edit |
| `/Welcome/assignbuyeragreement/{id}` | `Welcome::assignbuyeragreement()` | `USER_SESSION` | Buyer agreement action |
| `/Welcome/assignselleragreement/{id}` | `Welcome::assignselleragreement()` | `USER_SESSION` | Seller agreement action |
| `/Welcome/assignagreement` | `Welcome::assignagreement()` | **`ADMIN_SESSION`** | Misplaced admin check in frontend controller |
| `/services`, `/maadvisory`, `/businessvaluation`, `/growthstrategy`, `/investorrelations`, `/dealstructuring`, `/postmerger` | `Welcome::*()` | Mixed | Service pages |
| `/brokerage`, `/investor` | `Welcome::*()` | `USER_SESSION` | Brokerage & Stressed Assets pages |
| `/Welcome/aboutus/{id}`, `/Welcome/privacy/{id}`, `/faq`, `/contactus` | `Welcome::*()` | Mixed | Corporate, legal, FAQ, contact |
| `/create_password`, `/employee_password` | `Welcome::*()` | **MISSING** | Broker/employee password setup |

## 2. Broken Routes Detected (Total: **50** Across 5 Instances)

### Frontend (`21` broken)
`pageindex`, `email`, `bulkemail`, `case`, `categorylist`, `createcategory`, `subcategorylist`, `vendoradslist`, `searchproduct`, `electronicdetail`, `rentproperty`, `communitypostform`, `businesspostform`, `chat`, `Support`, `myjobapplication`, `myjobprofile`, `matrimonialpostform`, `CategoryBusinessDirectory`, `leadership` (listed twice!).

### Admin Panel (`13` broken)
`login`, `createproduct`, `email`, `bulkemail`, `createbanner`, `case`, `createcase`, `subsubcategorylist`, `incompliancedeals`, `pendingdeal`, `progressdeal`, `inactive`, `oppounityedit`.

### Broker Panel (`5` broken)
`login`, `email`, `bulkemail`, `case`, `subsubcategorylist`.

### Employee Panel (`5` broken)
`login`, `email`, `bulkemail`, `case`, `subsubcategorylist`.

### Investor Panel (`6` broken)
`login`, `userlist`, `email`, `bulkemail`, `case`, `subsubcategorylist`.

## 3. Duplicate Route Entries (Total: **20**)

- **Frontend (7):** `maincategory`, `maincategorylist`, `checklist`, `login`, `postadd`, `categorymatrimonial`, `leadership`.
- **Admin (5):** `maincategory`, `maincategorylist`, `frauddisclaim`, `activate_user`, `contentlist`.
- **Broker (3):** `maincategory`, `maincategorylist`, `checklist`.
- **Employee (3):** `maincategory`, `maincategorylist`, `checklist`.
- **Investor (2):** `maincategory`, `maincategorylist`.

## 4. Admin Panel Active Key Routes (`acquimer_admin/application/config/routes.php`)

- `/dashboard`, `/alluserlist`, `/allopportunities` (plus backward-compatible aliases `/activeopportunitie`, `/inactiveopportunitie`, `/rejectedopportunitie`, `/completedopportunitie`, `/assingopportunitie`)
- `/businesslist`, `/allemployee`, `/activeemployee`, `/inactiveemployee`, `/brokerlist`, `/opportunitefee`, `/subscriberlist`, `/investorlist`, `/userinvestment`, `/categorylist`, `/contentlist`, `/dealsdroplist`
- `/alldeals`, `/assignagreement`, `/dealpayment`, `/finacialcloser`, `/assetscloser`, `/completedeal`, `/document`, `/inquiry`, `/allbids`, `/openbids`, `/assingbids`, `/rejectedbids`
- `/Welcome/editprofile/{id}`, `/Welcome/changepassword/{id}`, `/Welcome/logout`
