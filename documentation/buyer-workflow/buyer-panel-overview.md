# Buyer Panel — Overview

- **Portal URL:** `http://custom.local:8084/buyerpanel`
- **Controller:** `application/controllers/Welcome.php::buyerpanel()` (L976–L1035)
- **View:** `application/views/buyerpanel.php` (single-page tabbed portal toggled client-side via `showTab(tabId)`)
- **Session Guard:** Requires `USER_SESSION` with non-empty `id` (redirects to `base_url('login')` if absent). **Does NOT verify `type === 'buyer'`** — any logged-in Seller can open `/buyerpanel`.

## Data Loaded by `Welcome::buyerpanel()`

| View Variable | Table | Filter | Used By Tab |
|---|---|---|---|
| `$taxlist` | `category` | `1=1` | Navbar Verticals dropdown |
| `$taxlist1` | `deals_interest` | `user_id = $subscriber_id` | `interestedpost` (My Inquiries) |
| `$taxlist2` | `deals_interest` | `user_id = $subscriber_id AND status='1' AND accept_status='1'` | `assigneddeal`, `dealstatus`, `notifications` |
| `$taxlist4` | `deals_interest` | `accept_status = 1` *(all users — not scoped!)* | Legacy/unused |
| `$taxlist5` | `assign_ageeement` | `buyer_id = $subscriber_id AND status = 1` | `agree` (Assigned Agreements) |
| `$taxlist6` | `assign_ageeement` | `buyer_id = $subscriber_id AND seller_status = 1` | `dealpayment` / counter-sign reference |
| `$taxlist10` | `assets_closer` | `buyer_id = $subscriber_id` | `assetclosure` |
| `$taxlist51–54` | `dealdrop`, `changecontent` | `tab_id = 1,2,3` | Navbar dropdowns |

## Implementation Status Matrix

| Module | Tab ID / Route | Status | Key Gap |
|---|---|---|---|
| Buyer Profile | `editprofile` → `Welcome/buyerprofile` | **Implemented (Insecure)** | Missing session check; overwrites password from POST |
| Interested Posts | `interestedpost` & `/interested` | **Implemented** | Trash button in `buyerpanel.php` is dead (no handler) |
| Bidding Process | `viewlisting` → `Welcome/buyerdealpost` | **Partially Implemented** | Bid stored as text in `comment`; no validation or edit |
| Assigned Deal | `assigneddeal` | **Implemented (Buggy)** | Trash button dead; duplicate `<thead>` & missing `<tr>` |
| Deal Status | `dealstatus` | **Partially Implemented** | Hardcoded query only shows `status=1` (`Active`) |
| Assigned Agreement | `agree` → `Welcome/assignbuyeragreement` | **Implemented (Buggy)** | Updates by `deal_id` only; missing auth check |
| Deal Payment | `dealpayment` → `Welcome/payment` | **Partially Implemented** | Manual proof only; buyer picks own `payment_status` |
| Asset Closure | `assetclosure` → `Welcome/buyerassetscloser` | **Implemented (Insecure)** | Missing auth; buyer can set `Completed` directly |
| Notifications | `notifications` | **Placeholder / Copy-Paste** | Literally duplicates `assigneddeal` table; no DB table |
| Messages | `messages` *(orphaned, no tab button)* | **Missing / Dead UI** | Bare `<textarea>` with no `<form>` or backend |
