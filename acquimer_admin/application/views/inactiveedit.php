<?php
$page_title = 'Opportunities';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
      Opportunities      
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Opportunities</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                 
                </div>
                   <form  role="form" enctype="multipart/form-data" method="post" action="<?php echo base_url();?>/Welcome/statusupdateoppounity">
<div class="container">
  <!-- Status and Assigner Section -->
  <div class="mt-5">
    <h5 class="mb-3">Status and Assigner Options</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <select id="status" class="form-select" value="<?php echo !empty($tax_data['status']) ? $tax_data['status'] : ''; ?>" name="status">
          <option value="">Select Status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
          <option value="2">Rejected</option>
          <option value="3">Completed</option>
        </select>
      </div>
     
    </div>

    <div class="text-center mt-4">
          <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

      <button type="submit" name="submit" class="btn" style="background-color: #007bff; color: #000; border: none; padding: 6px 20px; margin-top:8px; border-radius: 5px; font-weight: 600;">Submit</button>
    </div>
    
    </form>
    

<div class="container">
  <h5 class="text-center mb-4">View Form</h5>

  <div class="step-indicators mb-4 text-center">
    <span class="step-circle active">2</span>
  </div>

  <form id="stepperForm" role="form" enctype="multipart/form-data" method="post" action="">
    
    <!-- Step 2: Opportunity -->
    <div class="form-step active" id="step2">
      <h6>Opportunity Details</h6>
      <div class="row mb-3">
        <div class="col-md-4">
          <label>Opportunity ID (Unique)</label>
          <input type="text" name="unique_id" value="<?php echo !empty($tax_data['unique_id']) ? $tax_data['unique_id'] : ''; ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-8">
          <label>Opportunity Title / Name</label>
          <input type="text" name="opportunity_title" value="<?php echo !empty($tax_data['opportunity_title']) ? $tax_data['opportunity_title'] : ''; ?>" class="form-control form-control-sm" >
        </div>
      </div>
      
            <div class="row mb-3">
          <div class="col-md-4">
      <label class="form-label">Business Category</label>
      <select name="category" class="form-control form-control-sm" style="width: 100%;">
        <option value="">Select Category</option>
        <?php 
          if(!empty($category)){
            foreach($category as $value){
              $selected = (!empty($tax_data['category']) && $tax_data['category'] == $value['id']) ? 'selected' : '';
              echo "<option value='{$value['id']}' {$selected}>{$value['category_name']}</option>";
            }
          }
        ?>
      </select>
    </div>
    
    
              <div class="col-md-4">
      <label class="form-label">Perposal Category</label>
      <select name="oppounity_category" class="form-control form-control-sm" style="width: 100%;">
        <option value="">Select Category</option>
        <?php 
          if(!empty($deals)){
            foreach($deals as $value){
              $selected = (!empty($tax_data['oppounity_category']) && $tax_data['oppounity_category'] == $value['id']) ? 'selected' : '';
              echo "<option value='{$value['id']}' {$selected}>{$value['name']}</option>";
            }
          }
        ?>
      </select>
    </div>

</div>
      

      <div class="mb-3">
        <label>Opportunity Description</label>
        <textarea name="opportunity_description" class="form-control form-control-sm" rows="3"><?php echo !empty($tax_data['opportunity_description']) ? $tax_data['opportunity_description'] : ''; ?></textarea>
      </div>
      
      
      
      
      

      <div class="row mb-3">
        <div class="col-md-4">
          <label>Opportunity Offer Price (Rs.)</label>
          <input type="number" name="opportunity_offer_price" value="<?php echo !empty($tax_data['opportunity_offer_price']) ? $tax_data['opportunity_offer_price'] : ''; ?>" class="form-control form-control-sm" >
        </div>
        <div class="col-md-4">
          <label>Offer Start Date</label>
          <input type="date" name="offer_start_date" value="<?php echo !empty($tax_data['offer_start_date']) ? $tax_data['offer_start_date'] : ''; ?>" class="form-control form-control-sm" >
        </div>
        <div class="col-md-4">
          <label>Offer End Date</label>
          <input type="date" name="offer_end_date" value="<?php echo !empty($tax_data['offer_end_date']) ? $tax_data['offer_end_date'] : ''; ?>" class="form-control form-control-sm" >
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-4">
          <label>Brokers Allowed?</label>
          <select name="brokers_allowed" class="form-control form-control-sm" required>
            <option value="Yes" <?= (!empty($tax_data['brokers_allowed']) && $tax_data['brokers_allowed']=="Yes") ? 'selected' : ''; ?>>Yes</option>
            <option value="No" <?= (!empty($tax_data['brokers_allowed']) && $tax_data['brokers_allowed']=="No") ? 'selected' : ''; ?>>No</option>
          </select>
        </div>
        <div class="col-md-4">
          <label>Commission % for Brokers</label>
          <input type="number" step="0.01" name="commission_percentage" value="<?php echo !empty($tax_data['commission_percentage']) ? $tax_data['commission_percentage'] : ''; ?>" class="form-control form-control-sm" placeholder="e.g. 3" >
        </div>
        <div class="col-md-4">
          <label>Deal Manager's Name</label>
          <input type="text" name="deal_manager_name" value="<?php echo !empty($tax_data['deal_manager_name']) ? $tax_data['deal_manager_name'] : ''; ?>" class="form-control form-control-sm" >
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-4">
          <label>Deal Manager's Phone</label>
          <input type="tel" name="deal_manager_phone" value="<?php echo !empty($tax_data['deal_manager_phone']) ? $tax_data['deal_manager_phone'] : ''; ?>" class="form-control form-control-sm" >
        </div>
        <div class="col-md-8">
          <label>Deal Manager's Email Address</label>
          <input type="email" name="deal_manager_email" value="<?php echo !empty($tax_data['deal_manager_email']) ? $tax_data['deal_manager_email'] : ''; ?>" class="form-control form-control-sm" >
        </div>
      </div>

      <div class="mb-3">
  <label>Proposal Documents (Upload one or more)</label>

 <?php if (!empty($tax_data['perposal_doc'])): 
    // Decode JSON (agar already array hai toh ye safe hai)
    $files = is_array($tax_data['perposal_doc']) 
                ? $tax_data['perposal_doc'] 
                : json_decode($tax_data['perposal_doc'], true);

    if (!empty($files)) {
        foreach ($files as $file):
            $file_path = "https://acquimer.com/upload/channels/" . $file;
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            ?>
            
            <?php if (in_array($extension, $image_extensions)): ?>
                <!-- Show actual image -->
                <img src="https://acquimer.com/upload/channels/download.png" 
                         alt="Download File" 
                         style="width: 40px; height: auto;">
               
            <?php else: ?>
                <!-- Show download icon for PDF or other non-image files -->
                <a href="<?= $file_path ?>" download style="margin-right:10px;">
                    <img src="https://acquimer.com/upload/channels/download.png" 
                         alt="Download File" 
                         style="width: 40px; height: auto;">
                </a>
            <?php endif; ?>
            
        <?php endforeach;
    }
endif; ?>



  <input type="file" name="perposal_doc" class="form-control form-control-sm">
</div>
<div class="mb-3">
  <label>Company Image / Logo</label><br>

  <?php 
  if (!empty($tax_data['image'])): 
      // Decode JSON safely
      $images = is_array($tax_data['image']) 
                ? $tax_data['image'] 
                : json_decode($tax_data['image'], true);

      // Ensure it's an array
      if (!empty($images) && is_array($images)):
          foreach ($images as $img):
              $image_path = "https://acquimer.com/upload/channels/" . $img;
              $extension = strtolower(pathinfo($img, PATHINFO_EXTENSION));
              $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
  ?>
              <?php if (in_array($extension, $image_extensions)): ?>
                  <!-- Show actual uploaded image -->
                  <img src="<?= $image_path ?>" 
                       alt="Uploaded Image" 
                       style="width: 120px; height: auto; margin-right:10px; border-radius:8px;">
              <?php else: ?>
                  <!-- Non-image files (e.g. PDF) show download icon -->
                  <a href="<?= $image_path ?>" download style="margin-right:10px; display:inline-block;">
                      <img src="https://acquimer.com/upload/channels/download.png" 
                           alt="Download File" 
                           style="width: 40px; height: auto;">
                  </a>
              <?php endif; ?>
  <?php 
          endforeach;
      endif;
  endif;
  ?>

  <input type="file" name="image" class="form-control form-control-sm">
</div>

    </div>

    <!-- Submit Button -->
    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="btn step-btn-yellow">Submit</button>
    </div>

  </form>    
    </div>
  

                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->

<?php $this->load->view('layouts/footer'); ?>
<script src="<?php echo base_url();?>home/assets/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    
    <script src="<?php echo base_url();?>home/assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    
    <script src="<?php echo base_url();?>home/assets/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>home/assets/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
    
    <script src="<?php echo base_url();?>home/assets/plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    
    <script src='<?php echo base_url();?>home/assets/plugins/fastclick/fastclick.min.js'></script>
    
    <script src="<?php echo base_url();?>home/assets/dist/js/app.min.js" type="text/javascript"></script>
    
    <script src="<?php echo base_url();?>home/assets/dist/js/demo.js" type="text/javascript"></script>
    
    <script type="text/javascript">
$(document).ready(function(){
  $(function () {

    $('#example1').DataTable({

      "paging": true,

      "lengthChange": true,

      "searching": true,

"ordering": false,

      "info": true,

      "autoWidth": true

    });
  });
  $(".dropdown-itemm").click(function(e){
    var val = confirm("Are you sure, you want to delete customer?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'customerlist',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
        dataType:'json',
        success: function(response) {
          if (response.status == 1){
            $.notify(response.msg, "success");
            setTimeout(function(){location.reload()},1000);
          }else{
            $.notify(response.msg, "error");
          }
        }
      });
    }
  });
  $(".deactive").click(function(e){
        var val = confirm("Are you sure, you want to Deactive customer ?");
        if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
        //e.preventDefault(); 
        var id = $(this).attr("href-data");
        //alert(href);
        //var btn = this;
        if(val){
            $.ajax({
              type: "POST",
              url: "<?php echo base_url();?>welcome/change_status",
              data:{tablename:'customerlist',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
              dataType:'json',
              success: function(response) {
                if (response.status == 1){
                  $.notify(response.msg, "success");
                  setTimeout(function(){location.reload()},1000);
                }else{
                  $.notify(response.msg, "error");
                }
              }
          });
        }
  });
  $(".useractive").click(function(e){
    var val = confirm("Are you, sure you want to activate customer?");
    if (val == true){
       setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/change_status",
        data:{tablename:'customerlist',id:id,status:1,whrcol:'id',whrstatuscol:'status',action:"Active"},
        dataType:'json',
        success: function(response) {
          if (response.status == 1){
            $.notify(response.msg, "success");
            setTimeout(function(){location.reload()},1000);
          }else{
            $.notify(response.msg, "error");
          }
        }
      });
    }
  });
});
</script>
<script>
  function showTab(tabId) {
    document.querySelectorAll(".buyer-tab-btn").forEach(btn => btn.classList.remove("active"));
    document.querySelectorAll(".buyer-tab-content").forEach(content => content.classList.remove("active"));
    document.querySelector(`[onclick="showTab('${tabId}')"]`).classList.add("active");
    document.getElementById(tabId).classList.add("active");
  }
</script>
<script>
  let currentStep = 1;
  const totalSteps = 6;

  function showStep(step) {
    // Loop through all form steps and hide/show
    for (let i = 1; i <= totalSteps; i++) {
      const stepDiv = document.getElementById(`step${i}`);
      stepDiv.style.display = i === step ? 'block' : 'none';

      // Update step circles
      const circle = document.querySelectorAll('.step-circle')[i - 1];
      if (circle) {
        circle.classList.toggle('active', i === step);
      }
    }

    // Button visibility
    document.querySelector('[onclick="prevStep()"]').style.display = step === 1 ? 'none' : 'inline-block';
    document.querySelector('[onclick="nextStep()"]').style.display = step === totalSteps ? 'none' : 'inline-block';
    document.getElementById('submitBtn').classList.toggle('d-none', step !==  totalSteps);
  }

  function nextStep() {
    if (currentStep < totalSteps) {
      currentStep++;
      showStep(currentStep);
    }
  }

  function prevStep() {
    if (currentStep > 1) {
      currentStep--;
      showStep(currentStep);
    }
  }

  // On page load
  document.addEventListener("DOMContentLoaded", function () {
    showStep(currentStep);
  });

  // Submit handler
  document.getElementById("stepperForm").addEventListener("submit", function (e) {
    e.preventDefault();
    alert("Form submitted successfully!");
  });
</script>
<script>
        function handleAssigneeChange() {
            const assignee = document.getElementById("assignee").value;
            const empDiv = document.getElementById("employee-select");
            const brkDiv = document.getElementById("broker-select");

            if (assignee === "employee") {
                empDiv.classList.remove("hidden");
                brkDiv.classList.add("hidden");
            } else if (assignee === "broker") {
                brkDiv.classList.remove("hidden");
                empDiv.classList.add("hidden");
            } else {
                empDiv.classList.add("hidden");
                brkDiv.classList.add("hidden");
            }
        }
    </script>
<script>
  let currentStep = 0;
  const steps = document.querySelectorAll(".form-step");
  const indicators = document.querySelectorAll(".step-circle");

  function showStep(index) {
    steps.forEach((step, i) => step.classList.toggle("active", i === index));
    indicators.forEach((dot, i) => dot.classList.toggle("active", i === index));
  }

  function nextStep() {
    if (currentStep < steps.length - 1) currentStep++;
    showStep(currentStep);
  }

  function prevStep() {
    if (currentStep > 0) currentStep--;
    showStep(currentStep);
  }

  showStep(currentStep);
</script>
