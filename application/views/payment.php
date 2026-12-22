<?php
$bp_doc_title = 'Deal Payment — Buyer Portal';
$bp_active_nav = 'dealpayment';
$bp_page_title = 'Update Deal Payment';
$bp_page_desc = 'Submit payment details, status updates, and supporting proof documents.';
$bp_breadcrumbs = array(
  array('label' => 'Buyer Portal', 'url' => base_url('buyerpanel')),
  array('label' => 'Payments', 'url' => base_url('buyerpanel?tab=dealpayment')),
  array('label' => 'Update Payment', 'url' => null),
);
$bp_sub_actions = '<a href="' . base_url('buyerpanel?tab=dealpayment') . '" class="btn-bp-outline"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Payments</a>';
include(APPPATH . 'views/layouts/buyer_head.php');
?>

<section class="amf-bp-card" aria-label="Update Deal Payment">
  <div class="amf-bp-card-head">
    <div>
      <h2 class="amf-bp-card-title">Payment Submission<?php if (!empty($tax_data['deal_id'])): ?> &middot; DL<?php echo (int)$tax_data['deal_id']; ?><?php endif; ?></h2>
      <p class="amf-bp-card-sub">Provide accurate payment amount, status, date, and upload proof documents.</p>
    </div>
  </div>

  <form method="post" enctype="multipart/form-data">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label" for="dealIdInput">Deal ID</label>
        <input type="text" id="dealIdInput" value="<?php echo !empty($tax_data['deal_id']) ? htmlspecialchars($tax_data['deal_id'], ENT_QUOTES, 'UTF-8') : ''; ?>" name="deal_id" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label" for="amountInput">Payment Amount</label>
        <input type="number" id="amountInput" value="<?php echo !empty($tax_data['payment_amount']) ? htmlspecialchars($tax_data['payment_amount'], ENT_QUOTES, 'UTF-8') : ''; ?>" name="payment_amount" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label" for="statusInput">Payment Status</label>
        <select id="statusInput" name="payment_status" class="form-select">
          <option value="1" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 1) ? 'selected' : ''; ?>>Partial</option>
          <option value="2" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 2) ? 'selected' : ''; ?>>Completed</option>
          <option value="3" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 3) ? 'selected' : ''; ?>>Failed</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Payment Proof</label>
        <div id="fileInputs">
          <input type="file" class="form-control mb-2" name="payment_proof[]">
        </div>
        <button type="button" class="btn-bp-outline py-1 px-2" style="font-size:12px;" onclick="addFileInput()">+ Add More</button>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="dateInput">Payment Date</label>
        <input type="date" id="dateInput" name="payment_date" class="form-control" value="<?php echo !empty($tax_data['payment_date']) ? htmlspecialchars($tax_data['payment_date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top flex-wrap">
      <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? htmlspecialchars($tax_data['id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
      <a href="<?php echo base_url('buyerpanel?tab=dealpayment'); ?>" class="btn-bp-outline">Cancel</a>
      <button type="submit" class="btn-bp-primary"><i class="fa-solid fa-check" aria-hidden="true"></i> Update Payment</button>
    </div>
  </form>
</section>

<?php
$bp_extra_scripts = <<<'BPPJS'
<script>
function addFileInput() {
  var div = document.createElement("div");
  div.innerHTML = '<input type="file" class="form-control mb-2" name="payment_proof[]">';
  document.getElementById("fileInputs").appendChild(div);
}
</script>
BPPJS;
include(APPPATH . 'views/layouts/buyer_footer.php');
?>
