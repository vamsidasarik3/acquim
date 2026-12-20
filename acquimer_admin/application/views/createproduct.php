<!DOCTYPE html>
<html lang="en">

<head>
    <title>Create User</title>
   
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="description" content=""/>
    <meta name="keywords" content="">
    <meta name="author" content="Phoenixcoded" />
    <!-- Favicon icon -->
    <!-- <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon"> -->

    <!-- vendor css -->
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">
    
    

</head>
<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>
	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->
	<?php 
include('header.php');
    ?>


	 <?php  
  $session_userdata = $this->session->userdata(USER_SESSION); 
  //($session_userdata);//shop_id
  ?>
	<!-- [ navigation menu ] end -->
	<!-- [ Header ] start -->
	<header class="navbar pcoded-header navbar-expand-lg navbar-light header-blue">
		
			
				<div class="m-header">
					<a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
					<a href="#!" class="b-brand">
						<!-- ========   change your logo hear   ============ -->
						<!-- <img src="assets/images/logo.png" alt="" class="logo">
						<img src="assets/images/logo-icon.png" alt="" class="logo-thumb"> -->
					</a>
					<a href="#!" class="mob-toggler">
						<i class="feather icon-more-vertical"></i>
					</a>
				</div>
				<div class="collapse navbar-collapse">
					<ul class="navbar-nav mr-auto">
						<li class="nav-item">
							<a href="#!" class="pop-search"><i class="feather icon-search"></i></a>
							<div class="search-bar">
								<input type="text" class="form-control border-0 shadow-none" placeholder="Search hear">
								<button type="button" class="close" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
						</li>
					</ul>
					<ul class="navbar-nav ml-auto">
						<li>
							<div class="dropdown">
								<a class="dropdown-toggle" href="#" data-toggle="dropdown"><i class="icon feather icon-bell"></i></a>
								<div class="dropdown-menu dropdown-menu-right notification">
									<div class="noti-head">
										<h6 class="d-inline-block m-b-0">Notifications</h6>
										<div class="float-right">
											<a href="#!" class="m-r-10">mark as read</a>
											<a href="#!">clear all</a>
										</div>
									</div>
									<ul class="noti-body">
										<li class="n-title">
											<p class="m-b-0">NEW</p>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>John Doe</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>5 min</span></p>
													<p>New ticket Added</p>
												</div>
											</div>
										</li>
										<li class="n-title">
											<p class="m-b-0">EARLIER</p>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Joseph William</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>10 min</span></p>
													<p>Prchace New Theme and make payment</p>
												</div>
											</div>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Sara Soudein</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>12 min</span></p>
													<p>currently login</p>
												</div>
											</div>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Joseph William</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>30 min</span></p>
													<p>Prchace New Theme and make payment</p>
												</div>
											</div>
										</li>
									</ul>
									<div class="noti-footer">
										<a href="#!">show all</a>
									</div>
								</div>
							</div>
						</li>
						<li>
							<div class="dropdown drp-user">
								<a href="#" class="dropdown-toggle" data-toggle="dropdown">
									<i class="feather icon-user"></i>
								</a>
								<div class="dropdown-menu dropdown-menu-right profile-notification">
									<div class="pro-head">
										<img src="assets/images/user/avatar-1.jpg" class="img-radius" alt="User-Profile-Image">
										<span>John Doe</span>
										<a href="auth-signin.html" class="dud-logout" title="Logout">
											<i class="feather icon-log-out"></i>
										</a>
									</div>
									<ul class="pro-body">
										<li><a href="user-profile.html" class="dropdown-item"><i class="feather icon-user"></i> Profile</a></li>
										<li><a href="email_inbox.html" class="dropdown-item"><i class="feather icon-mail"></i> My Messages</a></li>
										<li><a href="auth-signin.html" class="dropdown-item"><i class="feather icon-lock"></i> Lock Screen</a></li>
									</ul>
								</div>
							</div>
						</li>
					</ul>
				</div>
				
			
	</header>
	<!-- [ Header ] end -->
	
	

<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Create Product</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Form Components</a></li>
                            <li class="breadcrumb-item"><a href="#!">Form Elements</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
            <!-- [ form-element ] start -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Create product</h5>
                    </div>
                    <div class="card-body">
                        
                                      <form role="form" enctype="multipart/form-data" method="post" action="">
     
    <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Title</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['title']) ? $tax_data['title'] : ''; ?>" name="title" aria-describedby="emailHelp" placeholder="title" required>
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Image</label>
            <input type="file" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['image']) ? $tax_data['image'] : ''; ?>" name="image" aria-describedby="emailHelp" placeholder="Enter Last Name" required>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">category</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['category']) ? $tax_data['category'] : ''; ?>" name="category" aria-describedby="emailHelp" placeholder="Enter category">
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">sub category</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['subcategory']) ? $tax_data['subcategory'] : ''; ?>" name="subcategory" aria-describedby="emailHelp" placeholder="Enter subcategory" required>
        </div>

    </div>

    <div class="row">
        <div class="col-md-6 mt-3">
            <label for="password"></label>
<select class="custom-select2 form-control"  name="unit" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
                                              
                                                <?php 
                    if(!empty($taxlist2)){
                      foreach($taxlist2 as $key=> $value){
                          $duration1='';
                                if($value['id'] ==  $tax_data['name'] ){
                                     $duration1= 'selected';
								}          
  ?>
              
                          
      <option    value="<?php echo $value['id'];  ?>" <?php echo  $duration1; ?> <?php echo !empty($area_data['name']) && $area_data['name']==$value['name']    ?> ><?php echo $value['name']  ;?></option>
     
                                            <?php
                      }
                    }
                  ?>
                                                            </select>        </div>

        <div class="col-md-6 mt-3">
            <label for="attachment">subunit</label>
         <select class="custom-select2 form-control"  name="subunit" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
                                                <?php 
                    if(!empty($taxlist3)){
                      foreach($taxlist3 as $key=> $value){
                          $duration1='';
                                if($value['id'] ==  $tax_data['subunit'] ){
                                     $duration1= 'selected';
								}          
  ?>
              
                          
<option>--select subunit--</option>
      <option    value="<?php echo $value['id'];  ?>" <?php echo  $duration1; ?> <?php echo !empty($area_data['subunit']) && $area_data['subunit']==$value['subunit']    ?> ><?php echo $value['subunit']  ;?></option>
     
                                            <?php
                      }
                    }
                  ?>
                                                            </select>  
        </div>
    </div>

    <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">price</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['price']) ? $tax_data['price'] : ''; ?>" name="price" aria-describedby="emailHelp" placeholder="Enter price">
        </div>
     
      

    </div>

    <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

    <button type="submit" name="submit" class="MuiButtonBase-root MuiButton-root MuiButton-contained MuiButton-containedPrimary MuiButton-sizeLarge MuiButton-containedSizeLarge mui-style-ltr-17hwb61" tabindex="0"  data-testid="classifier-button">
                       Next</button>
</form>

                             </div>
                            </div>
                        </div>



    <!-- Required Js -->
    <script src="<?php echo base_url();?>home/assets/js/vendor-all.min.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/plugins/bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/ripple.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/pcoded.min.js"></script>

<!-- Apex Chart -->
<script src="<?php echo base_url();?>home/assets/js/plugins/apexcharts.min.js"></script>


<!-- custom-chart js -->
<script src="<?php echo base_url();?>home/assets/js/pages/dashboard-main.js"></script>
<script>
    $(document).ready(function() {
        // Dummy data, replace with actual data from your controller
        var managers = <?php echo json_encode($taxlist3); ?>;
        var engineers = []; // Populate with actual data if available

        function updateDropdowns() {
            var selectedBusinessArea = $('#busi_area').val();

            // Clear existing options
            $('#assign_man').empty().append('<option value="">--select option--</option>');

            // Filter and populate Managers
            $.each(managers, function(index, manager) {
                if (manager.busi_area == selectedBusinessArea) {
                    var selected = (manager.id == <?php echo json_encode($tax_data['assign_man']); ?>) ? 'selected' : '';
                    $('#assign_man').append('<option value="'+manager.id+'" '+selected+'>'+manager.full_name+'</option>');
                }
            });

            // Optionally, populate Engineers if applicable
            $('#assign_engg').empty().append('<option value="">--select option--</option>');
            $.each(engineers, function(index, engineer) {
                if (engineer.busi_area == selectedBusinessArea) {
                    $('#assign_engg').append('<option value="'+engineer.id+'">'+engineer.full_name+'</option>');
                }
            });
        }

        // Call the function on page load
        updateDropdowns();

        // Bind the function to the change event of the Business Area dropdown
        $('#busi_area').change(function() {
            updateDropdowns();
        });
    });
</script>


</body>

</html>
