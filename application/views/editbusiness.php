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
         <h5 class="text-center mb-4">Edit Business</h5>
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

   
  </div>

  <div class="text-center mt-4">
    <input type="hidden" name="id" value="<?= !empty($tax_data['id']) ? $tax_data['id'] : '' ?>">
    <button type="submit" class="btn step-btn-yellow">Submit</button>
  </div>
</form>

</div>
    
<?php
include('navbar.php');
?>

<?php include('footer.php'); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
