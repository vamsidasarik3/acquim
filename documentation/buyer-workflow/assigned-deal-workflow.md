# Assigned Deal Workflow

## How a Bid Becomes an Assigned Deal
No separate `deals` table exists. A `deals_interest` row becomes an "Assigned Deal" when **both** conditions are set by Admin/Seller:
- `deals_interest.status = '1'`
- `deals_interest.accept_status = '1'`

Query in `Welcome::buyerpanel()` (L992–L994):
```php
$whr3 = array('user_id' => $subscriber_id, 'status' => '1', 'accept_status' => '1');
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC', $whr3);
```

## Deal ID Format
- Displayed in UI as `DL{deal_id}` (prefix `"DL"` concatenated with `oppounity.id`).
- No separate unique transaction/deal code is generated when accepting a bid.

## Multiple Buyers per Deal
- `deals_interest` allows **multiple rows** with the same `deal_id` and different `user_id` values.
- **Conflict Risk:** Downstream tables (`assign_ageeement`, `assets_closer`) are updated by `deal_id` **only** (omitting `buyer_id`), so multiple accepted buyers on one `deal_id` collide and overwrite each other.

## Information Displayed (`buyerpanel.php` `assigneddeal` tab, L330–L411)
- Record ID (`deals_interest.id`), Deal ID (`DL{deal_id}`), Opportunity Title (`oppounity`), Buyer Name & Phone (`customerlist`), Seller Name (`customerlist`), Seller Company Name (`business`), Action button.

## Issues Found
- **Dead Action Button:** Delete icon button has no click handler/URL.
- **Malformed HTML:** Duplicate `<thead><thead>` tags and missing `<tr>` opening tag inside `<tbody>`.
- **No Deal Detail View:** Clicking a row does not open a dedicated deal workspace/summary page.
- **Data Exposure Note:** `Welcome::buyerpanel()` loads `$taxlist4 = deals_interest WHERE accept_status = 1` **unscoped across all users** (unused in current template, unnecessary query).
