
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>acquimerge</title>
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
   .profile-box {
      max-width: 700px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .profile-box h4 {
      margin-bottom: 25px;
    }
   
  
    .btn-group-profile {
      display: flex;
      justify-content: space-between;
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
           Compose        
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Compose</a></li>
           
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
             
<div class="profile-box">
  <h4><i class="fa fa-user-edit"></i> Edit Profile</h4>

  <form action="update_profile.php" method="POST" enctype="multipart/form-data">
    
    <!-- Profile Image -->
    <div class="profile-photo">
      <img src="https://via.placeholder.com/100" alt="Profile" id="preview">
      <div class="mt-2">
        <input type="file" name="profile_photo" accept="image/*" onchange="loadImage(event)">
      </div>
    </div>

    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="fullname" class="form-control"  required>
    </div>

    <div class="form-group">
      <label>Email ID</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Phone Number</label>
      <input type="text" name="phone" class="form-control">
    </div>

    <div class="form-group">
      <label>Address</label>
      <input type="text" name="Address" class="form-control" >
    </div>

    <div class="form-group">
      <label>City</label>
      <input type="text" name="city" class="form-control" >
    </div>

    <div class="form-group">
      <label>State</label>
      <input type="text" name="state" class="form-control" >
    </div>

    <div class="btn-group-profile mt-4">
      <button type="submit" class="btn btn-success">
        <i class="fa fa-save"></i> Save Changes
      </button>
     
    </div>
  </form>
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

  </body>
</html>
