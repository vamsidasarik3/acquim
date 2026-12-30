<?php
/**
 * Seller Portal Master Layout — Footer Shell
 *
 * Optional variables before include:
 *   $sp_extra_scripts (string): Optional page-specific <script> markup
 */
?>
      </main>

      <div class="amf-sp-footer-wrap">
        <?php include(APPPATH . 'views/partials/seller_footer_bar.php'); ?>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url('home/assets/js/acquimer-ui.js'); ?>?v=1.0"></script>
  <script src="<?php echo base_url('home/assets/js/acquimer-seller-portal.js'); ?>?v=1.2"></script>
  <?php if (!empty($sp_extra_scripts)) { echo $sp_extra_scripts; } ?>
</body>
</html>
