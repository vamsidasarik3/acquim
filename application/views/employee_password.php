<?php $this->load->view('layouts/auth_head', array('auth_title' => 'Employee Password Setup')); ?>

<div class="amf-auth-shell is-compact">
  <div class="amf-auth-main">
    <a href="<?php echo base_url('index'); ?>" class="amf-auth-close" aria-label="Back to Home"><i class="fa-solid fa-xmark"></i></a>

    <div class="text-center mb-3">
      <div class="amf-why-icon mb-2" style="width:56px;height:56px;font-size:22px;"><i class="fa-solid fa-id-badge"></i></div>
      <h1 class="amf-auth-title">Create Your Password</h1>
      <p class="amf-auth-sub mb-0">AcquiMerge Secure Employee Access</p>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo base_url('Welcome/save_employee_password'); ?>">
      <input type="hidden" name="token" value="your-token-goes-here">
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-envelope"></i></span>
        <input type="email" id="email" name="email" placeholder="Work Email Address" required>
      </div>
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-lock"></i></span>
        <input type="password" id="password" name="password" placeholder="New Password" required>
        <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
      </div>
      <div class="amf-auth-field">
        <span class="amf-field-icon"><i class="fa-solid fa-lock"></i></span>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
      </div>
      <button type="submit" class="amf-btn amf-btn-gold w-100" style="height:46px;">
        Set Password <i class="fa-solid fa-check"></i>
      </button>
    </form>
  </div>
</div>

<script src="<?php echo base_url('home/assets/js/acquimer-theme.js'); ?>?v=2.0"></script>
</body>
</html>
