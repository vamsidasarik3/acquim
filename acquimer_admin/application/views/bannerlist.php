<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Acquimerge</title>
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
/* General mobile fix */
@media (max-width: 767px) {
  html, body, .wrapper, .content-wrapper {
    overflow-x: hidden !important;
    width: 100% !important;
  }

  .box-header {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }

  .box-header h3.box-title {
    font-size: 16px;
    margin-bottom: 10px;
  }

  .box-header .btn {
    padding: 4px 8px;
    font-size: 12px;
  }

  /* Table responsiveness */
  .box-body table {
    width: 100% !important;
    display: block;
    overflow-x: auto;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
  }

  /* DataTables search box input */
  div.dataTables_filter input {
    width: 100% !important;
    max-width: 100%;
    font-size: 12px;
    padding: 4px;
    margin-top: 5px;
  }

  /* DataTables length dropdown */
  div.dataTables_length select {
    width: 100% !important;
    font-size: 12px;
    padding: 4px;
  }

  /* Table header and cell font size */
  table#example1 thead th,
  table#example1 tbody td {
    font-size: 12px !important;
    padding: 6px 8px !important;
  }

  /* SVG icons (edit/delete) */
  .box-body svg {
    width: 18px;
    height: 18px;
  }
}
</style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
        
    <![endif]-->
  </head>
  <body class="skin-blue">
    <div class="wrapper">
      
      <header class="main-header" style="height:2500px;">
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
             
              <?php
$CI_nb =& get_instance();
$sess_nb = $CI_nb->session->userdata(ADMIN_SESSION);
$aid_nb = !empty($sess_nb['id']) ? (int)$sess_nb['id'] : 1;
$arow_nb = $CI_nb->Common_model->getSingleRecordById('admin', array('id' => $aid_nb));
$aname_nb = !empty($arow_nb['full_name']) ? $arow_nb['full_name'] : 'Administrator';
$aemail_nb = !empty($arow_nb['email']) ? $arow_nb['email'] : '';
$aimg_nb = !empty($arow_nb['profile_image']) ? $arow_nb['profile_image'] : '';
$aurl_nb = ($aimg_nb !== '' && file_exists(FCPATH . 'upload/admin/' . $aimg_nb)) ? base_url('upload/admin/' . rawurlencode($aimg_nb)) : base_url('home/assets/dist/img/user2-160x160.jpg');
?>
<li class="dropdown user user-menu">
  <a href="#" class="dropdown-toggle" data-toggle="dropdown">
    <img src="<?php echo $aurl_nb; ?>" class="user-image" alt="User Image" style="object-fit:cover;"/>
    <span class="hidden-xs"><?php echo htmlspecialchars($aname_nb, ENT_QUOTES, 'UTF-8'); ?></span>
  </a>
  <ul class="dropdown-menu">
    <li class="user-header" style="background:#172536;">
      <img src="<?php echo $aurl_nb; ?>" class="img-circle" alt="User Image" style="object-fit:cover;" />
      <p><?php echo htmlspecialchars($aname_nb, ENT_QUOTES, 'UTF-8'); ?><small><?php echo htmlspecialchars($aemail_nb !== '' ? $aemail_nb : 'Administrator', ENT_QUOTES, 'UTF-8'); ?></small></p>
    </li>
    <li class="user-footer">
      <div class="pull-left"><a href="<?php echo base_url('Welcome/editprofile/' . $aid_nb); ?>" class="btn btn-default btn-flat">My Profile</a></div>
      <div class="pull-right"><a href="<?php echo base_url('Welcome/logout'); ?>" class="btn btn-default btn-flat">Sign out</a></div>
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

      <div class="content-wrapper" style:"height:611px;">
        <section class="content-header">
          <h1>
            Banner Management
           
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#"> Banner Management</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">Banner Management List</h3>
                  <div style="float: right;">
                    <a href="<?php echo base_url();?>/createbanner">
                    <button  class="btn btn-primary">Create Banner</button>
                  </a>
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                                            <th>SL No</th>
                                             <th>Banner Id</th>
                                           <th>Banner </th>

                                            <th>Action</th>
                                        </tr>
                    </thead>
                   <tbody>
                     <?php
$count = 1; 
if (!empty($taxlist)) {
    foreach ($taxlist as $getdata) { 
      
       ?>
                    <td><?php echo $count; ?></td>
                    <td>010</td>

        <td><?php  echo (!empty($getdata['images'])?'<img src=https://clikkonn.com/clikkonn_admin/upload/channels/'.$getdata['images'].' style="width:50px;height:50px">':''); ?></td>


                                  
                                            <td>
<a   style="margin-left:10px;" href="<?php echo base_url() ?>welcome/homebanner/<?php echo $getdata['id']; ?>" title="Edit">


                         <svg xmlns="http://www.w3.org/2000/svg"   width="25" height="25" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg></a>

<!--delete code --
    -->
<a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="dropdown-itemm"   title="Delete">
<svg xmlns="http://www.w3.org/2000/svg" width="25" color="red" height="25" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
</svg>
</a>
                    </tr>
                     <?php 
        $count++;
    }
}
?>
                   </tbody>
                     
                  </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      <footer class="main-footer" >
        <div class="pull-right hidden-xs">
          
        </div>
        <strong>Copyright &copy; 2024-2025 <a href="http://almsaeedstudio.com">Acquimerge</a>.</strong> All rights reserved.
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
    var val = confirm("Are you sure, you want to delete Banner?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'banner',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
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
        var val = confirm("Are you sure, you want to Deactive User ?");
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
              data:{tablename:'banner',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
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
    var val = confirm("Are you, sure you want to activate User?");
    if (val == true){
       setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/change_status",
        data:{tablename:'banner',id:id,status:1,whrcol:'id',whrstatuscol:'status',action:"Active"},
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
  </body>
</html>
