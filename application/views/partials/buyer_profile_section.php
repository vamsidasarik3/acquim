<?php
/**
 * Buyer Profile — Premium Account Management Interface
 * Uses real aqua.customerlist & aqua.customer_oauth data only.
 * Password updates are strictly isolated in the separate Account Security card.
 */
$ci_bp_prof =& get_instance();
$bp_sess_p = $ci_bp_prof->session->userdata(USER_SESSION) ?: array();
$bp_uid_p = !empty($bp_sess_p['id']) ? (int)$bp_sess_p['id'] : 0;

$bp_user = $bp_sess_p;
$bp_oauth_providers = array();
if ($bp_uid_p > 0 && isset($ci_bp_prof->db)) {
  $fresh_row = $ci_bp_prof->db->where('id', $bp_uid_p)->limit(1)->get('customerlist')->row_array();
  if (!empty($fresh_row)) {
    unset($fresh_row['password'], $fresh_row['c_password']);
    $bp_user = $fresh_row;
  }
  $oauth_rows = $ci_bp_prof->db->select('provider, email_verified')
    ->where('customer_id', $bp_uid_p)
    ->get('customer_oauth')
    ->result_array();
  foreach ($oauth_rows as $or) {
    if (!empty($or['provider'])) {
      $bp_oauth_providers[] = ucfirst(strtolower((string)$or['provider']));
    }
  }
}

$p_name    = (string)($bp_user['full_name'] ?? '');
$p_email   = (string)($bp_user['email'] ?? '');
$p_phone   = (string)($bp_user['mobile_no'] ?? '');
$p_handle  = (string)($bp_user['user_id'] ?? '');
$p_type    = strtolower(trim((string)($bp_user['type'] ?? 'buyer')));
$p_address = (string)($bp_user['address'] ?? '');
$p_city    = (string)($bp_user['city'] ?? '');
$p_state   = (string)($bp_user['state'] ?? '');
$p_zip     = (string)($bp_user['zipcode'] ?? '');
$p_country = (string)($bp_user['country'] ?? '');
$p_status  = isset($bp_user['status']) ? (int)$bp_user['status'] : 0;
$p_verified = isset($bp_user['verify_otp']) ? (int)$bp_user['verify_otp'] : 0;

$p_avatar_file = !empty($bp_user['profile_image']) ? basename((string)$bp_user['profile_image']) : '';
$p_has_avatar = ($p_avatar_file !== '' && is_file(FCPATH . 'upload/channels/' . $p_avatar_file));
$p_avatar = $p_has_avatar ? base_url('upload/channels/' . $p_avatar_file) : '';

// Derive buyer initials as clean fallback when no profile picture exists
$p_initials = 'B';
$p_name_trim = trim($p_name);
if ($p_name_trim !== '') {
  $parts = preg_split('/\s+/', $p_name_trim);
  if (count($parts) >= 2) {
    $p_initials = strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[count($parts) - 1], 0, 1));
  } else {
    $p_initials = strtoupper(mb_substr($p_name_trim, 0, min(2, mb_strlen($p_name_trim))));
  }
}

$p_member_since = '';
if (!empty($bp_user['created_at']) && $bp_user['created_at'] !== '0000-00-00 00:00:00') {
  $ts = strtotime($bp_user['created_at']);
  if ($ts !== false) {
    $p_member_since = date('M Y', $ts);
  }
}

$p_role_label = ($p_type === 'seller') ? 'Seller Account' : 'Buyer & Investor';

$flash_ok     = $ci_bp_prof->session->flashdata('success');
$flash_err    = $ci_bp_prof->session->flashdata('profile_error');
$field_errs   = $ci_bp_prof->session->flashdata('profile_errors') ?: array();
$old_input    = $ci_bp_prof->session->flashdata('profile_old') ?: array();
$pwd_ok       = $ci_bp_prof->session->flashdata('pwd_success');
$pwd_err      = $ci_bp_prof->session->flashdata('pwd_error');
$pwd_errs     = $ci_bp_prof->session->flashdata('pwd_errors') ?: array();

if (is_array($old_input) && !empty($old_input)) {
  if (array_key_exists('full_name', $old_input)) $p_name = (string)$old_input['full_name'];
  if (array_key_exists('mobile_no', $old_input)) $p_phone = (string)$old_input['mobile_no'];
  if (array_key_exists('address', $old_input))   $p_address = (string)$old_input['address'];
  if (array_key_exists('city', $old_input))      $p_city = (string)$old_input['city'];
  if (array_key_exists('state', $old_input))     $p_state = (string)$old_input['state'];
  if (array_key_exists('zipcode', $old_input))   $p_zip = (string)$old_input['zipcode'];
  if (array_key_exists('country', $old_input))   $p_country = (string)$old_input['country'];
}
?>

<!-- Focused Page Header -->
<header class="amf-bp-prof-header">
  <nav aria-label="Breadcrumb">
    <ol class="amf-bp-breadcrumb mb-1">
      <li><a href="<?php echo base_url('buyerpanel'); ?>" onclick="if(window.bpShowTab){event.preventDefault();bpShowTab('overview');}">Buyer Portal</a></li>
      <li>Account</li>
      <li class="is-current" aria-current="page">My Profile</li>
    </ol>
  </nav>
  <h1 class="amf-bp-prof-page-title">My Profile</h1>
  <p class="amf-bp-prof-page-sub">Manage your personal information and account settings.</p>
</header>

<!-- Feedback Banners -->
<?php if (!empty($flash_ok)): ?>
  <div class="amf-bp-alert is-success mb-3" role="status">
    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
    <span><?php echo htmlspecialchars((string)$flash_ok, ENT_QUOTES, 'UTF-8'); ?></span>
  </div>
<?php endif; ?>
<?php if (!empty($flash_err)): ?>
  <div class="amf-bp-alert is-danger mb-3" role="alert">
    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
    <span><?php echo htmlspecialchars((string)$flash_err, ENT_QUOTES, 'UTF-8'); ?></span>
  </div>
<?php endif; ?>

<!-- Profile Picture & Overview Card -->
<section class="amf-bp-prof-card amf-bp-av-card mb-3"
         id="bpAvatarCard"
         data-upload-url="<?php echo base_url('Welcome/buyer_upload_avatar'); ?>"
         <?php if (config_item('csrf_protection') && isset($ci_bp_prof->security) && $ci_bp_prof->security->get_csrf_token_name()): ?>
         data-csrf-name="<?php echo htmlspecialchars($ci_bp_prof->security->get_csrf_token_name(), ENT_QUOTES, 'UTF-8'); ?>"
         data-csrf-hash="<?php echo htmlspecialchars($ci_bp_prof->security->get_csrf_hash(), ENT_QUOTES, 'UTF-8'); ?>"
         <?php endif; ?>
         aria-label="Profile picture and overview">

  <div class="amf-bp-av-layout">
    <!-- Existing photo OR initials fallback -->
    <div class="amf-bp-av-identity">
      <div class="amf-bp-prof-avatar-wrap" id="bpAvatarWrap">
        <img src="<?php echo htmlspecialchars($p_avatar, ENT_QUOTES, 'UTF-8'); ?>"
             alt="<?php echo htmlspecialchars($p_name !== '' ? $p_name : 'Buyer profile photo', ENT_QUOTES, 'UTF-8'); ?>"
             class="amf-bp-prof-avatar <?php echo $p_has_avatar ? '' : 'd-none'; ?>"
             id="bpProfAvatarPreview"
             data-has-original="<?php echo $p_has_avatar ? '1' : '0'; ?>"
             data-original-src="<?php echo htmlspecialchars($p_avatar, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="amf-bp-av-initials <?php echo $p_has_avatar ? 'd-none' : ''; ?>"
             id="bpProfAvatarInitials"
             aria-hidden="true"><?php echo htmlspecialchars($p_initials, ENT_QUOTES, 'UTF-8'); ?></div>
        <button type="button"
                class="amf-bp-prof-avatar-btn"
                id="bpProfAvatarTrigger"
                title="Change profile picture"
                aria-label="Change profile picture">
          <i class="fa-solid fa-camera" aria-hidden="true"></i>
        </button>
      </div>

      <div class="amf-bp-prof-id">
        <div class="amf-bp-prof-name-row">
          <h2 class="amf-bp-prof-name"><?php echo htmlspecialchars($p_name !== '' ? $p_name : 'Buyer Account', ENT_QUOTES, 'UTF-8'); ?></h2>
          <span class="amf-bp-badge is-teal"><?php echo htmlspecialchars($p_role_label, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <div class="amf-bp-prof-meta">
          <?php if ($p_email !== ''): ?>
            <span><?php echo htmlspecialchars($p_email, ENT_QUOTES, 'UTF-8'); ?></span>
          <?php endif; ?>
          <?php if ($p_phone !== ''): ?>
            <span><?php echo htmlspecialchars($p_phone, ENT_QUOTES, 'UTF-8'); ?></span>
          <?php endif; ?>
          <?php if ($p_member_since !== ''): ?>
            <span>Member since <?php echo htmlspecialchars($p_member_since, ENT_QUOTES, 'UTF-8'); ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Compact Click / Drag-and-Drop Uploader -->
    <div class="amf-bp-av-uploader">
      <div class="amf-bp-av-dropzone" id="bpAvDropzone" tabindex="0" role="button" aria-label="Upload or drop a profile picture">
        <input type="file"
               id="bpAvFileInput"
               class="amf-bp-av-file-input"
               accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">

        <!-- Default prompt -->
        <div class="amf-bp-av-prompt" id="bpAvPrompt">
          <span class="amf-bp-av-drop-icon"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i></span>
          <div class="min-w-0">
            <div class="amf-bp-av-prompt-title"><?php echo $p_has_avatar ? 'Change profile picture' : 'Upload profile picture'; ?></div>
            <div class="amf-bp-av-prompt-sub">Drop image here or browse &middot; JPG, PNG, GIF, WEBP (max 2 MB)</div>
          </div>
        </div>

        <!-- Selected file preview & action row -->
        <div class="amf-bp-av-selected d-none" id="bpAvSelected">
          <div class="min-w-0 flex-grow-1">
            <div class="amf-bp-av-filename text-truncate" id="bpAvFileName"></div>
            <div class="amf-bp-av-filesize" id="bpAvFileSize"></div>
          </div>
          <div class="amf-bp-av-selected-actions">
            <button type="button" class="btn-bp-outline py-1 px-2" id="bpAvCancelBtn" style="font-size:12px;">Cancel</button>
            <button type="button" class="btn-bp-primary py-1 px-3" id="bpAvUploadBtn" style="font-size:12px;">Upload</button>
          </div>
        </div>
      </div>

      <!-- Real XHR Upload Progress -->
      <div class="amf-bp-av-progress d-none" id="bpAvProgress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
        <div class="amf-bp-av-progress-bar" id="bpAvProgressBar"></div>
      </div>

      <!-- Upload Feedback Message -->
      <div class="amf-bp-av-feedback d-none" id="bpAvFeedback" role="status"></div>
    </div>
  </div>
</section>

<!-- Two-Column Balanced Workspace -->
<div class="row g-3 align-items-start">
  <!-- Left Column: Profile Form (Personal, Contact, Address) -->
  <div class="col-lg-7">
    <form method="post"
          action="<?php echo base_url('Welcome/buyerprofile'); ?>"
          enctype="multipart/form-data"
          id="bpProfileForm"
          novalidate>
      <?php if (config_item('csrf_protection') && isset($ci_bp_prof->security) && $ci_bp_prof->security->get_csrf_token_name()): ?>
        <input type="hidden"
               name="<?php echo htmlspecialchars($ci_bp_prof->security->get_csrf_token_name(), ENT_QUOTES, 'UTF-8'); ?>"
               value="<?php echo htmlspecialchars($ci_bp_prof->security->get_csrf_hash(), ENT_QUOTES, 'UTF-8'); ?>">
      <?php endif; ?>

      <!-- Personal Information Card -->
      <section class="amf-bp-prof-card mb-3" aria-labelledby="bpPersonalHeading">
        <div class="amf-bp-prof-card-head">
          <h3 class="amf-bp-prof-card-title" id="bpPersonalHeading">Personal Information</h3>
          <p class="amf-bp-prof-card-sub">Your name and basic account identity.</p>
        </div>

        <div class="row g-3">
          <div class="col-12">
            <label class="form-label" for="bpFullName">Full Name <span class="text-danger">*</span></label>
            <input type="text"
                   id="bpFullName"
                   name="first_name"
                   value="<?php echo htmlspecialchars($p_name, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control <?php echo !empty($field_errs['first_name']) ? 'is-invalid' : ''; ?>"
                   placeholder="Enter your full name"
                   required
                   minlength="2"
                   maxlength="120"
                   aria-invalid="<?php echo !empty($field_errs['first_name']) ? 'true' : 'false'; ?>"
                   autocomplete="name">
            <div class="amf-bp-field-msg <?php echo !empty($field_errs['first_name']) ? '' : 'd-none'; ?>" id="bpFullNameErr" role="alert"><?php echo htmlspecialchars((string)($field_errs['first_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>

          <div class="col-sm-6">
            <label class="form-label" for="bpUserId">Account ID</label>
            <input type="text"
                   id="bpUserId"
                   value="<?php echo htmlspecialchars($p_handle !== '' ? $p_handle : '—', ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control amf-bp-readonly"
                   readonly
                   disabled>
          </div>

          <div class="col-sm-6">
            <label class="form-label" for="bpRole">Account Type</label>
            <input type="text"
                   id="bpRole"
                   value="<?php echo htmlspecialchars($p_role_label, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control amf-bp-readonly"
                   readonly
                   disabled>
          </div>
        </div>
      </section>

      <!-- Contact Information Card -->
      <section class="amf-bp-prof-card mb-3" aria-labelledby="bpContactHeading">
        <div class="amf-bp-prof-card-head">
          <h3 class="amf-bp-prof-card-title" id="bpContactHeading">Contact Information</h3>
          <p class="amf-bp-prof-card-sub">How sellers and advisors reach you about transactions.</p>
        </div>

        <div class="row g-3">
          <div class="col-12 col-xl-6">
            <label class="form-label" for="bpEmailDisplay">Email Address</label>
            <input type="email"
                   id="bpEmailDisplay"
                   value="<?php echo htmlspecialchars($p_email, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control amf-bp-readonly"
                   readonly
                   disabled>
            <div class="form-text" style="font-size:12px;color:#778397;">Registered email cannot be changed here.</div>
          </div>

          <div class="col-12 col-xl-6">
            <label class="form-label" for="bpPhoneInput">Phone Number</label>
            <input type="tel"
                   id="bpPhoneInput"
                   name="mobile_no"
                   value="<?php echo htmlspecialchars($p_phone, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control <?php echo !empty($field_errs['mobile_no']) ? 'is-invalid' : ''; ?>"
                   placeholder="+91 98765 43210"
                   maxlength="20"
                   aria-invalid="<?php echo !empty($field_errs['mobile_no']) ? 'true' : 'false'; ?>"
                   autocomplete="tel">
            <div class="amf-bp-field-msg <?php echo !empty($field_errs['mobile_no']) ? '' : 'd-none'; ?>" id="bpPhoneErr" role="alert"><?php echo htmlspecialchars((string)($field_errs['mobile_no'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>
        </div>
      </section>

      <!-- Address Information Card -->
      <section class="amf-bp-prof-card mb-3" aria-labelledby="bpAddressHeading">
        <div class="amf-bp-prof-card-head">
          <h3 class="amf-bp-prof-card-title" id="bpAddressHeading">Address Information</h3>
          <p class="amf-bp-prof-card-sub">Primary billing or correspondence address.</p>
        </div>

        <div class="row g-3">
          <div class="col-12">
            <label class="form-label" for="bpStreetAddress">Street Address</label>
            <input type="text"
                   id="bpStreetAddress"
                   name="address"
                   value="<?php echo htmlspecialchars($p_address, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control <?php echo !empty($field_errs['address']) ? 'is-invalid' : ''; ?>"
                   maxlength="255"
                   aria-invalid="<?php echo !empty($field_errs['address']) ? 'true' : 'false'; ?>"
                   placeholder="Building, street, or locality"
                   autocomplete="street-address">
            <div class="amf-bp-field-msg <?php echo !empty($field_errs['address']) ? '' : 'd-none'; ?>" id="bpAddressErr" role="alert"><?php echo htmlspecialchars((string)($field_errs['address'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>

          <div class="col-sm-6">
            <label class="form-label" for="bpCityInput">City</label>
            <input type="text"
                   id="bpCityInput"
                   name="city"
                   value="<?php echo htmlspecialchars($p_city, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control <?php echo !empty($field_errs['city']) ? 'is-invalid' : ''; ?>"
                   maxlength="100"
                   aria-invalid="<?php echo !empty($field_errs['city']) ? 'true' : 'false'; ?>"
                   placeholder="Enter city"
                   autocomplete="address-level2">
            <div class="amf-bp-field-msg <?php echo !empty($field_errs['city']) ? '' : 'd-none'; ?>" id="bpCityErr" role="alert"><?php echo htmlspecialchars((string)($field_errs['city'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>

          <div class="col-sm-6">
            <label class="form-label" for="bpStateInput">State / Province</label>
            <input type="text"
                   id="bpStateInput"
                   name="state"
                   value="<?php echo htmlspecialchars($p_state, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control <?php echo !empty($field_errs['state']) ? 'is-invalid' : ''; ?>"
                   maxlength="100"
                   aria-invalid="<?php echo !empty($field_errs['state']) ? 'true' : 'false'; ?>"
                   placeholder="Enter state"
                   autocomplete="address-level1">
            <div class="amf-bp-field-msg <?php echo !empty($field_errs['state']) ? '' : 'd-none'; ?>" id="bpStateErr" role="alert"><?php echo htmlspecialchars((string)($field_errs['state'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>

          <div class="col-sm-6">
            <label class="form-label" for="bpZipInput">ZIP / Postal Code</label>
            <input type="text"
                   id="bpZipInput"
                   name="zipcode"
                   value="<?php echo htmlspecialchars($p_zip, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control <?php echo !empty($field_errs['zipcode']) ? 'is-invalid' : ''; ?>"
                   placeholder="Enter ZIP or postal code"
                   maxlength="12"
                   aria-invalid="<?php echo !empty($field_errs['zipcode']) ? 'true' : 'false'; ?>"
                   autocomplete="postal-code">
            <div class="amf-bp-field-msg <?php echo !empty($field_errs['zipcode']) ? '' : 'd-none'; ?>" id="bpZipErr" role="alert"><?php echo htmlspecialchars((string)($field_errs['zipcode'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>

          <div class="col-sm-6">
            <label class="form-label" for="bpCountryInput">Country</label>
            <input type="text"
                   id="bpCountryInput"
                   name="country"
                   value="<?php echo htmlspecialchars($p_country, ENT_QUOTES, 'UTF-8'); ?>"
                   class="form-control <?php echo !empty($field_errs['country']) ? 'is-invalid' : ''; ?>"
                   maxlength="100"
                   aria-invalid="<?php echo !empty($field_errs['country']) ? 'true' : 'false'; ?>"
                   placeholder="Enter country"
                   autocomplete="country-name">
            <div class="amf-bp-field-msg <?php echo !empty($field_errs['country']) ? '' : 'd-none'; ?>" id="bpCountryErr" role="alert"><?php echo htmlspecialchars((string)($field_errs['country'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
          </div>
        </div>

        <div class="amf-bp-prof-actions">
          <span class="amf-bp-dirty-badge d-none" id="bpProfDirtyBadge">Unsaved changes</span>
          <div class="amf-bp-prof-action-btns ms-auto">
            <button type="reset" class="btn-bp-outline" id="bpProfCancelBtn">Cancel</button>
            <button type="submit" class="btn-bp-gold" id="bpProfSaveBtn">
              <span class="amf-bp-btn-spinner d-none" id="bpProfSaveSpinner" aria-hidden="true"></span>
              <span id="bpProfSaveLabel">Save Changes</span>
            </button>
          </div>
        </div>
      </section>
    </form>
  </div>

  <!-- Right Column: Account Security + Real Account Status -->
  <div class="col-lg-5">
    <!-- Dedicated Account Security Card (Separate Secure Password Form) -->
    <section class="amf-bp-prof-card mb-3" id="accountSecurity" aria-labelledby="bpSecurityHeading">
      <div class="amf-bp-prof-card-head">
        <h3 class="amf-bp-prof-card-title" id="bpSecurityHeading">Account Security</h3>
        <p class="amf-bp-prof-card-sub">Update your password independently from profile details.</p>
      </div>

      <?php if (!empty($pwd_ok)): ?>
        <div class="amf-bp-alert is-success mb-3" role="status">
          <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
          <span><?php echo htmlspecialchars((string)$pwd_ok, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php endif; ?>
      <?php if (!empty($pwd_err)): ?>
        <div class="amf-bp-alert is-danger mb-3" role="alert">
          <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
          <span><?php echo htmlspecialchars((string)$pwd_err, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php endif; ?>

      <form method="post"
            action="<?php echo base_url('Welcome/buyer_change_password'); ?>"
            id="bpPasswordForm"
            novalidate>
        <?php if (config_item('csrf_protection') && isset($ci_bp_prof->security) && $ci_bp_prof->security->get_csrf_token_name()): ?>
          <input type="hidden"
                 name="<?php echo htmlspecialchars($ci_bp_prof->security->get_csrf_token_name(), ENT_QUOTES, 'UTF-8'); ?>"
                 value="<?php echo htmlspecialchars($ci_bp_prof->security->get_csrf_hash(), ENT_QUOTES, 'UTF-8'); ?>">
        <?php endif; ?>

        <div class="mb-3">
          <label class="form-label" for="bpCurrPwd">Current Password <span class="text-danger">*</span></label>
          <div class="amf-bp-pwd-wrap">
            <input type="password"
                   id="bpCurrPwd"
                   name="current_password"
                   class="form-control <?php echo !empty($pwd_errs['current_password']) ? 'is-invalid' : ''; ?>"
                   placeholder="Enter current password"
                   required
                   aria-invalid="<?php echo !empty($pwd_errs['current_password']) ? 'true' : 'false'; ?>"
                   autocomplete="current-password">
            <button type="button" class="amf-bp-pwd-toggle" data-target="bpCurrPwd" aria-label="Show password">
              <i class="fa-regular fa-eye" aria-hidden="true"></i>
            </button>
          </div>
          <div class="amf-bp-field-msg <?php echo !empty($pwd_errs['current_password']) ? '' : 'd-none'; ?>" id="bpCurrPwdErr" role="alert"><?php echo htmlspecialchars((string)($pwd_errs['current_password'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="bpNewPwd">New Password <span class="text-danger">*</span></label>
          <div class="amf-bp-pwd-wrap">
            <input type="password"
                   id="bpNewPwd"
                   name="new_password"
                   class="form-control <?php echo !empty($pwd_errs['new_password']) ? 'is-invalid' : ''; ?>"
                   placeholder="Minimum 8 characters"
                   required
                   minlength="8"
                   aria-invalid="<?php echo !empty($pwd_errs['new_password']) ? 'true' : 'false'; ?>"
                   autocomplete="new-password">
            <button type="button" class="amf-bp-pwd-toggle" data-target="bpNewPwd" aria-label="Show password">
              <i class="fa-regular fa-eye" aria-hidden="true"></i>
            </button>
          </div>
          <div class="amf-bp-field-msg <?php echo !empty($pwd_errs['new_password']) ? '' : 'd-none'; ?>" id="bpNewPwdErr" role="alert"><?php echo htmlspecialchars((string)($pwd_errs['new_password'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="bpConfirmPwd">Confirm New Password <span class="text-danger">*</span></label>
          <div class="amf-bp-pwd-wrap">
            <input type="password"
                   id="bpConfirmPwd"
                   name="confirm_password"
                   class="form-control <?php echo !empty($pwd_errs['confirm_password']) ? 'is-invalid' : ''; ?>"
                   placeholder="Re-enter new password"
                   required
                   minlength="8"
                   aria-invalid="<?php echo !empty($pwd_errs['confirm_password']) ? 'true' : 'false'; ?>"
                   autocomplete="new-password">
            <button type="button" class="amf-bp-pwd-toggle" data-target="bpConfirmPwd" aria-label="Show password">
              <i class="fa-regular fa-eye" aria-hidden="true"></i>
            </button>
          </div>
          <div class="amf-bp-field-msg <?php echo !empty($pwd_errs['confirm_password']) ? '' : 'd-none'; ?>" id="bpConfirmPwdErr" role="alert"><?php echo htmlspecialchars((string)($pwd_errs['confirm_password'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>

        <button type="submit" class="btn-bp-navy w-100 justify-content-center" id="bpPwdSaveBtn">
          <span class="amf-bp-btn-spinner is-light d-none" id="bpPwdSaveSpinner" aria-hidden="true"></span>
          <span id="bpPwdSaveLabel">Update Password</span>
        </button>

        <div class="text-center mt-2">
          <a href="<?php echo base_url('forgotpassword'); ?>" class="amf-bp-muted-link">Forgot your current password?</a>
        </div>
      </form>
    </section>

    <!-- Real Account Status Summary -->
    <section class="amf-bp-prof-card" aria-labelledby="bpAcctStatusHeading">
      <div class="amf-bp-prof-card-head">
        <h3 class="amf-bp-prof-card-title" id="bpAcctStatusHeading">Account Status</h3>
      </div>

      <dl class="amf-bp-detail-list mb-0">
        <div class="amf-bp-detail-row">
          <dt>Status</dt>
          <dd>
            <span class="amf-bp-badge <?php echo ($p_status === 1) ? 'is-success' : 'is-warning'; ?>">
              <?php echo ($p_status === 1) ? 'Active' : 'Pending Approval'; ?>
            </span>
          </dd>
        </div>
        <div class="amf-bp-detail-row">
          <dt>Email Verification</dt>
          <dd>
            <span class="amf-bp-badge <?php echo ($p_verified === 1) ? 'is-teal' : 'is-neutral'; ?>">
              <?php echo ($p_verified === 1) ? 'Verified' : 'Unverified'; ?>
            </span>
          </dd>
        </div>
        <?php if (!empty($bp_oauth_providers)): ?>
          <div class="amf-bp-detail-row">
            <dt>Connected Sign-In</dt>
            <dd><?php echo htmlspecialchars(implode(', ', $bp_oauth_providers), ENT_QUOTES, 'UTF-8'); ?></dd>
          </div>
        <?php endif; ?>
        <?php if ($p_member_since !== ''): ?>
          <div class="amf-bp-detail-row">
            <dt>Member Since</dt>
            <dd><?php echo htmlspecialchars($p_member_since, ENT_QUOTES, 'UTF-8'); ?></dd>
          </div>
        <?php endif; ?>
      </dl>
    </section>
  </div>
</div>
