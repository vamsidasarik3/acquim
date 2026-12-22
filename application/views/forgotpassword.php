<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Forgot Password')); ?>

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
      <h2>Secure Account Recovery</h2>
      <p>Regain confidential access to your AcquiMerge portfolio with our time-limited one-time passcode verification.</p>
      <div class="amf-auth-perk"><i class="fa-solid fa-envelope-circle-check"></i><span>6-digit OTP delivered via encrypted SMTP</span></div>
      <div class="amf-auth-perk"><i class="fa-solid fa-clock"></i><span>Short-lived expiry protects your account</span></div>
    </div>
    <div style="font-size:12px; color:rgba(255,255,255,0.55); margin-top:28px;">&copy; <?php echo date('Y'); ?> AcquiMerge&reg;. All rights reserved.</div>
  </div>

  <div class="amf-auth-main d-flex flex-column justify-content-center">
    <a href="<?php echo base_url('index'); ?>" class="amf-auth-close" aria-label="Back to Home"><i class="fa-solid fa-xmark"></i></a>

    <h1 class="amf-auth-title">Forgot Password</h1>
    <p class="amf-auth-sub">Enter your registered email and we&rsquo;ll send a reset OTP.</p>

    <?php if ($this->session->flashdata('error_message')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success_message')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form id="signupForm" method="POST" action="">
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-envelope"></i></span>
        <input type="email" name="email" placeholder="Registered Email Address"
               value="<?php echo htmlspecialchars(!empty($tax_data['email']) ? $tax_data['email'] : '', ENT_QUOTES, 'UTF-8'); ?>" required>
      </div>

      <input type="hidden" name="id" value="<?php echo htmlspecialchars(!empty($tax_data['id']) ? $tax_data['id'] : '', ENT_QUOTES, 'UTF-8'); ?>">
      <button type="submit" name="submit" class="amf-btn amf-btn-gold w-100" style="height:46px;">
        Send Reset OTP <i class="fa-solid fa-paper-plane"></i>
      </button>
    </form>

    <div class="text-center mt-4" style="font-size:13.5px; color:var(--am-muted);">
      Remembered your password? <a href="<?php echo base_url('login'); ?>" style="font-weight:700; color:var(--am-navy);">Log In</a>
    </div>
  </div>
</div>
</body>
</html>
