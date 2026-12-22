# Deal Payment Workflow

## Architecture
There is **NO online payment gateway integration** (no Razorpay, Stripe, PayU, PayPal, order ID, or webhook verification found anywhere in the codebase). Payments operate strictly as a **manual declaration + proof upload** workflow.

## Database Table: `deal_payment`
Columns: `id`, `deal_id` (`varchar`), `buyer_id`, `seller_id`, `payment_amount` (`int`), `payment_status` (`int`: `1=Partial, 2=Completed, 3=Failed`), `payment_proof` (`varchar`, JSON array of uploaded filenames), `payment_date` (`date`), `status` (`int`).

## Routes, Controller & Views
- **Buyer Panel Tab:** `dealpayment` (`buyerpanel.php:647–837`) — modal/form posts to `POST Welcome/payment`.
- **Standalone Edit View:** `/Welcome/payment/{deal_id}` → `application/views/payment.php`.
- **Controller Handler:** `Welcome::payment($id = "")` (L1246–L1306):
  1. Accepts multiple files in `$_FILES['payment_proof']`, uploads each via `uploadchannelfile('file')`, stores JSON-encoded array in `payment_proof`.
  2. Looks up `seller_id` from `assign_ageeement WHERE deal_id = POST deal_id`.
  3. **Always calls `addRecords('deal_payment', $insert_data)` (INSERT — never UPDATE)**.
  4. Saves `payment_amount`, `payment_status`, and `payment_date` directly from POST.
  5. Redirects to `base_url('buyerpanel')`.
- **Admin Verification:** `/acquimer_admin/dealpayment` → `Welcome/changepaymentstatus` updates `deal_payment.status`.

## Missing Functionality & Risks
1. **No `USER_SESSION` check** in `Welcome::payment()`.
2. **Buyer self-reports `payment_status` (`Completed`) and `payment_amount`** with zero verification against the agreed deal price or bank/gateway settlement.
3. **Edit route inserts duplicates:** `payment.php` posts to `Welcome::payment()` which always calls `addRecords()` instead of updating an existing `id`.
4. **No payment gateway, no escrow, no invoice/receipt PDF generation, no refund workflow, no automated email confirmation.**
5. **No validation** if `assign_ageeement` lookup returns empty (`$category1['seller_id']` triggers null-offset warning).
