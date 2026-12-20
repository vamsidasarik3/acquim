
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
    .folder-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: flex-start;
    margin: 30px;
  }

  .folder-card {
    width: 140px;
    text-align: center;
    cursor: pointer;
    position: relative;
  }

  .folder-icon {
    width: 100px;
    height: 80px;
    background-image: url('https://cdn-icons-png.flaticon.com/512/716/716784.png');
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    margin: 0 auto;
  }

  .folder-name {
    font-size: 14px;
    font-weight: 600;
    margin-top: 6px;
    color: #333;
  }

  .user-info {
    font-size: 11px;
    color: #666;
    margin-top: 5px;
    line-height: 1.4;
  }

  .file-popup {
    position: absolute;
    top: 110%;
    left: 0;
    z-index: 10;
    width: 280px;
    background: #fefefe;
    border: 1px solid #ddd;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 6px;
    padding: 10px;
    display: none;
    max-height: 200px;
    overflow-y: auto;
  }

  .file-item {
    border-bottom: 1px solid #eee;
    padding-bottom: 6px;
    margin-bottom: 6px;
  }

  .file-item:last-child {
    border-bottom: none;
  }

  .file-item button {
    font-size: 12px;
    padding: 4px 8px;
  }
 .upload-panel {
    display: none;
    margin-top: 10px;
    padding: 15px;
    border: 1px solid #ccc;
    background: #fafafa;
    border-radius: 8px;
    max-width: 400px;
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
            Document         
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Document</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">Document</h3>
                  <div style="float: right;">
              
                    <input type="file" id="realFileInput" style="display: none;" onchange="uploadSelectedFile()" />

                 
          <!--          <button class="btn btn-primary" onclick="document.getElementById('realFileInput').click();">
                         Add Document
                      </button>
-->



                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
            <div class="folder-grid">
  <!-- Folder 1 -->
 <?php 
if (!empty($taxlist)) {
    foreach ($taxlist as $getdata) { ?>
  <div class="folder-card" onclick="togglePopup(this, '<?= $getdata['id']; ?>')">
    <div class="folder-icon"></div>
    <div class="folder-name">User Files</div>
    <div class="user-info">
      ID: <?= !empty($getdata['id']) ? $getdata['id'] : 'none'; ?><br>
      User: <?= !empty($getdata['full_name']) ? $getdata['full_name'] : 'none'; ?><br>
    </div>
    <div class="file-popup"></div>
  </div>
<?php }
}
?>
  <!-- Folder 2 -->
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
    
<script>
  // PHP से dynamic JSON pass कर रहे हैं
  const fileData = <?php echo json_encode($userDocs); ?>;

  function togglePopup(folderEl, userId) {
    // Hide other popups
    document.querySelectorAll('.file-popup').forEach(p => {
      if (p !== folderEl.querySelector('.file-popup')) p.style.display = 'none';
    });

    const popup = folderEl.querySelector('.file-popup');
    const files = fileData[userId] || [];

    if (popup.style.display === 'block') {
      popup.style.display = 'none';
      return;
    }

    popup.innerHTML = '';
    if (files.length === 0) {
      popup.innerHTML = '<p>No files available.</p>';
    } else {
      files.forEach(file => {
        popup.innerHTML += `
          <div class="file-item">
            <div><strong>${file.name}</strong></div>
            <a href="${file.link}" download>
              <button class="btn btn-sm btn-outline-primary mt-1">Download</button>
            </a>
          </div>
        `;
      });
    }

    popup.style.display = 'block';
  }

  // Close popup when clicked outside
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.folder-card')) {
      document.querySelectorAll('.file-popup').forEach(p => p.style.display = 'none');
    }
  });
</script>

<script>
  function toggleUploadPanel() {
    const panel = document.getElementById('uploadPanel');
    panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
  }
</script>


  </body>
</html>
