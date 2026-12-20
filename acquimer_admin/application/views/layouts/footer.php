<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
    </main>

    <footer class="am-footer">
      <div>&copy; <?php echo date('Y'); ?> <strong>AcquiMerge</strong>. All rights reserved.</div>
      <div>Business Marketplace Administration</div>
    </footer>
  </div>
</div>

<!-- Reusable Confirmation Dialog -->
<div class="modal fade" id="amConfirmModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document" style="margin-top:120px;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title am-confirm-title">Confirm Action</h4>
      </div>
      <div class="modal-body">
        <p class="am-confirm-message" style="margin:0;color:#475569;">Are you sure you want to proceed?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="am-btn am-btn-secondary am-btn-sm" data-dismiss="modal">Cancel</button>
        <button type="button" class="am-btn am-btn-danger am-btn-sm am-confirm-submit">Confirm</button>
      </div>
    </div>
  </div>
</div>

<!-- Core JS -->
<script src="<?php echo base_url('home/assets/plugins/jQuery/jQuery-2.1.3.min.js'); ?>"></script>
<script src="<?php echo base_url('home/assets/bootstrap/js/bootstrap.min.js'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('home/assets/plugins/datatables/jquery.dataTables.js'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('home/assets/plugins/datatables/dataTables.bootstrap.js'); ?>" type="text/javascript"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="<?php echo base_url('home/assets/js/acquimer-modern.js'); ?>"></script>
</body>
</html>
