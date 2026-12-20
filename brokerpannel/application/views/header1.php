<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>AdminLTE 2 | Dashboard</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.2 -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />    
    <!-- FontAwesome 4.3.0 -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Ionicons 2.0.0 -->
    <link href="http://code.ionicframework.com/ionicons/2.0.0/css/ionicons.min.css" rel="stylesheet" type="text/css" />    
    <!-- Theme style -->
    <link href="<?php echo base_url();?>home/assets/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. Choose a skin from the css/skins 
         folder instead of downloading all of them to reduce the load. -->
    <link href="<?php echo base_url();?>home/assets/dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="<?php echo base_url();?>home/assets/plugins/iCheck/flat/blue.css" rel="stylesheet" type="text/css" />
    <!-- Morris chart -->
    <link href="<?php echo base_url();?>home/assets/plugins/morris/morris.css" rel="stylesheet" type="text/css" />
    <!-- jvectormap -->
    <link href="<?php echo base_url();?>home/assets/plugins/jvectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
    <!-- Date Picker -->
    <link href="<?php echo base_url();?>home/assets/plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />
    <!-- Daterange picker -->
    <link href="<?php echo base_url();?>home/assets/plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!-- bootstrap wysihtml5 - text editor -->
    <link href="<?php echo base_url();?>home/assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css" rel="stylesheet" type="text/css" />

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="skin-blue">
    <div class="wrapper">
       <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="<?php echo base_url();?>dist/img/user2-160x160.jpg" class="img-circle" alt="User Image" />
            </div>
            <div class="pull-left info">
              <p>Alexander Pierce</p>

              <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
          </div>
          <!-- search form -->
         
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            
            <li ><a href="https://krystalfashionjewellery.in/visaproject1/pageindex"> <i class="fa fa-dashboard"></i> Dashboard</a></li>
 <li class="treeview">
              <a href="#">
                <i class="fa fa-pie-chart"></i>
                <span>Case Management</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="#"><i class="fa fa-circle-o"></i> Cases</a></li>
                <li><a href="#"><i class="fa fa-circle-o"></i> Add Checklist</a></li>
              </ul>
            </li>
		 <li ><a href="<?php echo base_url();?>task"> <i class="fa fa-dashboard"></i>My Daily Task</a></li>
     
			            <li ><a href="https://krystalfashionjewellery.in/visaproject1/userlist"> <i class="fa fa-dashboard"></i>Client Management</a></li>
<li class="treeview">
              <a href="#">
                <i class="fa fa-pie-chart"></i>
                <span>Potential Client</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="#"><i class="fa fa-circle-o"></i> Inquiry</a></li>
                <li><a href="#"><i class="fa fa-circle-o"></i> Web Assessment</a></li>
				                <li><a href="#"><i class="fa fa-circle-o"></i> Custom Questionnaires</a></li>

              </ul>
            </li>  
	<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Mail</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Accounts</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Xero</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Agent</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>School Management</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Employee Management</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Reports</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Deals</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Visa Forms</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Video Tutorials</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Technical Support</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Custom Questionnaires</a></li>
<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Account Settings</a></li>
		<li ><a href="<?php echo base_url();?>userlist"> <i class="fa fa-dashboard"></i>Super User Settings/Agents</a></li>
			    <li><a href="<?php echo base_url();?>/Welcome/logout"><i class="fa fa-circle-o "></i> Log Out</a></li>
            
          </ul>
        </section>
        <!-- /.sidebar -->
      </aside>

    <script src="plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- jQuery UI 1.11.2 -->
    <script src="http://code.jquery.com/ui/1.11.2/jquery-ui.min.js" type="text/javascript"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
      $.widget.bridge('uibutton', $.ui.button);
    </script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="<?php echo base_url();?>home/assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>    
    <!-- Morris.js charts -->
    <script src="http://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="<?php echo base_url();?>home/assets/plugins/morris/morris.min.js" type="text/javascript"></script>
    <!-- Sparkline -->
    <script src="plugins/sparkline/jquery.sparkline.min.js" type="text/javascript"></script>
    <!-- jvectormap -->
    <script src="<?php echo base_url();?>home/assets/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>home/assets/plugins/jvectormap/jquery-jvectormap-world-mill-en.js" type="text/javascript"></script>
    <!-- jQuery Knob Chart -->
    <script src="<?php echo base_url();?>home/assets/plugins/knob/jquery.knob.js" type="text/javascript"></script>
    <!-- daterangepicker -->
    <script src="<?php echo base_url();?>home/assets/plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
    <!-- datepicker -->
    <script src="plugins/datepicker/bootstrap-datepicker.js" type="text/javascript"></script>
    <!-- Bootstrap WYSIHTML5 -->
    <script src="<?php echo base_url();?>home/assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js" type="text/javascript"></script>
    <!-- iCheck -->
    <script src="<?php echo base_url();?>home/assets/plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <!-- Slimscroll -->
    <script src="<?php echo base_url();?>home/assets/plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- FastClick -->
    <script src='<?php echo base_url();?>home/assets/plugins/fastclick/fastclick.min.js'></script>
    <!-- AdminLTE App -->
    <script src="<?php echo base_url();?>home/assets/dist/js/app.min.js" type="text/javascript"></script>

    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="<?php echo base_url();?>home/assets/dist/js/pages/dashboard.js" type="text/javascript"></script>

    <!-- AdminLTE for demo purposes -->
    <script src="<?php echo base_url();?>home/assets/dist/js/demo.js" type="text/javascript"></script>
  </body>
</html>