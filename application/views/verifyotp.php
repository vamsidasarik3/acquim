<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Verify Email OTP')); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$v_email      = isset($verify_email) ? (string)$verify_email : (string)$this->session->userdata('verify_email');
$rem_sec      = isset($remaining_seconds) ? (int)$remaining_seconds : 300;
$cd_sec       = isset($cooldown_seconds) ? (int)$cooldown_seconds : 0;
$can_change   = !isset($can_change_email) || !empty($can_change_email);
?>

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
    <p class="amf-auth-sub">
      Enter the 6-digit verification code sent to
      <strong style="color:#071B30;"><?php echo htmlspecialchars($v_email, ENT_QUOTES, 'UTF-8'); ?></strong>.
    </p>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8'); ?></div>
      <script>
        Swal.fire({ icon: 'success', title: 'Verified', text: <?php echo json_encode($this->session->flashdata('success')); ?>, confirmButtonColor: '#071B30', timer: 3000 })
          .then(function () { window.location.href = "<?php echo base_url('login'); ?>"; });
      </script>
    <?php endif; ?>

    <?php if ($this->session->flashdata('otp_info')): ?>
      <div class="alert alert-info"><?php echo htmlspecialchars($this->session->flashdata('otp_info'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo base_url('verifyotp'); ?>">
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-key"></i></span>
        <input type="text"
               id="otp"
               name="otp"
               inputmode="numeric"
               pattern="[0-9]{6}"
               maxlength="6"
               autocomplete="one-time-code"
               placeholder="Enter 6-digit OTP"
               required>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:13px;">
        <span class="text-muted">OTP expires in:</span>
        <strong id="timer" style="color:var(--am-danger);">05:00</strong>
      </div>

      <button class="amf-btn amf-btn-gold w-100" id="verifyBtn" type="submit" style="height:46px;" <?php echo ($rem_sec <= 0) ? 'disabled' : ''; ?>>
        Verify OTP <i class="fa-solid fa-check"></i>
      </button>
    </form>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-3 border-top" style="font-size:13px;">
      <form method="post" action="<?php echo base_url('resend_signup_otp'); ?>" class="m-0">
        <button type="submit" id="resendBtn" class="btn btn-link p-0 text-decoration-none fw-semibold" style="color:#071B30;" <?php echo ($cd_sec > 0) ? 'disabled' : ''; ?>>
          <?php echo ($cd_sec > 0) ? ('Resend OTP in <span id="cdSec">' . $cd_sec . '</span>s') : 'Resend OTP'; ?>
        </button>
      </form>

      <?php if ($can_change): ?>
        <button type="button" id="toggleChangeEmail" class="btn btn-link p-0 text-decoration-none" style="color:#64748B;">
          Change Email
        </button>
      <?php endif; ?>
    </div>

    <?php if ($can_change): ?>
      <form id="changeEmailForm" method="post" action="<?php echo base_url('change_signup_email'); ?>" class="mt-3 p-3 rounded border bg-light" style="display:none;">
        <label class="form-label small fw-semibold mb-1" for="new_email">New Email Address</label>
        <div class="d-flex gap-2">
          <input type="email" id="new_email" name="new_email" class="form-control form-control-sm" placeholder="name@company.com" required>
          <button type="submit" class="amf-btn amf-btn-navy" style="padding:6px 14px;font-size:12.5px;">Update</button>
        </div>
      </form>
    <?php endif; ?>

    <div class="text-center mt-4" style="font-size:13.5px; color:var(--am-muted);">
      Back to <a href="<?php echo base_url('login'); ?>" style="font-weight:700; color:var(--am-navy);">Log In</a>
    </div>
  </div>
</div>

<script src="<?php echo base_url('home/assets/js/acquimer-theme.js'); ?>?v=3.0"></script>
<script>
  (function () {
    var timeLeft = <?php echo (int)$rem_sec; ?>;
    var timerEl = document.getElementById('timer');
    var verifyBtn = document.getElementById('verifyBtn');

    function renderExpiry() {
      if (!timerEl) return;
      if (timeLeft <= 0) {
        timerEl.textContent = 'Expired';
        if (verifyBtn) verifyBtn.disabled = true;
        return;
      }
      var m = Math.floor(timeLeft / 60);
      var s = timeLeft % 60;
      timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }
    renderExpiry();
    var expInt = setInterval(function () {
      timeLeft--;
      renderExpiry();
      if (timeLeft <= 0) clearInterval(expInt);
    }, 1000);

    var cdLeft = <?php echo (int)$cd_sec; ?>;
    var resendBtn = document.getElementById('resendBtn');
    if (cdLeft > 0 && resendBtn) {
      var cdInt = setInterval(function () {
        cdLeft--;
        if (cdLeft <= 0) {
          clearInterval(cdInt);
          resendBtn.disabled = false;
          resendBtn.textContent = 'Resend OTP';
        } else {
          resendBtn.innerHTML = 'Resend OTP in <span id="cdSec">' + cdLeft + '</span>s';
        }
      }, 1000);
    }

    var toggleBtn = document.getElementById('toggleChangeEmail');
    var ceForm = document.getElementById('changeEmailForm');
    if (toggleBtn && ceForm) {
      toggleBtn.addEventListener('click', function () {
        ceForm.style.display = (ceForm.style.display === 'none') ? 'block' : 'none';
      });
    }
  })();
</script>
</body>
</html>