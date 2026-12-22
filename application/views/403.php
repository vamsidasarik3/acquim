<?php $this->load->view('layouts/auth_head', array('auth_title' => '403 Forbidden')); ?>
<div class="amf-error-card">
  <div class="amf-error-code">403</div>
  <h2 class="amf-serif mb-2">Access Restricted</h2>
  <p class="text-muted mb-4">You do not have permission to view this page. Please sign in with an authorized account.</p>
  <div class="d-flex justify-content-center gap-2 flex-wrap">
    <a href="<?php echo base_url('login'); ?>" class="amf-btn amf-btn-navy">Log In</a>
    <a href="<?php echo base_url('index'); ?>" class="amf-btn amf-btn-gold"><i class="fa-solid fa-house"></i> Back to Home</a>
  </div>
</div>
</body>
</html>
