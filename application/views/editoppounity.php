<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acquimerge</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"/>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css"/>

       <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>/* Add spacing after navbar */
select.form-control,
select.custom-select2 {
  appearance: none;                 
  -webkit-appearance: none;
  -moz-appearance: none;
  background-color: #fff;
  background-image: url("https://cdn-icons-png.flaticon.com/512/60/60995.png"); /* down arrow icon */
  background-repeat: no-repeat;
  background-position: right 12px center; 
  background-size: 16px;            
  padding-right: 35px;              
  border: 1px solid #ccc;
  border-radius: 6px;
  height: 38px;
  font-size: 14px;
  color: #333;
  cursor: pointer;
}

/* Optional: on focus or hover */
select.form-control:focus,
select.custom-select2:focus {
  border-color: #007bff;
  outline: none;
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
}

    
    
    
    .add-business-btn {
        padding: 6px 12px; 
        font-size: 14px; 
        width:120px;
        line-height: 1.5;
        border-radius: 4px; 
        background-color: #007bff; 
        color: white;
        border: none;
        transition: background-color 0.3s ease; 
        position: absolute;
        top: 1px;
        right: 10px;
        
    }
    .add-business-btn:hover {
        background-color: #0056b3; 
    }
    .no-data-btn {
    display: inline-block;
    margin-top: 15px;
    position: static; 
}

    .table-container {
        position: relative;
        padding-top: 40px; 
    }

    .no-data-message {
        font-size: 16px;
        color: #6c757d; 
    }
   
    .section-box {
        padding: 20px;
        border: 1px solid #dee2e6; 
        border-radius: 5px;
        background-color: #fff;
    }
body {
  padding-top: 80px; /* adjust if navbar height is different */
}

/* Or apply directly to form */
#proposalForm {
  margin-top: 40px; /* adds gap from top */
}
</style>

</head>
<body>
     <div class="section-box" style="margin-top:20px;">
         <h5 class="text-center mb-4">Edit Proposal</h5>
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
      <select name="category" class="form-control form-control-sm" style="width: 100%;">
        <option value="">Select Category</option>
        <?php 
          if(!empty($taxlist)){
            foreach($taxlist as $value){
              $selected = (!empty($tax_data['category']) && $tax_data['category'] == $value['id']) ? 'selected' : '';
              echo "<option value='{$value['id']}' {$selected}>{$value['category_name']}</option>";
            }
          }
        ?>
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
          foreach ($docs as $doc):
              $doc_path = base_url("upload/channels/") . $doc;
              $extension = strtolower(pathinfo($doc, PATHINFO_EXTENSION));
              $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
  ?>
              <?php if (in_array($extension, $image_extensions)): ?>
                  <!-- Show image if uploaded -->
                  <img src="<?= $doc_path ?>" 
                       alt="Document" 
                       style="width: 100px; height: auto; margin: 5px; border-radius: 6px;">
              <?php else: ?>
                  <!-- Non-image file like PDF -->
                  <a href="<?= $doc_path ?>" download style="margin: 5px; display:inline-block;">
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
  <div class="text-center mt-4">
    <input type="hidden" name="id" value="<?= !empty($tax_data['id']) ? $tax_data['id'] : '' ?>">
    <button type="submit" class="btn step-btn-yellow">Submit</button>
  </div>
</form>

</div>
    <!-- nav start -->
<!-- nav start -->
<?php
include('navbar.php');
?>

<?php include('footer.php'); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
