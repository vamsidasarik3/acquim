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
    <!-- Global SweetAlert2 & AcquiMerge UI Helper -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo rtrim(dirname(rtrim(base_url(), '/')), '/'); ?>/home/assets/js/acquimer-ui.js?v=1.0"></script>
    
 <style>

.main-sidebar {
  position: fixed;
  top: 0;
  left: 0;
  height: 100%;
  width: 230px;
  background-color: #222d32;
  z-index: 1000;
  transition: all 0.3s ease-in-out;
}


.user-panel {
  padding: 10px;
  border-bottom: 1px solid #38444d;
  background-color: #1a2226;
}

.user-panel .pull-left.image {
  width: 45px;
  height: 45px;
  display: inline-block;
}

.user-panel .img-circle {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.user-panel .pull-left.info {
  padding-left: 10px;
  display: inline-block;
  vertical-align: middle;
}

.user-panel .info p {
  color: #fff;
  margin: 0;
  font-size: 14px;
}

.user-panel .info a {
  color: #b8c7ce;
  font-size: 12px;
}

.user-panel .info a .fa-circle {
  color: #00a65a;
}


.sidebar-menu {
  list-style: none;
  margin: 0;
  padding: 0;
  overflow-y: auto;
  max-height: calc(100vh - 100px);
}

.sidebar-menu > li {
  position: relative;
  margin: 0;
  padding: 0;
}

.sidebar-menu > li > a {
  color: #b8c7ce;
  padding: 12px 15px;
  display: flex;
  align-items: center;
  font-size: 14px;
  transition: all 0.3s;
}

.sidebar-menu > li > a:hover {
  background: #3C8DBC;
  color: #fff;
  text-decoration: none;
}

.sidebar-menu > li.active > a {
  background:#3C8DBC!important;
  color: #fff !important;
  font-weight: bold;
  border-left: 3px solid #FFD700;
}

/* Treeview (dropdown) menu */
.sidebar-menu .treeview-menu {
  display: none;
  list-style: none;
  padding: 0;
  margin: 0;
  background: #2c3b41;
}

.sidebar-menu .treeview.active > .treeview-menu {
  display: block;
}

.sidebar-menu .treeview-menu > li {
  margin: 0;
}

.sidebar-menu .treeview-menu > li > a {
  padding: 10px 15px 10px 30px;
  display: block;
  color: #b8c7ce;
  font-size: 13px;
  transition: all 0.3s;
}

.sidebar-menu .treeview-menu > li > a:hover {
  background: #3C8DBC;
  color: #fff;
  text-decoration: none;
}

.sidebar-menu .treeview-menu > li.active > a {
  color: #fff !important;
  background:#3C8DBC !important;
  border-radius: 4px;
}


.sidebar-menu .treeview > a .fa-angle-left {
  transition: transform 0.3s ease;
}

.sidebar-menu .treeview.active > a .fa-angle-left {
  transform: rotate(-90deg);
}


.sidebar-menu svg {
  margin-right: 10px;
  vertical-align: middle;
}

@media (max-width: 767px) {
  .main-sidebar {
    left: -230px;
  }

  body.sidebar-open .main-sidebar {
    left: 0 !important;
  }

  .sidebar-menu {
    max-height: calc(100vh - 60px);
  }
}


.sidebar-menu::-webkit-scrollbar {
  width: 6px;
}

.sidebar-menu::-webkit-scrollbar-track {
  background: #1a2226;
}

.sidebar-menu::-webkit-scrollbar-thumb {
  background: #3c8dbc;
  border-radius: 3px;
}

.sidebar-menu::-webkit-scrollbar-thumb:hover {
  background: #367fa9;
}

 </style>
  </head>
  <body class="skin-blue">
    <div class="wrapper">
       <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <?php
              $CI_h =& get_instance();
              $sess_h = $CI_h->session->userdata(ADMIN_SESSION);
              $aid_h = !empty($sess_h['id']) ? (int)$sess_h['id'] : 1;
              $arow_h = $CI_h->Common_model->getSingleRecordById('admin', array('id' => $aid_h));
              $aname_h = !empty($arow_h['full_name']) ? $arow_h['full_name'] : 'Administrator';
              $aimg_h = !empty($arow_h['profile_image']) ? $arow_h['profile_image'] : '';
              $aurl_h = ($aimg_h !== '' && file_exists(FCPATH . 'upload/admin/' . $aimg_h))
                ? base_url('upload/admin/' . rawurlencode($aimg_h))
                : base_url('home/assets/dist/img/user2-160x160.jpg');
            ?>
            <div class="pull-left image">
              <img src="<?php echo $aurl_h; ?>" class="img-circle" alt="User Image" style="object-fit:cover;" />
            </div>
            <div class="pull-left info">
              <p><?php echo htmlspecialchars($aname_h, ENT_QUOTES, 'UTF-8'); ?></p>

              <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
          </div>
          <ul class="sidebar-menu" style=" height:700px">
            <li ><a href="<?php echo base_url('dashboard'); ?>"> <i class="fa fa-dashboard"></i> Dashboard</a></li>
 <li class="treeview">
              <a href="#">
                <i class="fa fa-users"></i>
                <span>User Management</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php echo base_url('alluserlist'); ?>"><i class="fa fa-circle-o"></i> Users</a></li>
              </ul>
            </li>
        <li class="treeview">
              <a href="#">
                <i class="fa fa-briefcase"></i>
                <span>Proposals</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="<?php echo base_url('activeopportunitie'); ?>"><i class="fa fa-circle-o"></i> All Proposals</a></li>
              </ul>
            </li>
            
            <li class="treeview">
               <a href="<?php echo base_url();?>businesslist">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="width: 20px;height:15px;">
                   
                  <path  fill="#b8c7ce" d="M0 64C0 28.7 28.7 0 64 0L224 0l0 128c0 17.7 14.3 32 32 32l128 0 0 288c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 64zm384 64l-128 0L256 0 384 128z"/></svg>
                <span>Business List </span> 
              </a>
              
            </li>
            
             
            
             <li class="  treeview">
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Employees</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class=" "><a href="<?php echo base_url();?>allemployee"><i class="fa fa-circle-o"></i>All Employees</a></li>
                  <li class=" "><a href="<?php echo base_url();?>activeemployee"><i class="fa fa-circle-o"></i>Active Employees</a></li>
                   <li class=" "><a href="<?php echo base_url();?>inactiveemployee"><i class="fa fa-circle-o"></i>Inactive Employees</a></li>
                 
                 
              </ul>
            </li>
            
            
            
            

<li class="treeview">
               <a href="<?php echo base_url();?>brokerlist">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="width: 20px;height:15px;">
                   
                  <path  fill="#b8c7ce" d="M0 64C0 28.7 28.7 0 64 0L224 0l0 128c0 17.7 14.3 32 32 32l128 0 0 288c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 64zm384 64l-128 0L256 0 384 128z"/></svg>
                <span>Broker List </span> 
              </a>
              
            </li>

           




                 <li class="treeview">
               <a href="<?php echo base_url();?>opportunitefee">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="width: 20px;height:15px;">
                   
                  <path  fill="#b8c7ce" d="M0 64C0 28.7 28.7 0 64 0L224 0l0 128c0 17.7 14.3 32 32 32l128 0 0 288c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 64zm384 64l-128 0L256 0 384 128z"/></svg>
                <span>Proposal Fees</span> 
              </a>
            </li>
            <li class="treeview">
               <a href="<?php echo base_url();?>subscriberlist">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="width: 20px;height:15px;">
                   
                  <path  fill="#b8c7ce" d="M0 64C0 28.7 28.7 0 64 0L224 0l0 128c0 17.7 14.3 32 32 32l128 0 0 288c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 64zm384 64l-128 0L256 0 384 128z"/></svg>
                <span>Subscriber User</span> 
              </a>
            </li>
    
            
              <li class="  treeview">
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Investor</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class=" "><a href="<?php echo base_url();?>investorlist"><i class="fa fa-circle-o"></i>Investor List</a></li>
                  <li class=" "><a href="<?php echo base_url();?>userinvestment"><i class="fa fa-circle-o"></i>User Investment</a></li>
                   
                 
                 
              </ul>
            </li>

                <li class="  treeview">
              <a href="<?php echo base_url();?>categorylist">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 20px;height:15px;">
                <path fill="#b8c7ce" d="M18.4 445c11.2 5.3 24.5 3.6 34.1-4.4L224 297.7 224 416c0 12.4 7.2 23.7 18.4 29s24.5 3.6 34.1-4.4L448 297.7 448 416c0 17.7 14.3 32 32 32s32-14.3 32-32l0-320c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 118.3L276.5 71.4c-9.5-7.9-22.8-9.7-34.1-4.4S224 83.6 224 96l0 118.3L52.5 71.4c-9.5-7.9-22.8-9.7-34.1-4.4S0 83.6 0 96L0 416c0 12.4 7.2 23.7 18.4 29z"/></svg>

                <span>category </span>
              </a>
            </li>
             <li class="  treeview">
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 20px;height:15px;">
                 
                  <path fill="#b8c7ce" d="M160 112c0-35.3 28.7-64 64-64s64 28.7 64 64l0 48-128 0 0-48zm-48 48l-64 0c-26.5 0-48 21.5-48 48L0 416c0 53 43 96 96 96l256 0c53 0 96-43 96-96l0-208c0-26.5-21.5-48-48-48l-64 0 0-48C336 50.1 285.9 0 224 0S112 50.1 112 112l0 48zm24 48a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm152 24a24 24 0 1 1 48 0 24 24 0 1 1 -48 0z"/></svg>

                <span>Pages and Media</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                  <li class=" "><a href="<?php echo base_url();?>contentlist"><i class="fa fa-circle-o"></i>Content List</a></li>
                   <li class=" "><a href="<?php echo base_url();?>dealsdroplist"><i class="fa fa-circle-o"></i>Deals Drop Down</a></li>
                <li class=" "><a href="<?php echo base_url();?>Welcome/aboutus/1"><i class="fa fa-circle-o"></i>About Us</a></li>
                <li class=" "><a href="<?php echo base_url();?>Welcome/termcondition/1"><i class="fa fa-circle-o"></i>Terms & Condition</a></li>
                <li class=" "><a href="<?php echo base_url();?>Welcome/privacypolicy/1"><i class="fa fa-circle-o"></i>Privacy Policy</a></li>
                                <li class=" "><a href="<?php echo base_url();?>Welcome/frauddisclaim/1"><i class="fa fa-circle-o"></i>Fraud Disclaimer</a></li>

            <!--    <li class=" "><a href="<?php //echo base_url();?>contactuslist"><i class="fa fa-circle-o"></i>Contact Us</a></li>-->
                
              </ul>
            </li>

               <li class="  treeview">
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Deals</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class=" "><a href="<?php echo base_url();?>alldeals"><i class="fa fa-circle-o"></i>All Deals</a></li>
                <li class=" "><a href="<?php echo base_url();?>assignagreement"><i class="fa fa-circle-o"></i> Agreement</a></li>
                
                
                
                <li class=" "><a href="<?php echo base_url();?>dealpayment"><i class="fa fa-circle-o"></i>Deal Payment</a></li>
                <li class=" "><a href="<?php echo base_url();?>finacialcloser"><i class="fa fa-circle-o"></i>Financial Closer</a></li>
                
                <li class=" "><a href="<?php echo base_url();?>assetscloser"><i class="fa fa-circle-o"></i>Asset Closure</a></li>
                
              <!--  <li class=" "><a href="<?php //echo base_url();?>confirmdeal"><i class="fa fa-circle-o"></i>Pending Agreement</a></li>
                <li class=" "><a href="<?php //echo base_url();?>pendingfinancialclosure"><i class="fa fa-circle-o"></i>Pending Financial Closure</a></li>
                <li class=" "><a href="<?php //echo base_url();?>pendingassetclosure"><i class="fa fa-circle-o"></i>Pending Asset Closure</a></li>-->
                <li class=" "><a href="<?php echo base_url();?>completedeal"><i class="fa fa-circle-o"></i>Completed Deal</a></li>
                 
              </ul>
            </li>


               <li class="  treeview">
              <a href="document">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Document</span> 
              </a>
             
            </li>

          <!--   <li class="treeview">
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Ticket Management</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class=" "><a href="<?php echo base_url();?>ticketopen"><i class="fa fa-circle-o"></i>Open</a></li>
                  <li class=" "><a href="<?php echo base_url();?>ticketclose"><i class="fa fa-circle-o"></i>Close</a></li>
                 
              </ul>
            </li>-->

              <li class="  treeview">
              <a href="inquiry">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Inquirey</span> 
              </a>
         
            </li>
            
            
            <li class="  treeview">
              <a href="sellerlead">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Bids</span> <i class="fa fa-angle-left pull-right"></i>
              </a>
             <ul class="treeview-menu">
                <li class=" "><a href="<?php echo base_url();?>allbids"><i class="fa fa-circle-o"></i>All Bids</a></li>
                  <li class=" "><a href="<?php echo base_url();?>openbids"><i class="fa fa-circle-o"></i>Open Bids</a></li>
                  <li class=" "><a href="<?php echo base_url();?>assingbids"><i class="fa fa-circle-o"></i>Process Bids</a></li>
                  <li class=" "><a href="<?php echo base_url();?>rejectedbids"><i class="fa fa-circle-o"></i>Rejected Bids</a></li>
              </ul>
            </li>
            <!-- <li class="  treeview">-->
            <!--  <a href="#">-->
            <!--    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >-->
                
            <!--      <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>-->

                
            <!--    <span>Notification</span> -->
            <!--  </a>-->
              <!--<ul class="treeview-menu">-->
              <!--  <li class="#"><a href="#"><i class="fa fa-circle-o"></i>Discount List</a></li>-->
              <!--  <li class=" "><a href="<?php echo base_url();?>customerenquiry"><i class="fa fa-circle-o"></i>Customer Enquiry</a></li>-->
              <!--</ul>-->
            <!--</li>-->

   <!-- <li class="  treeview">
              <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 20px;height:15px;color:white !important" >
                
                  <path fill="#b8c7ce" d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3l19.5 0c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6l19.5 0c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5l0 38.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-38.5-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5l0 54.5c0 17.7-14.3 32-32 32l-48 0c-17.7 0-32-14.3-32-32l0-54.5-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z"/></svg>

                
                <span>Inbox</span></span> <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class=" "><a href="<?php echo base_url();?>compose"><i class="fa fa-circle-o"></i>Compose</a></li>
                <li class=" "><a href="<?php echo base_url();?>recive"><i class="fa fa-circle-o"></i>Recive</a></li>
                <li class="<?php echo base_url();?>editprofile"><a href="send"><i class="fa fa-circle-o"></i> Sent</a></li>
                
              </ul>
            </li>-->
                <?php  
  $session_userdata = $this->session->userdata('ADMIN_SESSION'); 
  
  
   $userdata = $this->session->userdata(ADMIN_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
      $username = !empty($userdata['name']) ? $userdata['name'] : '';
?>
            
            
            
          <li  ><a href="<?php echo base_url();?>/Welcome/editprofile/<?php echo $subscriber_id;?>"> 
              <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px;height:15px;color:white !important" viewBox="0 0 640 512">
                <path fill="#b8c7ce" d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l293.1 0c-3.1-8.8-3.7-18.4-1.4-27.8l15-60.1c2.8-11.3 8.6-21.5 16.8-29.7l40.3-40.3c-32.1-31-75.7-50.1-123.9-50.1l-91.4 0zm435.5-68.3c-15.6-15.6-40.9-15.6-56.6 0l-29.4 29.4 71 71 29.4-29.4c15.6-15.6 15.6-40.9 0-56.6l-14.4-14.4zM375.9 417c-4.1 4.1-7 9.2-8.4 14.9l-15 60.1c-1.4 5.5 .2 11.2 4.2 15.2s9.7 5.6 15.2 4.2l60.1-15c5.6-1.4 10.8-4.3 14.9-8.4L576.1 358.7l-71-71L375.9 417z"/>
              </svg>

              Edit Profile</a></li>
              <li  ><a href="<?php echo base_url();?>/Welcome/changepassword/1"> 
              <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px;height:15px;color:white !important" viewBox="0 0 640 512">
                <path fill="#b8c7ce" d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l293.1 0c-3.1-8.8-3.7-18.4-1.4-27.8l15-60.1c2.8-11.3 8.6-21.5 16.8-29.7l40.3-40.3c-32.1-31-75.7-50.1-123.9-50.1l-91.4 0zm435.5-68.3c-15.6-15.6-40.9-15.6-56.6 0l-29.4 29.4 71 71 29.4-29.4c15.6-15.6 15.6-40.9 0-56.6l-14.4-14.4zM375.9 417c-4.1 4.1-7 9.2-8.4 14.9l-15 60.1c-1.4 5.5 .2 11.2 4.2 15.2s9.7 5.6 15.2 4.2l60.1-15c5.6-1.4 10.8-4.3 14.9-8.4L576.1 358.7l-71-71L375.9 417z"/>
              </svg>
              Change Password</a></li>
            <li><a href="<?php echo base_url();?>Welcome/logout"><i class="fa fa-circle-o "></i> Log Out</a></li>

          

	   
            
          </ul>
        </section>
        
        
        <!-- /.sidebar -->
      </aside>
<div>
    
</div></div>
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

    
    <script src="<?php echo base_url();?>home/assets/dist/js/demo.js" type="text/javascript"></script>
    
    
    <script>
document.addEventListener("DOMContentLoaded", function () {
  let currentUrl = window.location.href;

  document.querySelectorAll('.sidebar-menu a').forEach(link => {
    if (currentUrl.includes(link.getAttribute("href"))) {
      // child item active
      link.parentElement.classList.add("active");

      // agar dropdown ke andar hai to parent bhi active & open ho
      let tree = link.closest(".treeview");
      if (tree) {
        tree.classList.add("active", "menu-open");

        // treeview ke anchor ko bhi highlight kar do
        let treeLink = tree.querySelector("a");
        if (treeLink) {
          treeLink.classList.add("active");
        }
      }
    }
  });
});

</script>
  </body>
</html>