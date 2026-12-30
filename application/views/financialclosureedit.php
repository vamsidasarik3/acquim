<?php
$sp_doc_title = 'Edit Financial Closure — Seller Portal';
$sp_page_title = 'Edit Financial Closure';
$sp_page_subtitle = 'Update transaction value, agreement status, closure file, and notes.';
$sp_active_nav = 'financialclosure';
$sp_breadcrumbs = array(
  array('label' => 'Seller Portal', 'url' => base_url('sellerpanel')),
  array('label' => 'Deal Completion', 'url' => base_url('sellerpanel?tab=financialclosure')),
  array('label' => 'Financial Closure', 'url' => base_url('sellerpanel?tab=financialclosure')),
  array('label' => 'Edit', 'url' => null),
);
$sp_header_actions = '<a href="' . base_url('sellerpanel?tab=financialclosure') . '" class="btn-sp-outline"><i class="fa-solid fa-arrow-left"></i> Back to Financial Closure</a>';
include(APPPATH . 'views/layouts/seller_head.php');
?>

<div class="amf-sp-panel mb-0">
  <div class="amf-sp-panel-header">
    <div>
      <h2 class="amf-sp-panel-title">Financial Closure Details</h2>
      <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Update transaction value, agreement status, closure file, and notes.</p>
    </div>
  </div>
 <form method="post" enctype="multipart/form-data">
  <div class="row mb-3">
    <!-- Deal ID -->
    <div class="col-md-4">
      <label class="form-label">Deal ID</label>
      <input type="text" name="deal_id" 
             class="form-control form-control-sm"
             value="<?php echo !empty($tax_data['deal_id']) ? $tax_data['deal_id'] : ''; ?>">
    </div>

    <!-- Deal Amount -->
    <div class="col-md-4">
      <label class="form-label">Deal Amount</label>
      <input type="number" name="transation_value" 
             class="form-control form-control-sm"
             value="<?php echo !empty($tax_data['transation_value']) ? $tax_data['transation_value'] : ''; ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Agreement Status</label>
      <select name="payment_status" class="form-control form-control-sm">
        <option value="1" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 1) ? 'selected' : ''; ?>>Pending</option>
        <option value="2" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 2) ? 'selected' : ''; ?>>Completed</option>
        <option value="3" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 3) ? 'selected' : ''; ?>>Rejected</option>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <!-- Agreement File -->
    <div class="col-md-4">
      <label class="form-label">Closure File</label>
      <input type="file" class="form-control form-control-sm mb-2" name="agreement_file">
      <?php if (!empty($tax_data['agreement_file'])): 
          $files = json_decode($tax_data['agreement_file'], true);
          if (is_array($files)): 
              foreach ($files as $f): ?>
                <a href="<?php echo base_url('Welcome/file/financial/' . (int)($tax_data['id'] ?? 0) . '/agreement_file'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars((string)$f, ENT_QUOTES, 'UTF-8'); ?></a><br>
              <?php endforeach; 
          endif; 
      endif; ?>
    </div>

    <!-- Date Created -->
    <div class="col-md-4">
      <label class="form-label">Date Created</label>
      <input type="date" name="closer_date" 
             class="form-control"
             value="<?php echo !empty($tax_data['closer_date']) ? $tax_data['closer_date'] : ''; ?>">
    </div>
  </div>

  <!-- Comment -->
  <div class="row mb-3">
    <div class="col-md-12">
      <label class="form-label">Comment</label>
      <textarea name="comment" class="form-control" rows="2" placeholder="Enter your comment"><?php echo !empty($tax_data['comment']) ? $tax_data['comment'] : ''; ?></textarea>
    </div>
  </div>

  <!-- Hidden ID -->
  <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

  <!-- Submit -->
  <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top flex-wrap">
    <a href="<?php echo base_url('sellerpanel?tab=financialclosure'); ?>" class="btn-sp-outline"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Cancel</a>
    <button type="submit" class="btn-sp-primary"><i class="fa-solid fa-check" aria-hidden="true"></i> Save Changes</button>
  </div>
</form>
</div>

<?php include(APPPATH . 'views/layouts/seller_footer.php'); ?>