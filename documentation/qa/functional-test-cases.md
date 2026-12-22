# AcquiMerge — Functional Test Cases

Test plan covering authentication, role security, public discovery, Seller Panel, Buyer Panel, Admin Panel, closing workflows, and responsive UX. Execution outcomes are recorded in `functional-test-results.md`.

| Test ID | Role | Area | Precondition | Action | Expected Result | Safety |
|---|---|---|---|---|---|---|
| TC-01 | Guest | Homepage | Server running | Open `/` at `1440×900` | HTTP 200, all images load, zero console errors | Safe |
| TC-02 | Guest | Public Listing | Active proposals exist | Open `/Welcome/pagelisting/1` | HTTP 200, cards load, zero broken images | Safe |
| TC-03 | Guest | Proposal Detail | Proposal `170` exists | Open `/Welcome/viewlisting/170` | HTTP 200, bid form renders, zero JS errors | Safe |
| TC-04 | Guest | Registration Form | None | Open `/signup` | HTTP 200, required fields & Buyer/Seller selector | Safe |
| TC-05 | Guest | Forgot Password | None | Open `/forgotpassword` | HTTP 200, email input & Send Reset OTP button | Safe |
| TC-06 | Guest | Favorites | None | Open `/favorites` | HTTP 200, `localStorage` saved list view | Safe |
| TC-07 | Guest | Auth Negative Test | None | Submit invalid creds on `/login` | Stays on `/login`, shows clear error message | Safe |
| TC-08 | Guest | Unauth Panel Guard | Logged out | Visit `/sellerpanel` & `/buyerpanel` | Redirects to `/login` | Safe |
| TC-09 | Buyer | Valid Login | Active buyer `id=17` | Login on `/login` | Redirects to buyer dashboard (or home) with session | Safe (already bcrypt) |
| TC-10 | Buyer | Buyer Panel & Tabs | Logged in as Buyer | Visit `/buyerpanel`, switch all tabs | All tabs switch, zero JS errors, accurate counts | Safe |
| TC-11 | Buyer | Role Isolation | Logged in as Buyer | Visit `/sellerpanel` | Blocked / redirected away from Seller Panel | Safe (Read-only) |
| TC-12 | Buyer | Standalone Inquiries | Logged in as Buyer | Visit `/interested` | Shows buyer's `deals_interest` rows | Safe |
| TC-13 | Buyer | Payment Form Load | Logged in as Buyer | Visit `/Welcome/payment/125` | Loads labeled form for deal `125` | Safe (no submit) |
| TC-14 | Buyer | Asset Closure Load | Logged in as Buyer | Visit `/Welcome/buyerassetscloser/125` | Loads form with status & comment | Safe (no submit) |
| TC-15 | Seller | Seller Panel Tabs | Session on `/sellerpanel` | Inspect all tabs & forms | All tabs open cleanly, unique IDs, zero JS errors | Safe |
| TC-16 | Seller | Financial Closure Load | Session | Visit `/Welcome/financialclosureedit/125` | Loads properly titled & labeled form | Safe (no submit) |
| TC-17 | Admin | Valid Login | `admin@demo.com` | Login at `/acquimer_admin/` | Redirects to `/acquimer_admin/dashboard` | Safe |
| TC-18 | Admin | Lifecycle Admin Pages | Logged in as Admin | Load all 11 lifecycle pages | HTTP 200, zero 404 assets, proper titles & rows | Safe |
| TC-19 | Buyer | Profile Edit Submit | Test account | Submit profile changes | Saves securely without password overwrite | **BLOCKED** (avoids DB write) |
| TC-20 | Seller | Business Create | Test seller | Submit 5-step business wizard | Inserts into `business` with uploaded docs | **BLOCKED** (avoids DB write) |
| TC-21 | Seller | KYC Doc Upload | Test seller | Upload PDF to `/Welcome/document` | Saves to typed column for Admin review | **BLOCKED** (avoids DB write) |
| TC-22 | Seller | Proposal Create | Seller with plan | Submit `/saveoppounity` | Creates proposal in `oppounity` | **BLOCKED** (avoids DB write) |
| TC-23 | Buyer | Bid Submission | Active buyer | Submit `/Welcome/buyerdealpost` | Inserts numeric validated bid | **BLOCKED** (avoids DB write) |
| TC-24 | Seller | Bid Accept / Reject | Seller owning bid | Click Accept / Reject | Updates single bid & notifies buyer | **BLOCKED** (avoids DB write) |
| TC-25 | Admin | Agreement Upload | Accepted deal | Upload agreement PDF | Assigns to exact `buyer_id` with `status=1` | **BLOCKED** (avoids DB write) |
| TC-26 | Seller/Buyer | Agreement Counter-Sign | Assigned agreement | Upload signed PDFs | Saves per `(deal_id, buyer_id)` | **BLOCKED** (avoids DB write) |
| TC-27 | Buyer/Admin | Payment Submission | Sandbox gateway | Pay via approved gateway | Verified transaction & receipt | **BLOCKED** (no gateway; avoids DB write) |
| TC-28 | Seller/Buyer | Financial & Asset Closure | Paid deal | Complete closing forms | Updates record, dual sign-off, closes deal | **BLOCKED** (avoids DB write) |
| TC-29 | Buyer/Seller | Notifications | Lifecycle event | Trigger bid/deal/payment | In-app alert & email delivered | **FAIL** (feature missing — verified in code/DOM) |
