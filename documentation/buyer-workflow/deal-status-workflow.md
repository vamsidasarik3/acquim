# Deal Status Workflow

## Status Codes in `deals_interest.status`
| Code | Label (`interestedpost` tab) | Label (`dealstatus` tab) |
|---:|---|---|
| `0` | Inactive | *(Not shown — filtered out!)* |
| `1` | Active | Active |
| `2` | Rejected | *(Not shown — filtered out!)* |
| `3` | Complete | *(Not shown — filtered out!)* |
| `4` | Process | *(Not shown — filtered out!)* |

## How Buyers View Deal Progress
- **Tab:** `dealstatus` (`application/views/buyerpanel.php:414–453`).
- **Data source:** `$taxlist2` (`WHERE user_id = $subscriber_id AND status = '1' AND accept_status = '1'`).
- **Display:** Simple list item showing `Deal {deal_id}` + badge (`($getdata['status'] == 1) ? 'Active' : 'Inactive'`).

## Who Controls Status Changes
- **Buyers:** **Read-only** on `deals_interest.status` (cannot update deal status directly, though they *can* set `payment_status` in `deal_payment` and `closure_status` in `assets_closer`).
- **Admin:** Controls status via `/acquimer_admin/allbids`, `Welcome/changebidstatus`, `Welcome/statusupdatebids`, and `Welcome/change_status`.
- **Seller / Employee / Broker:** May interact via respective panels (`UNVERIFIED` full transition enforcement).

## Gaps & Limitations
- Because `$taxlist2` filters strictly on `status = '1'`, deals in `0` (Pending), `2` (Rejected), `3` (Complete), or `4` (In Process) **never appear** in the Buyer's `Deal Status` tab!
- No visual milestone stepper (Bid Submitted → Accepted → Agreement Signed → Payment Verified → Financial Closure → Asset Closure → Completed).
- No status-transition validation matrix (any integer can be saved) and **no notifications** triggered on status change.
