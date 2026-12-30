<?php
$sp_doc_title = 'Edit Proposal — Seller Portal';
$sp_page_title = 'Edit Proposal';
$sp_page_subtitle = 'Update financial details, timelines, deal manager contacts, and supporting documents.';
$sp_active_nav = 'postoppo';
$sp_breadcrumbs = array(
  array('label' => 'Seller Portal', 'url' => base_url('sellerpanel')),
  array('label' => 'Deal Management', 'url' => base_url('sellerpanel?tab=postoppo')),
  array('label' => 'My Proposals', 'url' => base_url('sellerpanel?tab=postoppo')),
  array('label' => 'Edit Proposal', 'url' => null),
);
$sp_header_actions = '<a href="' . base_url('sellerpanel?tab=postoppo') . '" class="btn-sp-outline"><i class="fa-solid fa-arrow-left"></i> Back to Proposals</a>';
include(APPPATH . 'views/layouts/seller_head.php');
?>

<div class="amf-sp-panel mb-0">
  <div class="amf-sp-panel-header">
    <div>
      <h2 class="amf-sp-panel-title">Proposal Details</h2>
      <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Update pricing, deal manager contact details, documents, and description.</p>
    </div>
  </div>
<form id="proposalForm" action="<?= base_url('Welcome/saveoppounity') ?>" method="POST" enctype="multipart/form-data">
  <div class="row mb-3">
    <!-- Proposal Title -->
    <div class="col-md-4">
      <label>Proposal Title / Name *</label>
      <input type="text" name="opportunity_title"  
          value="<?= !empty($tax_data['opportunity_title']) ? htmlspecialchars($tax_data['opportunity_title']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>

    <!-- Proposal Amount -->
    <div class="col-md-4">
      <label>Proposal Amount *</label>
      <input type="number" name="opportunity_offer_price"  
          value="<?= !empty($tax_data['opportunity_offer_price']) ? htmlspecialchars($tax_data['opportunity_offer_price']) : '' ?>"  
          class="form-control form-control-sm" min="0" required>
    </div>

    <!-- Proposal Currency -->
    
   <div class="col-md-4">
  <label>Proposal Currency *</label>
  <div style="display: flex; gap: 8px;">
    <select id="opportunity_currency" 
            name="opportunity_currency" 
            class="form-control" 
            style="border-radius: 8px; width: 50%;">
      <option value="">Select</option>
      <option value="INR">INR</option>
      <option value="USD">USD</option>
      <option value="other">Other</option>
    </select>

    <input type="text" 
           id="custom_currency" 
           name="opportunity_currency" 
           class="form-control" 
           placeholder="Enter custom currency" 
           style="border-radius: 8px; width: 50%; display: none;">
  </div>
</div>

<script>
  const dropdown = document.getElementById('opportunity_currency');
  const customInput = document.getElementById('custom_currency');

  dropdown.addEventListener('change', function() {
    if (this.value === 'other') {
      customInput.style.display = 'block';
      customInput.required = true;
    } else {
      customInput.style.display = 'none';
      customInput.value = '';
      customInput.required = false;
    }
  });
</script>

    <!-- No of Employees -->
    <div class="col-md-4">
      <label class="form-label">Number of Employees</label>
      <input type="number" 
             value="<?= !empty($tax_data['no_of_employee']) ? htmlspecialchars($tax_data['no_of_employee']) : '' ?>" 
             name="no_of_employee" 
             class="form-control form-control-sm" min="0">
    </div>

    <!-- Business Category -->
    <div class="col-md-4">
      <label class="form-label">Business Category</label>
      <select id="eoCategory"
              name="category"
              class="form-control form-control-sm"
              data-subcategory-target="#eoSubcategory"
              data-subcategories-url="<?php echo base_url('get_subcategories'); ?>"
              style="width: 100%;">
        <option value="">Select Category</option>
        <?php 
          if(!empty($taxlist)){
            foreach($taxlist as $value){
              $selected = (!empty($tax_data['category']) && (int)$tax_data['category'] === (int)$value['id']) ? 'selected' : '';
              echo "<option value='" . (int)$value['id'] . "' {$selected}>" . htmlspecialchars(trim($value['category_name']), ENT_QUOTES, 'UTF-8') . "</option>";
            }
          }
        ?>
      </select>
    </div>

    <!-- Business Subcategory -->
    <div class="col-md-4">
      <label class="form-label">Subcategory</label>
      <?php
        $eo_sel_sub = !empty($tax_data['subcategory_id']) ? (int)$tax_data['subcategory_id'] : 0;
        $eo_subs = !empty($subcategories) ? $subcategories : array();
      ?>
      <select id="eoSubcategory"
              name="subcategory_id"
              class="form-control form-control-sm"
              data-placeholder="Select Subcategory (Optional)"
              data-empty-label="No subcategories available"
              data-no-parent-label="Select category first"
              data-selected-subcategory="<?php echo $eo_sel_sub > 0 ? $eo_sel_sub : ''; ?>"
              style="width: 100%;"
              <?php echo empty($eo_subs) ? 'disabled' : ''; ?>>
        <?php if (empty($tax_data['category'])): ?>
          <option value="">Select category first</option>
        <?php elseif (empty($eo_subs)): ?>
          <option value="">No subcategories available</option>
        <?php else: ?>
          <option value="">Select Subcategory (Optional)</option>
          <?php foreach ($eo_subs as $sub): ?>
            <option value="<?php echo (int)$sub['id']; ?>" <?php echo ($eo_sel_sub === (int)$sub['id']) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars(trim($sub['subcategory_name']), ENT_QUOTES, 'UTF-8'); ?>
            </option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>

    <!-- Business Name -->
    <div class="col-md-4">
      <label class="form-label">Business Name</label>
      <select name="business_id" class="form-control form-control-sm" style="width: 100%;">
        <option value="">Select Business</option>
        <?php 
          if(!empty($taxlist11)){
            foreach($taxlist11 as $value){
              $selected = (!empty($tax_data['business_id']) && $tax_data['business_id'] == $value['id']) ? 'selected' : '';
              echo "<option value='{$value['id']}' {$selected}>{$value['company_name']}</option>";
            }
          }
        ?>
      </select>
    </div>

    <!-- Proposal Category -->
    <div class="col-md-4">
      <label class="form-label">Proposal Category</label>
      <select name="oppounity_category" class="form-control form-control-sm">
        <option value="">Select Category</option>
        <option value="1" <?= (!empty($tax_data['oppounity_category']) && $tax_data['oppounity_category'] == '1') ? 'selected' : '' ?>>Acquisition</option>
        <option value="2" <?= (!empty($tax_data['oppounity_category']) && $tax_data['oppounity_category'] == '2') ? 'selected' : '' ?>>Mergers</option>
        <option value="3" <?= (!empty($tax_data['oppounity_category']) && $tax_data['oppounity_category'] == '3') ? 'selected' : '' ?>>Equity</option>
      </select>
    </div>
  </div>


  <div class="row mb-3">
    <div class="col-md-4">
      <label>Offer Start Date *</label>
      <input type="date" name="offer_start_date" 
             value="<?= !empty($tax_data['offer_start_date']) ? $tax_data['offer_start_date'] : '' ?>" 
             class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
      <label>Offer End Date</label>
      <input type="date" name="offer_end_date" 
             value="<?= !empty($tax_data['offer_end_date']) ? $tax_data['offer_end_date'] : '' ?>" 
             class="form-control form-control-sm">
    </div>
    <div class="col-md-4">
      <label>Brokers Allowed? *</label>
      <select name="brokers_allowed" class="form-control form-control-sm" required>
        <option value="">Select</option>
        <option value="Yes" <?= (!empty($tax_data['brokers_allowed']) && $tax_data['brokers_allowed'] == 'Yes') ? 'selected' : '' ?>>Yes</option>
        <option value="No" <?= (!empty($tax_data['brokers_allowed']) && $tax_data['brokers_allowed'] == 'No') ? 'selected' : '' ?>>No</option>
      </select>
    </div>
  </div>

  <!-- Commission Details -->
  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label d-block">Commission Type</label>
      <label><input type="radio" name="commission_type" value="fixed" <?= (!empty($tax_data['commission_type']) && $tax_data['commission_type'] == 'fixed') ? 'checked' : '' ?>> Fixed</label>
      <label class="ms-3"><input type="radio" name="commission_type" value="percentage" <?= (!empty($tax_data['commission_type']) && $tax_data['commission_type'] == 'percentage') ? 'checked' : '' ?>> Percentage</label>
    </div>
    <div class="col-md-4">
      <label>Commission for Brokers</label>
      <input type="number" name="commission_percentage" 
             value="<?= !empty($tax_data['commission_percentage']) ? htmlspecialchars($tax_data['commission_percentage']) : '' ?>" 
             class="form-control form-control-sm" min="0">
    </div>
    <div class="col-md-4">
      <label>No. of Brokers Required</label>
      <input type="number" name="no_of_broker" 
             value="<?= !empty($tax_data['no_of_broker']) ? htmlspecialchars($tax_data['no_of_broker']) : '' ?>" 
             class="form-control form-control-sm" min="0">
    </div>
  </div>

  <!-- Deal Manager Info -->
  <div class="row mb-3">
    <div class="col-md-4">
      <label>Deal Manager's Name *</label>
      <input type="text" name="deal_manager_name" 
             value="<?= !empty($tax_data['deal_manager_name']) ? htmlspecialchars($tax_data['deal_manager_name']) : '' ?>" 
             class="form-control form-control-sm" required>
    </div>
    
    <div class="col-md-4">
  <label>Deal Manager's Phone *</label>
  <div class="input-group">
    <!-- Country Code Dropdown -->
    <select name="country_code" class="form-select form-select-sm" style="max-width: 90px;" required>
      <option value="+91" selected>+91 🇮🇳</option>
      <option value="+1">+1 🇺🇸</option>
      <option value="+44">+44 🇬🇧</option>
      <option value="+61">+61 🇦🇺</option>
      <option value="+971">+971 🇦🇪</option>
    </select>

    <!-- 10 Digit Phone Input -->
    <input type="tel"
           name="deal_manager_phone" value="<?= !empty($tax_data['deal_manager_phone']) ? htmlspecialchars($tax_data['deal_manager_phone']) : '' ?>" 
           class="form-control form-control-sm"
           placeholder="Enter 10-digit number"
           pattern="[0-9]{10}"
           maxlength="10"
           minlength="10"
           required>
  </div>
  <small class="text-muted">Include only 10 digits (e.g. 9876543210)</small>
</div>

    <div class="col-md-4">
      <label>Deal Manager's Email</label>
      <input type="email" name="deal_manager_email" 
             value="<?= !empty($tax_data['deal_manager_email']) ? htmlspecialchars($tax_data['deal_manager_email']) : '' ?>" 
             class="form-control form-control-sm">
    </div>
  </div>

  <?php
    $eo_tag_options = !empty($available_tags) ? $available_tags : array();
    $eo_selected_tags = !empty($selected_tag_ids) ? array_map('intval', $selected_tag_ids) : array();
  ?>
  <div class="row mb-3">
    <div class="col-md-12">
      <label class="form-label">Proposal Tags <small class="text-muted">(optional — search &amp; select multiple)</small></label>
      <div class="am-tag-picker" id="sellerEditProposalTagPicker" data-input-name="tag_ids[]" data-placeholder="Search and select active tags...">
        <script type="application/json" class="am-tag-options"><?php echo json_encode($eo_tag_options); ?></script>
        <script type="application/json" class="am-tag-selected"><?php echo json_encode($eo_selected_tags); ?></script>
      </div>
    </div>
  </div>
  <script src="<?php echo base_url('home/assets/js/acquimer-tag-picker.js?v=1.0'); ?>"></script>

  <!-- File Uploads -->
  <div class="row mb-3">
    <!-- Proposal Documents -->
   <div class="col-md-4">
  <label class="form-label">Proposal Documents</label><br>

  <?php 
  if (!empty($tax_data['perposal_doc'])):
      // Decode safely
      $docs = is_array($tax_data['perposal_doc']) ? $tax_data['perposal_doc'] : json_decode($tax_data['perposal_doc'], true);
      if (!empty($docs) && is_array($docs)):
          foreach ($docs as $doc_idx => $doc):
              $doc_path = base_url("upload/channels/") . $doc;
              $doc_dl_url = base_url("Welcome/file/proposal/" . (int)($tax_data['id'] ?? 0) . "/" . (int)$doc_idx . "?download=1");
              $extension = strtolower(pathinfo($doc, PATHINFO_EXTENSION));
              $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
  ?>
              <?php if (in_array($extension, $image_extensions)): ?>
                  <!-- Show image if uploaded -->
                  <img src="<?= $doc_path ?>" 
                       alt="Document" 
                       style="width: 100px; height: auto; margin: 5px; border-radius: 6px;">
              <?php else: ?>
                  <!-- Non-image file like PDF (served via authenticated endpoint) -->
                  <a href="<?= $doc_dl_url ?>" style="margin: 5px; display:inline-block;">
                      <img src="<?php echo base_url(); ?>upload/channels/download.png" 
                           alt="Download File" 
                           style="width: 40px;">
                  </a>
              <?php endif; ?>
  <?php 
          endforeach;
      endif;
  endif;
  ?>

  <div id="fileInputs">
    <input type="file" class="form-control form-control-sm mb-2" name="perposal_doc[]">
  </div>
  <button type="button" class="btn btn-secondary btn-sm" onclick="addFileInput()">+ Add More</button>
</div>


   <div class="col-md-4">
  <label class="form-label">Proposal Images</label><br>

  <?php 
  if (!empty($tax_data['image'])):
      // Decode safely
      $images = is_array($tax_data['image']) ? $tax_data['image'] : json_decode($tax_data['image'], true);
      if (!empty($images) && is_array($images)):
          foreach ($images as $img):
              $img_path = base_url("upload/channels/") . $img;
              $extension = strtolower(pathinfo($img, PATHINFO_EXTENSION));
              $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
  ?>
              <?php if (in_array($extension, $image_extensions)): ?>
                  <!-- Show image preview -->
                  <img src="<?= $img_path ?>" 
                       alt="Image" 
                       style="width: 100px; height: auto; margin: 5px; border-radius: 6px;">
              <?php else: ?>
                  <!-- Non-image file (show download icon) -->
                  <a href="<?= $img_path ?>" download style="margin: 5px; display:inline-block;">
                      <img src="<?php echo base_url(); ?>upload/channels/download.png" 
                           alt="Download" 
                           style="width: 40px;">
                  </a>
              <?php endif; ?>
  <?php 
          endforeach;
      endif;
  endif;
  ?>

  <div id="imagefileInputs">
    <input type="file" class="form-control form-control-sm mb-2" name="image[]">
  </div>
  <button type="button" class="btn btn-secondary btn-sm" onclick="imageFileInput()">+ Add More</button>
</div>

  </div>

  <script>
    function addFileInput() {
      let div = document.createElement("div");
      div.innerHTML = `<input type="file" class="form-control form-control-sm mb-2" name="perposal_doc[]">`;
      document.getElementById("fileInputs").appendChild(div);
    }

    function imageFileInput() {
      let div = document.createElement("div");
      div.innerHTML = `<input type="file" class="form-control form-control-sm mb-2" name="image[]">`;
      document.getElementById("imagefileInputs").appendChild(div);
    }
  </script>

  <!-- Description -->
  <div class="mb-3">
    <label>Proposal Description *</label>
    <textarea name="opportunity_description" class="form-control form-control-sm" rows="5" required><?= !empty($tax_data['opportunity_description']) ? htmlspecialchars($tax_data['opportunity_description']) : '' ?></textarea>
  </div>

  <!-- Hidden ID & Submit -->
  <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top flex-wrap">
    <input type="hidden" name="id" value="<?= !empty($tax_data['id']) ? $tax_data['id'] : '' ?>">
    <a href="<?php echo base_url('sellerpanel?tab=postoppo'); ?>" class="btn-sp-outline"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Cancel</a>
    <button type="submit" class="btn-sp-primary"><i class="fa-solid fa-check" aria-hidden="true"></i> Save Proposal</button>
  </div>
</form>

</div>

<?php
$sp_extra_scripts = '<script src="' . base_url('home/assets/js/acquimer-category-cascade.js') . '?v=1.0"></script>';
include(APPPATH . 'views/layouts/seller_footer.php');
?>
