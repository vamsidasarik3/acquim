# AcquiMerge — Status Transition Matrix

Complete map of every status column across the transaction lifecycle, actual values found in source code and live `aqua` database, who can modify each status, and transition enforcement.

> **Universal Finding:** **Zero state-machine validation exists anywhere in the codebase.** Any controller accepting a status integer writes it directly to MySQL, allowing arbitrary jumps, rollbacks, and inconsistent cross-table states.

---

## 1. Account & Verification (`customerlist`)

| Column | Values | Meaning | Who Can Change | Endpoint | Guarded? |
|---|---|---|---|---|:---:|
| `verify_otp` | `0`, `1` | `0`=Unverified, `1`=OTP Verified | System (on valid OTP) | `Welcome::verifyotp()` | Yes (OTP) |
| `status` | `0`, `1` | `0`=Inactive / Pending Approval, `1`=Active | Admin | `acquimer_admin/Welcome::change_status()`, `activate_user()`, `user_save()` | Partial (`_require_admin` only on newer endpoints) |

---

## 2. Proposal (`oppounity`)

| Column | Values | Meaning (Confirmed Live Counts) | Who Can Change | Endpoint |
|---|---|---|---|---|
| `payment` | `''`, `'1'` | `''`=Unpaid (2 rows), `'1'`=Paid/Plan-linked (21 rows) | Seller (`planpost()` / `saveoppounity()`), Admin (`opportunity_save()`) | Auto-set to `1` on save — no payment gateway! |
| `status` | `'0'`, `'1'`, `'2'`, `'3'`, `'4'`, `''` | `0`=Inactive (10), `1`=Active (6), `2`=Rejected (1), `3`=Completed (**0**), `4`=Assigned (5), `''`=Legacy empty (1) | Admin, Employee, Broker | `acquimer_admin/Welcome::opportunity_save()`, `statusupdateoppounity()`, `change_status()`; `employeepannel` & `brokerpannel` `statusupdateoppounity()` |
| `new_status` | `0` | Unused/default | Default only | — |

**Public Visibility Rule:** `payment = 1 AND status IN ('1', '4')`.

---

## 3. Bid & Virtual Deal (`deals_interest`)

`deals_interest` carries **two independent status columns** that are **not synchronized** with each other:

| Column | Values | Meaning | Who Can Change | Endpoint | Scope Bug? |
|---|---|---|---|---|---|
| `status` | `0`, `1`, `2`, `3`, `4` | `0`=Inactive/Pending, `1`=Active, `2`=Rejected, `3`=Complete, `4`=Process | Admin, Employee | `acquimer_admin/Welcome::changebidstatus()`, `statusupdatebids()`; `employeepannel/Welcome::changebidstatus()`, `statusupdatebids()` | **YES:** Admin `changebidstatus()` updates `WHERE deal_id = ...` instead of `id`! |
| `accept_status` | `0`, `1`, `2` | `0`=Pending, `1`=Accepted, `2`=Rejected | Seller (no auth!) | `Welcome::acceptstatus()` | No session/ownership check; `Welcome::update_status()` is broken (missing model method) |

**Allowed Transitions Observed:** None restricted — arbitrary `0 ↔ 1 ↔ 2 ↔ 3 ↔ 4` possible.
**Live Inconsistency Examples:** `id=64` has `status=1 (Active)` & `accept_status=2 (Rejected)`; `id=56, 66` have `status=3 (Complete)` while their parent `oppounity` rows are **not** `status=3`.

---

## 4. Agreement (`assign_ageeement`)

| Column | Values | Meaning | Who Can Change | Endpoint | Issue |
|---|---|---|---|---|---|
| `status` | `0`, `1` | `0`=Draft/Hidden, `1`=Assigned & visible to Buyer | Admin | `acquimer_admin/Welcome::assignagreement()` / `change_status` | Insert defaults to `0`; Buyer view requires `1` |
| `buyer_status` | `0`, `1` | `0`=Not Signed, `1`=Buyer Uploaded Signed Copy | Buyer (no auth!) | `Welcome::assignbuyeragreement()` | Updates by `deal_id` only; no Reject/Revision status |
| `seller_status` | `0`, `1` | `0`=Not Counter-Signed, `1`=Seller Counter-Signed | Seller (no auth!) | `Welcome::assignselleragreement()` | Updates by `deal_id` only; no Reject/Revision status |

---

## 5. Deal Payment (`deal_payment`)

| Column | Values | Meaning | Who Can Change | Endpoint | Issue |
|---|---|---|---|---|---|
| `payment_status` | `1`, `2`, `3` | `1`=Partial, `2`=Completed, `3`=Failed *(UI options)* | **Buyer** (self-selected!) | `Welcome::payment()` | Unverified buyer claim; no auth check |
| `status` | `0`, `1` | `0`=Pending Verification, `1`=Admin Verified/Approved | Admin | `acquimer_admin/Welcome::changepaymentstatus()` | **No auth check** inside `changepaymentstatus()`; no `Rejected` (`2`) status documented |

---

## 6. Financial Closure (`financial_closer`)

| Column | Values | Meaning | Who Can Change | Endpoint | Issue |
|---|---|---|---|---|---|
| `payment_status` | `1`, `2` | `1`=Partial, `2`=Completed | **Seller** (no auth!) | `Welcome::finanicalcloser()`, `financialclosureedit()` | `financialclosureedit()` always INSERTs new rows; **no Admin approval/status column exists!** |

---

## 7. Asset Closure (`assets_closer`)

| Column | Values | Meaning | Who Can Change | Endpoint | Issue |
|---|---|---|---|---|---|
| `closure_status` | `0`, `1`, `2`, `3` | `0`=Pending, `1`=In-Progress, `2`=Completed, `3`=Cancelled | **Buyer** (unilaterally, no auth!) | `Welcome::buyerassetscloser()` | Updates by `deal_id` only; no Seller confirmation or Admin sign-off; does not auto-complete `deals_interest` or `oppounity` |

---

## 8. Cross-Entity Allowed Transition Summary

| Entity | Intended Progression | Actually Enforced? | Cascades to Next/Parent Entity? |
|---|---|:---:|:---:|
| Proposal (`oppounity`) | `0 → 1 → 4 → 3` (or `2` Rejected) | No | No |
| Bid (`deals_interest`) | `0 → 1/2 → 3` (and `accept_status: 0 → 1/2`) | No | No (doesn't close rival bids or `oppounity`) |
| Deal | *Virtual (`deals_interest` row)* | No | No |
| Agreement (`assign_ageeement`) | `status=1 → buyer_status=1 → seller_status=1` | No | No (doesn't unlock payment) |
| Payment (`deal_payment`) | `status=0 → 1` (with `payment_status: 1 → 2`) | No | No (doesn't update `financial_closer`) |
| Financial Closure | `payment_status: 1 → 2` | No | No (doesn't unlock `assets_closer`) |
| Asset Closure | `closure_status: 0 → 1 → 2` (or `3`) | No | No (doesn't set `deals_interest.status=3`) |
