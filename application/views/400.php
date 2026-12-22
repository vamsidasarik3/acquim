<?php $this->load->view('layouts/auth_head', array('auth_title' => '400 Bad Request')); ?>
<div class="amf-error-card">
  <div class="amf-error-code">400</div>
  <h2 class="amf-serif mb-2">Bad Request</h2>
  <p class="text-muted mb-4">Your request could not be processed. Please check the URL or return to the AcquiMerge homepage.</p>
  <a href="<?php echo base_url('index'); ?>" class="amf-btn amf-btn-gold"><i class="fa-solid fa-house"></i> Back to Home</a>
</div>
</body>
</html>
