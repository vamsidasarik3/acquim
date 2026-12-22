<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Verify Reset OTP')); ?>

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
      <h2>Identity Verification</h2>
      <p>Enter the one-time verification code sent to your registered email address to authorize your password reset.</p>
      <div class="amf-auth-perk"><i class="fa-solid fa-shield-halved"></i><span>Single-use OTP prevents unauthorized resets</span></div>
    </div>
    <div style="font-size:12px; color:rgba(255,255,255,0.55); margin-top:28px;">&copy; <?php echo date('Y'); ?> AcquiMerge&reg;. All rights reserved.</div>
  </div>

  <div class="amf-auth-main d-flex flex-column justify-content-center">
    <a href="<?php echo base_url('index'); ?>" class="amf-auth-close" aria-label="Back to Home"><i class="fa-solid fa-xmark"></i></a>

    <h1 class="amf-auth-title">Verify OTP</h1>
    <p class="amf-auth-sub">Enter the 6-digit OTP sent to your email address.</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error_message')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success_message')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-key"></i></span>
        <input type="number" name="otp" placeholder="Enter 6-digit OTP" required>
      </div>
      <button type="submit" class="amf-btn amf-btn-gold w-100" style="height:46px;">
        Verify OTP <i class="fa-solid fa-arrow-right"></i>
      </button>
    </form>

    <div class="text-center mt-4" style="font-size:13.5px; color:var(--am-muted);">
      Know your password? <a href="<?php echo base_url('login'); ?>" style="font-weight:700; color:var(--am-navy);">Log In</a>
    </div>
  </div>
</div>
</body>
</html>
