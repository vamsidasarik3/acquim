# Buyer Bidding Workflow

## Entity Relationship
`customerlist (buyer)` → `deals_interest.user_id` → `oppounity (id = deal_id)` ← `deals_interest.seller_id` (`customerlist`)

One buyer interest / bid row represents both the "Interested Post" and the "Bid".

## Submission Flow
- **Origin:** Form/modal on `application/views/viewlisting.php`.
- **Handler:** `POST Welcome/buyerdealpost()` (L2891–L2931).
- **Supports:** Both standard form POST (redirects to `/buyerpanel` with flashdata `show_tab = 'interestedpost'`) and AJAX (`{"success": true, "message": "Bid submitted successfully."}`).
- **Fields inserted into `deals_interest`:**
  - `user_id` = `$subscriber_id` (buyer)
  - `deal_id` = POST `deal_id`
  - `seller_id` = POST `seller_id`
  - `employee_id` = POST `employee_id` (or `broker_id` if empty — **note: `employee_id` is assigned unconditionally first**)
  - `comment` = POST `comment` *(used as the **bid amount** string!)*
  - `created_date` = `date('Y-m-d')`
  - `status` = `0` (Inactive/Pending)
  - `accept_status` = DB default (`0`)

## Status & Acceptance
- `deals_interest.status`: `0=Inactive`, `1=Active`, `2=Rejected`, `3=Complete`, `4=Process`.
- `deals_interest.accept_status`: `0=Pending`, `1=Accepted`.
- Controlled via Admin (`/acquimer_admin/allbids`, `openbids`, `assingbids`, `rejectedbids`, `Welcome/changebidstatus`, `Welcome/statusupdatebids`) and Seller Panel (`leads` tab).

## Gaps & Limitations
- **No `USER_SESSION` auth guard** in `Welcome::buyerdealpost()`.
- **No numeric `bid_amount` or `currency` column** — amount is stored as raw text in `comment` and hardcoded as `RS/-` on display.
- **No validation** (empty/negative bids, duplicate bids by same buyer on same deal, or checking deal exists/active).
- **No bid edit / counter-offer / negotiation workflow** implemented.
- **Cancellation:** Only via unauthenticated `Welcome/deleteinterest/{id}` from `/interested` (the delete button inside `buyerpanel.php` is dead).
