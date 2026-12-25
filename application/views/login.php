<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Log In')); ?>

<div class="amf-auth-shell">
  <div class="amf-auth-side">
    <div>
      <a class="amf-brand mb-4" href="<?php echo base_url('index'); ?>">
        <img src="<?php echo base_url('home/assets/img/acnewicon.png'); ?>" alt="AcquiMerge" class="amf-brand-img">
        <div class="amf-brand-text-wrap">
          <span class="amf-brand-name">AcquiMerge<sup>&reg;</sup></span>
          <span class="amf-brand-tag">Deals &middot; Mergers &middot; Wealth</span>
        </div>
      </a>
      <h2>Confidential Access to High-Value Deals</h2>
      <p>Sign in to manage business listings, evaluate acquisition opportunities, review NDA-protected documents, and track active transactions.</p>
      <div class="amf-auth-perk"><i class="fa-solid fa-shield-halved"></i><span>Verified buyers, sellers, and institutional advisors</span></div>
      <div class="amf-auth-perk"><i class="fa-solid fa-lock"></i><span>Protected data rooms &amp; encrypted authentication</span></div>
      <div class="amf-auth-perk"><i class="fa-solid fa-handshake"></i><span>Guided M&amp;A advisory from discovery to closure</span></div>
    </div>
    <div style="font-size:12px; color:rgba(255,255,255,0.55); margin-top:28px;">
      &copy; <?php echo date('Y'); ?> AcquiMerge&reg;. All rights reserved.
    </div>
  </div>

  <div class="amf-auth-main">
    <a href="<?php echo base_url('index'); ?>" class="amf-auth-close" aria-label="Back to Home" title="Back to Home">
      <i class="fa-solid fa-xmark"></i>
    </a>

    <h1 class="amf-auth-title">Welcome Back</h1>
    <p class="amf-auth-sub">Log in to your AcquiMerge account to continue.</p>

    <div class="amf-social-row">
      <a href="<?php echo base_url('Welcome/google_login'); ?>" class="amf-social-btn" aria-label="Continue with Google">
        <img src="https://img.icons8.com/color/18/google-logo.png" alt="Google">
        Continue with Google
      </a>
      <a href="<?php echo base_url('Welcome/linkedin_login'); ?>" class="amf-social-btn" aria-label="Continue with LinkedIn">
        <img src="https://img.icons8.com/color/18/linkedin.png" alt="LinkedIn">
        Continue with LinkedIn
      </a>
    </div>

    <div class="amf-divider">Or sign in with credentials</div>

    <?php if ($this->session->flashdata('success_notice')): ?>
      <div class="alert alert-success"><?php echo nl2br(htmlspecialchars($this->session->flashdata('success_notice'), ENT_QUOTES, 'UTF-8')); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
      <script>
        setTimeout(function () { window.location.href = "<?php echo base_url(); ?>"; }, 1000);
      </script>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <form role="form" enctype="multipart/form-data" method="post" action="">
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-envelope"></i></span>
        <input type="text" name="user_id" placeholder="Email Address or User ID" required>
      </div>

      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-lock"></i></span>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <span class="toggler-eye" id="togglePassword" title="Show/Hide Password"><i class="fa-solid fa-eye-slash"></i></span>
      </div>

      <div class="d-flex justify-content-end mb-3">
        <a href="<?php echo base_url('forgotpassword'); ?>" style="font-size:13px; font-weight:600; color:var(--am-navy-2);">Forgot password?</a>
      </div>

      <button class="amf-btn amf-btn-gold w-100" type="submit" style="height:46px;">
        Log In <i class="fa-solid fa-arrow-right"></i>
      </button>
    </form>

    <div class="text-center mt-4" style="font-size:13.5px; color:var(--am-muted);">
      New to AcquiMerge? <a href="<?php echo base_url('signup'); ?>" style="font-weight:700; color:var(--am-navy);">Create an Account</a>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url('home/assets/js/acquimer-theme.js'); ?>?v=2.0"></script>
</body>
</html>
