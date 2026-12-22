<?php
/**
 * Reusable Seller Portal Workspace Footer
 * Clean, compact enterprise B2B footer scoped exclusively to the Seller Portal.
 * The public website footer (application/views/footer.php) remains untouched.
 */
?>
<footer class="amf-sp-footer" aria-label="Seller Portal Footer">
  <div class="amf-sp-footer-inner">
    <div class="amf-sp-footer-copy">
      <span class="amf-sp-footer-brand">AcquiMerge<sup>&reg;</sup></span>
      <span class="amf-sp-footer-sep" aria-hidden="true">&middot;</span>
      <span>&copy; <?php echo date('Y'); ?> All rights reserved.</span>
    </div>

    <nav class="amf-sp-footer-links" aria-label="Seller Portal utility links">
      <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>">Opportunities</a>
      <a href="<?php echo base_url('Welcome/aboutus/4'); ?>">About</a>
      <a href="<?php echo base_url('Welcome/privacy/14'); ?>">FAQ</a>
      <a href="<?php echo base_url('Welcome/privacy/1'); ?>">Privacy Policy</a>
      <a href="<?php echo base_url('Welcome/privacy/2'); ?>">Terms</a>
      <a href="<?php echo base_url('contactus'); ?>">Contact Support</a>
    </nav>
  </div>
</footer>
