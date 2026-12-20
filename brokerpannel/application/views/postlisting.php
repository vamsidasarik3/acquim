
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
  /* General container spacing */
  .container {
    padding: 0 10px;
    overflow-x: hidden;
  }

  /* Form controls */
  .form-control,
  .form-control-sm,
  .form-select {
    font-size: 13px !important;
    height: 34px !important;
  }

  .form-label {
    font-size: 12px;
  }

  /* Form grid spacing */
  .form-step .row > div {
    padding-left: 6px;
    padding-right: 6px;
    margin-bottom: 10px;
  }

  /* Buttons */
  .submit-btn,
  .step-btn-yellow,
  .btn-employee {
    padding: 8px 16px;
    font-size: 13px;
    width: 100%; /* make full width */
    margin: 8px 0;
  }

  .btn-employee {
    font-size: 13px;
  }

  /* Step indicators */
  .step-indicators .step-circle {
    width: 30px;
    height: 30px;
    line-height: 30px;
    font-size: 13px;
    margin: 0 3px;
  }

  /* Textarea adjustments */
  textarea.form-control {
    font-size: 13px;
  }

  /* Responsive select */
  .form-select {
    min-width: 100% !important;
  }

  /* Status section spacing */
  .status-section {
    margin-top: 30px;
  }

  /* Hide print elements */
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
                    <form  role="form" enctype="multipart/form-data" method="post" action="<?php echo base_url();?>/Welcome/statusupdateoppounity">
                        
<div class="container">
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
         <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

      <button type="submit" name="submit" class="btn" style="background-color: #007bff; color: #000; border: none; padding: 6px 20px; margin-top:8px; border-radius: 5px; font-weight: 600;">Submit</button>
    </div>
    </form>
    
    
<div class="container">
  <h5 class="text-center mb-4">View Form</h5>

  <div class="step-indicators mb-4 text-center">
    <span class="step-circle active">1</span>
    <span class="step-circle">2</span>
    <span class="step-circle">3</span>
    <span class="step-circle">4</span>
    <span class="step-circle">5</span>
  </div>
  
   <form id="stepperForm" role="form" enctype="multipart/form-data" method="post" action="">

  
    <!-- Step 1: Company Info -->
    <div class="form-step active" id="step1">
      <h6 class="mb-3">Company Profile Information</h6>
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Company Name (Legal Entity)</label>
        <input type="text" value="<?php echo !empty($tax_data['company_name']) ? $tax_data['company_name'] : ''; ?>" name="company_name"  class="form-control form-control-sm"  required>
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Type</label>
        
        <input type="text" value="<?php echo !empty($tax_data['type']) ? $tax_data['type'] : ''; ?>" name="type" class="form-control form-control-sm"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Industry / Sector</label>
        <input type="text" value="<?php echo !empty($tax_data['industry']) ? $tax_data['industry'] : ''; ?>" name="industry" class="form-control form-control-sm">
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Country / Region</label>
        <input type="text" value="<?php echo !empty($tax_data['country']) ? $tax_data['country'] : ''; ?>" name="country"  class="form-control form-control-sm"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Headquarters Address</label><input type="text" value="<?php echo !empty($tax_data['headquater']) ? $tax_data['headquater'] : ''; ?>" name="headquater" class="form-control form-control-sm"></div>
        
        <div class="col-md-4 mb-3"><label class="form-label">Company Website</label>
        <input type="text" class="form-control form-control-sm">
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Legal Structure</label><input type="text" value="<?php echo !empty($tax_data['leger_structure']) ? $tax_data['leger_structure'] : ''; ?>" name="leger_structure" class="form-control form-control-sm">
        </div>
        
        <div class="col-md-4 mb-3"><label class="form-label">CIN / Tax ID</label><input type="text" value="<?php echo !empty($tax_data['cin']) ? $tax_data['cin'] : ''; ?>" name="cin" class="form-control form-control-sm">
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">No. of Employees</label><input type="number" value="<?php echo !empty($tax_data['no_of_employee']) ? $tax_data['no_of_employee'] : ''; ?>" name="no_of_employee" class="form-control form-control-sm"></div>
      </div>
    </div>

    <!-- Step 2: Legal -->
    <div class="form-step" id="step2">
      <h6 class="mb-3">Legal Documentation</h6>
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Articles of Incorporation <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label>
        <input type="file" class="form-control form-control-sm" name="article_of_incorporation">
    <?php if (!empty($tax_data['article_of_incorporation'])): 
    $file = $tax_data['article_of_incorporation'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <!-- Show actual image -->
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>

        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Shareholder Agreements <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label>
         <input type="file" class="form-control form-control-sm" name="shareholder_agree">
    <?php if (!empty($tax_data['shareholder_agree'])): 
    $file = $tax_data['shareholder_agree'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <!-- Show actual image -->
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>

        </div>
        
        <div class="col-md-4 mb-3"><label class="form-label">IP Registrations <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label> <input type="file" class="form-control form-control-sm" name="ip_registration">
    <?php if (!empty($tax_data['ip_registration'])): 
    $file = $tax_data['ip_registration'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <!-- Show actual image -->
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
</div>
        <div class="col-md-4 mb-3"><label class="form-label">Litigation History <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label><input type="file" class="form-control form-control-sm" name="litigation_history"><?php if (!empty($tax_data['litigation_history'])): 
    $file = $tax_data['litigation_history'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <!-- Show actual image -->
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
        <div class="col-md-4 mb-3"><label class="form-label">Regulatory Filings <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label><input type="file" class="form-control form-control-sm" name="regularity_filings"><?php if (!empty($tax_data['regularity_filings'])): 
    $file = $tax_data['regularity_filings'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <!-- Show actual image -->
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
        <div class="col-12 mb-3"><label class="form-label">Additional Info</label><textarea class="form-control form-control-sm"   rows="2"></textarea></div>
      </div>
    </div>

    <!-- Step 3: Financial -->
    <div class="form-step" id="step3">
      <h6 class="mb-3">Financial Documentation</h6>
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Audited Financials <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label>
        
        <input type="file" class="form-control form-control-sm" name="audited_finance"><?php if (!empty($tax_data['audited_finance'])): 
    $file = $tax_data['audited_finance'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <!-- Show actual image -->
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
        
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">P&L Document <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label>
 <input type="file" class="form-control form-control-sm" name="p&l_document"><?php if (!empty($tax_data['p&l_document'])): 
    $file = $tax_data['p&l_document'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
</div>
        <div class="col-md-4 mb-3"><label class="form-label">Balance Sheet <a href="#" class="text-primary"><i class="bi bi-eye"></i></a><a href="#" class="text-success ms-2"><i class="bi bi-download"></i></a></label>
        <input type="file" class="form-control form-control-sm" name="balance_sheet"><?php if (!empty($tax_data['balance_sheet'])): 
    $file = $tax_data['balance_sheet'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Tax Returns</label><input type="file" class="form-control form-control-sm" name="tax_return"><?php if (!empty($tax_data['tax_return'])): 
    $file = $tax_data['tax_return'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
        <div class="col-md-4 mb-3"><label class="form-label">Bank Statements</label>
        <input type="file" class="form-control form-control-sm" name="bank_statement"><?php if (!empty($tax_data['bank_statement'])): 
    $file = $tax_data['bank_statement'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Financial Projections</label>
        <input type="file" class="form-control form-control-sm" name="financial_projection"><?php if (!empty($tax_data['financial_projection'])): 
    $file = $tax_data['financial_projection'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
        <div class="col-md-4 mb-3"><label class="form-label">Auditor Reports</label><input type="file" class="form-control form-control-sm" name="auditor_report"><?php if (!empty($tax_data['auditor_report'])): 
    $file = $tax_data['auditor_report'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
      </div>
    </div>

    <!-- Step 4: Commercial -->
    <div class="form-step" id="step4">
      <h6 class="mb-3">Commercial Documentation</h6>
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Market Analysis</label><input type="file" class="form-control form-control-sm" name="market_analysis"><?php if (!empty($tax_data['market_analysis'])): 
    $file = $tax_data['market_analysis'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
        <div class="col-md-4 mb-3"><label class="form-label">Customer Contracts</label><input type="file" class="form-control form-control-sm" name="customer_contract"><?php if (!empty($tax_data['customer_contract'])): 
    $file = $tax_data['customer_contract'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
        <div class="col-md-4 mb-3"><label class="form-label">Sales Data & CRM</label><input type="file" class="form-control form-control-sm" name="sales_data_crm"><?php if (!empty($tax_data['sales_data_crm'])): 
    $file = $tax_data['sales_data_crm'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?></div>
        <div class="col-md-4 mb-3"><label class="form-label">Competitive Positioning</label><textarea class="form-control form-control-sm" rows="2"></textarea></div>
      </div>
    </div>

    <!-- Step 5: Operational -->
    <div class="form-step" id="step5">
      <h6 class="mb-3">Operational Documentation</h6>
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Org Chart</label>
        <input type="file" class="form-control form-control-sm" name="org_chart"><?php if (!empty($tax_data['org_chart'])): 
    $file = $tax_data['org_chart'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Facility Info</label>
         <input type="file" class="form-control form-control-sm" name="facility_info"><?php if (!empty($tax_data['facility_info'])): 
    $file = $tax_data['facility_info'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
       
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">IT Infrastructure</label>
        <input type="file" class="form-control form-control-sm" name="it_intrastructure"><?php if (!empty($tax_data['it_intrastructure'])): 
    $file = $tax_data['it_intrastructure'];
    $file_path = "https://acquimer.com/acquimerge_web/upload/channels/" . $file;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($extension, $image_extensions)): ?>
        <img src="<?= $file_path ?>" alt="Uploaded article_of_incorporation" style="width: 100px; height: auto;">
    <?php else: ?>
        <!-- Show download icon for PDF or other non-image files -->
        <a href="<?= $file_path ?>" download>
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" alt="Download File" style="width: 40px; height: auto;">
        </a>
    <?php endif; ?>
<?php endif; ?>
       
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Vendor Contracts</label><input type="file" class="form-control form-control-sm"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Inventory Data</label><input type="file" class="form-control form-control-sm"></div>
      </div>
    </div>

     <!-- Navigation -->
    <div class="d-flex justify-content-between mt-4">
      <button type="button" class="btn step-btn-yellow" onclick="prevStep()">← Back</button>
      <button type="button" class="btn step-btn-yellow" onclick="nextStep()">Next →</button>
      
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
