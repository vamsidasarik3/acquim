# Interested Posts Workflow

## Discovery & Listing Endpoints
- **Homepage V2:** `/` → `Welcome::index()` (L4296) displays separated sections for Acquisitions (`oppounity_category=1`), Mergers (`2`), and Investments (`3`).
- **Category Listings:** `/Welcome/pagelisting/{1,2,3}` → `Welcome::pagelisting()` (L2468) → `partials/opportunities_listing_v2.php`.
- **Industry Vertical Listings:** `/Welcome/listingpage/{category_id}` → `Welcome::listingpage()` (L2195).
- **Search & Filter:** `/welcome/filterpage` (L2234) and `/welcome/filterpage1` (L2356), plus autocomplete `Welcome::search_suggestions()` (L4358).
- **Proposal Details:** `/Welcome/viewlisting/{id}` → `Welcome::viewlisting()` (L2162).
- **Visibility Rule:** Publicly visible listings require `payment = 1 AND status IN (1, 4)` in `oppounity`.

## Saving / Shortlisting (Favorites)
- **Route:** `/favorites` → `Welcome::favorites()` (L239) → `application/views/favorites.php`.
- **Storage:** **Client-side only** (`localStorage.favorites` JSON array). **Not stored in database** — unused `user_interested` table exists in `aqua` (0 rows, 0 code references).

## Interested Posts List (Two Implementations)
1. **Inside Buyer Panel (`buyerpanel.php` `interestedpost` tab, L246–L329):**
   - Data: `$taxlist1` = `deals_interest WHERE user_id = $subscriber_id`.
   - Displays: `DL{deal_id}`, Category, Opportunity Title, Status (`0=Inactive, 1=Active, 2=Rejected, 3=Complete, 4=Process`), Date of Interest, Seller Name, Company Name, Bid Amount (`comment` + `RS/-`).
   - **Bug:** The trash icon `<button class="action-btn btn-sm btn-outline-danger">` has **no link, `onclick`, or handler**.
2. **Standalone Page (`/interested` → `Welcome::interested()`, L2819 → `interested.php`):**
   - Working delete link: `Welcome/deleteinterest/{id}` (L64) — **lacks session/ownership check**.
   - Both pages share the same `deals_interest` table, meaning **expressing interest and submitting a bid are the exact same record**.
