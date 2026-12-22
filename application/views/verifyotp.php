<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Verify Email OTP')); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
      <h2>Confirm Your Email Address</h2>
      <p>Complete email verification to submit your registration for admin review and unlock AcquiMerge deal access.</p>
      <div class="amf-auth-perk"><i class="fa-solid fa-user-check"></i><span>Protects deal confidentiality across all members</span></div>
    </div>
    <div style="font-size:12px; color:rgba(255,255,255,0.55); margin-top:28px;">&copy; <?php echo date('Y'); ?> AcquiMerge&reg;. All rights reserved.</div>
  </div>

  <div class="amf-auth-main d-flex flex-column justify-content-center">
    <a href="<?php echo base_url('index'); ?>" class="amf-auth-close" aria-label="Back to Home"><i class="fa-solid fa-xmark"></i></a>

    <h1 class="amf-auth-title">Verify Email OTP</h1>
    <p class="amf-auth-sub">Enter the 6-digit verification code sent to your email.</p>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
      <script>
        Swal.fire({ icon: 'success', title: 'Verified', text: <?php echo json_encode($this->session->flashdata('success')); ?>, confirmButtonColor: '#071B30', timer: 3000 })
          .then(function () { window.location.href = "<?php echo base_url('login'); ?>"; });
      </script>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <form role="form" enctype="multipart/form-data" method="post" action="">
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-key"></i></span>
        <input type="password" id="otp" name="otp" placeholder="Enter 6-digit OTP" required>
        <span class="toggler-eye" title="Show/Hide OTP"><i class="fa-solid fa-eye-slash"></i></span>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:13px;">
        <span class="text-muted">OTP expires in:</span>
        <strong id="timer" style="color:var(--am-danger);">05:00</strong>
      </div>

      <button class="amf-btn amf-btn-gold w-100" id="verifyBtn" type="submit" style="height:46px;">
        Verify OTP <i class="fa-solid fa-check"></i>
      </button>
    </form>

    <div class="text-center mt-4" style="font-size:13.5px; color:var(--am-muted);">
      Back to <a href="<?php echo base_url('login'); ?>" style="font-weight:700; color:var(--am-navy);">Log In</a>
    </div>
  </div>
</div>

<script src="<?php echo base_url('home/assets/js/acquimer-theme.js'); ?>?v=3.0"></script>
<script>
  (function () {
    var timeLeft = 300;
    var timerEl = document.getElementById('timer');
    var verifyBtn = document.getElementById('verifyBtn');
    var interval = setInterval(function () {
      var m = Math.floor(timeLeft / 60);
      var s = timeLeft % 60;
      if (timerEl) { timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0'); }
      if (timeLeft <= 0) {
        clearInterval(interval);
        if (timerEl) timerEl.textContent = 'Expired';
        if (verifyBtn) verifyBtn.disabled = true;
      }
      timeLeft--;
    }, 1000);
  })();
</script>
</body>
</html>
