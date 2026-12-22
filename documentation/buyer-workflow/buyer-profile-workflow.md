# Buyer Profile Workflow

## Routes, Controller & Views
- **Registration:** `GET/POST /signup` → `Welcome::signup()` (L1874) → `temp_customer_signup` → `GET/POST /verifyotp` → `Welcome::verifyotp()` (L1762) → `customerlist` (`verify_otp=1`, `status=0`). Requires Admin approval before login.
- **Login:** `GET/POST /login` → `Welcome::login()` (L1972) or Google/LinkedIn OAuth (`google_login`/`linkedin_login`). Checks `verify_otp = 1` and `status = 1`. Uses `password_verify()` with lazy MD5 upgrade.
- **Profile View/Edit:** `/buyerpanel` (`editprofile` tab) → `POST Welcome/buyerprofile` (L3043–L3084).

## Database Table: `customerlist`
Fields updated by `Welcome::buyerprofile()`:
- `full_name` (from POST `first_name`)
- `mobile_no`
- `address`, `state`, `city`, `zipcode`
- `profile_image` (uploaded via `uploadchannelfile('profile_image')` to `upload/channels/`)
- `password` (**directly from POST `password` — NOT re-hashed**)
- `email` (used as the `WHERE` lookup key, **readonly in UI but trusted from POST**)

## Verification & Documents
- **Email verification:** OTP via `temp_customer_signup` → sets `customerlist.verify_otp = 1`.
- **Admin approval:** Admin sets `customerlist.status = 1` via `/acquimer_admin/alluserlist`.
- **Buyer Company Details & KYC Documents:** **Missing** in `buyerpanel.php` (no company name, PAN/GST, or KYC document upload tab exists for Buyers — only Sellers have `business` + `doc_upload`).

## Security & Functional Gaps
1. **No `USER_SESSION` check** inside `Welcome::buyerprofile()` — trusts POSTed `email` as target identifier.
2. **Password overwrite bug:** Readonly `<input type="password" name="password" value="<?= $userdata['password'] ?>">` exposes the stored hash in the HTML source and writes POST `password` back directly without hashing.
3. No server-side validation for mobile format, zipcode, or image MIME/size beyond `uploadchannelfile()`.
