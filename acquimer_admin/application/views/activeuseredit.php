<?php
$page_title = 'User Profile Edit';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
         User Profile Edit      
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">User Profile Edit</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  
                  <div style="float: right;">
                 
                  
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
             
<h4 style="text-align: center;"><i class="fa fa-user-edit"></i> User Profile Edit</h4>

<form action="" method="POST" enctype="multipart/form-data">
  <!-- Profile Image -->
  <div class="profile-photo text-center mb-4">
    <input type="file" name="profile_image" class="form-control text-center">
        <?php if (!empty($tax_data['profile_image'])): ?>
        <br>
        <img src="https://acquimer.com/acquimerge_web/upload/channels/<?php echo ($tax_data['profile_image']); ?>" alt="Uploaded Image" style="width: 100px; height: auto;">
    <?php endif; ?>
    </div>
  </div>
<div class="box-body">
  <!-- Personal Info -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Name</label>
      <input type="text" class="form-control text-center" name="full_name" value="<?= @$tax_data['full_name'] ?>" placeholder="Enter your name">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Email ID</label>
      <input type="email" class="form-control text-center" name="email" value="<?= @$tax_data['email'] ?>" placeholder="Enter your email">
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control text-center" name="password" placeholder="Change password" value="<?= @$tax_data['person_podition'] ?>">
    </div>
  </div>

  <hr>
  <h6 class="mb-3 text-center">Company Details</h6>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Person Position</label>
      <input type="text" class="form-control text-center" name="person_podition" value="<?= @$tax_data['person_podition'] ?>" placeholder="Enter your position">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Company Category</label>
      <input type="text" class="form-control text-center" name="company_category" value="<?= @$tax_data['company_category'] ?>" placeholder="Enter company category">
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Founded Date</label>
      <input type="date" class="form-control text-center" name="founded_date" value="<?= @$tax_data['founded_date'] ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Number of Employees</label>
      <input type="number" class="form-control text-center" name="no_employees" value="<?= @$tax_data['no_employees'] ?>" placeholder="Enter number of employees">
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Company Email ID</label>
      <input type="email" class="form-control text-center" name="company_email" value="<?= @$tax_data['company_email'] ?>" placeholder="Enter company email">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Company Registration Number</label>
      <input type="text" class="form-control text-center" name="company_register_no" value="<?= @$tax_data['company_register_no'] ?>" placeholder="Enter registration number">
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Company Address</label>
      <input type="text" class="form-control text-center" name="company_address" value="<?= @$tax_data['company_address'] ?>" placeholder="Enter company address">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">State</label>
      <input type="text" class="form-control text-center" name="state" value="<?= @$tax_data['state'] ?>" placeholder="Enter state">
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">City</label>
      <input type="text" class="form-control text-center" name="city" value="<?= @$tax_data['city'] ?>" placeholder="Enter city">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Zip Code</label>
      <input type="number" class="form-control text-center" name="zipcode" value="<?= @$tax_data['zipcode'] ?>" placeholder="Enter your zip code">
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Company Website</label>
      <input type="text" class="form-control text-center" name="company_website" value="<?= @$tax_data['company_website'] ?>" placeholder="Enter website URL">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Company Logo / Photo</label>
      <input type="file" name="company_logo" class="form-control text-center">
        <?php if (!empty($tax_data['company_logo'])): ?>
        <br>
        <img src="https://acquimer.com/acquimerge_web/upload/channels/<?php echo ($tax_data['company_logo']); ?>" alt="Uploaded Image" style="width: 100px; height: auto;">
    <?php endif; ?>
    </div>
  </div>

  <!-- Hidden ID for update -->
  <input type="hidden" name="id" value="<?= @$tax_data['id'] ?>">

  <div class="text-center mt-4">
    <button type="submit" class="btn btn-success" style="margin-top:20px;">
      <i class="fa fa-save"></i> Save Changes
    </button>
  </div>
</form>



                 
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
    
    
<!-- JS -->
<script>
  function toggleFiles(folderId) {
    const row = document.getElementById(folderId);
    row.style.display = row.style.display === "none" ? "table-row" : "none";
  }

  function deleteFolder(folderId) {
    if (confirm("Are you sure to delete this folder and all documents?")) {
      document.getElementById(folderId).previousElementSibling.remove();
      document.getElementById(folderId).remove();
    }
  }

  function deleteFile(btn) {
    if (confirm("Delete this file?")) {
      btn.closest(".file-item").remove();
    }
  }

  function triggerFileInput(folderId) {
    document.getElementById("upload-" + folderId).click();
  }

  function handleFileUpload(event, folderId) {
    const file = event.target.files[0];
    if (!file) return;

    const container = document.getElementById("files-" + folderId);

    const fileDiv = document.createElement("div");
    fileDiv.className = "file-item";
    fileDiv.innerHTML = `
      <span class="file-name">${file.name}</span>
      <div>
        <a href="#" class="btn btn-sm btn-success" download><i class="fa fa-download"></i> Download</a>
        <button class="btn btn-sm btn-danger" onclick="deleteFile(this)">
          <i class="fa fa-trash"></i> Delete
        </button>
      </div>
    `;

    container.appendChild(fileDiv);

    // Optional: Clear input so same file can be uploaded again
    event.target.value = '';
  }
</script>
