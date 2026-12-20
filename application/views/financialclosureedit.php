<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>acquimerger</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">

</head>
<body>
   <!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->
    <!-- Breadcrumb -->
    <div class="breadcrumb-container-785">
        <div class="section-box" >
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    
                    <?php
                $count = 1; 
                if (!empty($taxlist1)) {
                    foreach ($taxlist1 as $getdata) { 
                                    
            $category3 = $this->Common_model->getSingleRecordById('category',array('id'=> $getdata['category']));
                    ?>
                    <li class="breadcrumb-item"><a href="listingpage" class="text-decoration-none"><?php echo (!empty($category3['category_name']) ? $category3['category_name'] : 'none'); ?></a></li>
                    <?php
        $count++;
    }
}
?>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container" style="margin-bottom:20px;">
     

    <div class="modal-content" style="margin-top:70px;">

        <h5 style="text-align:center;">Edit Financial Closure</h5>
        
     
      <div class="modal-body">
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
                <a href="<?php echo base_url('upload/channels/' . $f); ?>" target="_blank"><?php echo $f; ?></a><br>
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
  <div class="text-center mt-3">
    <button type="submit" class="buyer-submite-btn">Save Changes</button>
  </div>
</form>

      </div>
    </div>
  </div>
</div>

</div>
    </div>
<?php include('footer.php'); ?>


     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script>
  function toggleFilter() {
    const sidebar = document.getElementById("filterSidebar");
    sidebar.classList.toggle("active");
  }
</script>
</body>
</html>