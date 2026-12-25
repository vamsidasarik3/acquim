<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Register')); ?>

<div class="amf-auth-shell" style="max-width:1040px;">
  <div class="amf-auth-side">
    <div>
      <a class="amf-brand mb-4" href="<?php echo base_url('index'); ?>">
        <img src="<?php echo base_url('home/assets/img/acnewicon.png'); ?>" alt="AcquiMerge" class="amf-brand-img">
        <div class="amf-brand-text-wrap">
          <span class="amf-brand-name">AcquiMerge<sup>&reg;</sup></span>
          <span class="amf-brand-tag">Deals &middot; Mergers &middot; Wealth</span>
        </div>
      </a>
      <h2>Join India&rsquo;s Trusted Deal Marketplace</h2>
      <p>Register as a Buyer to explore curated acquisition and investment opportunities, or as a Seller to list your business confidentially.</p>
      <div class="amf-auth-perk"><i class="fa-solid fa-building"></i><span>List businesses and receive qualified inquiries</span></div>
      <div class="amf-auth-perk"><i class="fa-solid fa-chart-line"></i><span>Access financials after NDA &amp; admin approval</span></div>
      <div class="amf-auth-perk"><i class="fa-solid fa-user-check"></i><span>Manual verification protects every member</span></div>
    </div>
    <div style="font-size:12px; color:rgba(255,255,255,0.55); margin-top:28px;">
      &copy; <?php echo date('Y'); ?> AcquiMerge&reg;. All rights reserved.
    </div>
  </div>

  <div class="amf-auth-main" style="padding:32px 38px;">
    <a href="<?php echo base_url('index'); ?>" class="amf-auth-close" aria-label="Back to Home" title="Back to Home">
      <i class="fa-solid fa-xmark"></i>
    </a>

    <h1 class="amf-auth-title">Create Account</h1>
    <p class="amf-auth-sub mb-3">Start buying, selling, or investing in businesses.</p>

    <div class="amf-social-row">
      <a href="<?php echo base_url('Welcome/google_login?intent=signup'); ?>" class="amf-social-btn" aria-label="Sign up with Google">
        <img src="https://img.icons8.com/color/18/google-logo.png" alt="Google">
        Sign up with Google
      </a>
      <a href="<?php echo base_url('Welcome/linkedin_login?intent=signup'); ?>" class="amf-social-btn" aria-label="Sign up with LinkedIn">
        <img src="https://img.icons8.com/color/18/linkedin.png" alt="LinkedIn">
        Sign up with LinkedIn
      </a>
    </div>

    <?php if (!empty($oauth_profile)): ?>
      <div class="alert alert-info py-2" style="font-size:13px;">
        Name and email were prefilled from <strong><?php echo htmlspecialchars(ucfirst($oauth_profile['provider']), ENT_QUOTES, 'UTF-8'); ?></strong>. Complete your mobile number, User ID, role, and password below.
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger py-2"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="amf-divider my-3">Or register with email</div>

    <form role="form" enctype="multipart/form-data" method="post" action="" id="amfSignupForm">
      <div style="position:absolute;left:-9999px;top:-9999px;height:0;overflow:hidden;" aria-hidden="true">
        <label for="website_url">Website</label>
        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off" value="">
      </div>
      <div class="row g-2">
        <div class="col-md-6">
          <div class="amf-auth-field mb-2">
            <span class="amf-field-icon"><i class="fa-solid fa-user"></i></span>
            <input type="text" name="full_name" placeholder="Full Name"
                   value="<?php echo htmlspecialchars(!empty($oauth_profile['full_name']) ? $oauth_profile['full_name'] : (!empty($tax_data['full_name']) ? $tax_data['full_name'] : ''), ENT_QUOTES, 'UTF-8'); ?>"
                   pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed"
                   oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="amf-auth-field mb-2">
            <span class="amf-field-icon"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" name="email" placeholder="Email Address"
                   value="<?php echo htmlspecialchars(!empty($oauth_profile['email']) ? $oauth_profile['email'] : (!empty($tax_data['email']) ? $tax_data['email'] : ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php echo !empty($oauth_profile['email']) ? 'readonly' : ''; ?> required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="amf-auth-field mb-2">
            <span class="amf-field-icon"><i class="fa-solid fa-phone"></i></span>
            <input type="number" name="mobile_no" id="mobile_no" placeholder="Mobile Number"
                   value="<?php echo htmlspecialchars(!empty($tax_data['mobile_no']) ? $tax_data['mobile_no'] : '', ENT_QUOTES, 'UTF-8'); ?>"
                   oninput="limitDigits(this)" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="amf-auth-field mb-2">
            <span class="amf-field-icon"><i class="fa-solid fa-id-card"></i></span>
            <input type="text" name="user_id" placeholder="Preferred User ID"
                   value="<?php echo htmlspecialchars(!empty($tax_data['user_id']) ? $tax_data['user_id'] : '', ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
        </div>
        <div class="col-md-6">
          <div class="amf-auth-field mb-2">
            <span class="amf-field-icon"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="password" placeholder="Password"
                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                   value="<?php echo htmlspecialchars(!empty($tax_data['password']) ? $tax_data['password'] : '', ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
          </div>
        </div>
        <div class="col-md-6">
          <div class="amf-auth-field mb-2">
            <span class="amf-field-icon"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="c_password" placeholder="Confirm Password"
                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                   value="<?php echo htmlspecialchars(!empty($tax_data['c_password']) ? $tax_data['c_password'] : '', ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
          </div>
        </div>
      </div>

      <small class="d-block text-muted mb-3" style="font-size:11.5px;">
        Password must be at least 8 characters with uppercase, lowercase, and a number.
      </small>

      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-user-tie"></i></span>
        <select name="type" required>
          <option value="" disabled <?php echo empty($tax_data['type']) ? 'selected' : ''; ?>>Select Account Type</option>
          <option value="buyer" <?php echo (!empty($tax_data['type']) && $tax_data['type'] === 'buyer') ? 'selected' : ''; ?>>Sign Up as Buyer / Investor</option>
          <option value="seller" <?php echo (!empty($tax_data['type']) && $tax_data['type'] === 'seller') ? 'selected' : ''; ?>>Sign Up as Seller</option>
        </select>
      </div>

      <p class="mb-3" style="font-size:12px; color:var(--am-muted);">
        By registering, you agree to our <a href="<?php echo base_url('Welcome/privacy/2'); ?>">Terms &amp; Conditions</a> and <a href="<?php echo base_url('Welcome/privacy/1'); ?>">Privacy Policy</a>.
      </p>

      <input type="hidden" name="id" value="<?php echo htmlspecialchars(!empty($tax_data['id']) ? $tax_data['id'] : '', ENT_QUOTES, 'UTF-8'); ?>">
      <button class="amf-btn amf-btn-gold w-100" type="submit" name="submit" style="height:46px;">
        Create Account <i class="fa-solid fa-arrow-right"></i>
      </button>
    </form>

    <div class="text-center mt-3" style="font-size:13.5px; color:var(--am-muted);">
      Already have an account? <a href="<?php echo base_url('login'); ?>" style="font-weight:700; color:var(--am-navy);">Log In</a>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url('home/assets/js/acquimer-theme.js'); ?>?v=2.0"></script>
<script>
  function limitDigits(input) {
    input.value = input.value.replace(/[^0-9]/g, '');
    if (input.value.length > 10) { input.value = input.value.slice(0, 10); }
  }
  document.getElementById('amfSignupForm').addEventListener('submit', function (e) {
    var pass = document.querySelector('input[name="password"]').value;
    var cpass = document.querySelector('input[name="c_password"]').value;
    if (pass !== cpass) {
      e.preventDefault();
      alert('Password and Confirm Password must match!');
    }
  });
</script>
</body>
</html>
