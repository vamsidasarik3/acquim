
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>acquimer</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.2 -->
    <link href="<?php echo base_url();?>home/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Ionicons -->
    <link href="http://code.ionicframework.com/ionicons/2.0.0/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <!-- DATA TABLES -->
    <link href="<?php echo base_url();?>home/assets//plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="<?php echo base_url();?>home/assets/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. Choose a skin from the css/skins 
         folder instead of downloading all of them to reduce the load. -->
    <link href="<?php echo base_url();?>home/assets/dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
<style>
  .no-print {
  display: none !important;
}
         .form-control,
    .form-control-sm,
    .form-select {
      height: 38px !important;
      font-size: 14px;
    }

    .form-label {
      font-size: 13px;
      font-weight: 500;
    }

    .form-step .row > div {
      padding-right: 12px;
      padding-left: 12px;
      margin-bottom: 15px;
    }

    textarea.form-control {
      height: auto !important;
    }

    .step-btn-yellow {
      background-color: #007bff;
      border: none;
      color: #000;
      padding: 8px 24px;
      font-weight: 600;
      margin: 10px;
    }

    .step-btn-yellow:hover {
      background-color: #007bff;
      color: #fff;
    }

    .form-step {
      display: none;
    }

    .form-step.active {
      display: block;
    }

    .step-indicators .step-circle {
      display: inline-block;
      width: 35px;
      height: 35px;
      line-height: 35px;
      border-radius: 50%;
      background-color: #ddd;
      color: #000;
      font-weight: bold;
      margin: 0 5px;
    }

    .step-indicators .step-circle.active {
      background-color: #007bff;
      color: #fff;
    }

    .container {
      max-width: 100%;
      overflow-x: hidden;
    }

    .hidden {
      display: none;
    }

    .submit-btn {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px 30px;
      border-radius: 25px;
      font-weight: 600;
      transition: background-color 0.3s ease;
      font-size: 14px;
    }

    .submit-btn:hover {
      background-color: #007bff;
    }

    .status-section {
      margin-top: 50px;
    }
    .form-select {
  width: 100% !important;
  min-width: 200px;
  max-width: 100%;
    }
  
  .btn-employee{
  background-color: #007bff; 
  color: #000; 
  border: none; 
  padding: 10px 20px; 

  border-radius: 5px; 
  font-weight: 600;
}


.btn-employee:hover {
       background-color: #007bff;
      color: #fff;
    }
    @media (max-width: 767px) {

  .container {
    padding: 0 10px;
    overflow-x: hidden;
  }


  .form-control,
  .form-control-sm,
  .form-select {
    font-size: 13px !important;
    height: 34px !important;
  }

  .form-label {
    font-size: 12px;
  }

  
  .form-step .row > div {
    padding-left: 6px;
    padding-right: 6px;
    margin-bottom: 10px;
  }


  .submit-btn,
  .step-btn-yellow,
  .btn-employee {
    padding: 8px 16px;
    font-size: 13px;
    width: 100%; 
    margin: 8px 0;
  }

  .btn-employee {
    font-size: 13px;
  }


  .step-indicators .step-circle {
    width: 30px;
    height: 30px;
    line-height: 30px;
    font-size: 13px;
    margin: 0 3px;
  }


  textarea.form-control {
    font-size: 13px;
  }


  .form-select {
    min-width: 100% !important;
  }


  .status-section {
    margin-top: 30px;
  }


  .no-print {
    display: none !important;
  }
}

</style>
 
  </head>
  <body class="skin-blue">
    <div class="wrapper">
      
      <header class="main-header">
        <!-- Logo -->
        <a href="index.html" class="logo">
         <img src="<?php echo base_url();?>upload/Acuimerge_Logo_V3 (1).png" style="width:120px;height:50px;" alt="jhg" />
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <!-- Messages: style can be found in dropdown.less-->
              
              <!-- Notifications: style can be found in dropdown.less -->
              
              <!-- Tasks: style can be found in dropdown.less -->
              
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="<?php echo base_url();?>home/assets/dist/img/user2-160x160.jpg" class="user-image" alt="User Image"/>
                  <span class="hidden-xs">Super Admin</span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="<?php echo base_url();?>home/assets/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image" />
                    <p>
                      Alexander Pierce - Web Developer
                      <small>Member since Nov. 2012</small>
                    </p>
                  </li>
                  <!-- Menu Body -->
                  
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    
                    <div class="pull-right">
                      <a href="#" class="btn btn-default btn-flat">Sign out</a>
                    </div> 
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <?php
include('header.php');
      ?>

      <div class="content-wrapper">
        <section class="content-header">
          <h1>
    Manage  Opportunities      
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#"> Manage Opportunities</a></li>
           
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
                   <form  role="form" enctype="multipart/form-data" method="post" action="<?php echo base_url();?>/Welcome/updateplan">
<div class="container">
  <!-- Status and Assigner Section -->
  <div class="mt-5">
    <h5 class="mb-3"> Assign Plan</h5>
    <div class="row g-3">
      <div class="col-md-4">
         <select class="custom-select2 form-control"  name="plan_id" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
                                              
                                                <?php 
                    if(!empty($taxlist2)){
                      foreach($taxlist2 as $key=> $value){
                          $duration1='';
                                if($value['id'] ==  $tax_data['plan_id'] ){
                                     $duration1= 'selected';
								}          
  ?>
              
                          
      <option    value="<?php echo $value['id'];  ?>" <?php echo  $duration1; ?> <?php echo !empty($area_data['plan_name']) && $area_data['plan_name']==$value['plan_name']  ?> ><?php echo $value['plan_name']  ;?></option>
     
                                            <?php
                      }
                    }
                  ?>
                                                            </select>

      </div>
     

      <div class="text-center mt-4">
          <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

      <button type="submit" name="submit" class="btn" style="background-color: #007bff; color: #000; border: none; padding: 6px 20px; margin-top:8px; border-radius: 5px; font-weight: 600;">Submit</button>
    </div>
    
    
    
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
          <input type="text" name="opportunity_id" class="form-control form-control-sm" >
        </div>
        <div class="col-md-8">
          <label>Opportunity Title / Name</label>
          <input type="text" name="opportunity_title" value="<?php echo !empty($tax_data['opportunity_title']) ? $tax_data['opportunity_title'] : ''; ?>" class="form-control form-control-sm" >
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

  <?php if (!empty($tax_data['proposal_documents'])): ?>
    <div class="mb-2">
      <a href="<?php echo base_url('uploads/channels/' . $tax_data['proposal_documents']); ?>" target="_blank">
        <i class="fas fa-file-pdf text-danger"></i> 
        <?php echo $tax_data['proposal_documents']; ?>
      </a>
    </div>
  <?php endif; ?>

  <input type="file" name="proposal_documents" class="form-control form-control-sm">
</div>

    </div>

    <!-- Submit Button -->
    <div class="d-flex justify-content-end mt-4">
      <button type="button" class="btn step-btn-yellow">Submit</button>
    </div>

  </form>
</div>
    
    </div>
  

                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          
        </div>
        <strong>Copyright &copy; 2024-2025 <a href="http://almsaeedstudio.com">Acquimerger</a>.</strong> All rights reserved.
      </footer>
    </div><!-- ./wrapper -->

    <!-- jQuery 2.1.3 -->
    <script src="<?php echo base_url();?>home/assets/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="<?php echo base_url();?>home/assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- DATA TABES SCRIPT -->
    <script src="<?php echo base_url();?>home/assets/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>home/assets/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
    <!-- SlimScroll -->
    <script src="<?php echo base_url();?>home/assets/plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- FastClick -->
    <script src='<?php echo base_url();?>home/assets/plugins/fastclick/fastclick.min.js'></script>
    <!-- AdminLTE App -->
    <script src="<?php echo base_url();?>home/assets/dist/js/app.min.js" type="text/javascript"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="<?php echo base_url();?>home/assets/dist/js/demo.js" type="text/javascript"></script>
    <!-- page script -->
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
  const totalSteps = 5;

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


  </body>
</html>
