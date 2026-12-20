<?php
$page_title = 'User Plan Edit';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
         User Plan Edit      
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">User Plan Edit</a></li>
           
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
             
<h4 style="text-align: center;"><i class="fa fa-user-edit"></i> User Plan Edit</h4>

<form action="" method="POST" enctype="multipart/form-data">
  <!-- Profile Image -->
<div class="col-md-4" id="employee-select">
  <select class="form-control select2 custom-select2" name="plan_id" style="width: 100%;" tabindex="-1">
    <option value="">-- Select Plan --</option>
    <?php 
    if (!empty($taxlist2)) {
      foreach ($taxlist2 as $value) {
        // Check if current plan_id matches the subscriber's plan_id
        $selected = ($value['id'] == @$tax_data['plan_id']) ? 'selected' : '';
    ?>
        <option value="<?php echo $value['id']; ?>" <?php echo $selected; ?>>
          <?php echo $value['plan_name']; ?>
        </option>
    <?php
      }
    }
    ?>
  </select>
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
