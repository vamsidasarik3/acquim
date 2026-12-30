<?php
/**
 * Buyer Portal Master Layout — Footer Shell
 *
 * Optional var before include:
 *   $bp_extra_scripts (string): Optional page-specific <script> markup
 */
?>
        </main>
      </div>
    </div>
  </div>

  <footer class="amf-bp-footer" aria-label="Buyer Portal Footer">
    <div class="amf-bp-footer-inner">
      <div class="amf-bp-footer-copy">
        <strong>AcquiMerge<sup>&reg;</sup></strong> &middot; &copy; <?php echo date('Y'); ?> All rights reserved.
      </div>
      <nav class="amf-bp-footer-links" aria-label="Utility links">
        <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>">Proposals</a>
        <a href="<?php echo base_url('favorites'); ?>">Saved Deals</a>
        <a href="<?php echo base_url('Welcome/privacy/14'); ?>">FAQ</a>
        <a href="<?php echo base_url('Welcome/privacy/1'); ?>">Privacy Policy</a>
        <a href="<?php echo base_url('Welcome/privacy/2'); ?>">Terms</a>
        <a href="<?php echo base_url('contactus'); ?>">Support</a>
      </nav>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url('home/assets/js/acquimer-ui.js'); ?>?v=1.0"></script>
  <script src="<?php echo base_url('home/assets/js/acquimer-buyer-portal.js'); ?>?v=1.5"></script>
  <?php if (!empty($bp_extra_scripts)) { echo $bp_extra_scripts; } ?>
</body>
</html>
