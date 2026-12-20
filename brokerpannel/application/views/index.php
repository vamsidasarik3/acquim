 <?php  
  $session_userdata = $this->session->userdata(USER_SESSION); 
  ?>

<!DOCTYPE html>
<html lang="en">

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include jQuery UI CSS and JS (for Datepicker) -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>


<head>
    <title>Swechha Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="Phoenixcoded" />
    
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">
    </head>
<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>

<?php
include('header.php');
?>
	<header class="navbar pcoded-header navbar-expand-lg navbar-light header-blue">
		
			
				<div class="m-header">
					<a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
					<a href="#!" class="b-brand">
						<!-- ========   change your logo hear   ============ -->
						<img src="assets/images/logo.png" alt="" class="logo">
						<img src="assets/images/logo-icon.png" alt="" class="logo-thumb">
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
												<img class="img-radius" src="<?php echo base_url();?>home/assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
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
												<img class="img-radius" src="<?php echo base_url();?>home/assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Joseph William</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>10 min</span></p>
													<p>Prchace New Theme and make payment</p>
												</div>
											</div>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="<?php echo base_url();?>home/assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Sara Soudein</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>12 min</span></p>
													<p>currently login</p>
												</div>
											</div>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="<?php echo base_url();?>home/assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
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
										<img src="<?php echo base_url();?>home/assets/images/user/avatar-1.jpg" class="img-radius" alt="User-Profile-Image">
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
	
	

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header" style="margin-bottom:125px;">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Dashboard Analytics</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Dashboard Analytics</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
          <h5>Leads Summary  </h5>
        <div class="row mb-3">
    <input class="ml-3" style="display:flex;
  justify-content: space-between;" type="date" id="start_date" name="start_date">
    <input type="date" id="end_date" name="end_date">
    <button type="button" class="btn btn-primary" onclick="filterData()">Filter</button>
</div>


  <script>
function filterData() {
    var start_date = document.getElementById('start_date').value;
    var end_date = document.getElementById('end_date').value;

    // Redirect to the controller function with the date range in the URL
    if (start_date && end_date) {
        window.location.href = "<?php echo site_url('Welcome/filterFeedbackByDate'); ?>?start_date=" + start_date + "&end_date=" + end_date;
    } else {
        // If no date is selected, reload without any filter
        window.location.href = "<?php echo site_url('Welcome/filterFeedbackByDate'); ?>";
    }
}

</script>
         
        
       
        
        <div class="row">
             
                    <div class="col-sm-4 col-xl-4 col-lg-4">
                        <div class="card support-bar overflow-hidden">
                            <div class="card-body pb-0">
                             <div class="row">
                                    <div class="col-md-8 col-xl-8 col-lg-8">
                                <h4 class="m-0">0</h4>
                               
 <h5 class=" ">NEW</h5>
                                <p class="mb-3 mt-3"></p>
                                    </div>
                                    <div class="col-md-4 col-xl-4 col-lg-4">
                                        <div style="float:right;diplay:flex;justify-content:end">
                                             <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-fill-check" viewBox="0 0 16 16">
  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
  <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
</svg>
                                      
                                        </div>
                                    </div>
                                </div>
                               


                            </div>
                            <div id="support-chart"></div>
                            <div class="card-footer  text-white" style="background-color:#e3c4c5">
                                <div class="row text-center">
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"3></h4>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    



                    <div class="col-sm-4 col-xl-4 col-lg-4">
                        <div class="card support-bar overflow-hidden">
                            <div class="card-body pb-0">
                             <div class="row">
                                    <div class="col-md-8 col-xl-8 col-lg-8">
<h4 class=" ">
0
</h4>                                <h5 class=" ">DAILED</h5>
                                                          <p class="mb-3 mt-3"></p>
                                    </div>
                                    <div class="col-md-4 col-xl-4 col-lg-4">
                                        <div style="float:right;diplay:flex;justify-content:end">
                                         <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
  <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
  <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
</svg>
                                        </div>
                                        
                                    </div>
                                </div>


                            </div>
                            <div id="support-chart1"></div>
                            <div class="card-footer   text-white" style="background-color:yellow">
                                <div class="row text-center">
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               
                <!-- support-section end -->
           
            
                <!-- page statustic card start -->
                 
                  
                    <div class="col-sm-4 col-xl-4 col-lg-4">
                        <div class="card support-bar overflow-hidden">
                            <div class="card-body pb-0">
                             <div class="row">
                                    <div class="col-md-8 col-xl-8 col-lg-8">
<h4 class="">
                        
                    </h4>


<h5 class=" ">LEAD</h5>
                                                          <p class="mb-3 mt-3"></p>
                                    </div>
                                    <div class="col-md-4 col-xl-4 col-lg-4">
                                        <div style="float:right;diplay:flex;justify-content:end">
                                         <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
  <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
  <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
</svg>
                                        </div>
                                        
                                    </div>
                                </div>


                            </div>
                            <div id="support-chart1"></div>
                            <div class="card-footer   text-white" style="background-color:yellow">
                                <div class="row text-center">
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                <div class="row">
                    <div class="col-sm-4 col-xl-4 col-lg-4">
                        <div class="card support-bar overflow-hidden">
                            <div class="card-body pb-0">
                             <div class="row">
                                    <div class="col-md-8 col-xl-8 col-lg-8">
                                        
                                        
                <h4 class="">
                     
                    </h4>                        
                                        
                               
                               
 <h5 class=" ">CALLBACK</h5>
                                <p class="mb-3 mt-3"></p>
                                    </div>
                                    <div class="col-md-4 col-xl-4 col-lg-4">
                                        <div style="float:right;diplay:flex;justify-content:end">
                                             <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-fill-check" viewBox="0 0 16 16">
  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
  <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
</svg>
                                      
                                        </div>
                                    </div>
                                </div>
                               


                            </div>
                            <div id="support-chart"></div>
                            <div class="card-footer  text-white" style="background-color:#e3c4c5">
                                <div class="row text-center">
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"3></h4>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-xl-4 col-lg-4">
                        <div class="card support-bar overflow-hidden">
                            <div class="card-body pb-0">
                             <div class="row">
                                    <div class="col-md-8 col-xl-8 col-lg-8">
                                        
                  <h4 class="">
                      
                    </h4>                      
                               <h5 class=" ">PAID</h5>
                                                          <p class="mb-3 mt-3"></p>
                                    </div>
                                    <div class="col-md-4 col-xl-4 col-lg-4">
                                        <div style="float:right;diplay:flex;justify-content:end">
                                         <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
  <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
  <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
</svg>
                                        </div>
                                        
                                    </div>
                                </div>


                            </div>
                            <div id="support-chart1"></div>
                            <div class="card-footer   text-white" style="background-color:yellow">
                                <div class="row text-center">
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               
                    <div class="col-sm-4 col-xl-4 col-lg-4">
                        <div class="card support-bar overflow-hidden">
                            <div class="card-body pb-0">
                             <div class="row">
                                    <div class="col-md-8 col-xl-8 col-lg-8">
 <h4 class="">
                     
                    </h4>                               <h5 class=" ">MISSED</h5>
                                                          <p class="mb-3 mt-3"></p>
                                    </div>
                                    <div class="col-md-4 col-xl-4 col-lg-4">
                                        <div style="float:right;diplay:flex;justify-content:end">
                                         <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
  <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
  <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
</svg>
                                        </div>
                                        
                                    </div>
                                </div>


                            </div>
                            <div id="support-chart1"></div>
                            <div class="card-footer   text-white" style="background-color:yellow">
                                <div class="row text-center">
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    </div>
                  
    
                    
                    
                    
                    
                 <div class="row">
        <div class="col-sm-4 col-xl-4 col-lg-4">
                <div class="card support-bar overflow-hidden">
                    <div class="card-body pb-0">
                        <div class="row">
                            <div class="col-md-8 col-xl-8 col-lg-8">
                                <h4 class="m-0">
                                  
                                </h4>
                                <h5></h5>
                                <p class="mb-3 mt-3"></p>
                            </div>
                            <div class="col-md-4 col-xl-4 col-lg-4">
                                <div style="display: flex; justify-content: flex-end;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-fill-check" viewBox="0 0 16 16">
                                        <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                        <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="support-chart"></div>
                    <div class="card-footer text-white" style="background-color:#e3c4c5">
                        <div class="row text-center">
                            <div class="col">
                                <h4 class="m-0 text-white"></h4>
                                <span></span>
                            </div>
                            <div class="col">
                                <h4 class="m-0 text-white"></h4>
                                <span></span>
                            </div>
                            <div class="col">
                                <h4 class="m-0 text-white"></h4>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
  
</div>



                    
               <h5>AGENT PAID SUMMERY</h5>     
                    
                    <div class="row">
            
                    <div class="col-sm-4 col-xl-4 col-lg-4">
                        <div class="card support-bar overflow-hidden">
                            <div class="card-body pb-0">
                             <div class="row">
                                    <div class="col-md-8 col-xl-8 col-lg-8">
      </h4>
                               
 <h5 class=" "></h5>
                                <p class="mb-3 mt-3"></p>
                                    </div>
                                    <div class="col-md-4 col-xl-4 col-lg-4">
                                        <div style="float:right;diplay:flex;justify-content:end">
                                             <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-fill-check" viewBox="0 0 16 16">
  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
  <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
</svg>
                                      
                                        </div>
                                    </div>
                                </div>
                               


                            </div>
                            <div id="support-chart"></div>
                            <div class="card-footer  text-white" style="background-color:#e3c4c5">
                                <div class="row text-center">
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"></h4>
                                        <span></span>
                                    </div>
                                    <div class="col">
                                        <h4 class="m-0 text-white"3></h4>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    




 


                    
               
                <!-- support-section end -->
           
            
                <!-- page statustic card start -->
                 
                  

                    
                    </div>
                    
                              
    <!-- Required Js -->
    <script src="<?php echo base_url();?>home/assets/js/vendor-all.min.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/plugins/bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/ripple.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/pcoded.min.js"></script>

<!-- Apex Chart -->
<script src="<?php echo base_url();?>home/assets/js/plugins/apexcharts.min.js"></script>


<!-- custom-chart js -->
<script src="assets/js/pages/dashboard-main.js"></script>
<script>
    // JavaScript example (AJAX)
$('#datepicker').on('change', function() {
    var selectedDate = $(this).val();

    $.ajax({
        url: 'https://swechhacrm.org.in/swechha/datefilter.php',
        type: 'GET',
        data: { date: selectedDate },
        success: function(response) {
            var data = JSON.parse(response);
            console.log(data);  // Log the counts or update the UI
        }
    });
});

</script>

</body>

</html>
