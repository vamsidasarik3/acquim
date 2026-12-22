# Assigned Agreement Workflow

## Database Table: `assign_ageeement` *(typo in original schema)*
Columns: `id`, `deal_id`, `seller_id`, `buyer_id`, `document` (admin/master PDF), `buyer_assign` (buyer signed file), `status`, `buyer_status`, `seller_assign` (seller counter-signed file), `seller_status`.

## Step-by-Step Flow
1. **Admin Assigns Agreement:** Admin uploads master `document` via `/acquimer_admin/assignagreement` (`status = 1`).
2. **Buyer Views Assigned Agreement:** `/buyerpanel` (`agree` tab, L554–L645) displays `$taxlist5` (`WHERE buyer_id = $subscriber_id AND status = 1`).
3. **Buyer Downloads & Uploads Signed Copy:** Form posts multipart upload (`buyer_assign`) to `POST Welcome/assignbuyeragreement` (L856–L914).
   - Saves uploaded file to `upload/channels/` via `uploadchannelfile('buyer_assign')`.
   - Sets `buyer_status = 1`, `buyer_id = $subscriber_id`, `seller_id = POST seller_id`.
   - Checks existing row with `['deal_id' => $deal_id]` → **updates by `deal_id` if present**, else inserts.
   - Redirects to `base_url('buyerpanel')`.
4. **Seller Counter-Signs:** Seller uploads `seller_assign` via `Welcome::assignselleragreement()` (`seller_status = 1`).
5. **Counter-Signed View for Buyer:** `$taxlist6` (`WHERE buyer_id = $subscriber_id AND seller_status = 1`).

## Status Flags
- `status`: `1` = Assigned by Admin.
- `buyer_status`: `1` = Buyer signed & uploaded.
- `seller_status`: `1` = Seller counter-signed & uploaded.
- **No `rejected` / `revision_requested` status or resubmission note column exists.**

## Issues & Security Gaps
- **Missing `USER_SESSION` check** in `Welcome::assignbuyeragreement()`.
- **Multi-buyer collision bug:** Queries & updates by `deal_id` only instead of `['deal_id' => $deal_id, 'buyer_id' => $subscriber_id]`.
- **No server-side file type/size enforcement** beyond generic `uploadchannelfile()`.
- **Dead JS in `buyerpanel.php:1073`:** Contains leftover mock array `const agreements = [...] // Dummy agreements`.
- **Misplaced frontend method:** `Welcome::assignagreement()` (L803) inside frontend controller checks `ADMIN_SESSION`.
