# Buyer Notification Workflow

## Current Implementation Status: **Not Implemented (Placeholder Only)**

Despite having a **Notifications** tab in the Buyer Panel navigation, **there is no real notification system** in the AcquiMerge application.

## Evidence from Source Code
1. **Database:** There is **no `notifications` table** in the `aqua` database (0 tables across all 38 tables store in-app notifications).
2. **View (`application/views/buyerpanel.php:455–534`):**
   - The `<div id="notifications" class="buyer-tab-content">` tab is an **exact copy-paste** of the `assigneddeal` table.
   - It iterates over `$taxlist2` (`deals_interest WHERE user_id = $subscriber_id AND status = '1' AND accept_status = '1'`).
   - It renders `S NO`, `Deal Id`, `Oppounity Tittle`, `Buyer Name`, `Buyer Phone No`, `Seller Name`, `Seller Company Name`, and a **dead trash `<button>`**.
3. **Emails:**
   - **Registration OTP & Forgot Password OTP** send emails via Frontend env-driven SMTP (`application/config/email.php`).
   - **Account Activation** (`acquimer_admin/application/controllers/Welcome.php:3936`) sends a basic raw PHP `mail()` email when Admin activates a `customerlist` record.
   - **No email or in-app notifications** are triggered when:
     - A bid is submitted, accepted, or rejected
     - An agreement is assigned or counter-signed
     - A payment status is verified or rejected
     - Financial closure or asset closure is updated

## Missing Capabilities
- `notifications` DB table (`id`, `user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`).
- Event triggers inside bid, deal, agreement, payment, and closure handlers.
- Read/unread counters, mark-as-read action, and notification delete action.
- Unified SMTP email templates for deal-lifecycle milestones.
