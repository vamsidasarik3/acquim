<?php
$bp_doc_title = 'Asset Closure — Buyer Portal';
$bp_active_nav = 'assetclosure';
$bp_page_title = 'Update Asset Closure';
$bp_page_desc = 'Track closure milestones and add comments for your assigned transaction.';
$bp_breadcrumbs = array(
  array('label' => 'Buyer Portal', 'url' => base_url('buyerpanel')),
  array('label' => 'Asset Closure', 'url' => base_url('buyerpanel?tab=assetclosure')),
  array('label' => 'Update Closure', 'url' => null),
);
$bp_sub_actions = '<a href="' . base_url('buyerpanel?tab=assetclosure') . '" class="btn-bp-outline"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Asset Closure</a>';
include(APPPATH . 'views/layouts/buyer_head.php');
?>

<section class="amf-bp-card" aria-label="Edit Asset Closure">
  <div class="amf-bp-card-head">
    <div>
      <h2 class="amf-bp-card-title">Closure Confirmation<?php if (!empty($tax_data['deal_id'])): ?> &middot; DL<?php echo (int)$tax_data['deal_id']; ?><?php endif; ?></h2>
      <p class="amf-bp-card-sub">Update the current closure status and record your buyer confirmation comment.</p>
    </div>
  </div>

  <form method="post" action="" enctype="multipart/form-data">
    <div class="row g-3">
      <div class="col-md-6">
        <label for="modalStatus" class="form-label">Closure Status</label>
        <select name="closure_status" id="modalStatus" class="form-select">
          <option value="0" <?php echo (isset($tax_data['closure_status']) && $tax_data['closure_status'] == 0) ? 'selected' : ''; ?>>Pending</option>
          <option value="1" <?php echo (isset($tax_data['closure_status']) && $tax_data['closure_status'] == 1) ? 'selected' : ''; ?>>In-Progress</option>
          <option value="2" <?php echo (isset($tax_data['closure_status']) && $tax_data['closure_status'] == 2) ? 'selected' : ''; ?>>Completed</option>
          <option value="3" <?php echo (isset($tax_data['closure_status']) && $tax_data['closure_status'] == 3) ? 'selected' : ''; ?>>Cancelled</option>
        </select>
      </div>
      <div class="col-12">
        <label for="closureComment" class="form-label">Comment</label>
        <textarea name="buyer_comment" id="closureComment" class="form-control" rows="3" placeholder="Enter your comment"><?php echo !empty($tax_data['buyer_comment']) ? htmlspecialchars($tax_data['buyer_comment'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top flex-wrap">
      <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? htmlspecialchars($tax_data['id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
      <a href="<?php echo base_url('buyerpanel?tab=assetclosure'); ?>" class="btn-bp-outline">Cancel</a>
      <button type="submit" class="btn-bp-primary"><i class="fa-solid fa-check" aria-hidden="true"></i> Save Changes</button>
    </div>
  </form>
</section>

<?php include(APPPATH . 'views/layouts/buyer_footer.php'); ?>
