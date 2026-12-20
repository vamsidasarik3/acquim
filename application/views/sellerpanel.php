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
    <style> 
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
    </style>
</head>

<body>
<?php
include('navbar.php');
?>
<!-- nav end -->
<div class="buyercontainer">
  <h2 class="mb-4 text-center">Seller <span style="color:#fbb800;">Panel</span></h2>

  <!-- Tab Buttons -->
  <div class="d-flex justify-content-center flex-wrap mb-4">
      
  <button class="buyer-tab-btn" onclick="showTab('editprofile')">Profile</button>
  <button class="buyer-tab-btn" onclick="showTab('documents')">Documents</button>
  <button class="buyer-tab-btn" onclick="showTab('postdeal')"> Business</button>
        <button class="buyer-tab-btn active" onclick="showTab('assignedplan')"> Plan</button>
   <button class="buyer-tab-btn" onclick="showTab('postoppo')"> Proposal</button>
  <button class="buyer-tab-btn" onclick="showTab('leads')">Bids</button>
 
 
  
  

 <button class="buyer-tab-btn" onclick="showTab('uploadagreement')">Upload Agreement</button>
   
   <button class="buyer-tab-btn" onclick="showTab('logout')"> Counter-Sign Agreement</button>
 
  <button class="buyer-tab-btn" onclick="showTab('financialclosure')">Financial Closure</button>
  
   <button class="buyer-tab-btn" onclick="showTab('assetclosure')">Asset Closure</button>
 <button class="buyer-tab-btn" onclick="showTab('notifications')">Notifications</button>

</div>

  <!-- editprofile -->
<div id="editprofile" class="buyer-tab-content active">
  <div class="section-box">
    <h5 class="text-center mb-4">Edit Full Profile</h5>
   <?php 
$userdata = $this->session->userdata(USER_SESSION);
?>

<form method="post" action="<?= base_url('Welcome/editprofile') ?>" enctype="multipart/form-data">
  <?php $userdata = $userdata ?? []; ?>
  <input type="hidden" name="email" value="<?= htmlspecialchars($userdata['email'] ?? '') ?>">

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label">Name</label>
      <input type="text" name="first_name" value="<?= htmlspecialchars($userdata['full_name'] ?? '') ?>" class="form-control form-control-sm">
    </div>
    <div class="col-md-4">
      <label class="form-label">Email ID</label>
      <input type="email" disabled value="<?= htmlspecialchars($userdata['email'] ?? '') ?>" class="form-control form-control-sm" readonly>
    </div>
    <div class="col-md-4">
      <label class="form-label">Password</label>
      <input type="password" name="password" value="<?= htmlspecialchars($userdata['password'] ?? '') ?>" class="form-control form-control-sm" readonly>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label">Profile Picture</label>
      <input type="file" name="profile_image" class="form-control form-control-sm">
       <?php if (!empty($userdata['profile_image'])): ?>
        <br>
       <img src="<?php echo base_url(); ?>upload/channels/<?php echo $userdata['profile_image']; ?>" 
     alt="Uploaded Image" 
     style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 2px solid #ddd;">

    <?php endif; ?>
    </div>
  </div>

  <hr>
  <h5 class="text-center mb-4">Company Details</h5>

  <div class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">Company Name</label>
    <input type="text" name="company_name" value="<?= htmlspecialchars($userdata['company_name'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Business Name (Legal Entity)</label>
    <input type="text" name="company_name" value="<?= htmlspecialchars($userdata['company_name'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Type (Public, Private, etc.)</label>
    <input type="text" name="company_type" value="<?= htmlspecialchars($userdata['company_type'] ?? '') ?>" class="form-control form-control-sm">
  </div>
</div>

<div class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">Industry / Sector</label>
    <input type="text" name="industary" value="<?= htmlspecialchars($userdata['industary'] ?? '') ?>" class="form-control form-control-sm">
  </div>
 
  <div class="col-md-4">
    <label class="form-label">Company Category</label>
    <select class="custom-select2 form-control" name="company_category" style="width: 100%;">
      <?php 
        if (!empty($taxlist)) {
          foreach ($taxlist as $key => $value) {
            $selected = ($value['id'] == $tax_data['name']) ? 'selected' : '';
      ?>
        <option value="<?php echo $value['id']; ?>" <?php echo $selected; ?>>
          <?php echo $value['category_name']; ?>
        </option>
      <?php
          }
        }
      ?>
    </select>
  </div>
</div>

<div class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">Founded Date</label>
    <input type="date" name="founded_date" value="<?= htmlspecialchars($userdata['founded_date'] ?? '') ?>"  max="<?= date('Y-m-d'); ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Number of Employees</label>
    <input type="number" min="0" name="no_employees" value="<?= htmlspecialchars($userdata['no_employees'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Legal Structure</label>
    <input type="text" name="leger_structure" value="<?= htmlspecialchars($userdata['leger_structure'] ?? '') ?>" class="form-control form-control-sm">
  </div>
</div>

<div class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">Company Registration Number / CIN</label>
    <input type="text" name="company_register_no" value="<?= htmlspecialchars($userdata['company_register_no'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Country / Region</label>
    <input type="text" name="country" value="<?= htmlspecialchars($userdata['country'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Headquarters Address</label>
    <input type="text" name="address" value="<?= htmlspecialchars($userdata['address'] ?? '') ?>" class="form-control form-control-sm">
  </div>
</div>

<div class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">State</label>
    <input type="text" name="state" value="<?= htmlspecialchars($userdata['state'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">City</label>
    <input type="text" name="city" value="<?= htmlspecialchars($userdata['city'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Company Address</label>
    <input type="text" name="company_address" value="<?= htmlspecialchars($userdata['company_address'] ?? '') ?>" class="form-control form-control-sm">
  </div>
</div>

<div class="row mb-3">
  <div class="col-md-4">
    <label class="form-label">Company Email ID</label>
    <input type="email" name="company_email" value="<?= htmlspecialchars($userdata['company_email'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Company Website</label>
    <input type="url" name="company_website" value="<?= htmlspecialchars($userdata['company_website'] ?? '') ?>" class="form-control form-control-sm">
  </div>
  <div class="col-md-4">
    <label class="form-label">Company Logo / Photo</label>
    <input type="file" name="company_logo" class="form-control form-control-sm">
    <?php if (!empty($userdata['company_logo'])): ?>
      <br>
      <img src="<?php echo base_url(); ?>upload/channels/<?php echo ($userdata['company_logo']); ?>" alt="Uploaded Image" style="width: 100px; height: auto;">
    <?php endif; ?>
  </div>
</div>

<div class="text-center mt-4">
  <button type="submit" class="buyer-submite-btn">Update Profile</button>
</div>

</form>


<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
  title: 'Success!',
  text: '<?= $this->session->flashdata('success'); ?>',
  icon: 'success',
  confirmButtonColor: '#3085d6',
  confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

  </div>
</div>


  <!-- Post Deal -->
<!-- Stepper Form -->



<div id="postdeal" class="buyer-tab-content">
    <div class="section-box">

        <div id="tableSection" class="table-container" style="<?php echo empty($taxlist22) ? 'display: none;' : 'display: block;'; ?>">
            <div class="table-responsive">
           
            <h5 class="text-center mb-4">  Business List</h5>
            <button type="button" class="btn add-business-btn" id="addBusinessButton" onclick="toggleForm()">Add Business</button>
                <table class="table table-bordered table-striped">
                   <thead class="table-header-custom">
                        <tr>
                            <th> ID</th>
                            <th>Company Name</th>
                            <th>Type</th>
                            <th>Industry</th>
                            <th>Country</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($taxlist22)) {
                            $count = 1;
                            foreach ($taxlist22 as $getdata) {
                        ?>
                            <tr>
                                <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
                                <td><?php echo (!empty($getdata['company_name']) ? $getdata['company_name'] : 'none'); ?></td>
                                <td><?php echo (!empty($getdata['type']) ? $getdata['type'] : 'none'); ?></td>
                                <td><?php echo (!empty($getdata['industry']) ? $getdata['industry'] : 'none'); ?></td>
                                <td><?php echo (!empty($getdata['country']) ? $getdata['country'] : 'none'); ?></td>
                                <td><?php echo (!empty($getdata['headquater']) ? $getdata['headquater'] : 'none'); ?></td>
                                <td>
                                    <!-- Edit Icon -->
                                    <a href="<?php echo base_url('Welcome/editbusiness/' . $getdata['id']); ?>" title="Edit">
                                        <i class="fas fa-edit" style="color:#007bff; font-size:18px; margin-right:8px;"></i>
                                    </a>
                                    <!-- Delete Icon -->
                                    <a href="<?php echo base_url('Welcome/delete/' . $getdata['id']); ?>" title="Delete" onclick="return confirm('Are you sure you want to delete this record?');">
                                        <i class="fas fa-trash" style="color:#dc3545; font-size:18px;"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php
                                $count++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- No Data Message -->
       <!-- No Data Message -->
<div id="noDataMessage" class="text-center no-data-message" style="<?php echo !empty($taxlist22) ? 'display: none;' : 'display: block;'; ?>">
    <p>You don’t have any business. Please add a business first.</p>
    <button type="button" class="btn add-business-btn no-data-btn" onclick="toggleForm()">Add Business</button>
</div>

    </div>

    <!-- 5-Step Form (Initially Hidden) -->
    <div class="section-box" id="businessFormContainer" style="display: none;">
        <h5 class="text-center mb-4">Add Business</h5>
        <form method="post" action="<?= base_url('Welcome/sellerpanel') ?>" enctype="multipart/form-data" onsubmit="return handleFormSubmit()">
            <!-- Step Indicator -->
            <div class="step-indicators mb-4 text-center">
                <span class="step-circle active">1</span>
                <span class="step-circle">2</span>
                <span class="step-circle">3</span>
                <span class="step-circle">4</span>
                <span class="step-circle">5</span>
            </div>

            <!-- Step 1: Company Info -->
            <div class="form-step" id="step1">
                <h2 style="text-align:center" class="mb-3">
                    <?= htmlspecialchars(ucfirst(strtolower($userdata['company_name'] ?? ''))) ?>
                </h2>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="new_status" value="1" id="sameAsSeller" onclick="toggleBusinessForm(this)">
                    <label class="form-check-label" for="sameAsSeller">
                        My business details are same as my Company Information
                    </label>
                </div>
                <div id="businessForm">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Business Name (Legal Entity)</label>
                            <input type="text" name="company_name" value="<?= htmlspecialchars($userdata['company_name'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type (Public, Private, etc.)</label>
                            <input type="text" name="type" value="<?= htmlspecialchars($userdata['company_type'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Industry / Sector</label>
                            <input type="text" name="industry" value="<?= htmlspecialchars($userdata['industry'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Country / Region</label>
                            <input type="text" name="country" value="<?= htmlspecialchars($userdata['country'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headquarters Address</label>
                            <input type="text" name="headquater" value="<?= htmlspecialchars($userdata['address'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Legal Structure</label>
                            <input type="text" name="leger_structure" value="<?= htmlspecialchars($userdata['leger_structure'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Registration / CIN</label>
                            <input type="text" name="cin" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Number of Employees</label>
                            <input type="number" value="<?= htmlspecialchars($userdata['no_employees'] ?? '') ?>" name="no_of_employee" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select class="custom-select2 form-control" name="category" style="width: 100%;">
                                <?php 
                                if (!empty($taxlist)) {
                                    foreach ($taxlist as $key => $value) {
                                        $duration1 = ($value['id'] == ($tax_data['name'] ?? '')) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo $value['id']; ?>" <?php echo $duration1; ?>>
                                        <?php echo $value['category_name']; ?>
                                    </option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Legal Docs -->
            <div class="form-step" id="step2" style="display: none;">
                <h6>Basic Documentation</h6>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Incorporation Document</label><input type="file" name="article_of_incorporation" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Shareholder Details</label><input type="file" name="shareholder_agree" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Financial Document</label><input type="file" name="ip_registration" class="form-control form-control-sm"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Product and Service Information</label><input type="file" name="litigation_history" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Customer and Market Data</label><input type="file" name="regularity_filings" class="form-control form-control-sm"></div>
                    <div class="col-md-4">
                        <label>Additional Info</label><input type="text" name="additional_info" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <!-- Step 3: Financial Docs -->
            <div class="form-step" id="step3" style="display: none;">
                <h6>Financial Documentation</h6>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Audited Financials</label><input type="file" name="audited_finance" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>P&L Document</label><input type="file" name="p&l_document" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Balance Sheet</label><input type="file" name="balance_sheet" class="form-control form-control-sm"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Tax Returns</label><input type="file" name="tax_return" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Bank Statement</label><input type="file" name="bank_statement" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Financial Projections</label><input type="file" name="financial_projection" class="form-control form-control-sm"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Auditor Report</label><input type="file" name="auditor_report" class="form-control form-control-sm"></div>
                </div>
            </div>

            <!-- Step 4: Commercial -->
            <div class="form-step" id="step4" style="display: none;">
                <h6>Commercial Documentation</h6>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Market Analysis</label><input type="file" name="market_analysis" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Customer Contracts</label><input type="file" name="customer_contract" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Sales Data / CRM</label><input type="file" name="sales_data_crm" class="form-control form-control-sm"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label>Competitive Positioning</label>
                        <input type="file" name="compititive_podition" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <!-- Step 5: Operational -->
            <div class="form-step" id="step5" style="display: none;">
                <h6>Operational Documentation</h6>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Vendor List</label><input type="file" name="org_chart" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Asset Details</label><input type="file" name="facility_info" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Infrastructure</label><input type="file" name="it_intrastructure" class="form-control form-control-sm"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><label>Vendor Contract</label><input type="file" name="vendor_constract" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label>Industry Data</label><input type="file" name="industry_data" class="form-control form-control-sm"></div>
                </div>
            </div>

            <div class="d-flex justify-content-center gap-2 mt-4 flex-wrap">
                <button type="button" class="btn step-btn-yellow" onclick="prevStep()">← Back</button>
                <button type="button" class="btn step-btn-yellow" onclick="nextStep()">Next →</button>
                <button type="submit" class="btn step-btn-yellow d-none" id="submitBtn">Complete ✓</button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript for Form Toggle and Step Navigation -->
<script>
    let currentStep = 1;

    // Toggle form, table, and button visibility
    function toggleForm() {
        const formContainer = document.getElementById('businessFormContainer');
        const tableSection = document.getElementById('tableSection');
        const noDataMessage = document.getElementById('noDataMessage');
        const addBusinessButton = document.getElementById('addBusinessButton');

        if (formContainer.style.display === 'none') {
            // Show form, hide table, message, and button
            formContainer.style.display = 'block';
            tableSection.style.display = 'none';
            noDataMessage.style.display = 'none';
            if (addBusinessButton) {
                addBusinessButton.style.display = 'none';
            }
            showStep(1); // Reset to step 1 when opening the form
        } else {
            // Hide form, show table or message, and button based on data
            formContainer.style.display = 'none';
            <?php if (!empty($taxlist22)) { ?>
                tableSection.style.display = 'block';
                noDataMessage.style.display = 'none';
                if (addBusinessButton) {
                    addBusinessButton.style.display = 'block';
                }
            <?php } else { ?>
                tableSection.style.display = 'none';
                noDataMessage.style.display = 'block';
            <?php } ?>
        }
    }

    // Show specific step
    function showStep(step) {
        document.querySelectorAll('.form-step').forEach((stepDiv, index) => {
            stepDiv.style.display = index + 1 === step ? 'block' : 'none';
        });
        document.querySelectorAll('.step-circle').forEach((circle, index) => {
            circle.classList.toggle('active', index + 1 === step);
        });
        document.getElementById('submitBtn').classList.toggle('d-none', step !== 5);
        document.querySelector('button[onclick="nextStep()"]').classList.toggle('d-none', step === 5);
        currentStep = step;
    }

    // Navigate to next step
    function nextStep() {
        if (currentStep < 5) {
            currentStep++;
            showStep(currentStep);
        }
    }

    // Navigate to previous step
    function prevStep() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    }

    // Toggle business form fields based on checkbox
    function toggleBusinessForm(checkbox) {
        const businessForm = document.getElementById('businessForm');
        businessForm.style.display = checkbox.checked ? 'none' : 'block';
    }

    // Handle form submission
    function handleFormSubmit() {
        // After submission, hide form and show table or message
        toggleForm();
        return true; // Allow form submission to proceed
    }

    // Initialize form to show step 1 (form is hidden by default)
    showStep(1);
</script>


  <!-- Opportunity-->
  
<div id="postoppo" class="buyer-tab-content">
   <div class="section-box" > 
      <div class="table-responsive">
<table class="table table-bordered table-striped">
   <thead class="table-header-custom">
    <tr>
      <th>DEL ID</th>
      <th>Opportunity Title</th>
      <th>Opportunity Category</th>
      <th>Business Name</th>
      <th>Description</th>
      <th>Price</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $count = 1;
    if (!empty($taxlist21)) {
        foreach ($taxlist21 as $getdata) {
            $category1 = $this->Common_model->getSingleRecordById('category', array('id' => $getdata['category']));
            $category2 = $this->Common_model->getSingleRecordById('business', array('id' => $getdata['business_id']));
    ?>
    <tr>
      <td>DL<?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
      <td><?php echo (!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'); ?></td>
      <td><?php echo (!empty($category1['category_name']) ? $category1['category_name'] : 'none'); ?></td>
      <td><?php echo (!empty($category2['company_name']) ? $category2['company_name'] : 'none'); ?></td>
      <td><?php echo (!empty($getdata['opportunity_description']) ? $getdata['opportunity_description'] : 'none'); ?></td>
      <td><?php echo (!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'); ?></td>

         <td>
  <?php 
    if (isset($getdata['status'])) {
        if ($getdata['status'] == 1) {
            echo '<span class="badge bg-success">Active</span>';
        } elseif ($getdata['status'] == 0) {
            echo '<span class="badge bg-danger">Inactive</span>';
        } elseif ($getdata['status'] == 4) {
            echo '<span class="badge bg-primary">Assigned</span>';
        } else {
            echo '<span class="badge bg-secondary">Unknown</span>';
        }
    } else {
        echo '<span class="badge bg-secondary">N/A</span>';
    }
  ?>
</td>


      <!-- Actions -->
      <td>
        <a href="<?php echo base_url('Welcome/editoppounity/'.$getdata['id']); ?>" 
           title="Edit" style="text-decoration:none;">
           <i class="fa fa-edit" style="color:#007bff; font-size:18px; margin-right:8px;"></i>
        </a>

        <a href="<?php echo base_url('Welcome/deleteoppounity/'.$getdata['id']); ?>" 
           title="Delete"
           onclick="return confirm('Are you sure you want to delete this opportunity?');"
           style="text-decoration:none;">
           <i class="fa fa-trash" style="color:#dc3545; font-size:18px;"></i>
        </a>
      </td>
    </tr>
    <?php 
        $count++;
        }
    }
    ?>
  </tbody>
</table>
  </div>
</div>
  <div class="section-box" >
        <h6 style="text-align:center;">NOTE:-If a Seller hasn’t purchased a plan on the website, Proposal won’t be posted.</h6>

  <h6 style="text-align:center;">Add Proposal</h6>
 <form id="proposalForm" action="<?= base_url('Welcome/saveoppounity') ?>" method="POST" enctype="multipart/form-data">

  <div class="row mb-3">
    <div class="col-md-4">
      <label>Proposal Title / Name *</label>
      <input type="text" name="opportunity_title" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
      <label>Proposal Amount *</label>
      <input type="number" name="opportunity_offer_price" class="form-control form-control-sm" min="1" required>
    </div>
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

    <div class="col-md-4">
      <label class="form-label">Number of Employees</label>
      <input type="number" value="<?= htmlspecialchars($userdata['no_employees'] ?? '') ?>" name="no_of_employee" min="1" class="form-control form-control-sm">
    </div>
    
    <div class="col-md-4">
      <label class="form-label">Business Category</label>
      <select class="custom-select2 form-control" name="category" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
        <?php 
        if (!empty($taxlist)) {
          foreach ($taxlist as $key => $value) {
            $duration1 = ($value['id'] == ($tax_data['name'] ?? '')) ? 'selected' : '';
        ?>
            <option value="<?php echo $value['id']; ?>" <?php echo $duration1; ?> <?php echo !empty($area_data['category_name']) && $area_data['category_name'] == $value['category_name'] ? 'selected' : ''; ?>><?php echo $value['category_name']; ?></option>
        <?php
          }
        }
        ?>
      </select>
    </div>
    
    <div class="col-md-4">
      <label class="form-label">Business Name *</label>
      <select class="custom-select2 form-control" name="business_id" id="business_id" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1" required>
        <option value="">Select Business</option>
        <?php 
        if (!empty($taxlist11)) {
          foreach ($taxlist11 as $key => $value) {
            $duration1 = ($value['id'] == ($tax_data['name'] ?? '')) ? 'selected' : '';
        ?>
            <option value="<?php echo $value['id']; ?>" <?php echo $duration1; ?> <?php echo !empty($area_data['company_name']) && $area_data['company_name'] == $value['company_name'] ? 'selected' : ''; ?>><?php echo $value['company_name']; ?></option>
        <?php
          }
        }
        ?>
      </select>
      <div id="businessError" class="error-box" style="display: none;">Please select a business.</div>
    </div>
    
    <div class="col-md-4">
      <label class="form-label">Proposal Category</label>
      <select class="custom-select2 form-control" name="oppounity_category" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
        <option value="1">Acquisition</option> 
        <option value="2">Mergers</option> 
        <option value="3">Equity</option> 
      </select>
    </div>
  </div>
  
  <div class="row mb-3">
    <div class="col-md-4">
      <label>Offer Start Date *</label>
      <input type="date" name="offer_start_date" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
      <label>Offer End Date </label>
      <input type="date" name="offer_end_date" class="form-control form-control-sm">
    </div>
    <div class="col-md-4">
      <label>Brokers Allowed? *</label>
      <select name="brokers_allowed" class="form-control form-control-sm" required>
        <option value="">Select</option>
        <option value="Yes">Yes</option>
        <option value="No">No</option>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label d-block">Commission Type</label>
      <label>
        <input type="radio" name="commission_type" value="fixed" id="fixedCommission"> Fixed Commission
      </label>
      <label>
        <input type="radio" name="commission_type" value="percentage" id="percentageCommission"> Commission on %
      </label>
    </div>
    <div class="col-md-4">
      <label>Commission for Brokers</label>
      <input type="number" min="0" name="commission_percentage" class="form-control form-control-sm">
    </div>
    <div class="col-md-4">
      <label>No. of Brokers Required</label>
      <input type="number" min="0" name="no_of_broker" class="form-control form-control-sm">
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label>Deal Manager's Name *</label>
      <input type="text" name="deal_manager_name" class="form-control form-control-sm" required>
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
           name="deal_manager_phone"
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
      <label>Deal Manager's Email </label>
      <input type="email" name="deal_manager_email" class="form-control form-control-sm" required>
    </div>
    
  </div>
  
  <div class="row mb-3">
      <div class="col-md-4">
      <label>Location</label>
      <input type="text" name="location" class="form-control form-control-sm" required>
    </div>
    <!-- Proposal Documents -->
    <div class="col-md-4">
      <label class="form-label">Proposal Doc</label>
      <div id="fileInputs">
        <input type="file" class="form-control form-control-sm mb-2" name="perposal_doc[]">
      </div>
      <button type="button" class="action-btn btn-sm btn-secondary" onclick="addFileInput()">+ Add More</button>
    </div>

    <!-- Opportunity Images -->
    <div class="col-md-4">
  <label class="form-label">Proposal Image</label>
  <div id="imagefileInputs">
    <input type="file" class="form-control form-control-sm mb-2" name="image[]" accept="image/*">
  </div>
  <button type="button" class="action-btn btn-sm btn-secondary" onclick="imageFileInput()">+ Add More</button>
</div>
  </div>
  
  <div class="mb-3">
    <label>Proposal Description *</label>
    <textarea name="opportunity_description" class="form-control form-control-sm" rows="10" required></textarea>
  </div>

  <div class="text-center mt-4">
    <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button type="submit" id="submitButton" class="btn step-btn-yellow">Submit</button>
  </div>
</form>





<style>
.error-box {
  background-color: #f8d7da; /* Red background */
  color: #721c24; /* Dark red text */
  border: 1px solid #f5c6cb; /* Red border */
  padding: 8px 12px;
  border-radius: 4px;
  margin-top: 5px;
  font-size: 0.875rem;
}
</style>

<script>
// Function to add more file inputs for proposal documents
function addFileInput() {
  let div = document.createElement("div");
  div.innerHTML = `<input type="file" class="form-control form-control-sm mb-2" name="perposal_doc[]">`;
  document.getElementById("fileInputs").appendChild(div);
}

// Function to add more file inputs for images
function imageFileInput() {
  const container = document.getElementById('imagefileInputs');

  // Create a new input field
  const input = document.createElement('input');
  input.type = 'file';
  input.name = 'image[]';
  input.className = 'form-control form-control-sm mb-2';
  input.accept = 'image/*'; // restrict to image files only

  // Append new input field
  container.appendChild(input);
}

// Optional: double-check file type (extra safety)
document.addEventListener('change', function(e) {
  if (e.target.type === 'file' && e.target.name === 'image[]') {
    const file = e.target.files[0];
    if (file && !file.type.startsWith('image/')) {
      alert('Only image files (JPG, PNG, etc.) are allowed.');
      e.target.value = ''; // clear invalid file
    }
  }
});
document.getElementById('proposalForm').addEventListener('submit', function(event) {
  event.preventDefault();

  const form = this;
  const submitButton = document.getElementById('submitButton');

  const maxSizeMB = 400; // Each file up to 400MB
  const totalLimitMB = 800; // Total combined limit
  let totalSize = 0;
  let oversizedFiles = [];

  // Check Proposal Docs
  document.querySelectorAll('input[name="perposal_doc[]"]').forEach(input => {
    Array.from(input.files).forEach(file => {
      const sizeMB = file.size / (1024 * 1024);
      totalSize += sizeMB;
      if (sizeMB > maxSizeMB) {
        oversizedFiles.push(file.name + " (" + sizeMB.toFixed(2) + " MB)");
      }
    });
  });

  if (oversizedFiles.length > 0) {
    alert("⚠️ These files exceed " + maxSizeMB + " MB:\n\n" + oversizedFiles.join("\n"));
    return;
  }

  if (totalSize > totalLimitMB) {
    alert("⚠️ Total upload size exceeds " + totalLimitMB + " MB. Please upload fewer or smaller files.");
    return;
  }

  submitButton.disabled = true;
  submitButton.textContent = 'Uploading...';

  const formData = new FormData(form);

  fetch(form.action, { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ Proposal submitted successfully!');
        window.location.href = "<?= base_url(); ?>";
      } else {
        alert('❌ ' + (data.message || 'Something went wrong. Please try again.'));
      }
    })
    .catch(err => {
      console.error(err);
      alert('⚠️ Upload failed. Try with smaller files.');
    })
    .finally(() => {
      submitButton.disabled = false;
      submitButton.textContent = 'Submit';
    });
});
</script>
<script>
function addProposalDoc() {
    let wrapper = document.getElementById("proposal-docs-wrapper");
    let input = document.createElement("input");
    input.type = "file";
    input.name = "perposal_doc[]";
    input.className = "form-control form-control-sm mb-2";
    wrapper.appendChild(input);
}

function addImage() {
    let wrapper = document.getElementById("image-wrapper");
    let input = document.createElement("input");
    input.type = "file";
    input.name = "image[]";
    input.className = "form-control form-control-sm mb-2";
    input.accept = "image/*";
    wrapper.appendChild(input);
}
</script>
  

<script>
function addProposalDoc() {
  let wrapper = document.getElementById("proposal-docs-wrapper");
  let input = document.createElement("input");
  input.type = "file";
  input.name = "proposal_documents[]";
  input.classList = "form-control form-control-sm mb-2";
  wrapper.appendChild(input);
}
function addImage() {
  let wrapper = document.getElementById("image-wrapper");
  if (wrapper.querySelectorAll("input").length >= 10) {
    alert("Maximum 10 images allowed!");
    return;
  }
  let input = document.createElement("input");
  input.type = "file";
  input.name = "opportunity_images[]";
  input.classList = "form-control form-control-sm mb-2";
  input.accept = "image/*";
  wrapper.appendChild(input);
}
</script>



</div>
</div>

<!-- Bids -->
<div id="leads" class="buyer-tab-content">
  <div class="table-responsive">
  
  <div class="section-box">
    <h5>All Bids</h5>

    <!-- Original All Leads Table -->
     <table class="table table-bordered">
      <thead>
        <tr>
          <th>Deal ID</th>
          <th>Company Name</th>
                    <th>Oppounity Tittle</th>
          <th>Status</th>
          <th>Buyer Name</th>
            <th>Price</th>
            <th>Created Date</th>
            <th>Accept & Reject</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
           <?php
$count = 1; 
if (!empty($taxlist5)) {
    foreach ($taxlist5 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
        
        // Status mapping
        $statusText = 'none';
        if (isset($getdata['status'])) {
            switch ($getdata['status']) {
                case 0:
                    $statusText = 'Inactive';
                    break;
                case 1:
                    $statusText = 'Active';
                    break;
                case 2:
                    $statusText = 'Rejected';
                    break;
                case 3:
                    $statusText = 'Complete';
                    break;
                default:
                    $statusText = 'Unknown';
                    break;
            }
        }
?> 
        <tr>
          <td>DL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
          <td><?php echo (!empty($category5['company_name']) ? $category5['company_name'] : 'none'); ?></td>
            <td><?php echo (!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : 'none'); ?></td>
          <td>Open</td>
          <td><?php echo (!empty($category4['full_name']) ? $category4['full_name'] : 'none'); ?></td>
          
           <td><?php echo (!empty($getdata['comment']) ? $getdata['comment'] : 'none'); ?></td>
           <td><?php echo (!empty($getdata['created_date']) ? $getdata['created_date'] : 'none'); ?></td>
          <td>
          <button type="button" class="buyer-submite-btn" 
        data-userid="<?php echo $getdata['id']; ?>" 
        data-status="1">
    Accept
</button>

<button type="button" class="buyer-submite-btn" 
        data-userid="<?php echo $getdata['id']; ?>" 
        data-status="2">
    Reject
</button>


<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".buyer-submite-btn").forEach(btn => {
        btn.addEventListener("click", function() {
            let userId = this.getAttribute("data-userid");
            let status = this.getAttribute("data-status");

            fetch("<?php echo base_url('Welcome/acceptstatus'); ?>", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "id=" + userId + "&accept_status=" + status
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    alert("Status updated ✅");
                    location.reload();
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(err => {
                alert("Request failed ❌");
                console.error(err);
            });
        });
    });
});
</script>


        </td>
          <td>
      

            <button class="action-btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
          </td>
        </tr>
        <?php 
        $count++;
    }
}
?>
        
      </tbody>
    </table>
</div>
    <!-- Open Leads Table -->
  <div class="section-box">
    <h5>Open Bids</h5>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Deal ID</th>
          <th>Company Name</th>
          <th>Status</th>
          <th>Buyer Name</th>
            <th>Price</th>
            <th>Created Date</th>
             <th>Accept & Reject</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
           <?php
$count = 1; 
if (!empty($taxlist4)) {
    foreach ($taxlist4 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
        
        // Status mapping
        $statusText = 'none';
        if (isset($getdata['status'])) {
            switch ($getdata['status']) {
                case 0:
                    $statusText = 'Inactive';
                    break;
                case 1:
                    $statusText = 'Active';
                    break;
                case 2:
                    $statusText = 'Rejected';
                    break;
                case 3:
                    $statusText = 'Complete';
                    break;
                default:
                    $statusText = 'Unknown';
                    break;
            }
        }
?> 
        <tr>
          <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
          <td><?php echo (!empty($category5['company_name']) ? $category5['company_name'] : 'none'); ?></td>
          <td>Open</td>
          <td><?php echo (!empty($category4['full_name']) ? $category4['full_name'] : 'none'); ?></td>
          
           <td><?php echo (!empty($getdata['comment']) ? $getdata['comment'] : 'none'); ?></td>
           <td><?php echo (!empty($getdata['created_date']) ? $getdata['created_date'] : 'none'); ?></td>
          
            <td>
            <button type="submit" class="buyer-submite-btn" data-id="<?php echo $getdata['id']; ?>">
          Accept
        </button>

             <button type="submit" class="buyer-submite-btn" data-id="<?php echo $getdata['id']; ?>">
          Reject
        </button>
        </td>
          <td>
     
            <button class="action-btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
          </td>
        </tr>
        <?php 
        $count++;
    }
}
?>
        
      </tbody>
    </table>
    </div>
</div>
    <!--Rejected Leads Table -->
    <div class="section-box">
    <h5>Rejected Bids</h5>
   <table class="table table-bordered">
      <thead>
        <tr>
          <th>Deal ID</th>
          <th>Company Name</th>
          <th>Status</th>
          <th>Buyer Name</th>
            <th>Price</th>
            <th>Created Date</th>
              
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
           <?php
$count = 1; 
if (!empty($taxlist3)) {
    foreach ($taxlist3 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
        
        // Status mapping
        $statusText = 'none';
        if (isset($getdata['status'])) {
            switch ($getdata['status']) {
                case 0:
                    $statusText = 'Inactive';
                    break;
                case 1:
                    $statusText = 'Active';
                    break;
                case 2:
                    $statusText = 'Rejected';
                    break;
                case 3:
                    $statusText = 'Complete';
                    break;
                default:
                    $statusText = 'Unknown';
                    break;
            }
        }
?> 
        <tr>
          <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
          <td><?php echo (!empty($category5['company_name']) ? $category5['company_name'] : 'none'); ?></td>
          <td>Open</td>
          <td><?php echo (!empty($category4['full_name']) ? $category4['full_name'] : 'none'); ?></td>
          
           <td><?php echo (!empty($getdata['comment']) ? $getdata['comment'] : 'none'); ?></td>
           <td><?php echo (!empty($getdata['created_date']) ? $getdata['created_date'] : 'none'); ?></td>
          
          <td>
    

            <button class="action-btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
          </td>
        </tr>
        <?php 
        $count++;
    }
}
?>
        
      </tbody>
    </table>
    </div>
   
</div>
<!-- Edit/Action Modal -->
<div class="modal fade" id="bidActionModal" tabindex="-1" aria-labelledby="bidActionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bidActionModalLabel">Bid Action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Do you want to accept or reject this bid?</p>
        <input type="hidden" id="selectedBidId" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="acceptBidBtn">Accept</button>
        <button type="button" class="btn btn-danger" id="rejectBidBtn">Reject</button>
      </div>
    </div>
  </div>
</div>

</div>
<!--plan-->
<div id="assignedplan" class="buyer-tab-content" style="display: none;">
  <div class="section-box mt-4 text-center">
    <h3 class="mb-4 fw-bold">Flexible <span class="text-warning">Pricing Plan</span></h3>
    
    
   

    <div class="row justify-content-center">
  <?php
  if (!empty($taxlist12)) {
      // session से current user का id
      $user_id = $this->session->userdata(USER_SESSION)['id'] ?? 0;

      // current user की details (customerlist से)
      $currentUser = $this->db->get_where('customerlist', ['id' => $user_id])->row_array();
      $activePlanId = $currentUser['plan_id'] ?? 0;

      foreach ($taxlist12 as $getdata) {
          // Assign card background color based on plan
          $cardClass = "basic-card";
          if (stripos($getdata['plan_name'], 'Premium') !== false) {
              $cardClass = "premium-card";
          } elseif (stripos($getdata['plan_name'], 'Platinum') !== false) {
              $cardClass = "enterprise-card";
          }
          ?>
          
          <div class="col-md-4 mb-4 d-flex">
            <div class="pricing-card <?= $cardClass; ?> shadow-sm p-4 rounded flex-fill d-flex flex-column">

              <h2 class="fw-bold text-dark mb-3">
                <?= $getdata['plan_name'] ?? '0'; ?> 
              </h2>

              <!-- Price -->
              <h2 class="fw-bold text-dark mb-3">
                ₹ <?= $getdata['price'] ?? '0'; ?> 
                <small class="text-muted fs-6">/ plan</small>
              </h2>

              <!-- Features -->
              <ul class="list-unstyled text-start mb-4 flex-grow-1">
                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Opportunity Limit: <?= $getdata['oppounity_limit'] ?? 'N/A'; ?></li>
                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Priority Support</li>
                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Access to Premium Deals</li>
                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Dashboard Reports</li>
              </ul>

              <!-- Action -->
              <div>
                <?php if ($getdata['id'] == $activePlanId) { ?>
                    <!-- Already Active -->
                    <button class="btn btn-success w-100 fw-bold" disabled>
                      Activated
                    </button>
                <?php } else { ?>
                    <!-- Not Active -->
                    <form method="post" action="<?= base_url('Welcome/planpost'); ?>">
                      <input type="hidden" name="plan_id" value="<?= $getdata['id']; ?>">
                      <button type="submit" class="btn btn-warning w-100 fw-bold">
                        Pay & Activate Plan
                      </button>
                    </form>
                <?php } ?>
              </div>

            </div>
          </div>
          
          <?php
      }
  } else {
      echo '<p class="text-muted">No plan assigned yet.</p>';
  }
  ?>
</div>

  </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" />




<!-- asset closure -->
<div id="assetclosure" class="buyer-tab-content">
  <div class="section-box">
    <h5>Asset Closure</h5>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Deal ID</th>
          <th>Asset Name</th>
          <th>Buyer Name</th>
          <th>Seller Name</th>
          <th>Deal Amount</th>
          <th>Asset Value</th>
          <th>Closure Status</th>
          <th>Closure File(s)</th>
          <th>Closure Date</th>
          <th>Comment</th>
          <th>Asset File(s)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $count = 1; 
        if (!empty($taxlist10)) {
          foreach ($taxlist10 as $getdata) { 
            $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
            $category3 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['buyer_id']));
            $category4 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
            $category5 = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $getdata['deal_id']));
           
           
        ?>
        <tr>
          <td>DL<?php echo (!empty($category4['id']) ? $category4['id'] : 'none'); ?></td>
          <td><?php echo (!empty($category4['opportunity_title']) ? $category4['opportunity_title'] : 'none'); ?></td>
          <td><?php echo (!empty($category3['full_name']) ? $category3['full_name'] : 'none'); ?></td>
          <td><?php echo (!empty($category2['full_name']) ? $category2['full_name'] : 'none'); ?></td>
          <td><?php echo (!empty($category5['comment']) ? $category5['comment'] : 'none'); ?></td>
           <td><?php echo (!empty($getdata['transation_value']) ? $getdata['transation_value'] : 'none'); ?></td>
          <td id="closureStatus">Complete</td>
          <td>
            <!-- Show existing closure files if available -->
            <?php if (!empty($getdata['agreement_file'])) { ?>
              <a href="<?php echo base_url('upload/channels/'.$getdata['agreement_file']); ?>" target="_blank" class="action-btn btn-sm btn-secondary">View</a>
            <?php } else { echo "No File"; } ?>
          </td>
          <td><?php echo (!empty($getdata['closer_date']) ? $getdata['closer_date'] : 'none'); ?></td>
          
          <!-- Comment input -->
          <td>
            <form role="form" enctype="multipart/form-data" method="post" action="<?php echo base_url();?>/Welcome/assetscloser">
                
             <textarea name="comment" class="form-control" rows="4" placeholder="Enter comment..." required></textarea>

          </td>
          
          <!-- File Upload + Add More -->
          <td>
              <div id="fileUploadsContainer">
                <input type="file" name="closer_file[]" class="form-control mb-2" required>
              </div>
             <button type="button" class="action-btn btn-sm btn-secondary" onclick="addMoreFiles(this)">Add More</button>


              <input type="hidden" name="deal_id" value="<?php echo !empty($getdata['deal_id']) ? $getdata['deal_id'] : ''; ?>">
              <input type="hidden" name="buyer_id" value="<?php echo !empty($getdata['user_id']) ? $getdata['user_id'] : ''; ?>">
              <input type="hidden" name="seller_id" value="<?php echo !empty($getdata['seller_id']) ? $getdata['seller_id'] : ''; ?>">
              <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
              </td>
              
               <td><button type="submit" class="btn btn-success" style="width:144px;">Send</button></td>
            </form>
          
         
        </tr>
        <?php
            $count++;
          }
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  function addMoreFiles() {
    var container = document.getElementById("fileUploadsContainer");
    var input = document.createElement("input");
    input.type = "file";
    input.name = "closer_file[]";
    input.className = "form-control mb-2";
    container.appendChild(input);
  }
</script>



  <div id="dealstatus" class="buyer-tab-content">
    <div class="section-box">
      <h5>Status of Deals</h5>
      <ul class="list-group">
             <table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Deal ID</th>
      <th>Opportunity Title</th>
      <th>Price</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $count = 1; 
    if (!empty($taxlist21)) {
        foreach ($taxlist21 as $getdata) { ?>
          <tr>
            <td><?= $count; ?></td>
            <td><?= !empty($getdata['id']) ? $getdata['id'] : 'none'; ?></td>
            <td><?= !empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'; ?></td>
            <td><?= !empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'; ?></td>
            <td>
              <?php if ($getdata['status'] == 1): ?>
                <span class="badge bg-success">Active</span>
              <?php else: ?>
                <span class="badge bg-danger">Inactive</span>
              <?php endif; ?>
            </td>
          </tr>
    <?php 
          $count++;
        }
    } else { ?>
      <tr>
        <td colspan="4" class="text-center">No Deals Found</td>
      </tr>
    <?php } ?>
  </tbody>
</table>

      </ul>
    </div>
  </div>




  <!-- Notifications -->
  <div id="notifications" class="buyer-tab-content">
    <div class="section-box">
      <h5>Notifications</h5>
<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>DEL ID</th>
      <th>Opportunity Title</th>
      <th>Opportunity Category</th>
      <th>Business Name</th>
      <th>Description</th>
      <th>Price</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $count = 1;
    if (!empty($taxlist21)) {
        foreach ($taxlist21 as $getdata) {
            $category1 = $this->Common_model->getSingleRecordById('category', array('id' => $getdata['category']));
            $category2 = $this->Common_model->getSingleRecordById('business', array('id' => $getdata['business_id']));
    ?>
    <tr>
      <td>DEL<?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
      <td><?php echo (!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'); ?></td>
      <td><?php echo (!empty($category1['category_name']) ? $category1['category_name'] : 'none'); ?></td>
      <td><?php echo (!empty($category2['company_name']) ? $category2['company_name'] : 'none'); ?></td>
      <td><?php echo (!empty($getdata['opportunity_description']) ? $getdata['opportunity_description'] : 'none'); ?></td>
      <td><?php echo (!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'); ?></td>

         <td>
  <?php 
    if (isset($getdata['status'])) {
        if ($getdata['status'] == 1) {
            echo '<span class="badge bg-success">Active</span>';
        } elseif ($getdata['status'] == 0) {
            echo '<span class="badge bg-danger">Inactive</span>';
        } elseif ($getdata['status'] == 4) {
            echo '<span class="badge bg-primary">Assigned</span>';
        } else {
            echo '<span class="badge bg-secondary">Unknown</span>';
        }
    } else {
        echo '<span class="badge bg-secondary">N/A</span>';
    }
  ?>
</td>

    </tr>
    <?php 
        $count++;
        }
    }
    ?>
  </tbody>
</table>

    </div>
  </div>

 <!-- Assign Agreeement-->
 <div id="logout" class="buyer-tab-content">
  <div class="section-box">
    <h5>Counter-Sign Agreement</h5>

    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Agreement</th>
          <th>Admin File</th>
          <th>Buyer Signed Status</th>
          <th>Seller Signed File</th>
          <th>Comment</th>
          <th>Upload Signed</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $count = 1;
        if (!empty($taxlist7)) {
          foreach ($taxlist7 as $getdata) {
        ?>
            <tr>
              <td><?php echo $count; ?></td>

              <!-- Agreement ID -->
              <td>DEL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>

              <!-- Admin File -->
              <td>
                <?php if (!empty($getdata['buyer_assign'])): ?>
                  <a href="<?php echo (base_url('upload/channels/') . $getdata['buyer_assign']); ?>" target="_blank">
                    <img src="<?php echo base_url(); ?>upload/channels/download.png" 
                         style="width:45px; height:45px; object-fit:cover;" title="View File">
                  </a>
                  <div>
                    <a href="<?php echo (base_url('upload/channels/') . $getdata['buyer_assign']); ?>" 
                       download class="btn btn-sm btn-outline-primary mt-2">Download</a>
                  </div>
                <?php else: ?>
                  <span class="text-muted">No File</span>
                <?php endif; ?>
              </td>

              <!-- Buyer Status -->
              <td>
                <?php if (!empty($getdata['buyer_status']) && $getdata['buyer_status'] == 1): ?>
                  <span class="badge bg-success">Complete</span>
                <?php else: ?>
                  <span class="badge bg-warning text-dark">Pending</span>
                <?php endif; ?>
              </td>

              <!-- Seller Status -->
              <td>
                <?php if (!empty($getdata['seller_status']) && $getdata['seller_status'] == 1): ?>
                  <span class="badge bg-success">Complete</span>
                <?php else: ?>
                  <span class="badge bg-warning text-dark">Pending</span>
                <?php endif; ?>
              </td>

              <!-- Comment Column -->
              <td>
                <form role="form" enctype="multipart/form-data" method="post" 
                      action="<?php echo base_url(); ?>Welcome/assignselleragreement">
                  <input type="hidden" name="deal_id" value="<?php echo $getdata['deal_id']; ?>">
                  <input type="hidden" name="buyer_id" value="<?php echo $getdata['buyer_id']; ?>">
                  <input type="hidden" name="seller_id" value="<?php echo $getdata['seller_id']; ?>">

                  <!-- Larger Comment Box -->
                  <textarea class="form-control" name="comment" rows="3" placeholder="Enter your comment..."><?php echo !empty($getdata['comment']) ? htmlspecialchars($getdata['comment']) : ''; ?></textarea>
              </td>

              <!-- Upload Column -->
              <td>
                  <input type="file" class="form-control mb-2" name="seller_assign" required>
                  <button type="submit" name="submit" class="btn btn-primary btn-sm">Upload</button>
                </form>
              </td>
            </tr>
        <?php
            $count++;
          }
        }
        ?>
      </tbody>
    </table>
  </div>
</div>



<?php 
$userdata = $this->session->userdata(USER_SESSION);
?>
 <!-- Documents -->
<div id="documents" class="buyer-tab-content">
  <div class="section-box">
    <h5 class="text-center mb-3">Document Verification</h5>
    <p class="text-center mb-4">Select document type, upload, and submit for verification.</p>

<a href="<?= base_url('Welcome/view_document') ?>" 
   class="btn btn-primary" 
   style="margin-left:1340px;width:110px;">
   View Document
</a>


    <form method="post" action="<?= base_url('Welcome/document') ?>" enctype="multipart/form-data" class="p-4">
      <div class="row g-3">

        <!-- Document Type Dropdown -->
        <div class="col-md-6 offset-md-3">
          <label class="form-label">Select Document Type</label>
          <select name="document_type" class="form-control" required>
            <option value="" disabled selected>Choose document</option>
            <option value="pan">PAN Card</option>
            <option value="aadhaar">Aadhaar Card</option>
            <option value="voter_id">Voter ID</option>
            <option value="driving_license">Driving License</option>
            <option value="passport">Passport</option>
            <option value="ration_card">Ration Card</option>
            <option value="birth_certificate">Birth Certificate</option>

            <!-- Business / Tax Documents -->
            <option value="gst">GST Certificate</option>
            <option value="msme">MSME Certificate</option>
            <option value="udyog_aadhaar">Udyog Aadhaar</option>
            <option value="company_incorporation">Company Incorporation Certificate</option>
            <option value="tan">TAN Certificate</option>

   

            <!-- Other -->
            <option value="other">Other</option>
          </select>
        </div>

        <!-- File Upload -->
        <div class="col-md-6 offset-md-3">
          <label class="form-label">Upload Document</label>
          <input type="file" name="pan_card" class="form-control" required />
        </div>

      </div>

      <!-- Submit Button -->
      <div class="text-center mt-4">
        <button type="submit" class="btn btn-success" style="width:160px;">Submit</button>
      </div>
    </form>
  </div>
</div>




<!-- payment Tab -->
<div id="payment" class="buyer-tab-content">
  <div class="section-box">
    <h5>Payment</h5>
    <div style="background:#fff; padding:20px; border-radius:8px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1); width:300px;">
      <h2 style="margin-bottom:15px;">Make Payment</h2>
      <input type="number" placeholder="Enter Amount" style="margin:10px 0; width:100%; padding:10px;">
      <button style="display:block; width:100%; margin:8px 0; padding:10px; border:none; border-radius:5px; background:#28a745; color:white;">Pay Now</button>
    </div>
  </div>
</div>

<!-- financial Closure Tab -->
<div id="financialclosure" class="buyer-tab-content">
  <!-- ================= Table ================= -->
<div class="section-box">
  <h5>Financial Closure List</h5>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Deal ID</th>
           <th>Deal Amount</th>
          <th>Buyer Name</th>
          <th>Seller Name</th>
          <th>Paid Amount</th>
          <th>Due Amount</th>
          <th>Payment Status</th>
          <th>Payment File</th>
          <th>Date Created</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
       
   <?php
if (!empty($taxlist7)) {
    foreach ($taxlist7 as $getdata) {

        $category1 = $this->Common_model->getSingleRecordById('customerlist', ['id' => $getdata['seller_id']]);
        $category2 = $this->Common_model->getSingleRecordById('oppounity', ['id' => $getdata['deal_id']]);
        $category3 = $this->Common_model->getSingleRecordById('deals_interest', ['deal_id' => $getdata['deal_id']]);
        $category4 = $this->Common_model->getSingleRecordById('customerlist', ['id' => $getdata['buyer_id']]);
        $dealAmount = !empty($category3['comment']) ? $category3['comment'] : 0;

        //  Get all payments of this deal
        $this->db->where('deal_id', $getdata['deal_id']);
        $payments = $this->db->get('deal_payment')->result_array();

        //  Calculate total paid
        $this->db->select("COALESCE(SUM(payment_amount),0) as total_paid");
        $this->db->from("deal_payment");
        $this->db->where("deal_id", $getdata['deal_id']);
        $totalPayment = $this->db->get()->row_array();
        $totalPaid = $totalPayment['total_paid'];
        $dueAmount = $dealAmount - $totalPaid;

        // Closure Status
        if ($totalPaid == 0) {
            $closureStatus = "Incomplete";
        } elseif ($totalPaid < $dealAmount) {
            $closureStatus = "Partial";
        } else {
            $closureStatus = "Completed";
        }
?>
    <!-- Loop payments -->
    <?php foreach ($payments as $index => $pay): ?>
        <tr>
            <?php if ($index == 0): ?>
                <!-- Deal info ek hi baar show karo -->
                <td rowspan="<?= count($payments) ?>"><?= "DL".$getdata['deal_id']; ?></td>
                <td rowspan="<?= count($payments) ?>"><?= $dealAmount; ?></td>
                <td rowspan="<?= count($payments) ?>"><?= (!empty($category1['full_name']) ? $category1['full_name'] : ''); ?></td>
                <td rowspan="<?= count($payments) ?>"><?= (!empty($category4['full_name']) ? $category4['full_name'] : ''); ?></td>
            <?php endif; ?>

            <!-- Payment specific data -->
            <td><?= $pay['payment_amount']; ?></td>
            <td><?= ($dealAmount - $totalPaid); ?></td>
            <td><?= ($pay['payment_status'] == 1) ? 'Received' : 'Complete'; ?></td>
            <td>
                <?php 
                $files = json_decode($pay['payment_proof'], true);
                if (!empty($files[0])) {
                    $fileUrl = base_url("upload/channels/".$files[0]);
                    echo "<a href='{$fileUrl}' target='_blank'><img src='".base_url("upload/channels/download.png")."' style='width:40px;height:40px;'></a>";
                } else {
                    echo "No File";
                }
                ?>
            </td>
            <td><?= $pay['payment_date']; ?></td>

            <?php if ($index == 0): ?>
                <td rowspan="<?= count($payments) ?>">
                    <a href="<?= base_url("welcome/financialclosureedit/".$getdata['deal_id']); ?>" title="Edit">Edit</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>

    <!-- Total row -->
    <tr>
        <td colspan="4" style="text-align:right;"><strong>Total</strong></td>
        <td><strong><?= $totalPaid; ?></strong></td>
        <td colspan="5"></td>
    </tr>

    <tr>
        <td colspan="10" style="text-align:right;"><strong>Closure Status: <?= $closureStatus; ?></strong></td>
    </tr>
<?php
    }
}
?>
    
      </tbody>
    </table>
  </div>
</div>


</div>


<!-- ✅ Upload Agreement Tab -->
<div id="uploadagreement" class="buyer-tab-content">
  <div class="section-box">
    <h5>Assign Agreement</h5>
    <table class="table table-bordered">
     <thead>
        <tr>
          <th>S.No</th>
          <th>Deal Id</th>
          <th>Seller Name</th>
          <th>Buyer Name</th>
          <th>Bid Amount</th>
          <th>Status</th>
          <th>Upload Agreement</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
          <?php
$count = 1; 
if (!empty($taxlist6)) {
    foreach ($taxlist6 as $getdata) { 
        
        $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
        $category3 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
?>
        <tr>
          <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
          <td>DEL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
          <td><?php echo (!empty($category2['full_name']) ? $category2['full_name'] : 'none'); ?></td>
            <td><?php echo (!empty($category3['full_name']) ? $category3['full_name'] : 'none'); ?></td>
            <td><?php echo (!empty($getdata['comment']) ? $getdata['comment'] : 'none'); ?></td>
          <td>
                <?php 
                    if (isset($getdata['accept_status'])) {
                        if ($getdata['accept_status'] == 1) {
                            echo "Accepted";
                        } elseif ($getdata['accept_status'] == 0) {
                            echo "Rejected";
                        } else {
                            echo "Pending";
                        }
                    } else {
                        echo "N/A";
                    }
                ?>
            </td>
          <td>
             <form role="form" enctype="multipart/form-data" method="post" action="<?php echo base_url();?>/Welcome/assignagreement">

                                              <input type="file" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['document']) ? $tax_data['document'] : ''; ?>" name="document" aria-describedby="emailHelp" placeholder="Enter  Document Name" required>  
                                                    
                                                
                                            </td>

                                            <!-- Send Agreement -->
                                            <td>
                                                
                                                 <input type="hidden" name="deal_id" value="<?php echo !empty($getdata['deal_id']) ? $getdata['deal_id'] : ''; ?>">
                                                 <input type="hidden" name="buyer_id" value="<?php echo !empty($getdata['user_id']) ? $getdata['user_id'] : ''; ?>">
                                                
                                           <input type="hidden" name="seller_id" value="<?php echo !empty($getdata['seller_id']) ? $getdata['seller_id'] : ''; ?>">      
                                                
                                                <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button type="submit" name="submit" class="btn btn-primary mt-5">Send</button> 
                                                
                                            </td>
                                            </form>
          <td>
           
          </td>
        </tr>
        <?php 
        $count++;
    }
}
?>
      </tbody>
    </table>
    
  </div>
</div>

<script>
  function sendAgreement() {
    const fileInput = document.getElementById("upload");
    const statusCell = document.getElementById("status");

    if (fileInput.files.length === 0) {
      alert("Please upload an agreement before sending.");
      return;
    }

    const fileName = fileInput.files[0].name;

    // Update status
    statusCell.innerHTML = `<span style="color: green; font-weight: bold;">Uploaded: ${fileName}</span>`;

    // Disable send button after click
    event.target.disabled = true;
    event.target.innerText = "Sent ✔";

    alert("Agreement sent successfully!");
  }
</script>



<!-- Footer -->
    <?php
include('footer.php');
?>

<!-- Mobile Footer (Icons only) -->
<footer class="mobile-footer">
  <a href="#"><i class="fas fa-home"></i></a>
  <a href="#"><i class="fas fa-search"></i></a>
  <a href="#"><i class="fas fa-plus-circle"></i></a>
  <a href="#"><i class="fas fa-user"></i></a>
</footer>


       
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function showTab(tabId) {
    const tabs = document.querySelectorAll(".buyer-tab-content");
    tabs.forEach(tab => tab.style.display = "none");

    document.getElementById(tabId).style.display = "block";

    const buttons = document.querySelectorAll(".buyer-tab-btn");
    buttons.forEach(btn => btn.classList.remove("active"));

    const clickedBtn = [...buttons].find(btn => btn.getAttribute("onclick").includes(tabId));
    if (clickedBtn) clickedBtn.classList.add("active");
  }

  document.addEventListener("DOMContentLoaded", function() {
    // Default Tab: Show Plan Tab ('assignedplan') first
    showTab('assignedplan');
    
    // Accept Bid
    document.querySelectorAll(".acceptBidBtn").forEach(btn => {
      btn.addEventListener("click", function() {
        let bidId = this.getAttribute("data-id");
        alert("Bid " + bidId + " Accepted ✅");
        // AJAX to backend
        // $.post("update_status.php", {id: bidId, status: 1});
      });
    });

    // Reject Bid
    document.querySelectorAll(".rejectBidBtn").forEach(btn => {
      btn.addEventListener("click", function() {
        let bidId = this.getAttribute("data-id");
        alert("Bid " + bidId + " Rejected ❌");
      });
    });
  });
</script>


<script>
  let currentStep = 1;
  const totalSteps = 5;

  function showStep(step) {
    // Loop through all steps and toggle display and active class on step circles
    for (let i = 1; i <= totalSteps; i++) {
      const stepDiv = document.getElementById(`step${i}`);
      if (stepDiv) {
        stepDiv.style.display = i === step ? 'block' : 'none';
      }

      const circle = document.querySelectorAll('.step-circle')[i - 1];
      if (circle) {
        circle.classList.toggle('active', i === step);
      }
    }

    // Show/hide prev, next, submit buttons accordingly
    const prevBtn = document.querySelector('[onclick="prevStep()"]');
    const nextBtn = document.querySelector('[onclick="nextStep()"]');
    const submitBtn = document.getElementById('submitBtn');

    if (prevBtn) prevBtn.style.display = step === 1 ? 'none' : 'inline-block';
    if (nextBtn) nextBtn.style.display = step === totalSteps ? 'none' : 'inline-block';
    if (submitBtn) submitBtn.classList.toggle('d-none', step !== totalSteps);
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

  // Initialize on DOM ready
  document.addEventListener("DOMContentLoaded", function () {
    showStep(currentStep);

    // Attach submit handler for form with id 'stepperForm'
    const form = document.getElementById("stepperForm");
    if (form) {
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        alert("Form submitted successfully!");
        // You can add real submission logic here
      });
    }
  });
</script>


<script>
  function showTab(tabId) {
    const tabs = document.querySelectorAll(".buyer-tab-content");
    tabs.forEach(tab => tab.style.display = "none");

    document.getElementById(tabId).style.display = "block";

    const buttons = document.querySelectorAll(".buyer-tab-btn");
    buttons.forEach(btn => btn.classList.remove("active"));

    const clickedBtn = [...buttons].find(btn => btn.getAttribute("onclick").includes(tabId));
    if (clickedBtn) clickedBtn.classList.add("active");
  }
</script>



<script>
document.addEventListener("DOMContentLoaded", function() {
  // Accept Bid
  document.querySelectorAll(".acceptBidBtn").forEach(btn => {
    btn.addEventListener("click", function() {
      let bidId = this.getAttribute("data-id");
      alert("Bid " + bidId + " Accepted ✅");
      // AJAX to backend
      // $.post("update_status.php", {id: bidId, status: 1});
    });
  });

  // Reject Bid
  document.querySelectorAll(".rejectBidBtn").forEach(btn => {
    btn.addEventListener("click", function() {
      let bidId = this.getAttribute("data-id");
      alert("Bid " + bidId + " Rejected ❌");
 
    });
  });
});
</script>

<!-- Script for hide form business-->
<script>
function toggleBusinessForm(checkbox) {
  const form = document.getElementById("businessForm");
  if (checkbox.checked) {
    form.style.display = "none"; // Hide
  } else {
    form.style.display = "block"; // Show
  }
}
</script>
    <!-- jQuery 2.1.3 -->
   

   
</body>
</html>