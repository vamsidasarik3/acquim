<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Reset Password')); ?>

<div class="amf-auth-shell" style="max-width:920px;">
  <div class="amf-auth-side">
    <div>
      <a class="amf-brand mb-4" href="<?php echo base_url('index'); ?>">
        <img src="<?php echo base_url('home/assets/img/acnewicon.png'); ?>" alt="AcquiMerge" class="amf-brand-img">
        <div class="amf-brand-text-wrap">
          <span class="amf-brand-name">AcquiMerge<sup>&reg;</sup></span>
          <span class="amf-brand-tag">Deals &middot; Mergers &middot; Wealth</span>
        </div>
      </a>
      <h2>Create a Strong New Password</h2>
      <p>Your new password is stored securely using modern bcrypt hashing to protect your business listings and deal room.</p>
      <div class="amf-auth-perk"><i class="fa-solid fa-lock"></i><span>Minimum 8 characters with mixed case &amp; numbers</span></div>
    </div>
    <div style="font-size:12px; color:rgba(255,255,255,0.55); margin-top:28px;">&copy; <?php echo date('Y'); ?> AcquiMerge&reg;. All rights reserved.</div>
  </div>

  <div class="amf-auth-main d-flex flex-column justify-content-center">
    <a href="<?php echo base_url('index'); ?>" class="amf-auth-close" aria-label="Back to Home"><i class="fa-solid fa-xmark"></i></a>

    <h1 class="amf-auth-title">Reset Password</h1>
    <p class="amf-auth-sub">Please enter your new password below.</p>

    <?php if ($this->session->flashdata('error_message')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success_message')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form id="changepasswordForm" method="POST" action="<?php echo base_url('welcome/changepassword'); ?>">
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-lock"></i></span>
        <input type="password" id="password" name="password" placeholder="New Password" required>
        <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
      </div>

      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-lock"></i></span>
        <input type="password" id="c_password" name="c_password" placeholder="Confirm New Password" required>
        <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
      </div>

      <button type="submit" name="submit" class="amf-btn amf-btn-gold w-100" style="height:46px;">
        Update Password <i class="fa-solid fa-check"></i>
      </button>
    </form>

    <div class="text-center mt-4" style="font-size:13.5px; color:var(--am-muted);">
      Remembered your password? <a href="<?php echo base_url('login'); ?>" style="font-weight:700; color:var(--am-navy);">Log In</a>
    </div>
  </div>
</div>

<script src="<?php echo base_url('home/assets/js/acquimer-theme.js'); ?>?v=3.0"></script>
</body>
</html>
