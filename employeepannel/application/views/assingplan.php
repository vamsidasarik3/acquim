
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>acquimerge</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
   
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
.badge-active {
    background-color: #28a745;
    color: white;
    padding: 5px 10px;
    border-radius:2rem;
    font-size: 0.85rem;
     font-weight:bold;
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
                  <span class="hidden-xs">Employee</span>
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
           Assign Plan          
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Assing Plan  </a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">Assing Plan </h3>
                  <div style="float: right;">
               
                  
                  </div>
                 
                  
                 
                </div><!-- /.box-header -->
                <div class="box-body">
                 <table id="example1" class="table table-bordered table-striped">
                    <thead>
                     <tr>
                                            <th>S NO</th>
                                            <th>User Name</th>
                                           <th>Opportunity Tittle</th>

                                           
                                           <th>Category </th>
                                                                                     <th>Price </th>
                                                                                     <th>Description </th>

                                           
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            
                                            <th>Collected Payment</th>
                                            <th>Payment Date</th>
                                            <th>Status</th>

                                            <th>Action</th>
                                            </tr>
                    
                    </thead>
                    
                      <?php
$count = 1; 
if (!empty($taxlist)) {
    foreach ($taxlist as $getdata) {
                $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
                
                $category2 = $this->Common_model->getSingleRecordById('active_seller_plan', array('oppounity_id' => $getdata['id']));
                
                $category3 = $this->Common_model->getSingleRecordById('plan', array('id' => $category2['plan_id']));

$category4 = $this->Common_model->getSingleRecordById('category', array('id' => $getdata['category']));


        ?>
                   <tbody>
               
                                    <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
                      <td><?php echo (!empty($category1['full_name']) ? $category1['full_name'] : 'none'); ?></td>
                   <td><?php echo (!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'); ?></td>
                    <td><?php echo (!empty($category4['category_name']) ? $category4['category_name'] : 'none'); ?></td>
                    
                    <td><?php echo (!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'); ?></td>
                    
                   
                      <td><?php echo (!empty($getdata['opportunity_description']) ? $getdata['opportunity_description'] : 'none'); ?></td>
                      <td><?php echo (!empty($getdata['offer_start_date']) ? $getdata['offer_start_date'] : ''); ?></td>
                      <td><?php echo (!empty($getdata['offer_end_date']) ? $getdata['offer_end_date'] : ''); ?></td>
            <td><?php echo (!empty($category3['price']) ? $category3['price'] : ''); ?> rs/-</td>
                      
                      <td><?php echo (!empty($category2['created_date']) ? $category2['created_date'] : ''); ?></td>
           
                                      
                                        
                                           <td>
                  
                                      
                       <?php
$statusText = '';
$statusClass = '';

switch ($getdata['status']) {
    case '1':
        $statusText = 'Active';
        $statusClass = 'badge-active';
        break;
    case '0':
        $statusText = 'Inactive';
        $statusClass = 'badge-inactive';
        break;
    case '2':
        $statusText = 'Rejected';
        $statusClass = 'badge-rejected';
        break;
    case '3':
        $statusText = 'Completed';
        $statusClass = 'badge-completed';
        break;
         case '4':
        $statusText = 'Assigned';
        $statusClass = 'badge-assigned';
        break;
    default:
        $statusText = 'Unknown';
        $statusClass = 'badge-unknown';
}
?>
</td>
<td>
    <span class="<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
</td>

                                         
                                           <td>
                    
                                                
               

  <a   style="margin-left:10px;" href="Welcome/plans/<?php echo (!empty($getdata['id']) ? $getdata['id'] : ''); ?>" title="Edit">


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

                   </tbody>
                   
                   <?php 
        $count++;
    }
}
?>
                     
                  </table>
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
    var val = confirm("Are you sure, you want to delete?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'oppounity',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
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
        var val = confirm("Are you sure, you want to Deactive ?");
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
              data:{tablename:'oppounity',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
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
    var val = confirm("Are you, sure you want to activate ?");
    if (val == true){
       setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/change_status",
        data:{tablename:'oppounity',id:id,status:1,whrcol:'id',whrstatuscol:'status',action:"Active"},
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
