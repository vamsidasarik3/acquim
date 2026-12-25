<?php
$sp_doc_title = 'Edit Business — Seller Portal';
$sp_page_title = 'Edit Business Profile';
$sp_page_subtitle = 'Update your company details, registration information, and category.';
$sp_active_nav = 'postdeal';
$sp_breadcrumbs = array(
  array('label' => 'Seller Portal', 'url' => base_url('sellerpanel')),
  array('label' => 'Business Management', 'url' => base_url('sellerpanel?tab=postdeal')),
  array('label' => 'My Businesses', 'url' => base_url('sellerpanel?tab=postdeal')),
  array('label' => 'Edit Business', 'url' => null),
);
$sp_header_actions = '<a href="' . base_url('sellerpanel?tab=postdeal') . '" class="btn-sp-outline"><i class="fa-solid fa-arrow-left"></i> Back to Businesses</a>';
include(APPPATH . 'views/layouts/seller_head.php');
?>

<div class="amf-sp-panel mb-0">
  <div class="amf-sp-panel-header">
    <div>
      <h2 class="amf-sp-panel-title">Business Information</h2>
      <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Update registration, location, and classification details for this business.</p>
    </div>
  </div>
<form id="proposalForm" 
      action="<?= base_url('Welcome/editbusiness/' . (!empty($tax_data['id']) ? $tax_data['id'] : '')) ?>" 
      method="POST" 
      enctype="multipart/form-data">

  <div class="row mb-3">
    <!-- Proposal Title -->
    <div class="col-md-4">
      <label>Company Name *</label>
      <input type="text" name="company_name"  
          value="<?= !empty($tax_data['company_name']) ? htmlspecialchars($tax_data['company_name']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>

    <!-- Proposal Amount -->
    <div class="col-md-4">
      <label>Type *</label>
      <input type="text" name="type"  
          value="<?= !empty($tax_data['type']) ? htmlspecialchars($tax_data['type']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>

    <!-- Proposal Currency -->
    <div class="col-md-4">
      <label>Industry *</label>
      <input type="text" name="industry"  
          value="<?= !empty($tax_data['industry']) ? htmlspecialchars($tax_data['industry']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>


 <!-- Proposal Amount -->
    <div class="col-md-4">
      <label>Country *</label>
      <input type="text" name="country"  
          value="<?= !empty($tax_data['country']) ? htmlspecialchars($tax_data['country']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>

    <!-- Proposal Currency -->
    <div class="col-md-4">
      <label>Headquarters Address *</label>
      <input type="text" name="headquater"  
          value="<?= !empty($tax_data['headquater']) ? htmlspecialchars($tax_data['headquater']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>
     <div class="col-md-4">
      <label>Legel Structure *</label>
      <input type="text" name="leger_structure"  
          value="<?= !empty($tax_data['leger_structure']) ? htmlspecialchars($tax_data['leger_structure']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
      <label>Registration / CIN *</label>
      <input type="text" name="cin"  
          value="<?= !empty($tax_data['cin']) ? htmlspecialchars($tax_data['cin']) : '' ?>"  
          class="form-control form-control-sm" required>
    </div>


    <!-- No of Employees -->
    <div class="col-md-4">
      <label class="form-label">Number of Employees</label>
      <input type="number" 
             value="<?= !empty($tax_data['no_of_employee']) ? htmlspecialchars($tax_data['no_of_employee']) : '' ?>" 
             name="no_of_employee" 
             class="form-control form-control-sm">
    </div>

    <!-- Business Category -->
    <div class="col-md-4">
      <label class="form-label">Business Category</label>
      <select id="ebCategory"
              name="category"
              class="form-control form-control-sm"
              data-subcategory-target="#ebSubcategory"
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
        $eb_sel_sub = !empty($tax_data['subcategory_id']) ? (int)$tax_data['subcategory_id'] : 0;
        $eb_subs = !empty($subcategories) ? $subcategories : array();
      ?>
      <select id="ebSubcategory"
              name="subcategory_id"
              class="form-control form-control-sm"
              data-placeholder="Select Subcategory (Optional)"
              data-empty-label="No subcategories available"
              data-no-parent-label="Select category first"
              data-selected-subcategory="<?php echo $eb_sel_sub > 0 ? $eb_sel_sub : ''; ?>"
              style="width: 100%;"
              <?php echo empty($eb_subs) ? 'disabled' : ''; ?>>
        <?php if (empty($tax_data['category'])): ?>
          <option value="">Select category first</option>
        <?php elseif (empty($eb_subs)): ?>
          <option value="">No subcategories available</option>
        <?php else: ?>
          <option value="">Select Subcategory (Optional)</option>
          <?php foreach ($eb_subs as $sub): ?>
            <option value="<?php echo (int)$sub['id']; ?>" <?php echo ($eb_sel_sub === (int)$sub['id']) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars(trim($sub['subcategory_name']), ENT_QUOTES, 'UTF-8'); ?>
            </option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>

   
  </div>

  <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top flex-wrap">
    <input type="hidden" name="id" value="<?= !empty($tax_data['id']) ? $tax_data['id'] : '' ?>">
    <a href="<?php echo base_url('sellerpanel?tab=postdeal'); ?>" class="btn-sp-outline"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Cancel</a>
    <button type="submit" class="btn-sp-primary"><i class="fa-solid fa-check" aria-hidden="true"></i> Save Business Changes</button>
  </div>
</form>

</div>

<?php
$sp_extra_scripts = '<script src="' . base_url('home/assets/js/acquimer-category-cascade.js') . '?v=1.0"></script>';
include(APPPATH . 'views/layouts/seller_footer.php');
?>
